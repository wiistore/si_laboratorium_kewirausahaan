<?php

$title = $title ?? 'Data Supplier';
$suppliers = $suppliers ?? [];
$flash = $flash ?? [];

$success = $flash['success'] ?? null;
$error = $flash['error'] ?? null;

$totalSupplier = count($suppliers);
$totalAktif = 0;
$totalNonaktif = 0;
$totalRestock = 0;

foreach ($suppliers as $item) {
    if (($item['status'] ?? '') === 'aktif') {
        $totalAktif++;
    }

    if (($item['status'] ?? '') === 'nonaktif') {
        $totalNonaktif++;
    }

    $totalRestock += (int) ($item['total_restock'] ?? 0);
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
        .btn { display: inline-flex; align-items: center; justify-content: center; border: 0; border-radius: 8px; padding: 9px 12px; font-weight: 700; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-green { background: #116530; color: #fff; }
        .btn-soft { background: #eaf7ee; color: #116530; }
        .btn-red { background: #dc2626; color: #fff; }
        .btn-gray { background: #f2f4f7; color: #344054; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 20px 0; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 16px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        .card span { display: block; font-size: 13px; color: #667085; margin-bottom: 8px; }
        .card strong { display: block; font-size: 26px; color: #116530; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; }
        .success { color: #166534; background: #f0fdf4; border: 1px solid #bbf7d0; }
        .error { color: #991b1b; background: #fef2f2; border: 1px solid #fecaca; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 980px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eef2f7; font-size: 14px; vertical-align: top; }
        th { background: #eef8f1; color: #116530; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .badge { display: inline-block; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 800; }
        .status-aktif { color: #166534; background: #dcfce7; }
        .status-nonaktif { color: #991b1b; background: #fee2e2; }
        .empty { text-align: center; padding: 34px 12px; color: #667085; }
        @media (max-width: 900px) { .summary { grid-template-columns: repeat(2, 1fr); } .top { align-items: flex-start; flex-direction: column; } }
        @media (max-width: 540px) { .summary { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Data Supplier</h1>
                <p>Kelola pemasok barang koperasi.</p>
            </div>

            <a class="btn btn-green" href="<?= Security::e(base_url('/admin/supplier/create')) ?>">+ Tambah Supplier</a>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/dashboard')) ?>">Dashboard</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/kategori')) ?>">Kategori</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/barang')) ?>">Barang</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/restock')) ?>">Restock</a>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= Security::e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= Security::e($error) ?></div>
        <?php endif; ?>

        <section class="summary">
            <div class="card">
                <span>Total Supplier</span>
                <strong><?= Security::e($totalSupplier) ?></strong>
            </div>

            <div class="card">
                <span>Supplier Aktif</span>
                <strong><?= Security::e($totalAktif) ?></strong>
            </div>

            <div class="card">
                <span>Supplier Nonaktif</span>
                <strong><?= Security::e($totalNonaktif) ?></strong>
            </div>

            <div class="card">
                <span>Total Restock</span>
                <strong><?= Security::e($totalRestock) ?></strong>
            </div>
        </section>

        <section class="box">
            <?php if (empty($suppliers)): ?>
                <div class="empty">Belum ada data supplier.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Supplier</th>
                            <th>Kontak</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Restock</th>
                            <th>Status</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($suppliers as $index => $supplier): ?>
                            <?php $status = $supplier['status'] ?? 'nonaktif'; ?>
                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td>
                                    <strong><?= Security::e($supplier['nama'] ?? '-') ?></strong>
                                    <?php if (!empty($supplier['keterangan'])): ?>
                                        <br><small><?= Security::e($supplier['keterangan']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= Security::e($supplier['kontak_person'] ?: '-') ?></td>
                                <td><?= Security::e($supplier['no_hp'] ?: '-') ?></td>
                                <td><?= Security::e($supplier['alamat'] ?: '-') ?></td>
                                <td><?= Security::e((int) ($supplier['total_restock'] ?? 0)) ?></td>
                                <td>
                                    <span class="badge <?= $status === 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>">
                                        <?= Security::e(strtoupper($status)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-gray" href="<?= Security::e(base_url('/admin/supplier/edit/' . $supplier['id'])) ?>">Edit</a>

                                        <form action="<?= Security::e(base_url('/admin/supplier/delete/' . $supplier['id'])) ?>" method="POST" onsubmit="return confirm('Hapus atau nonaktifkan supplier ini?')">
                                            <button type="submit" class="btn btn-red">
                                                <?= ((int) ($supplier['total_restock'] ?? 0) > 0) ? 'Nonaktif' : 'Hapus' ?>
                                            </button>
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