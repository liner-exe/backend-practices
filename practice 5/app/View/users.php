<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($prefs['t']['nav']['users']) ?></title>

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
                        <th><?= $content['table_name'] ?></th>
                        <th>Email</th>
                        <th><?= $content['table_management'] ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id']) ?></td>
                            <td><?= htmlspecialchars($u['name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <form
                                        method="POST"
                                        action="users.php"
                                        data-confirm="<?= htmlspecialchars($dialogs['delete_user']) ?>"
                                        class="delete-form"
                                    >
                                        <input type="hidden" name="action" value="delete">
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= htmlspecialchars((string)$u['id']) ?>"
                                        >
                                        <button
                                            type="submit"
                                            class="delete"
                                            aria-label="<?= htmlspecialchars($dialogs['delete_user']) ?>"
                                        >
                                            ×
                                        </button>
                                    </form>
                                    <form method="GET" action="users.php" class="edit-form">
                                        <input
                                            type="hidden"
                                            name="edit_id"
                                            value="<?= htmlspecialchars((string)$u['id']) ?>"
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
        <h2><?= $edit_user ? $content['update'] : $content['create'] ?></h2>

        <form
            class="create-form"
            method="POST"
            action="users.php"
            data-confirm="<?= htmlspecialchars($dialogs[$edit_user ? 'save_changes' : 'create_user']) ?>"
        >
            <div class="fields">
                <div class="field">
                    <label for="name"><?= $content['table_name'] ?></label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="<?= htmlspecialchars($edit_user['name'] ?? '') ?>"
                    >
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="<?= htmlspecialchars($edit_user['email'] ?? '') ?>"
                    >
                </div>
            </div>

            <input type="hidden" name="action" value="<?= $edit_user ? 'update' : 'create' ?>">

            <?php if ($edit_user): ?>
                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars((string)$edit_user['id']) ?>"
                >
            <?php endif; ?>

            <div class="create-form-buttons">
                <button type="submit">
                    <?= $edit_user ? $content['save_button'] : $content['create_button'] ?>
                </button>

                <?php if ($edit_user): ?>
                    <button
                        type="submit"
                        formmethod="GET"
                        formaction="users.php"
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
