<?php require BASE_PATH . '/view/layout/header.php'; ?>

<div class="section page">
    <div class="wrapper">

        <?php require BASE_PATH . '/view/partials/breadcrumbs.php'; ?>
        <div class="media-container">

            <div class="media-picture">
                <img
                    src="<?= BASE_URL . '/' . htmlspecialchars($item['img'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
            </div>
            <div class="media-details">
                <h1><?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h1>

                <table>
                    <tr>
                        <th>Category</th>
                        <td><?= htmlspecialchars($item['category'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Genre</th>
                        <td><?= htmlspecialchars($item['genre'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Format</th>
                        <td><?= htmlspecialchars($item['format'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                    <tr>
                        <th>Year</th>
                        <td><?= htmlspecialchars($item['year'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>

                    <?php if (strtolower($item['category'] ?? '') === 'books'): ?>
                        <tr>
                            <th>Authors</th>
                            <td><?= implode(', ', $item['author'] ?? []); ?></td>
                        </tr>
                        <tr>
                            <th>Publisher</th>
                            <td><?= htmlspecialchars($item['publisher'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                        <tr>
                            <th>ISBN</th>
                            <td><?= htmlspecialchars($item['isbn'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>

                    <?php elseif (strtolower($item['category'] ?? '') === 'movies'): ?>
                        <tr>
                            <th>Director</th>
                            <td><?= implode(', ', $item['director'] ?? []); ?></td>
                        </tr>
                        <tr>
                            <th>Stars</th>
                            <td><?= implode(', ', $item['star'] ?? []); ?></td>
                        </tr>

                    <?php elseif (strtolower($item['category'] ?? '') === 'music'): ?>
                        <tr>
                            <th>Artist</th>
                            <td><?= implode(', ', $item['artist'] ?? []); ?></td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>