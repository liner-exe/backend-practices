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
        <p><?= htmlspecialchars($content['intro']) ?></p>
    </div>
    <div class="info-layout info-layout--delivery">
        <section class="card">
            <h2><?= htmlspecialchars($content['methods_heading']) ?></h2>
            <dl class="info-list">
                <?php foreach ($content['methods'] as [$method, $description]): ?>
                    <div>
                        <dt><?= htmlspecialchars($method) ?></dt>
                        <dd><?= htmlspecialchars($description) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
        <section class="card">
            <h2><?= htmlspecialchars($content['rates_heading']) ?></h2>
            <ul>
                <?php foreach ($content['rates'] as $rate): ?>
                    <li><?= htmlspecialchars($rate) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section class="card">
            <h2><?= htmlspecialchars($content['returns_heading']) ?></h2>
            <p><?= htmlspecialchars($content['returns']) ?></p>
        </section>
    </div>
</main>
</body>
</html>
