<?php

$title = $title ?? 'Form Supplier';
$formAction = $formAction ?? '/admin/supplier/store';
$formMode = $formMode ?? 'create';
$supplier = $supplier ?? null;
$errors = $errors ?? [];
$old = $old ?? [];

$nama = $old['nama'] ?? ($supplier['nama'] ?? '');
$kontakPerson = $old['kontak_person'] ?? ($supplier['kontak_person'] ?? '');
$noHp = $old['no_hp'] ?? ($supplier['no_hp'] ?? '');
$alamat = $old['alamat'] ?? ($supplier['alamat'] ?? '');
$keterangan = $old['keterangan'] ?? ($supplier['keterangan'] ?? '');
$status = $old['status'] ?? ($supplier['status'] ?? 'aktif');
$isEdit = $formMode === 'edit';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title) ?> - <?= Security::e(APP_NAME) ?></title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f6faf7; color: #172033; }
        .page { max-width: 820px; margin: 0 auto; padding: 28px; }
        h1 { margin: 0 0 6px; color: #116530; }
        p { margin: 0 0 18px; color: #667085; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 22px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        label { display: block; margin: 16px 0 7px; font-weight: 700; }
        input, select, textarea { width: 100%; padding: 0 12px; border: 1px solid #d0d5dd; border-radius: 8px; box-sizing: border-box; font: inherit; }
        input, select { height: 42px; }
        textarea { min-height: 105px; padding-top: 10px; resize: vertical; }
        .full { grid-column: 1 / -1; }
        .field-error { margin-top: 5px; color: #dc2626; font-size: 13px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
        .btn { border: 0; border-radius: 8px; padding: 10px 14px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn-green { background: #116530; color: #fff; }
        .btn-gray { background: #f2f4f7; color: #344054; }
        @media (max-width: 700px) { .grid { grid-template-columns: 1fr; } .full { grid-column: auto; } }
    </style>
</head>
<body>
    <main class="page">
        <h1><?= Security::e($title) ?></h1>
        <p><?= $isEdit ? 'Edit data supplier.' : 'Tambah supplier baru.' ?></p>

        <section class="box">
            <form action="<?= Security::e(base_url($formAction)) ?>" method="POST">
                <div class="grid">
                    <div class="full">
                        <label for="nama">Nama Supplier</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="<?= Security::e($nama) ?>"
                            placeholder="Contoh: CV Sumber Makmur"
                            autofocus
                        >
                        <?php if (isset($errors['nama'])): ?>
                            <div class="field-error"><?= Security::e($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="kontak_person">Kontak Person</label>
                        <input
                            type="text"
                            id="kontak_person"
                            name="kontak_person"
                            value="<?= Security::e($kontakPerson) ?>"
                            placeholder="Nama orang yang bisa dihubungi"
                        >
                        <?php if (isset($errors['kontak_person'])): ?>
                            <div class="field-error"><?= Security::e($errors['kontak_person']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="no_hp">No HP</label>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="<?= Security::e($noHp) ?>"
                            placeholder="Contoh: 08123456789"
                        >
                        <?php if (isset($errors['no_hp'])): ?>
                            <div class="field-error"><?= Security::e($errors['no_hp']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="full">
                        <label for="alamat">Alamat</label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            placeholder="Alamat supplier"
                        ><?= Security::e($alamat) ?></textarea>
                        <?php if (isset($errors['alamat'])): ?>
                            <div class="field-error"><?= Security::e($errors['alamat']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="full">
                        <label for="keterangan">Keterangan</label>
                        <textarea
                            id="keterangan"
                            name="keterangan"
                            placeholder="Catatan tambahan, boleh dikosongkan"
                        ><?= Security::e($keterangan) ?></textarea>
                        <?php if (isset($errors['keterangan'])): ?>
                            <div class="field-error"><?= Security::e($errors['keterangan']) ?></div>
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
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-green">Simpan</button>
                    <a href="<?= Security::e(base_url('/admin/supplier')) ?>" class="btn btn-gray">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>