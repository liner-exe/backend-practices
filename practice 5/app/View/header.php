<?php

$nav = $prefs['t']['nav'];
$settings = $prefs['t']['settings'];
$page = $_SERVER['SCRIPT_NAME'] ?? '';
$isRussian = $prefs['lang'] === 'ru';

?>
<header class="pref-bar">
    <div class="container site-nav">
        <span class="site-name"><?= $isRussian ? 'Маркетплейс' : 'Marketplace' ?></span>
        <nav class="pref-links" aria-label="<?= $isRussian ? 'Разделы сайта' : 'Site navigation' ?>">
            <?php foreach ($nav as $section => $label): ?>
                <?php $url = '/' . $section . '.php'; ?>
                <a href="<?= htmlspecialchars($url) ?>" <?= $page === $url ? 'aria-current="page"' : '' ?>>
                    <?= htmlspecialchars($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="pref-settings">
        <form method="post" class="container pref-form">
            <input type="hidden" name="action" value="save_prefs">
            <span><?= htmlspecialchars($settings['greeting']) ?></span>
            <input
                type="text"
                name="user_login"
                value="<?= htmlspecialchars($prefs['login']) ?>"
                placeholder="<?= htmlspecialchars($settings['login_placeholder']) ?>"
                aria-label="<?= htmlspecialchars($settings['login_placeholder']) ?>"
            >
            <select name="theme" aria-label="<?= $isRussian ? 'Тема оформления' : 'Theme' ?>">
                <?php foreach (['light', 'dark', 'colorblind'] as $theme): ?>
                    <?php $themeLabel = $theme === 'colorblind' ? 'theme_colorblind' : 'theme_' . $theme; ?>
                    <option value="<?= $theme ?>" <?= $prefs['theme'] === $theme ? 'selected' : '' ?>>
                        <?= htmlspecialchars($settings[$themeLabel]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="lang" aria-label="<?= $isRussian ? 'Язык' : 'Language' ?>">
                <option value="ru" <?= $prefs['lang'] === 'ru' ? 'selected' : '' ?>>RU</option>
                <option value="en" <?= $prefs['lang'] === 'en' ? 'selected' : '' ?>>EN</option>
            </select>
            <button type="submit"><?= htmlspecialchars($settings['apply']) ?></button>
        </form>
    </div>
</header>
