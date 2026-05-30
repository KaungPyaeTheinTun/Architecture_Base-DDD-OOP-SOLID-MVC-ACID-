<?php

namespace App\Service;

use App\Contract\FormatRepositoryInterface;
use App\Domain\Suggestion\Suggestion;
use App\Repository\FormatRepository;
use App\Validation\Validator;
use Database;

class FormatService
{
    private FormatRepositoryInterface $repo;
    private Validator $validator;

    public function __construct(?FormatRepositoryInterface $repo = null)
    {
        $db = Database::getConnection();

        $this->repo = $repo ?? new FormatRepository($db);
        $this->validator = new Validator($db);
    }

    // Get format dropdown data
    public function format_array($category = null)
    {
        return $this->repo->getFormatDropDown($category);
    }

    // Get category dropdown data
    function category_drop_down()
    {
        return $this->repo->getCategoryDropDown();
    }

    // Get genres dropdown data
    function genres_array($category = null)
    {
        return $this->repo->getGenresDropDown($category);
    }

    public function handleSuggestionForm(array $post): array
    {
        $data = [
            'name' => trim((string) ($post['name'] ?? '')),
            'email' => trim((string) ($post['email'] ?? '')),
            'category' => trim((string) ($post['category'] ?? '')),
            'title' => trim((string) ($post['title'] ?? '')),
            'format' => trim((string) ($post['format'] ?? '')),
            'genre' => trim((string) ($post['genre'] ?? '')),
            'year' => trim((string) ($post['year'] ?? '')),
            'details' => trim((string) ($post['details'] ?? '')),
            'address' => trim((string) ($post['address'] ?? '')),
        ];

        $rules = [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'category' => ['required'],
            'title' => ['required'],
            'address' => ['honeypot'],
        ];

        if (!$this->validator->validate($data, $rules)) {
            return [
                'success' => false,
                'errors' => $this->validator->errors(),
                'old' => $data
            ];
        }

        $suggestion = Suggestion::fromArray($data);

        return [
            'success' => true,
            'data' => $suggestion->toArray(),
            'suggestion' => $suggestion
        ];
    }
}