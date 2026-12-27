<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($content['title']) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="<?= $preferences->themeClass($prefs['theme']) ?>">
<?php require __DIR__ . '/header.php'; ?>
<main class="container">
    <div class="page-heading">
        <h1><?= htmlspecialchars($content['title']) ?></h1>
    </div>
    <div class="card">

        <?php if ($statusMsg !== ''): ?>
            <div role="status" class="alert <?= $isError ? 'alert-err' : 'alert-ok' ?>">
                <?= htmlspecialchars($statusMsg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="upload-form">
            <label for="pdf-file"><?= htmlspecialchars($content['upload_label']) ?></label>
            <input id="pdf-file" type="file" name="pdf_file" accept="application/pdf" required>
            <button type="submit"><?= htmlspecialchars($content['upload_button']) ?></button>
        </form>
    </div>

    <div class="card">
        <?php if (empty($files)): ?>
            <p class="empty-state"><?= htmlspecialchars($content['no_files']) ?></p>
        <?php else: ?>
            <div class="table-scroll" tabindex="0">
                <table>
                    <thead>
                    <tr>
                        <th><?= htmlspecialchars($content['table_id']) ?></th>
                        <th><?= htmlspecialchars($content['table_name']) ?></th>
                        <th><?= htmlspecialchars($content['table_author']) ?></th>
                        <th><?= htmlspecialchars($content['table_date']) ?></th>
                        <th><?= htmlspecialchars($content['table_action']) ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($files as $f): ?>
                        <tr>
                            <td><?= (int)$f['id'] ?></td>
                            <td><?= htmlspecialchars($f['original_name']) ?></td>
                            <td><?= htmlspecialchars($f['uploaded_by']) ?></td>
                            <td><?= htmlspecialchars($f['uploaded_at']) ?></td>
                            <td>
                                <a href="/download_pdf.php?id=<?= (int)$f['id'] ?>" target="_blank">
                                    <?= htmlspecialchars($content['download_button']) ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>
</body>
</html>
