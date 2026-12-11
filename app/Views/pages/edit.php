<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Edit Article</h2>

<form action="<?= base_url('edit/' . $article['id']) ?>" method="post">
    <?= csrf_field() ?>
    <p>Title:<br><input type="text" name="title" value="<?= esc($article['title']) ?>" required></p>
    <p>Category:<br>
        <select name="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>" <?= $category['id'] == $article['category_id'] ? 'selected' : '' ?>>
                    <?= esc($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>Summary:<br><textarea name="summary" rows="4" required><?= esc($article['summary']) ?></textarea></p>
    <p>Content:<br><textarea name="content" rows="10" required><?= esc($article['content']) ?></textarea></p>
    <p>Image path:<br><input type="text" name="image" value="<?= esc($article['image'] ?? '') ?>"></p>
    <button type="submit">Update Article</button>
</form>

<p><a href="<?= base_url('post') ?>">Back to Posts</a></p>

<?= $this->endSection() ?>
