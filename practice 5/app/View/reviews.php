<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($prefs['t']['nav']['reviews']) ?></title>

    <link rel="stylesheet" href="/style.css">
    <script src="/confirm.js" defer></script>
</head>
<body class="<?= $preferences->themeClass($prefs['theme']) ?>">
<?php require __DIR__ . '/header.php'; ?>
<main class="container">
    <div class="page-heading">
        <h1><?= htmlspecialchars($content['management']) ?></h1>
    </div>
    <div class="card">
        <?php if ($code !== null): ?>
            <?php $isError = $code >= 400; ?>
            <div role="status" class="status-banner <?= $isError ? 'error' : 'success' ?>">
                <span class="status-badge">
                    <?= (int)$code ?> <?= htmlspecialchars(\App\View\PhpView::reason($code)) ?>
                </span>
                <span><?= htmlspecialchars($message) ?></span>
            </div>
        <?php endif; ?>

        <div class="table-scroll" tabindex="0">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th><?= $content['table_user_id'] ?></th>
                    <th><?= $content['table_name'] ?></th>
                    <th><?= $content['table_rating'] ?></th>
                    <th><?= $content['table_review'] ?></th>
                    <th><?= $content['table_management'] ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($reviews as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['id']) ?></td>
                        <td><?= htmlspecialchars($r['user_id']) ?></td>
                        <td><?= htmlspecialchars($r['author_name']) ?></td>
                        <td><?= htmlspecialchars($r['rating']) ?></td>
                        <td><?= htmlspecialchars($r['comment']) ?></td>
                        <td>
                            <div class="row-actions">
                                <form
                                    method="POST"
                                    action="reviews.php"
                                    data-confirm="<?= htmlspecialchars($dialogs['delete_review']) ?>"
                                    class="delete-form"
                                >
                                    <input type="hidden" name="action" value="delete">
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= htmlspecialchars((string)$r['id']) ?>"
                                    >
                                    <button
                                        type="submit"
                                        class="delete"
                                        aria-label="<?= htmlspecialchars($dialogs['delete_review']) ?>"
                                    >
                                        ×
                                    </button>
                                </form>
                                <form method="GET" action="reviews.php" class="edit-form">
                                    <input
                                        type="hidden"
                                        name="edit_id"
                                        value="<?= htmlspecialchars((string)$r['id']) ?>"
                                    >
                                    <button
                                        type="submit"
                                        class="edit"
                                        aria-label="<?= htmlspecialchars($content['update']) ?>"
                                    >
                                        ✎
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2><?= $edit_review ? $content['update'] : $content['create'] ?></h2>

        <form
            class="create-form"
            method="POST"
            action="reviews.php"
            data-confirm="<?= htmlspecialchars($dialogs[$edit_review ? 'save_changes' : 'create_review']) ?>"
        >
            <div class="fields review-fields">
                <div class="field">
                    <?php if ($edit_review !== null): ?>
                        <label for="id"><?= $content['form_review_id'] ?></label>
                        <input
                            type="text"
                            name="id"
                            id="id"
                            value="<?= (int)$edit_review['id'] ?>"
                            readonly
                        >
                    <?php else: ?>
                        <label for="user_id"><?= $content['form_user_id'] ?></label>
                        <input type="text" name="user_id" id="user_id">
                    <?php endif; ?>
                </div>

                <fieldset class="rating">
                    <legend><?= htmlspecialchars($content['form_rating']) ?></legend>
                    <div class="rating-options">
                        <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                            <?php $checked = (int)($edit_review['rating'] ?? 0) === $rating; ?>
                            <label>
                                <input
                                    type="radio"
                                    name="rating"
                                    value="<?= $rating ?>"
                                    <?= $checked ? 'checked' : '' ?>
                                >
                                <?= $rating ?>
                            </label>
                        <?php endfor; ?>
                    </div>
                </fieldset>

                <div class="field">
                    <label for="comment"><?= $content['form_text'] ?></label>
                    <input
                        type="text"
                        name="comment"
                        id="comment"
                        value="<?= htmlspecialchars($edit_review['comment'] ?? '') ?>"
                    >
                </div>
            </div>

            <input type="hidden" name="action" value="<?= $edit_review ? 'update' : 'create' ?>">

            <div class="create-form-buttons">
                <button type="submit">
                    <?= $edit_review ? $content['save_button'] : $content['create_button'] ?>
                </button>

                <?php if ($edit_review): ?>
                    <button
                        type="submit"
                        formmethod="GET"
                        formaction="reviews.php"
                        class="cancel-button"
                        data-confirm="<?= htmlspecialchars($dialogs['cancel_edit']) ?>"
                        formnovalidate
                    >
                        <?= $content['cancel_button'] ?>
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</main>
</body>
</html>
