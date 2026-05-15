<?php

$title = $title ?? 'Riwayat Transaksi';
$transaksis = $transaksis ?? [];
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
            font-size: 24px;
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
            font-size: 14px;
            font-weight: 700;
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

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .method-cash {
            color: #166534;
            background: #dcfce7;
        }

        .method-qris {
            color: #075985;
            background: #e0f2fe;
        }

        .method-transfer {
            color: #7c2d12;
            background: #ffedd5;
        }

        .method-ewallet {
            color: #6b21a8;
            background: #f3e8ff;
        }

        .profit {
            color: #116530;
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

            .filter-form {
                grid-template-columns: 1fr;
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
                <h1>Riwayat Transaksi</h1>
                <p>Riwayat semua transaksi hanya untuk admin.</p>
            </div>

            <a class="btn btn-green" href="<?= Security::e(base_url('/admin/transaksi')) ?>">
                + Transaksi Baru
            </a>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/dashboard')) ?>">Dashboard</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/transaksi')) ?>">Transaksi</a>
            <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/laporan')) ?>">Laporan</a>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= Security::e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= Security::e($error) ?></div>
        <?php endif; ?>

        <section class="summary">
            <div class="card">
                <span>Total Transaksi</span>
                <strong><?= Security::e($summary['total_transaksi'] ?? 0) ?></strong>
            </div>

            <div class="card">
                <span>Total Penjualan</span>
                <strong><?= Security::e(Security::rupiah($summary['total_penjualan'] ?? 0)) ?></strong>
            </div>

            <div class="card">
                <span>Total Modal</span>
                <strong><?= Security::e(Security::rupiah($summary['total_modal'] ?? 0)) ?></strong>
            </div>

            <div class="card">
                <span>Total Laba</span>
                <strong><?= Security::e(Security::rupiah($summary['total_laba'] ?? 0)) ?></strong>
            </div>
        </section>

        <section class="filter-box">
            <form action="<?= Security::e(base_url('/admin/riwayat-transaksi')) ?>" method="GET" class="filter-form">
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
                <a href="<?= Security::e(base_url('/admin/riwayat-transaksi')) ?>" class="btn btn-gray">Reset</a>
            </form>
        </section>

        <section class="box">
            <?php if (empty($transaksis)): ?>
                <div class="empty">
                    Belum ada riwayat transaksi.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Total Jual</th>
                            <th>Total Modal</th>
                            <th>Laba</th>
                            <th>Bayar</th>
                            <th>Kembalian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksis as $index => $transaksi): ?>
                            <?php
                                $method = $transaksi['metode_bayar'] ?? 'cash';
                                $methodClass = 'method-' . $method;
                            ?>

                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td>
                                    <strong><?= Security::e($transaksi['kode_transaksi'] ?? '-') ?></strong>
                                </td>
                                <td><?= Security::e($transaksi['tanggal'] ?? '-') ?></td>
                                <td><?= Security::e($transaksi['nama_kasir'] ?? '-') ?></td>
                                <td>
                                    <span class="badge <?= Security::e($methodClass) ?>">
                                        <?= Security::e(strtoupper($method)) ?>
                                    </span>
                                </td>
                                <td><?= Security::e(Security::rupiah($transaksi['total_jual'] ?? 0)) ?></td>
                                <td><?= Security::e(Security::rupiah($transaksi['total_beli'] ?? 0)) ?></td>
                                <td class="profit"><?= Security::e(Security::rupiah($transaksi['total_laba'] ?? 0)) ?></td>
                                <td><?= Security::e(Security::rupiah($transaksi['nominal_bayar'] ?? 0)) ?></td>
                                <td><?= Security::e(Security::rupiah($transaksi['kembalian'] ?? 0)) ?></td>
                                <td>
                                    <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/riwayat-transaksi/detail/' . $transaksi['id'])) ?>">
                                        Detail
                                    </a>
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