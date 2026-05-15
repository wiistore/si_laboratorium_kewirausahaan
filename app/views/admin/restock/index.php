<?php

$title = $title ?? 'Restock Barang';
$restocks = $restocks ?? [];
$summary = $summary ?? [];
$flash = $flash ?? [];

$tanggalMulai = $tanggalMulai ?? '';
$tanggalSelesai = $tanggalSelesai ?? '';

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
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6faf7;
            color: #172033;
        }

        .page {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        h1 {
            margin: 0 0 6px;
            color: #116530;
        }

        p {
            margin: 0;
            color: #667085;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            padding: 9px 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-green {
            background: #116530;
            color: #fff;
        }

        .btn-soft {
            background: #eaf7ee;
            color: #116530;
        }

        .btn-gray {
            background: #f2f4f7;
            color: #344054;
        }

        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin: 20px 0;
        }

        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .06);
        }

        .card span {
            display: block;
            font-size: 13px;
            color: #667085;
            margin-bottom: 8px;
        }

        .card strong {
            display: block;
            font-size: 26px;
            color: #116530;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
        }

        .success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .filter-box,
        .box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .06);
        }

        .filter-box {
            margin-bottom: 16px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto auto;
            gap: 12px;
            align-items: end;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 700;
            font-size: 14px;
        }

        input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            box-sizing: border-box;
            font: inherit;
        }

        .box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        th,
        td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #eef2f7;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #eef8f1;
            color: #116530;
        }

        .empty {
            text-align: center;
            padding: 34px 12px;
            color: #667085;
        }

        .muted {
            color: #667085;
        }

        @media (max-width: 900px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Restock Barang</h1>
                <p>Catat stok masuk dari supplier. Stok barang hanya bertambah lewat fitur ini.</p>
            </div>

            <a class="btn btn-green" href="<?= Security::e(base_url('/admin/restock/create')) ?>">
                + Tambah Restock
            </a>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/dashboard')) ?>">Dashboard</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/barang')) ?>">Barang</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/supplier')) ?>">Supplier</a>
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
                <span>Total Restock</span>
                <strong><?= Security::e($summary['total_restock'] ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Total Qty Masuk</span>
                <strong><?= Security::e($summary['total_qty'] ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Total Nilai Restock</span>
                <strong><?= Security::e(Security::rupiah($summary['total_nilai'] ?? 0)) ?></strong>
            </div>
        </section>

        <section class="filter-box">
            <form action="<?= Security::e(base_url('/admin/restock')) ?>" method="GET" class="filter-form">
                <div>
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="<?= Security::e($tanggalMulai) ?>"
                    >
                </div>

                <div>
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input
                        type="date"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="<?= Security::e($tanggalSelesai) ?>"
                    >
                </div>

                <button type="submit" class="btn btn-green">Filter</button>
                <a href="<?= Security::e(base_url('/admin/restock')) ?>" class="btn btn-gray">Reset</a>
            </form>
        </section>

        <section class="box">
            <?php if (empty($restocks)): ?>
                <div class="empty">
                    Belum ada data restock.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Supplier</th>
                            <th>Qty</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual Baru</th>
                            <th>Total Nilai</th>
                            <th>Dibuat Oleh</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($restocks as $index => $restock): ?>
                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td><?= Security::e($restock['tanggal'] ?? '-') ?></td>
                                <td>
                                    <strong><?= Security::e($restock['nama_barang'] ?? '-') ?></strong>
                                    <br>
                                    <span class="muted"><?= Security::e($restock['kode_barang'] ?? '-') ?></span>
                                </td>
                                <td><?= Security::e($restock['nama_supplier'] ?? '-') ?></td>
                                <td>
                                    <?= Security::e((int) ($restock['qty'] ?? 0)) ?>
                                    <?= Security::e($restock['satuan'] ?? '') ?>
                                </td>
                                <td><?= Security::e(Security::rupiah($restock['harga_beli'] ?? 0)) ?></td>
                                <td>
                                    <?php if (!empty($restock['harga_jual_baru'])): ?>
                                        <?= Security::e(Security::rupiah($restock['harga_jual_baru'])) ?>
                                    <?php else: ?>
                                        <span class="muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= Security::e(Security::rupiah($restock['total_nilai'] ?? 0)) ?></td>
                                <td><?= Security::e($restock['dibuat_oleh'] ?? '-') ?></td>
                                <td><?= Security::e($restock['catatan'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>