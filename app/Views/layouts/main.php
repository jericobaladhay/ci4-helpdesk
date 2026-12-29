<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Helpdesk') ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f5f7; color: #222; }
        header { background: #1f2937; color: #fff; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; margin-left: 16px; text-decoration: none; }
        main { max-width: 960px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 8px 16px; background: #2563eb; color: #fff; border: 0; border-radius: 4px; cursor: pointer; }
        .inline { display: flex; gap: 12px; align-items: end; }
        .inline > div { flex: 1; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #dcfce7; color: #166534; }
        .badge { padding: 2px 8px; border-radius: 10px; background: #e5e7eb; font-size: 12px; }
        .comment { border-left: 3px solid #2563eb; padding: 8px 12px; margin: 12px 0; background: #f9fafb; }
        .muted { color: #6b7280; font-size: 13px; }
    </style>
</head>
<body>
<header>
    <strong>Helpdesk</strong>
    <?php if (session()->get('user_id')): ?>
        <span>
            <?= esc(session()->get('user_name')) ?> (<?= esc(session()->get('user_role')) ?>)
            <a href="<?= site_url('tickets') ?>">Tickets</a>
            <a href="<?= site_url('tickets/new') ?>">New ticket</a>
            <a href="<?= site_url('logout') ?>">Log out</a>
        </span>
    <?php endif ?>
</header>
<main>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <?php foreach (session()->getFlashdata('errors') as $message): ?>
                <div><?= esc($message) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
</main>
</body>
</html>