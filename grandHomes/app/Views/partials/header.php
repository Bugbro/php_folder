<!DOCTYPE html>
<html>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <?php SeoHelper::render($seo ?? []);
    ThemeHelper::assets($site); ?>
</head>

<body class='theme-<?= $site['theme']; ?>'>
    <header class='main-header'>
        <div class='container'>
            <div class='logo'><a href='<?= UrlHelper::page($site); ?>'><?= $settings['site_logo'] ?? 'LOGO'; ?></a></div>
        </div>
    </header>