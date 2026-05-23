<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="profile-grid">
    <div class="profile-main">
        <h1><?= lang('App.profile') ?></h1>
        <?php $avatar = ! empty($user['profile_pic']) ? '/' . ltrim($user['profile_pic'], '/') : '/assets/default-avatar.svg'; ?>
        <div class="profile-avatar">
            <img src="<?= esc($avatar) ?>" alt="<?= esc(lang('App.profilePicture')) ?>" data-profile-preview>
        </div>
        <form action="/profile" method="post" enctype="multipart/form-data" class="form">
            <label>
                <?= lang('App.username') ?>
                <input type="text" name="username" required value="<?= esc($user['username'] ?? '') ?>">
            </label>
            <?php if (isset($errors['username'])): ?><p class="field-error"><?= esc($errors['username']) ?></p><?php endif; ?>

            <label>
                <?= lang('App.email') ?>
                <input type="email" readonly value="<?= esc($user['email'] ?? '') ?>">
            </label>

            <label>
                <?= lang('App.newPassword') ?>
                <input type="password" name="password">
            </label>
            <?php if (isset($errors['password'])): ?><p class="field-error"><?= esc($errors['password']) ?></p><?php endif; ?>

            <label>
                <?= lang('App.profilePicture') ?>
                <input type="file" name="profile_picture" accept="image/*" data-profile-picture-input>
            </label>

            <button class="button" type="submit"><?= lang('App.saveProfile') ?></button>
        </form>

        <form action="/profile/delete" method="post" class="danger-zone">
            <button class="button danger" type="submit"><?= lang('App.deleteAccount') ?></button>
        </form>
    </div>

    <aside class="profile-posts">
        <h2><?= lang('App.yourPosts') ?></h2>
        <?php foreach ($posts as $post): ?>
            <article>
                <?php if (! empty($post['image'])): ?>
                    <img class="profile-post-image" src="/<?= esc(ltrim($post['image'], '/')) ?>" alt="">
                <?php endif; ?>
                <p><?= esc(character_limiter($post['content'], 120)) ?></p>
                <a href="/post/edit/<?= (int) $post['id'] ?>"><?= lang('App.edit') ?></a>
            </article>
        <?php endforeach; ?>
        <?php if ($posts === []): ?><p class="empty"><?= lang('App.noPosts') ?></p><?php endif; ?>
    </aside>
</section>
<?= $this->endSection() ?>
