<?php
$tabs = ['/admin' => 'Users', '/admin/organisations' => 'Organisations'];
?>
<h1>Admin</h1>
<nav class="tabs" aria-label="Admin sections">
    <?php foreach ($tabs as $path => $text): ?>
        <a href="<?= url($path) ?>" <?= request_path() === $path ? 'aria-current="page"' : '' ?>><?= e($text) ?></a>
    <?php endforeach; ?>
</nav>
