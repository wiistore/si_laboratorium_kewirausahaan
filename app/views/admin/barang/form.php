<?php

$title = $title ?? 'Form Barang';
$formAction = $formAction ?? '/admin/barang/store';
$formMode = $formMode ?? 'create';

$barang = $barang ?? null;
$kategoris = $kategoris ?? ($kategori ?? []);
$errors = $errors ?? [];
$old = $old ?? [];

$kodeBarang = $old['kode_barang'] ?? ($barang['kode_barang'] ?? '');
$barcode = $old['barcode'] ?? ($barang['barcode'] ?? '');
$nama = $old['nama'] ?? ($barang['nama'] ?? '');
$idKategori = $old['id_kategori'] ?? ($barang['id_kategori'] ?? '');
$satuan = $old['satuan'] ?? ($barang['satuan'] ?? 'pcs');
$hargaJual = $old['harga_jual'] ?? ($barang['harga_jual'] ?? '');
$stokMinimum = $old['stok_minimum'] ?? ($barang['stok_minimum'] ?? 5);
$status = $old['status'] ?? ($barang['status'] ?? 'aktif');

$isEdit = $formMode === 'edit';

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
            color: #92400e;
            background: #fffbeb;
            border: 1px solid #fde68a;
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
        select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            box-sizing: border-box;
            font: inherit;
            background: #fff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #116530;
            box-shadow: 0 0 0 3px rgba(17, 101, 48, .12);
        }

        input[disabled] {
            background: #f2f4f7;
            color: #667085;
            cursor: not-allowed;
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
        <h1><?= Security::e($title) ?></h1>
        <p><?= $isEdit ? 'Edit data master barang.' : 'Tambah barang baru.' ?></p>

        <section class="box">
            <div class="notice">
                Stok tidak diedit dari halaman barang. Stok masuk lewat restock, stok keluar lewat transaksi.
            </div>

            <form action="<?= Security::e(base_url($formAction)) ?>" method="POST">
                <div class="grid">
                    <div>
                        <label for="kode_barang">Kode Barang</label>
                        <input
                            type="text"
                            id="kode_barang"
                            name="kode_barang"
                            value="<?= Security::e($kodeBarang) ?>"
                            placeholder="Contoh: BRG001"
                            autofocus
                        >
                        <?php if (isset($errors['kode_barang'])): ?>
                            <div class="field-error"><?= Security::e($errors['kode_barang']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="barcode">Barcode</label>
                        <input
                            type="text"
                            id="barcode"
                            name="barcode"
                            value="<?= Security::e($barcode) ?>"
                            placeholder="Kosongkan untuk auto-generate"
                        >
                        <div class="hint">
                            Isi manual kalau barang sudah punya barcode asli. Kalau kosong, sistem bikin otomatis.
                        </div>
                        <?php if (isset($errors['barcode'])): ?>
                            <div class="field-error"><?= Security::e($errors['barcode']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="full">
                        <label for="nama">Nama Barang</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="<?= Security::e($nama) ?>"
                            placeholder="Contoh: Pensil 2B"
                        >
                        <?php if (isset($errors['nama'])): ?>
                            <div class="field-error"><?= Security::e($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="id_kategori">Kategori</label>
                        <select id="id_kategori" name="id_kategori">
                            <option value="">Pilih kategori</option>

                            <?php foreach ($kategoris as $kategoriItem): ?>
                                <option
                                    value="<?= Security::e($kategoriItem['id']) ?>"
                                    <?= (string) $idKategori === (string) $kategoriItem['id'] ? 'selected' : '' ?>
                                >
                                    <?= Security::e($kategoriItem['nama']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['id_kategori'])): ?>
                            <div class="field-error"><?= Security::e($errors['id_kategori']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="satuan">Satuan</label>
                        <input
                            type="text"
                            id="satuan"
                            name="satuan"
                            value="<?= Security::e($satuan) ?>"
                            placeholder="pcs, box, botol"
                        >
                        <?php if (isset($errors['satuan'])): ?>
                            <div class="field-error"><?= Security::e($errors['satuan']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="harga_jual">Harga Jual</label>
                        <input
                            type="number"
                            id="harga_jual"
                            name="harga_jual"
                            value="<?= Security::e($hargaJual) ?>"
                            min="1"
                            step="1"
                            placeholder="Contoh: 2000"
                        >
                        <?php if (isset($errors['harga_jual'])): ?>
                            <div class="field-error"><?= Security::e($errors['harga_jual']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="stok_minimum">Stok Minimum</label>
                        <input
                            type="number"
                            id="stok_minimum"
                            name="stok_minimum"
                            value="<?= Security::e($stokMinimum) ?>"
                            min="0"
                            step="1"
                            placeholder="Contoh: 5"
                        >
                        <?php if (isset($errors['stok_minimum'])): ?>
                            <div class="field-error"><?= Security::e($errors['stok_minimum']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                        <?php if (isset($errors['status'])): ?>
                            <div class="field-error"><?= Security::e($errors['status']) ?></div>
                        <?php endif; ?>
                    </div>

                    <?php if ($isEdit): ?>
                        <div>
                            <label>Stok Saat Ini</label>
                            <input
                                type="text"
                                value="<?= Security::e($barang['stok'] ?? 0) ?>"
                                disabled
                            >
                            <div class="hint">
                                Readonly. Ubah stok dari menu restock atau transaksi.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-green">Simpan</button>
                    <a href="<?= Security::e(base_url('/admin/barang')) ?>" class="btn btn-gray">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>