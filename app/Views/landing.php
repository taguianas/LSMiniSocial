<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero">
    <div class="hero-copy">
        <h1><?= lang('App.landingTitle') ?></h1>
        <p><?= lang('App.landingSubtitle') ?></p>
        <div class="actions">
            <a class="button" href="/sign-up"><?= lang('App.joinNow') ?></a>
            <a class="button secondary" href="/sign-in"><?= lang('App.signIn') ?></a>
        </div>
    </div>
    <div class="feature-grid" aria-label="<?= lang('App.features') ?>">
        <article>
            <h2><?= lang('App.featurePosts') ?></h2>
            <p><?= lang('App.featurePostsText') ?></p>
        </article>
        <article>
            <h2><?= lang('App.featureInteractions') ?></h2>
            <p><?= lang('App.featureInteractionsText') ?></p>
        </article>
        <article>
            <h2><?= lang('App.featureAi') ?></h2>
            <p><?= lang('App.featureAiText') ?></p>
        </article>
    </div>
</section>
<?= $this->endSection() ?>
