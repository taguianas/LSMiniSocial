<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="auth-panel">
    <h1><?= lang('App.signUp') ?></h1>
    <form action="/sign-up" method="post" enctype="multipart/form-data" class="form">
        <label>
            <?= lang('App.username') ?>
            <input type="text" name="username" value="<?= esc($old['username'] ?? '') ?>">
        </label>
        <?php if (isset($errors['username'])): ?><p class="field-error"><?= esc($errors['username']) ?></p><?php endif; ?>

        <label>
            <?= lang('App.profilePicture') ?>
            <input type="file" name="profile_picture" accept="image/*">
        </label>

        <label>
            <?= lang('App.email') ?>
            <input type="email" name="email" required value="<?= esc($old['email'] ?? '') ?>">
        </label>
        <?php if (isset($errors['email'])): ?><p class="field-error"><?= esc($errors['email']) ?></p><?php endif; ?>

        <label>
            <?= lang('App.password') ?>
            <input type="password" name="password" required>
        </label>
        <?php if (isset($errors['password'])): ?><p class="field-error"><?= esc($errors['password']) ?></p><?php endif; ?>

        <label>
            <?= lang('App.repeatPassword') ?>
            <input type="password" name="repeat_password" required>
        </label>
        <?php if (isset($errors['repeat_password'])): ?><p class="field-error"><?= esc($errors['repeat_password']) ?></p><?php endif; ?>

        <button class="button" type="submit"><?= lang('App.createAccount') ?></button>
    </form>
</section>
<?= $this->endSection() ?>
