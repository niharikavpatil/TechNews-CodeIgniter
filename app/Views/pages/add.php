<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Add News Article</h2>

<?php if (session()->getFlashdata('errors')): ?>
    <?php foreach (session()->getFlashdata('errors') as $error): ?>
        <p><?= esc($error) ?></p>
    <?php endforeach; ?>
<?php endif; ?>

<form action="<?= base_url('create') ?>" method="post">
    <?= csrf_field() ?>
    <p>Title:<br><input type="text" name="title" value="<?= old('title') ?>" required></p>
    <p>Category:<br>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= esc($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Summary:<br><textarea name="summary" rows="4" required><?= old('summary') ?></textarea></p>
    <p>Content:<br><textarea name="content" rows="10" required><?= old('content') ?></textarea></p>
    <p>Image path (optional):<br><input type="text" name="image"></p>
    <button type="submit">Publish Article</button>
</form>

<?= $this->endSection() ?>
