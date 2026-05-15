<?php

$title = $title ?? 'Struk Transaksi';
$transaksi = $transaksi ?? [];
$items = $items ?? ($detailTransaksi ?? []);
$user = $user ?? [];

$role = $user['role'] ?? Session::role();
$isAdmin = $role === 'admin';

$backUrl = $isAdmin ? '/admin/transaksi' : '/kasir/transaksi';
$dashboardUrl = $isAdmin ? '/admin/dashboard' : '/kasir/dashboard';

$totalQty = 0;

foreach ($items as $item) {
    $totalQty += (int) ($item['qty'] ?? 0);
}

// Teks struk untuk non fisik
$receiptLines = [];
$receiptLines[] = 'KOPSIS POS';
$receiptLines[] = 'Koperasi Sekolah';
$receiptLines[] = 'MTsN 8 Banyuwangi';
$receiptLines[] = '------------------------------';
$receiptLines[] = 'Kode   : ' . ($transaksi['kode_transaksi'] ?? '-');
$receiptLines[] = 'Tanggal: ' . ($transaksi['tanggal'] ?? '-');
$receiptLines[] = 'Kasir  : ' . ($transaksi['nama_kasir'] ?? ($user['username'] ?? '-'));
$receiptLines[] = 'Metode : ' . strtoupper($transaksi['metode_bayar'] ?? '-');
$receiptLines[] = '------------------------------';

foreach ($items as $item) {
    $namaBarang = $item['nama_barang'] ?? '-';
    $qty = (int) ($item['qty'] ?? 0);
    $hargaJual = Security::rupiah($item['harga_jual'] ?? 0);
    $subtotal = Security::rupiah($item['subtotal_jual'] ?? 0);

    $receiptLines[] = $namaBarang;
    $receiptLines[] = $qty . ' x ' . $hargaJual . ' = ' . $subtotal;
}

$receiptLines[] = '------------------------------';
$receiptLines[] = 'Total Item : ' . $totalQty;
$receiptLines[] = 'Total      : ' . Security::rupiah($transaksi['total_jual'] ?? 0);
$receiptLines[] = 'Bayar      : ' . Security::rupiah($transaksi['nominal_bayar'] ?? 0);
$receiptLines[] = 'Kembalian  : ' . Security::rupiah($transaksi['kembalian'] ?? 0);
$receiptLines[] = '------------------------------';
$receiptLines[] = 'Terima kasih sudah berbelanja.';
$receiptLines[] = 'Barang yang sudah dibeli harap dicek kembali.';

