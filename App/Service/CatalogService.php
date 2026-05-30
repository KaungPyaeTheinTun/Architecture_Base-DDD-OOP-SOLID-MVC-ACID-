<?php

namespace App\Service;

use App\Contract\CatalogRepositoryInterface;
use App\Domain\Catalog\CatalogFilter;
use App\Domain\Catalog\CatalogItem;
use App\Repository\CatalogRepository;
use Database;

class CatalogService
{
    private CatalogRepositoryInterface $repo;

    /*
     * Constructor with dependency injection (defensive fallback included)
     */
    public function __construct(?CatalogRepositoryInterface $repo = null)
    {
        if ($repo === null) {
            $db = Database::getConnection();
            $repo = new CatalogRepository($db);
        }

        $this->repo = $repo;
    }

    /* =========================================================
     * HOME PAGE DATA
     * ========================================================= */
    public function getHomePageData(): array
    {
        $items = array_map(
            static fn(array $record) => CatalogItem::fromRecord($record)->toArray(),
            $this->repo->getRandom()
        );

        return [
            'random' => $items,
            'pageTitle' => 'Personal Media Library',
            'section' => 'catalog'
        ];
    }

    /* =========================================================
     * MAIN CATALOG PAGE ORCHESTRATION
     * ========================================================= */
    public function getCatalogPage(array $queryParams): array
    {
        $filter = CatalogFilter::fromQuery($queryParams);
        $conditions = $filter->toConditions();
        $totalItems = $this->repo->count($conditions);

        $itemsPerPage = $filter->getLimit();
        $totalPages = max(1, (int) ceil($totalItems / $itemsPerPage));
        $currentPage = min($filter->getCurrentPage(), $totalPages);
        $offset = ($currentPage - 1) * $itemsPerPage;

        $items = array_map(
            static fn(array $record) => CatalogItem::fromRecord($record)->toArray(),
            $this->loadCatalogData($filter, $offset)
        );

        return [
            'catalog' => $items,
            'section' => $filter->getCategory(),
            'search' => $filter->getSearch(),
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'pageTitle' => $filter->getPageTitle(),
            'queryString' => $filter->getQueryString()
        ];
    }

    /* =========================================================
     * CATEGORY VALIDATION
     * ========================================================= */
    private function getCategory(array $params): ?string
    {
        $category = $params['cat'] ?? null;

        $allowed = ['books', 'movies', 'music'];

        return ($category !== null && in_array($category, $allowed, true))
            ? $category
            : null;
    }

    /* =========================================================
     * SEARCH HANDLING
     * ========================================================= */
    private function getSearchTerm(array $params): ?string
    {
        $search = trim($params['s'] ?? '');

        return $search !== '' ? $search : null;
    }

    /* =========================================================
     * PAGINATION INPUT
     * ========================================================= */
    private function getCurrentPage(array $params): int
    {
        $page = filter_var($params['pg'] ?? 1, FILTER_VALIDATE_INT);

        return ($page === false || $page < 1) ? 1 : $page;
    }

    /* =========================================================
     * PAGINATION LOGIC
     * ========================================================= */
    private function buildPagination(int $totalItems, int $currentPage): array
    {
        $itemsPerPage = 8;

        $totalPages = max(1, (int) ceil($totalItems / $itemsPerPage));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $itemsPerPage;
        return [
            'limit' => $itemsPerPage,
            'offset' => $offset,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages
        ];
    }
    /* =========================================================
     * DATA ORCHESTRATION (CHOOSING REPOSITORY METHOD)
     * ========================================================= */
    private function loadCatalogData(CatalogFilter $filter, int $offset): array
    {
        $section = $filter->getCategory();
        $search = $filter->getSearch();

        if ($search !== null && $section !== null) {
            return $this->repo->findMany([
                'category' => $section,
                'title' => ['operator' => 'LIKE', 'value' => "%{$search}%"]
            ], $filter->getLimit(), $offset);
        }

        if ($search !== null) {
            return $this->repo->findMany(
                [
                    'title' => ['operator' => 'LIKE', 'value' => "%{$search}%"]
                ],
                $filter->getLimit(),
                $offset
            );
        }

        if ($section !== null) {
            return $this->repo->getByCategory($section, $filter->getLimit(), $offset);
        }

        return $this->repo->getAll($filter->getLimit(), $offset);
    }

    /* =========================================================
     * UI HELPERS
     * ========================================================= */
    private function buildPageTitle(?string $section): string
    {
        return $section ? ucfirst($section) : 'Full Catalog';
    }

    private function buildQueryString(?string $section, ?string $search): string
    {
        $params = [];

        if ($section !== null) {
            $params[] = 'cat=' . urlencode($section);
        }

        if ($search !== null) {
            $params[] = 's=' . urlencode($search);
        }

        return implode('&', $params);
    }

    /* =========================================================
     * SINGLE ITEM (OPTIONAL BUSINESS LOGIC LAYER)
     * ========================================================= */
    public function getSingleItem(int $id): array
    {
        $item = $this->repo->findById($id);

        if ($item === null) {
            return [];
        }

        return CatalogItem::fromRecord($item)->toArray();
    }

    private function buildConditions(?string $section, ?string $search): array
    {
        $conditions = [];

        if ($section !== null) {
            $conditions['category'] = $section;
        }

        if ($search !== null) {
            $conditions['title'] = [
                'operator' => 'LIKE',
                'value' => "%{$search}%"
            ];
        }

        return $conditions;
    }


}