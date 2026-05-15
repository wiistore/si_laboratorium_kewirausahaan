<?php

$title = $title ?? 'Tambah Restock';
$formAction = $formAction ?? '/admin/restock/store';

$barangs = $barangs ?? [];
$suppliers = $suppliers ?? [];
$errors = $errors ?? [];
$old = $old ?? [];

$tanggal = $old['tanggal'] ?? date('Y-m-d');
$idBarang = $old['id_barang'] ?? '';
$idSupplier = $old['id_supplier'] ?? '';
$qty = $old['qty'] ?? '';
$hargaBeli = $old['harga_beli'] ?? '';
$hargaJualBaru = $old['harga_jual_baru'] ?? '';
$catatan = $old['catatan'] ?? '';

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
            max-width: 920px;
            margin: 0 auto;
            padding: 28px;
        }

        h1 {
            margin: 0 0 6px;
            color: #116530;
        }

        p {
            margin: 0 0 18px;
            color: #667085;
        }

        .box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .06);
        }

        .notice {
            padding: 12px 14px;
            border-radius: 8px;
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin: 16px 0 7px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            box-sizing: border-box;
            font: inherit;
            background: #fff;
        }

        input,
        select {
            height: 42px;
            padding: 0 12px;
        }

        textarea {
            min-height: 110px;
            padding: 10px 12px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #116530;
            box-shadow: 0 0 0 3px rgba(17, 101, 48, .12);
        }

        .field-error {
            margin-top: 5px;
            color: #dc2626;
            font-size: 13px;
        }

        .hint {
            margin-top: 6px;
            font-size: 13px;
            color: #667085;
            line-height: 1.4;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 22px;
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
        }

        .btn-green {
            background: #116530;
            color: #fff;
        }

        .btn-gray {
            background: #f2f4f7;
            color: #344054;
        }

        .total-preview {
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            color: #344054;
            font-weight: 700;
        }

        @media (max-width: 700px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <h1>Tambah Restock</h1>
        <p>Input stok masuk dari supplier.</p>

        <section class="box">
            <div class="notice">
                Restock akan menambah stok barang. Harga beli disimpan untuk kebutuhan laporan laba.
            </div>

            <form action="<?= Security::e(base_url($formAction)) ?>" method="POST" id="restockForm">
                <div class="grid">
                    <div>
                        <label for="tanggal">Tanggal Restock</label>
                        <input
                            type="date"
                            id="tanggal"
                            name="tanggal"
                            value="<?= Security::e($tanggal) ?>"
                        >
                        <?php if (isset($errors['tanggal'])): ?>
                            <div class="field-error"><?= Security::e($errors['tanggal']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="id_barang">Barang</label>
                        <select id="id_barang" name="id_barang">
                            <option value="">Pilih barang</option>
                            <?php foreach ($barangs as $barang): ?>
                                <option
                                    value="<?= Security::e($barang['id']) ?>"
                                    <?= (string) $idBarang === (string) $barang['id'] ? 'selected' : '' ?>
                                >
                                    <?= Security::e($barang['nama']) ?>
                                    - Stok: <?= Security::e($barang['stok']) ?>
                                    <?= Security::e($barang['satuan'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['id_barang'])): ?>
                            <div class="field-error"><?= Security::e($errors['id_barang']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="id_supplier">Supplier</label>
                        <select id="id_supplier" name="id_supplier">
                            <option value="">Pilih supplier</option>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option
                                    value="<?= Security::e($supplier['id']) ?>"
                                    <?= (string) $idSupplier === (string) $supplier['id'] ? 'selected' : '' ?>
                                >
                                    <?= Security::e($supplier['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['id_supplier'])): ?>
                            <div class="field-error"><?= Security::e($errors['id_supplier']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="qty">Qty Masuk</label>
                        <input
                            type="number"
                            id="qty"
                            name="qty"
                            value="<?= Security::e($qty) ?>"
                            min="1"
                            step="1"
                            placeholder="Contoh: 10"
                        >
                        <?php if (isset($errors['qty'])): ?>
                            <div class="field-error"><?= Security::e($errors['qty']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="harga_beli">Harga Beli per Item</label>
                        <input
                            type="number"
                            id="harga_beli"
                            name="harga_beli"
                            value="<?= Security::e($hargaBeli) ?>"
                            min="1"
                            step="1"
                            placeholder="Contoh: 1500"
                        >
                        <?php if (isset($errors['harga_beli'])): ?>
                            <div class="field-error"><?= Security::e($errors['harga_beli']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="harga_jual_baru">Harga Jual Baru</label>
                        <input
                            type="number"
                            id="harga_jual_baru"
                            name="harga_jual_baru"
                            value="<?= Security::e($hargaJualBaru) ?>"
                            min="1"
                            step="1"
                            placeholder="Opsional"
                        >
                        <div class="hint">
                            Kosongkan kalau harga jual barang tidak berubah.
                        </div>
                        <?php if (isset($errors['harga_jual_baru'])): ?>
                            <div class="field-error"><?= Security::e($errors['harga_jual_baru']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="full">
                        <label for="catatan">Catatan</label>
                        <textarea
                            id="catatan"
                            name="catatan"
                            placeholder="Catatan tambahan, boleh dikosongkan"
                        ><?= Security::e($catatan) ?></textarea>
                        <?php if (isset($errors['catatan'])): ?>
                            <div class="field-error"><?= Security::e($errors['catatan']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="total-preview" id="totalPreview">
                    Total nilai restock: Rp 0
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-green">Simpan Restock</button>
                    <a href="<?= Security::e(base_url('/admin/restock')) ?>" class="btn btn-gray">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <script>
        (function () {
            var qtyInput = document.getElementById('qty');
            var hargaBeliInput = document.getElementById('harga_beli');
            var totalPreview = document.getElementById('totalPreview');

            function rupiah(value) {
                return 'Rp ' + value.toLocaleString('id-ID');
            }

            function updatePreview() {
                var qty = parseInt(qtyInput.value || '0', 10);
                var hargaBeli = parseFloat(hargaBeliInput.value || '0');
                var total = qty * hargaBeli;

                totalPreview.textContent = 'Total nilai restock: ' + rupiah(total);
            }

            qtyInput.addEventListener('input', updatePreview);
            hargaBeliInput.addEventListener('input', updatePreview);
            updatePreview();
        })();
    </script>
</body>
</html>