<?php

$title = $title ?? 'Detail Transaksi';
$transaksi = $transaksi ?? [];
$items = $items ?? ($detailTransaksi ?? []);
$detailSummary = $detailSummary ?? [];

$totalQty = $detailSummary['total_qty'] ?? 0;
$totalItem = $detailSummary['total_item'] ?? count($items);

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
            max-width: 1180px;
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

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        .box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .06);
        }

        .info-list {
            display: grid;
            gap: 12px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid #eef2f7;
            padding-bottom: 10px;
            font-size: 14px;
        }

        .info-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .info-row span {
            color: #667085;
        }

        .info-row strong {
            text-align: right;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 16px;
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
            font-size: 22px;
            color: #116530;
        }

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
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

        .profit {
            color: #116530;
            font-weight: 800;
        }

        .muted {
            color: #667085;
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

        .empty {
            text-align: center;
            padding: 34px 12px;
            color: #667085;
        }

        @media (max-width: 900px) {
            .grid,
            .summary {
                grid-template-columns: 1fr;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Detail Transaksi</h1>
                <p>Detail item dan perhitungan laba transaksi.</p>
            </div>

            <div class="actions">
                <a class="btn btn-gray" href="<?= Security::e(base_url('/admin/riwayat-transaksi')) ?>">
                    Kembali
                </a>

                <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/transaksi/struk/' . ($transaksi['id'] ?? 0))) ?>">
                    Lihat Struk
                </a>

                <button type="button" class="btn btn-green" onclick="window.print()">
                    Cetak
                </button>
            </div>
        </div>

        <section class="grid">
            <div class="box">
                <h2 style="margin-top:0;color:#116530;">Informasi Transaksi</h2>

                <div class="info-list">
                    <div class="info-row">
                        <span>Kode Transaksi</span>
                        <strong><?= Security::e($transaksi['kode_transaksi'] ?? '-') ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Tanggal</span>
                        <strong><?= Security::e($transaksi['tanggal'] ?? '-') ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Kasir</span>
                        <strong><?= Security::e($transaksi['nama_kasir'] ?? '-') ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Metode Bayar</span>
                        <?php
                            $method = $transaksi['metode_bayar'] ?? 'cash';
                            $methodClass = 'method-' . $method;
                        ?>
                        <strong>
                            <span class="badge <?= Security::e($methodClass) ?>">
                                <?= Security::e(strtoupper($method)) ?>
                            </span>
                        </strong>
                    </div>
                </div>
            </div>

            <div class="box">
                <h2 style="margin-top:0;color:#116530;">Pembayaran</h2>

                <div class="info-list">
                    <div class="info-row">
                        <span>Total Bayar</span>
                        <strong><?= Security::e(Security::rupiah($transaksi['total_jual'] ?? 0)) ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Nominal Bayar</span>
                        <strong><?= Security::e(Security::rupiah($transaksi['nominal_bayar'] ?? 0)) ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Kembalian</span>
                        <strong><?= Security::e(Security::rupiah($transaksi['kembalian'] ?? 0)) ?></strong>
                    </div>

                    <div class="info-row">
                        <span>Dibuat</span>
                        <strong><?= Security::e($transaksi['created_at'] ?? '-') ?></strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="summary">
            <div class="card">
                <span>Total Jenis Item</span>
                <strong><?= Security::e($totalItem) ?></strong>
            </div>

            <div class="card">
                <span>Total Qty</span>
                <strong><?= Security::e($totalQty) ?></strong>
            </div>

            <div class="card">
                <span>Total Modal</span>
                <strong><?= Security::e(Security::rupiah($transaksi['total_beli'] ?? 0)) ?></strong>
            </div>

            <div class="card">
                <span>Total Laba</span>
                <strong><?= Security::e(Security::rupiah($transaksi['total_laba'] ?? 0)) ?></strong>
            </div>
        </section>

        <section class="box table-box">
            <h2 style="margin-top:0;color:#116530;">Detail Item</h2>

            <?php if (empty($items)): ?>
                <div class="empty">
                    Detail item transaksi kosong.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Qty</th>
                            <th>Harga Jual</th>
                            <th>Harga Beli</th>
                            <th>Subtotal Jual</th>
                            <th>Subtotal Beli</th>
                            <th>Laba Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $index => $item): ?>
                            <tr>
                                <td><?= Security::e($index + 1) ?></td>
                                <td><?= Security::e($item['kode_barang'] ?? '-') ?></td>
                                <td>
                                    <strong><?= Security::e($item['nama_barang'] ?? '-') ?></strong>
                                    <br>
                                    <span class="muted"><?= Security::e($item['barcode'] ?: '-') ?></span>
                                </td>
                                <td>
                                    <?= Security::e((int) ($item['qty'] ?? 0)) ?>
                                    <?= Security::e($item['satuan'] ?? '') ?>
                                </td>
                                <td><?= Security::e(Security::rupiah($item['harga_jual'] ?? 0)) ?></td>
                                <td><?= Security::e(Security::rupiah($item['harga_beli'] ?? 0)) ?></td>
                                <td><?= Security::e(Security::rupiah($item['subtotal_jual'] ?? 0)) ?></td>
                                <td><?= Security::e(Security::rupiah($item['subtotal_beli'] ?? 0)) ?></td>
                                <td class="profit"><?= Security::e(Security::rupiah($item['laba_item'] ?? 0)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>