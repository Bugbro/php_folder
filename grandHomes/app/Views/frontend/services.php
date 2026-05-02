<?php include VIEW_PATH . '/partials/header.php'; ?>
<section class='hero-section'>
    <div class='container'>
        <h1><?= $content['hero']['title'] ?? 'Services'; ?></h1>
        <p><?= $content['hero']['description'] ?? ''; ?></p>
    </div>
</section>
<?php include VIEW_PATH . '/partials/footer.php'; ?>