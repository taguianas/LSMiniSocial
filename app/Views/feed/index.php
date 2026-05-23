<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="feed-header">
    <div>
        <h1><?= lang('App.feedTitle') ?></h1>
        <p><?= lang('App.feedSubtitle') ?></p>
    </div>
    <a class="button" href="/post/create"><?= lang('App.createPost') ?></a>
</section>

<section class="feed" data-feed>
    <?php if ($posts === []): ?>
        <p class="empty"><?= lang('App.noPosts') ?></p>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <?= view('partials/post_card', ['post' => $post, 'currentUserId' => $currentUserId]) ?>
    <?php endforeach; ?>
</section>
<?= $this->endSection() ?>
