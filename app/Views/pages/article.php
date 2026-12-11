<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2><?= esc($article['title']) ?></h2>
<p>Category: <?= esc($article['category_name']) ?></p>
<p>Published: <?= esc($article['created_at']) ?></p>

<img src="<?= esc(base_url($article['image'] ?: 'assets/images/default-article.svg')) ?>" width="300" alt="Article image">

<h3><?= esc($article['summary']) ?></h3>
<p><?= nl2br(esc($article['content'])) ?></p>

<p><a href="<?= base_url('/') ?>">Back to Home</a></p>

<?= $this->endSection() ?>
