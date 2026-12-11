<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Subscribe to TechNews</h2>

<p>Enter your email address to receive the latest technology and science news.</p>

<?php if (session()->getFlashdata('success')): ?>
    <p><?= esc(session()->getFlashdata('success')) ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <p><?= esc(session()->getFlashdata('error')) ?></p>
<?php endif; ?>

<form action="<?= base_url('subscribe') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>Email Address:</label><br>
        <input type="email" name="email" required>
    </p>

    <button type="submit">Subscribe</button>
</form>

<?= $this->endSection() ?>
