<?php
// menu: more links are added as the pages are built
$role = $user['role'] ?? null;
?>
<nav class="nav" aria-label="Main">
    <?php if ($user): ?>
        <span class="nav-user"><?= e($user['name']) ?> <span class="muted">· <?= e($role) ?></span></span>
        <form method="post" action="<?= url('/logout') ?>" class="inline">
            <button type="submit" class="link-button">Log out</button>
        </form>
    <?php else: ?>
        <a href="<?= url('/login') ?>" class="nav-login">Log in</a>
    <?php endif; ?>
</nav>
