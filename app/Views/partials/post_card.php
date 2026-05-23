<?php
$avatar = $post['profile_pic'] ? '/' . ltrim($post['profile_pic'], '/') : '/assets/default-avatar.svg';
$canEdit = (int) $post['user_id'] === (int) $currentUserId;
?>
<article class="post" data-post-id="<?= (int) $post['id'] ?>" data-liked="<?= ! empty($post['liked_by_current']) ? '1' : '0' ?>">
    <header class="post-header">
        <div class="post-author">
            <img class="avatar" src="<?= esc($avatar) ?>" alt="">
            <div>
                <strong><?= esc($post['username']) ?></strong>
                <time datetime="<?= esc($post['created_at'] ?? '') ?>"><?= esc($post['created_at'] ?? '') ?></time>
            </div>
        </div>
        <?php if ($canEdit): ?>
            <div class="post-owner-actions">
                <a href="/post/edit/<?= (int) $post['id'] ?>"><?= lang('App.edit') ?></a>
                <form action="/post/delete/<?= (int) $post['id'] ?>" method="post" data-delete-post-form>
                    <button class="link-button danger" type="submit"><?= lang('App.delete') ?></button>
                </form>
            </div>
        <?php endif; ?>
    </header>
    <p class="post-content"><?= esc($post['content']) ?></p>
    <?php if (! empty($post['image'])): ?>
        <img class="post-image" src="/<?= esc(ltrim($post['image'], '/')) ?>" alt="">
    <?php endif; ?>
    <footer class="post-actions">
        <button class="button secondary small" data-like-button data-like-label="<?= esc(lang('App.like')) ?>" data-unlike-label="<?= esc(lang('App.unlike')) ?>"><?= ! empty($post['liked_by_current']) ? lang('App.unlike') : lang('App.like') ?></button>
        <span><b data-like-count><?= (int) $post['likes_count'] ?></b> <?= lang('App.likes') ?></span>
        <span><b data-comment-count><?= (int) $post['comments_count'] ?></b> <?= lang('App.comments') ?></span>
    </footer>
    <section class="comments" data-comments>
        <button class="link-button" data-load-comments type="button"><?= lang('App.viewComments') ?></button>
        <div data-comment-list></div>
        <form class="comment-form" data-comment-form>
            <input type="text" name="content" placeholder="<?= esc(lang('App.writeComment')) ?>" required>
            <button class="button small" type="submit"><?= lang('App.send') ?></button>
        </form>
    </section>
</article>
