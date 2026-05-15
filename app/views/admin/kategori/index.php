<?php

$title = $title ?? 'Data Kategori';
$kategoris = $kategoris ?? [];
$flash = $flash ?? [];

$success = $flash['success'] ?? null;
$error = $flash['error'] ?? null;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title) ?> - <?= Security::e(APP_NAME) ?></title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f6faf7; color: #172033; }
        .page { max-width: 1100px; margin: 0 auto; padding: 28px; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 18px; }
        h1 { margin: 0 0 6px; color: #116530; }
        p { margin: 0; color: #667085; }
        .btn { display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 8px; padding: 9px 12px; font-weight: 700; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-green { background: #116530; color: #fff; }
        .btn-soft { background: #eaf7ee; color: #116530; }
        .btn-red { background: #dc2626; color: #fff; }
        .btn-gray { background: #f2f4f7; color: #344054; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; }
        .success { color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; }
        .error { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 720px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eef2f7; font-size: 14px; vertical-align: top; }
        th { background: #eef8f1; color: #116530; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .empty { text-align: center; padding: 34px 12px; color: #667085; }
        @media (max-width: 700px) { .top { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Data Kategori</h1>
                <p>Kelola kelompok barang koperasi.</p>
            </div>

            <a class="btn btn-green" href="<?= Security::e(base_url('/admin/kategori/create')) ?>">+ Tambah Kategori</a>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/dashboard')) ?>">Dashboard</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/barang')) ?>">Barang</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/supplier')) ?>">Supplier</a>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= Security::e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= Security::e($error) ?></div>
        <?php endif; ?>

        <section class="box">
            <?php if (empty($kategoris)): ?>
                <div class="empty">Belum ada data kategori.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Dibuat</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kategoris as $index => $kategori): ?>
                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td><strong><?= Security::e($kategori['nama'] ?? '-') ?></strong></td>
                                <td><?= Security::e($kategori['deskripsi'] ?: '-') ?></td>
                                <td><?= Security::e($kategori['created_at'] ?? '-') ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-gray" href="<?= Security::e(base_url('/admin/kategori/edit/' . $kategori['id'])) ?>">Edit</a>

                                        <form action="<?= Security::e(base_url('/admin/kategori/delete/' . $kategori['id'])) ?>" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                            <button type="submit" class="btn btn-red">Hapus</button>
                                        </form>
                                    </div>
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