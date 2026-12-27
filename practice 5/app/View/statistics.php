<?php

$ru = $prefs['lang'] === 'ru';
$title = $prefs['t']['nav']['statistics'];
$period = $ru
    ? 'Учебные заказы с января по июнь 2026 года'
    : 'Sample orders from January to June 2026';

$charts = [
    'bar' => $ru ? 'Заказы по месяцам' : 'Orders by month',
    'line' => $ru ? 'Выручка по месяцам' : 'Revenue by month',
    'pie' => $ru ? 'Способы доставки' : 'Delivery methods',
];

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($prefs['lang']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body class="<?= $preferences->themeClass($prefs['theme']) ?>">
<?php require __DIR__ . '/header.php'; ?>
<main class="container">
    <div class="page-heading">
        <h1><?= htmlspecialchars($title) ?></h1>
        <p><?= htmlspecialchars($period) ?></p>
    </div>
    <dl class="card statistics-summary">
        <div>
            <dt><?= $ru ? 'Заказы' : 'Orders' ?></dt>
            <dd><?= $statistics['orderCount'] ?></dd>
        </div>
        <div>
            <dt><?= $ru ? 'Выручка' : 'Revenue' ?></dt>
            <dd><?= number_format($statistics['revenue'], 0, '.', ' ') ?> ₽</dd>
        </div>
    </dl>
    <div class="statistics-charts">
        <?php foreach ($charts as $type => $heading): ?>
            <?php $chartUrl = '/chart.php?type=' . $type . '&lang=' . $prefs['lang']; ?>
            <section class="card chart-card chart-card--<?= $type ?>">
                <h2><?= htmlspecialchars($heading) ?></h2>
                <a class="chart-image" href="<?= htmlspecialchars($chartUrl) ?>" target="_blank" rel="noopener">
                    <img
                        width="1000"
                        height="460"
                        src="<?= htmlspecialchars($chartUrl) ?>"
                        alt="<?= htmlspecialchars($heading) ?>"
                    >
                </a>
            </section>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
