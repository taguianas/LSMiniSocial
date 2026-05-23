<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="auth-panel">
    <h1><?= lang('App.signIn') ?></h1>
    <form action="/sign-in" method="post" class="form">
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

        <button class="button" type="submit"><?= lang('App.enter') ?></button>
    </form>
</section>
<?= $this->endSection() ?>
