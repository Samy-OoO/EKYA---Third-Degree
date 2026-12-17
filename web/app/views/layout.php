<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? e($title) . ' · ' : '' ?>Sahayog</title>
    <meta name="description" content="Sahayog brings disaster help messages from every channel into one sorted, mapped list for responders in Nepal.">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= url('/') ?>">Sahayog</a>
        <?php require APP_DIR . '/views/partials/nav.php'; ?>
    </div>
</header>

<main id="main" class="container">
    <?php foreach (get_flashes() as $f): ?>
        <div class="flash flash-<?= e($f['type']) ?>" role="status"><?= e($f['message']) ?></div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        Sahayog · EKYA capstone, Team Third Degree · AI suggestions are checked by people before anyone is sent.
    </div>
</footer>
</body>
</html>
