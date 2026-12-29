<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>New ticket</h2>
<form method="post" action="<?= site_url('tickets') ?>">
    <?= csrf_field() ?>
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= esc(old('title')) ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="5" required><?= esc(old('description')) ?></textarea>

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= esc($c['id']) ?>" <?= old('category_id') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
        <?php endforeach ?>
    </select>

    <label for="priority">Priority</label>
    <select id="priority" name="priority" required>
        <?php foreach ($priorities as $p): ?>
            <option value="<?= esc($p) ?>" <?= (old('priority') ?? 'medium') === $p ? 'selected' : '' ?>><?= esc(ucfirst($p)) ?></option>
        <?php endforeach ?>
    </select>

    <button type="submit">Create ticket</button>
</form>
<?= $this->endSection() ?>