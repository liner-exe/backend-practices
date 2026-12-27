<!DOCTYPE html>
<html lang="<?= htmlspecialchars($prefs['lang']) ?>">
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
        <h1><?= htmlspecialchars($content['heading']) ?></h1>
    </div>
    <div class="info-layout">
        <section class="card">
            <h2><?= htmlspecialchars($prefs['t']['nav']['contacts']) ?></h2>
            <dl class="info-list">
                <?php foreach ($contacts as $key => $value): ?>
                    <div>
                        <dt><?= htmlspecialchars($content[$key]) ?></dt>
                        <dd><?= htmlspecialchars($value) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
        <section class="card">
            <h2><?= htmlspecialchars($content['details_heading']) ?></h2>
            <dl class="info-list">
                <?php foreach ($details as $key => $value): ?>
                    <div>
                        <dt><?= htmlspecialchars($content[$key]) ?></dt>
                        <dd><?= htmlspecialchars($value) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
    </div>
</main>
</body>
</html>
