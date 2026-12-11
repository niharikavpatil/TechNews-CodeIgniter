<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2>Forgot Password</h2>

<p>Enter your registered email address to reset your password.</p>

<form action="<?= base_url('forgot') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>Email Address:</label><br>
        <input type="email" name="email" required>
    </p>

    <button type="submit">Submit</button>
</form>

<p><a href="<?= base_url('login') ?>">Back to Login</a></p>

<?= $this->endSection() ?>