$receiptText = implode("\n", $receiptLines);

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
            max-width: 820px;
            margin: 0 auto;
            padding: 28px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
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

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .btn-green {
            background: #116530;
            color: #fff;
        }

        .btn-blue {
            background: #2563eb;
            color: #fff;
        }

        .btn-gray {
            background: #f2f4f7;
            color: #344054;
        }

        .receipt-wrap {
            display: flex;
            justify-content: center;
        }

        .receipt {
            width: 380px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, .08);
        }

        .store {
            text-align: center;
            padding-bottom: 14px;
            border-bottom: 1px dashed #cbd5e1;
            margin-bottom: 14px;
        }

        .store h2 {
            margin: 0 0 6px;
            color: #116530;
            font-size: 20px;
        }

        .store p {
            font-size: 13px;
            line-height: 1.45;
        }

        .meta {
            display: grid;
            gap: 7px;
            padding-bottom: 14px;
            border-bottom: 1px dashed #cbd5e1;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .meta-row,
        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        .meta-row span:first-child,
        .total-row span:first-child {
            color: #667085;
        }

        .meta-row strong,
        .total-row strong {
            text-align: right;
        }

        .items {
            display: grid;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px dashed #cbd5e1;
            margin-bottom: 14px;
        }

        .item-name {
            font-weight: 800;
            margin-bottom: 5px;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: #667085;
            font-size: 13px;
        }

        .totals {
            display: grid;
            gap: 8px;
            font-size: 14px;
        }

        .grand-total {
            padding-top: 10px;
            margin-top: 4px;
            border-top: 1px dashed #cbd5e1;
            font-size: 18px;
        }

        .footer {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: #667085;
            line-height: 1.5;
        }

        .empty {
            text-align: center;
            padding: 24px 8px;
            color: #667085;
        }

        .share-status {
            display: none;
            margin: 0 0 14px;
            padding: 12px 14px;
            border-radius: 8px;
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            font-size: 14px;
        }

        @media print {
            body {
                background: #fff;
            }

            .page {
                max-width: none;
                padding: 0;
            }

            .top,
            .share-status {
                display: none !important;
            }

            .receipt {
                width: 76mm;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                padding: 0;
            }
        }

        @media (max-width: 520px) {
            .page {
                padding: 16px;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .receipt {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Struk Transaksi</h1>
                <p>Transaksi berhasil disimpan.</p>
            </div>

            <div class="actions">
                <a href="<?= Security::e(base_url($dashboardUrl)) ?>" class="btn btn-gray">Dashboard</a>
                <a href="<?= Security::e(base_url($backUrl)) ?>" class="btn btn-gray">Transaksi Baru</a>
                <button type="button" class="btn btn-green" onclick="window.print()">Cetak Fisik</button>
                <a href="<?= Security::e(base_url($isAdmin ? '/admin/transaksi/pdf/' . ($transaksi['id'] ?? 0) : '/kasir/transaksi/pdf/' . ($transaksi['id'] ?? 0))) ?>" class="btn btn-blue">Download PDF</a>
            </div>
        </div>

        <div class="share-status" id="shareStatus">
            Struk berhasil disalin. Bisa ditempel ke WhatsApp/chat.
        </div>

        <div class="receipt-wrap">
            <section class="receipt">
                <div class="store">
                    <h2>KOPSIS POS</h2>
                    <p>Koperasi Sekolah</p>
                    <p>MTsN 8 Banyuwangi</p>
                </div>

                <div class="meta">
                    <div class="meta-row">
                        <span>Kode</span>
                        <strong><?= Security::e($transaksi['kode_transaksi'] ?? '-') ?></strong>
                    </div>

                    <div class="meta-row">
                        <span>Tanggal</span>
                        <strong><?= Security::e($transaksi['tanggal'] ?? '-') ?></strong>
                    </div>

                    <div class="meta-row">
                        <span>Kasir</span>
                        <strong><?= Security::e($transaksi['nama_kasir'] ?? ($user['username'] ?? '-')) ?></strong>
                    </div>

                    <div class="meta-row">
                        <span>Metode</span>
                        <strong><?= Security::e(strtoupper($transaksi['metode_bayar'] ?? '-')) ?></strong>
                    </div>
                </div>

                <?php if (empty($items)): ?>
                    <div class="empty">Detail transaksi kosong.</div>
                <?php else: ?>
                    <div class="items">
                        <?php foreach ($items as $item): ?>
                            <div class="item">
                                <div class="item-name">
                                    <?= Security::e($item['nama_barang'] ?? '-') ?>
                                </div>

                                <div class="item-detail">
                                    <span>
                                        <?= Security::e((int) ($item['qty'] ?? 0)) ?>
                                        x
                                        <?= Security::e(Security::rupiah($item['harga_jual'] ?? 0)) ?>
                                    </span>

                                    <strong>
                                        <?= Security::e(Security::rupiah($item['subtotal_jual'] ?? 0)) ?>
                                    </strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="totals">
                    <div class="total-row">
                        <span>Total Item</span>
                        <strong><?= Security::e($totalQty) ?></strong>
                    </div>

                    <div class="total-row grand-total">
                        <span>Total</span>
                        <strong><?= Security::e(Security::rupiah($transaksi['total_jual'] ?? 0)) ?></strong>
                    </div>

                    <div class="total-row">
                        <span>Bayar</span>
                        <strong><?= Security::e(Security::rupiah($transaksi['nominal_bayar'] ?? 0)) ?></strong>
                    </div>

                    <div class="total-row">
                        <span>Kembalian</span>
                        <strong><?= Security::e(Security::rupiah($transaksi['kembalian'] ?? 0)) ?></strong>
                    </div>
                </div>

                <div class="footer">
                    <p>Terima kasih sudah berbelanja.</p>
                    <p>Barang yang sudah dibeli harap dicek kembali.</p>
                </div>
            </section>
        </div>
    </main>

    <script>
        (function () {
            var receiptText = <?= json_encode($receiptText, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
            var shareButton = document.getElementById('shareReceiptBtn');
            var shareStatus = document.getElementById('shareStatus');

            function showStatus(message) {
                shareStatus.textContent = message;
                shareStatus.style.display = 'block';

                setTimeout(function () {
                    shareStatus.style.display = 'none';
                }, 3500);
            }

            function fallbackCopy(text) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(function () {
                        showStatus('Struk berhasil disalin. Bisa ditempel ke WhatsApp/chat.');
                    }).catch(function () {
                        copyUsingTextarea(text);
                    });

                    return;
                }

                copyUsingTextarea(text);
            }

            function copyUsingTextarea(text) {
                var textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.left = '-9999px';

                document.body.appendChild(textarea);
                textarea.select();

                try {
                    document.execCommand('copy');
                    showStatus('Struk berhasil disalin. Bisa ditempel ke WhatsApp/chat.');
                } catch (error) {
                    showStatus('Browser tidak mengizinkan salin otomatis. Blok teks struk lalu salin manual.');
                }

                document.body.removeChild(textarea);
            }

            shareButton.addEventListener('click', function () {
                if (navigator.share) {
                    navigator.share({
                        title: 'Struk Transaksi',
                        text: receiptText
                    }).catch(function () {
                        fallbackCopy(receiptText);
                    });

                    return;
                }

                fallbackCopy(receiptText);
            });
        })();
    </script>
</body>
</html>