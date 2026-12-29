<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>#<?= esc($ticket['id']) ?> <?= esc($ticket['title']) ?></h2>
<p class="muted">
    <?= esc($ticket['category_name']) ?> |
    Priority: <?= esc($ticket['priority']) ?> |
    Status: <?= esc(str_replace('_', ' ', $ticket['status'])) ?> |
    Requester: <?= esc($ticket['requester_name']) ?> |
    Assigned to: <?= esc($ticket['agent_name'] ?? 'Unassigned') ?>
</p>
<p><?= nl2br(esc($ticket['description'])) ?></p>

<?php if ($isAgent): ?>
    <h3>Update ticket</h3>
    <form method="post" action="<?= site_url('tickets/' . $ticket['id'] . '/update') ?>" class="inline">
        <?= csrf_field() ?>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <?php foreach ($statuses as $s): ?>
                    <option value="<?= esc($s) ?>" <?= $ticket['status'] === $s ? 'selected' : '' ?>><?= esc(ucwords(str_replace('_', ' ', $s))) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div>
            <label for="assigned_to">Assigned to</label>
            <select id="assigned_to" name="assigned_to">
                <option value="">Unassigned</option>
                <?php foreach ($agents as $a): ?>
                    <option value="<?= esc($a['id']) ?>" <?= (int) $ticket['assigned_to'] === (int) $a['id'] ? 'selected' : '' ?>><?= esc($a['name']) ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div><button type="submit">Save</button></div>
    </form>
<?php endif ?>

<h3>Comments</h3>
<?php if (empty($comments)): ?>
    <p class="muted">No comments yet.</p>
<?php endif ?>
<?php foreach ($comments as $c): ?>
    <div class="comment">
        <strong><?= esc($c['author_name']) ?></strong>
        <span class="muted">(<?= esc($c['author_role']) ?>, <?= esc($c['created_at']) ?>)</span>
        <div><?= nl2br(esc($c['body'])) ?></div>
    </div>
<?php endforeach ?>

<form method="post" action="<?= site_url('tickets/' . $ticket['id'] . '/comments') ?>">
    <?= csrf_field() ?>
    <label for="body">Add a comment</label>
    <textarea id="body" name="body" rows="3" required><?= esc(old('body')) ?></textarea>
    <button type="submit">Post comment</button>
</form>
<?= $this->endSection() ?>