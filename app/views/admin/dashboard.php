<?php

$title = $title ?? 'Dashboard Admin';
$user = $user ?? [];
$dashboard = $dashboard ?? [];
$transaksiTerbaru = $transaksiTerbaru ?? [];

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
        .top { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 22px; }
        h1 { margin: 0 0 6px; color: #116530; }
        p { margin: 0; color: #667085; }
        .logout { border: 0; background: #dc2626; color: #fff; padding: 10px 14px; border-radius: 8px; cursor: pointer; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        .card span { display: block; font-size: 13px; color: #667085; margin-bottom: 10px; }
        .card strong { display: block; font-size: 28px; color: #116530; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eef2f7; font-size: 14px; }
        th { background: #eef8f1; color: #116530; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin: 18px 0; }
        .nav a { text-decoration: none; color: #116530; background: #eaf7ee; padding: 9px 12px; border-radius: 8px; font-weight: 700; }
        @media (max-width: 900px) { .grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 520px) { .grid { grid-template-columns: 1fr; } .top { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?= Security::e($user['username'] ?? 'Admin') ?>.</p>
            </div>

            <form action="<?= Security::e(base_url('/logout')) ?>" method="POST">
                <button type="submit" class="logout">Logout</button>
            </form>
        </div>

        <div class="nav">
            <a href="<?= Security::e(base_url('/admin/kategori')) ?>">Kategori</a>
            <a href="<?= Security::e(base_url('/admin/barang')) ?>">Barang</a>
            <a href="<?= Security::e(base_url('/admin/supplier')) ?>">Supplier</a>
            <a href="<?= Security::e(base_url('/admin/restock')) ?>">Restock</a>
            <a href="<?= Security::e(base_url('/admin/user')) ?>">User Kasir</a>
            <a href="<?= Security::e(base_url('/admin/transaksi')) ?>">Transaksi</a>
            <a href="<?= Security::e(base_url('/admin/riwayat-transaksi')) ?>">Riwayat</a>
            <a href="<?= Security::e(base_url('/admin/laporan')) ?>">Laporan</a>
        </div>

        <section class="grid">
            <div class="card">
                <span>Total Barang</span>
                <strong><?= Security::e($totalBarang ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Transaksi Hari Ini</span>
                <strong><?= Security::e($totalTransaksiHariIni ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Penjualan Hari Ini</span>
                <strong><?= Security::e(Security::rupiah($totalPenjualanHariIni ?? 0)) ?></strong>
            </div>

            <div class="card">
                <span>Stok Menipis</span>
                <strong><?= Security::e($stokMenipis ?? 0) ?></strong>
            </div>
        </section>

        <section class="box">
            <h2>Transaksi Terbaru</h2>

            <?php if (empty($transaksiTerbaru)): ?>
                <p>Belum ada transaksi.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksiTerbaru as $transaksi): ?>
                            <tr>
                                <td><?= Security::e($transaksi['kode_transaksi']) ?></td>
                                <td><?= Security::e($transaksi['tanggal']) ?></td>
                                <td><?= Security::e($transaksi['kasir']) ?></td>
                                <td><?= Security::e(strtoupper($transaksi['metode_bayar'])) ?></td>
                                <td><?= Security::e(Security::rupiah($transaksi['total_jual'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>