<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Manage News Articles</h2>
<p><a href="<?= base_url('add') ?>">Add New Article</a></p>

<?php if (session()->getFlashdata('success')): ?>
    <p><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<table border="1" width="100%">
    <tr><th>Title</th><th>Category</th><th>Actions</th></tr>
    <?php foreach ($articles as $article): ?>
        <tr>
            <td><?= esc($article['title']) ?></td>
            <td><?= esc($article['category_name']) ?></td>
            <td>
                <a href="<?= base_url('article/' . $article['id']) ?>">View</a> |
                <a href="<?= base_url('edit/' . $article['id']) ?>">Edit</a>
                <form action="<?= base_url('delete/' . $article['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?= $this->endSection() ?>
