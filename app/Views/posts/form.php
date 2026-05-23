<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="editor">
    <h1><?= esc($title) ?></h1>
    <form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data" class="form" data-post-form data-post-id="<?= (int) ($post['id'] ?? 0) ?>" data-api-mode="<?= ! empty($post['id']) ? 'update' : 'create' ?>">
        <label>
            <?= lang('App.content') ?>
            <textarea name="content" rows="7" required data-ai-content><?= esc($post['content'] ?? '') ?></textarea>
        </label>
        <?php if (isset($errors['content'])): ?><p class="field-error"><?= esc($errors['content']) ?></p><?php endif; ?>

        <div class="ai-box">
            <button class="button secondary" type="button" data-ai-improve><?= lang('App.improveWithAi') ?></button>
            <div class="ai-suggestion" data-ai-suggestion hidden>
                <p data-ai-text></p>
                <button class="button small" type="button" data-ai-accept><?= lang('App.accept') ?></button>
                <button class="button secondary small" type="button" data-ai-reject><?= lang('App.reject') ?></button>
            </div>
        </div>

        <label>
            <?= lang('App.image') ?>
            <input type="file" name="image" accept="image/*" data-post-image-input>
        </label>

        <?php $postImage = ! empty($post['image']) ? '/' . ltrim($post['image'], '/') : ''; ?>
        <div class="post-image-preview" data-post-image-preview-wrap <?= $postImage === '' ? 'hidden' : '' ?>>
            <img src="<?= esc($postImage) ?>" alt="<?= esc(lang('App.image')) ?>" data-post-image-preview>
        </div>

        <button class="button" type="submit"><?= lang('App.save') ?></button>
    </form>
</section>
<?= $this->endSection() ?>
