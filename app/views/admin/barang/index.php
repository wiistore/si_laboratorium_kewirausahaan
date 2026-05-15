<?php

$title = $title ?? 'Data Barang';
$barangs = $barangs ?? ($barang ?? []);
$summary = $summary ?? [];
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

        .btn-red {
            background: #dc2626;
            color: #fff;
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
            grid-template-columns: repeat(4, 1fr);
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

        .box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .06);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1080px;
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

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .status-aktif {
            color: #166534;
            background: #dcfce7;
        }

        .status-nonaktif {
            color: #991b1b;
            background: #fee2e2;
        }

        .stok-aman {
            color: #166534;
            font-weight: 700;
        }

        .stok-tipis {
            color: #dc2626;
            font-weight: 800;
        }

        .empty {
            text-align: center;
            padding: 34px 12px;
            color: #667085;
        }

        @media (max-width: 900px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 540px) {
            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Data Barang</h1>
                <p>Kelola data master barang. Stok tidak diedit manual dari sini.</p>
            </div>

            <a class="btn btn-green" href="<?= Security::e(base_url('/admin/barang/create')) ?>">
                + Tambah Barang
            </a>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/dashboard')) ?>">Dashboard</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/kategori')) ?>">Kategori</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/supplier')) ?>">Supplier</a>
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
                <span>Total Barang</span>
                <strong><?= Security::e($summary['total_barang'] ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Barang Aktif</span>
                <strong><?= Security::e($summary['barang_aktif'] ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Barang Nonaktif</span>
                <strong><?= Security::e($summary['barang_nonaktif'] ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Stok Menipis</span>
                <strong><?= Security::e($summary['stok_menipis'] ?? 0) ?></strong>
            </div>
        </section>

        <section class="box">
            <?php if (empty($barangs)): ?>
                <div class="empty">
                    Belum ada data barang.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Barcode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Stok Min.</th>
                            <th>Status</th>
                            <th style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barangs as $index => $item): ?>
                            <?php
                                $status = $item['status'] ?? 'nonaktif';
                                $stok = (int) ($item['stok'] ?? 0);
                                $stokMinimum = (int) ($item['stok_minimum'] ?? 0);
                                $stokClass = $stok <= $stokMinimum ? 'stok-tipis' : 'stok-aman';
                            ?>

                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td><?= Security::e($item['kode_barang'] ?? '-') ?></td>
                                <td><?= Security::e($item['barcode'] ?: '-') ?></td>
                                <td>
                                    <strong><?= Security::e($item['nama'] ?? '-') ?></strong>
                                </td>
                                <td><?= Security::e($item['nama_kategori'] ?? '-') ?></td>
                                <td><?= Security::e($item['satuan'] ?? '-') ?></td>
                                <td><?= Security::e(Security::rupiah($item['harga_jual'] ?? 0)) ?></td>
                                <td class="<?= Security::e($stokClass) ?>">
                                    <?= Security::e($stok) ?>
                                </td>
                                <td><?= Security::e($stokMinimum) ?></td>
                                <td>
                                    <span class="badge <?= $status === 'aktif' ? 'status-aktif' : 'status-nonaktif' ?>">
                                        <?= Security::e(strtoupper($status)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-gray" href="<?= Security::e(base_url('/admin/barang/edit/' . $item['id'])) ?>">
                                            Edit
                                        </a>

                                        <form action="<?= Security::e(base_url('/admin/barang/delete/' . $item['id'])) ?>" method="POST" onsubmit="return confirm('Hapus atau nonaktifkan barang ini?')">
                                            <button type="submit" class="btn btn-red">
                                                Hapus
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