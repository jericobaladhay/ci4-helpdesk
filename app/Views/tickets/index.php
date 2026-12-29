<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Tickets</h2>

<form method="get" action="<?= site_url('tickets') ?>" class="inline">
    <div>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">All</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= esc($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= esc(ucwords(str_replace('_', ' ', $s))) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div>
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
            <option value="">All</option>
            <?php foreach ($priorities as $p): ?>
                <option value="<?= esc($p) ?>" <?= $priority === $p ? 'selected' : '' ?>><?= esc(ucfirst($p)) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div><button type="submit">Filter</button></div>
</form>

<br>
<?php if (empty($tickets)): ?>
    <p>No tickets found.</p>
<?php else: ?>
    <table>
        <tr><th>#</th><th>Title</th><th>Category</th><th>Priority</th><th>Status</th><th>Requester</th><th>Assigned to</th></tr>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?= esc($t['id']) ?></td>
                <td><a href="<?= site_url('tickets/' . $t['id']) ?>"><?= esc($t['title']) ?></a></td>
                <td><?= esc($t['category_name']) ?></td>
                <td><span class="badge"><?= esc($t['priority']) ?></span></td>
                <td><span class="badge"><?= esc(str_replace('_', ' ', $t['status'])) ?></span></td>
                <td><?= esc($t['requester_name']) ?></td>
                <td><?= esc($t['agent_name'] ?? 'Unassigned') ?></td>
            </tr>
        <?php endforeach ?>
    </table>
<?php endif ?>
<?= $this->endSection() ?>