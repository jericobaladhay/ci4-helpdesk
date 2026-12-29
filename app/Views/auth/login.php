<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Log in</h2>
<form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Log in</button>
</form>
<?= $this->endSection() ?>