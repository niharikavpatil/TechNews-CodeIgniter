<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Login</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>Username or Email:</label><br>
        <input type="text" name="identity" required>
    </p>

    <p>
        <label>Password:</label><br>
        <input type="password" name="password" required>
    </p>

    <button type="submit">Login</button>
</form>

<p><a href="<?= base_url('forgot') ?>">Forgot Password?</a></p>

<?= $this->endSection() ?>
