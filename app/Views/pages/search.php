<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Search News</h2>

<form action="<?= base_url('search') ?>" method="get">
    <input type="text" name="q" value="<?= esc($term ?? '') ?>" placeholder="Search articles">
    <button type="submit">Search</button>
</form>

<hr>

<?php if (!empty($articles)): ?>
    <?php foreach ($articles as $article): ?>
        <h3><?= esc($article['title']) ?></h3>
        <p><?= esc($article['summary']) ?></p>
        <a href="<?= base_url('article/' . $article['id']) ?>">Read More</a>
        <hr>
    <?php endforeach; ?>
<?php else: ?>
    <p>No articles found.</p>
<?php endif; ?>

<?= $this->endSection() ?>
