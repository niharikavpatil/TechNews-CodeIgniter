
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Latest News</h2>

<?php if (!empty($featuredArticle)): ?>
<table border="1" width="100%">
    <tr>
        <td width="30%">
            <img
                src="<?= esc(base_url($featuredArticle['image'] ?: 'assets/images/default-article.svg')) ?>"
                width="280"
                height="220"
                alt="News image">
        </td>
        <td>
            <p><?= esc($featuredArticle['created_at']) ?></p>
            <h3><?= esc($featuredArticle['title']) ?></h3>
            <p><?= esc($featuredArticle['summary'] ?? '') ?></p>
            <p>Category: <?= esc($featuredArticle['category_name']) ?></p>
            <a href="<?= base_url('article/' . $featuredArticle['id']) ?>">Read the full article</a>
        </td>
    </tr>
</table>
<?php endif; ?>

<h2>Recommended Articles</h2>

<?php foreach ($recommendedArticles as $article): ?>
<table border="1" width="100%">
    <tr>
        <td width="25%">
            <img
                src="<?= esc(base_url($article['image'] ?: 'assets/images/default-article.svg')) ?>"
                width="180"
                height="130"
                alt="News image">
        </td>
        <td>
            <h3><?= esc($article['title']) ?></h3>
            <p><?= esc($article['summary'] ?? '') ?></p>
            <a href="<?= base_url('article/' . $article['id']) ?>">Read More</a>
        </td>
    </tr>
</table>
<br>
<?php endforeach; ?>

<h2>Other News</h2>

<?php foreach ($moreArticles as $article): ?>
<h3><?= esc($article['title']) ?></h3>
<p><?= esc($article['summary'] ?? '') ?></p>
<a href="<?= base_url('article/' . $article['id']) ?>">Read More</a>
<hr>
<?php endforeach; ?>

<h2>Explore Categories</h2>

<ul>
    <?php foreach ($allCategories as $category): ?>
        <li><?= esc($category['name']) ?></li>
    <?php endforeach; ?>
</ul>

<?= $this->endSection() ?>
