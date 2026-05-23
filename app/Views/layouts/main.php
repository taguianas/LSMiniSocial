<!doctype html>
<html lang="<?= esc(service('request')->getLocale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'LSMiniSocial') ?> | LSMiniSocial</title>
    <link rel="stylesheet" href="/assets/css/app.css?v=2">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?= $currentUserId ? '/home' : '/' ?>">LSMiniSocial</a>
        <nav class="nav">
            <?php if ($currentUserId): ?>
                <a href="/home"><?= lang('App.home') ?></a>
                <a href="/post/create"><?= lang('App.createPost') ?></a>
                <a href="/profile"><?= lang('App.profile') ?></a>
                <form action="/logout" method="post">
                    <button type="submit" class="link-button"><?= lang('App.logout') ?></button>
                </form>
            <?php else: ?>
                <a href="/sign-in"><?= lang('App.signIn') ?></a>
                <a class="button small" href="/sign-up"><?= lang('App.signUp') ?></a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="page" data-current-user-id="<?= (int) ($currentUserId ?? 0) ?>">
        <?php if (session('message')): ?>
            <p class="flash success"><?= esc(session('message')) ?></p>
        <?php endif; ?>
        <?php if (session('error')): ?>
            <p class="flash error"><?= esc(session('error')) ?></p>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <script src="/assets/js/app.js?v=2" defer></script>
</body>
</html>
