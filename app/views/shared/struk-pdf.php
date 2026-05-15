<?php

$transaksi = $transaksi ?? [];
$items = $items ?? ($detailTransaksi ?? []);

$totalQty = 0;

foreach ($items as $item) {
    $totalQty += (int) ($item['qty'] ?? 0);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        .receipt {
            width: 100%;
        }

        .center {
            text-align: center;
        }

        h1 {
            margin: 0 0 4px;
            font-size: 16px;
        }

        p {
            margin: 2px 0;
        }

        .line {
            border-top: 1px dashed #777;
            margin: 8px 0;
        }

        .row {
            width: 100%;
            margin-bottom: 4px;
        }

        .row td {
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .item {
            margin-bottom: 7px;
        }

        .item-name {
            font-weight: bold;
            margin-bottom: 3px;
        }

        .total {
            font-size: 13px;
            font-weight: bold;
        }

        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="center">
            <h1>KOPSIS POS</h1>
            <p>Koperasi Sekolah</p>
            <p>MTsN 8 Banyuwangi</p>
        </div>

        <div class="line"></div>

        <table class="row">
            <tr>
                <td>Kode</td>
                <td class="right"><?= Security::e($transaksi['kode_transaksi'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td class="right"><?= Security::e($transaksi['tanggal'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td class="right"><?= Security::e($transaksi['nama_kasir'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Metode</td>
                <td class="right"><?= Security::e(strtoupper($transaksi['metode_bayar'] ?? '-')) ?></td>
            </tr>
        </table>

        <div class="line"></div>

        <?php if (empty($items)): ?>
            <p class="center">Detail transaksi kosong.</p>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <div class="item">
                    <div class="item-name">
                        <?= Security::e($item['nama_barang'] ?? '-') ?>
                    </div>

                    <table class="row">
                        <tr>
                            <td>
                                <?= Security::e((int) ($item['qty'] ?? 0)) ?>
                                x
                                <?= Security::e(Security::rupiah($item['harga_jual'] ?? 0)) ?>
                            </td>
                            <td class="right">
                                <?= Security::e(Security::rupiah($item['subtotal_jual'] ?? 0)) ?>
                            </td>
                        </tr>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="line"></div>

        <table class="row">
            <tr>
                <td>Total Item</td>
                <td class="right"><?= Security::e($totalQty) ?></td>
            </tr>
            <tr class="total">
                <td>Total</td>
                <td class="right"><?= Security::e(Security::rupiah($transaksi['total_jual'] ?? 0)) ?></td>
            </tr>
            <tr>
                <td>Bayar</td>
                <td class="right"><?= Security::e(Security::rupiah($transaksi['nominal_bayar'] ?? 0)) ?></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td class="right"><?= Security::e(Security::rupiah($transaksi['kembalian'] ?? 0)) ?></td>
            </tr>
        </table>

        <div class="line"></div>

        <div class="footer">
            <p>Terima kasih sudah berbelanja.</p>
            <p>Barang yang sudah dibeli harap dicek kembali.</p>
        </div>
    </div>
</body>
</html>