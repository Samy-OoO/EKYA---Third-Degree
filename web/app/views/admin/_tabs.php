<?php
// admin sub-menu: more sections are added as they are built
$tabs = ['/admin' => 'Users'];
?>
<h1>Admin</h1>
<nav class="tabs" aria-label="Admin sections">
    <?php foreach ($tabs as $path => $text): ?>
        <a href="<?= url($path) ?>" <?= request_path() === $path ? 'aria-current="page"' : '' ?>><?= e($text) ?></a>
    <?php endforeach; ?>
</nav>
