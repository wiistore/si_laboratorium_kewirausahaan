<?php

$title = $title ?? 'Data User';
$user = $user ?? [];
$users = $users ?? [];
$flash = $flash ?? [];

$success = $flash['success'] ?? null;
$error = $flash['error'] ?? null;

$totalUser = count($users);
$totalAdmin = 0;
$totalKasir = 0;
$totalNonaktif = 0;

foreach ($users as $item) {
    if (($item['role'] ?? '') === 'admin') {
        $totalAdmin++;
    }

    if (($item['role'] ?? '') === 'kasir') {
        $totalKasir++;
    }

    if (($item['status'] ?? '') === 'nonaktif') {
        $totalNonaktif++;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title) ?> - <?= Security::e(APP_NAME) ?></title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f6faf7; color: #172033; }
        .page { max-width: 1180px; margin: 0 auto; padding: 28px; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 18px; }
        h1 { margin: 0 0 6px; color: #116530; }
        p { margin: 0; color: #667085; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: 0; border-radius: 8px; padding: 9px 12px; font-weight: 700; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-green { background: #116530; color: #fff; }
        .btn-soft { background: #eaf7ee; color: #116530; }
        .btn-red { background: #dc2626; color: #fff; }
        .btn-gray { background: #f2f4f7; color: #344054; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 20px 0; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 16px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        .card span { display: block; font-size: 13px; color: #667085; margin-bottom: 8px; }
        .card strong { display: block; font-size: 26px; color: #116530; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; }
        .success { color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; }
        .error { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eef2f7; font-size: 14px; vertical-align: middle; }
        th { background: #eef8f1; color: #116530; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 800; }
        .role-admin { color: #7c2d12; background: #ffedd5; }
        .role-kasir { color: #075985; background: #e0f2fe; }
        .status-aktif { color: #166534; background: #dcfce7; }
        .status-nonaktif { color: #991b1b; background: #fee2e2; }
        .actions { display: flex; gap: 7px; flex-wrap: wrap; }
        .empty { text-align: center; padding: 34px 12px; color: #667085; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
        @media (max-width: 900px) { .summary { grid-template-columns: repeat(2, 1fr); } .top { align-items: flex-start; flex-direction: column; } }
        @media (max-width: 540px) { .summary { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Data User</h1>
                <p>Kelola akun admin utama dan kasir.</p>
            </div>

            <a class="btn btn-green" href="<?= Security::e(base_url('/admin/user/create')) ?>">+ Tambah Kasir</a>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/dashboard')) ?>">Dashboard</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/barang')) ?>">Barang</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/transaksi')) ?>">Transaksi</a>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= Security::e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= Security::e($error) ?></div>
        <?php endif; ?>

        <section class="summary">
            <div class="card">
                <span>Total User</span>
                <strong><?= Security::e($totalUser) ?></strong>
            </div>

            <div class="card">
                <span>Admin</span>
                <strong><?= Security::e($totalAdmin) ?></strong>
            </div>

            <div class="card">
                <span>Kasir</span>
                <strong><?= Security::e($totalKasir) ?></strong>
            </div>

            <div class="card">
                <span>Nonaktif</span>
                <strong><?= Security::e($totalNonaktif) ?></strong>
            </div>
        </section>

        <section class="box">
            <?php if (empty($users)): ?>
                <div class="empty">Belum ada data user.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $index => $item): ?>
                            <?php
                                $role = $item['role'] ?? '-';
                                $status = $item['status'] ?? '-';
                                $isProtected = (int) ($item['is_protected'] ?? 0) === 1;
                            ?>
                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td><?= Security::e($item['username'] ?? '-') ?></td>
                                <td><?= Security::e($item['email'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= $role === 'admin' ? 'role-admin' : 'role-kasir' ?>">
                                        <?= Security::e(strtoupper($role)) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= $status === 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>">
                                        <?= Security::e(strtoupper($status)) ?>
                                    </span>
                                </td>
                                <td><?= Security::e($item['created_at'] ?? '-') ?></td>
                                <td>
                                    <?php if ($role === 'kasir' && !$isProtected): ?>
                                        <div class="actions">
                                            <a class="btn btn-gray" href="<?= Security::e(base_url('/admin/user/edit/' . $item['id'])) ?>">Edit</a>
                                            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/user/reset-password/' . $item['id'])) ?>">Reset</a>

                                            <form action="<?= Security::e(base_url('/admin/user/delete/' . $item['id'])) ?>" method="POST" onsubmit="return confirm('Nonaktifkan kasir ini?')">
                                                <button type="submit" class="btn btn-red">Nonaktif</button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge role-admin">Admin utama</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>