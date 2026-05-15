<?php

$title = $title ?? 'Form Kasir';
$formAction = $formAction ?? '/admin/user/store';
$formMode = $formMode ?? 'create';
$userData = $userData ?? null;
$errors = $errors ?? [];
$old = $old ?? [];

$username = $old['username'] ?? ($userData['username'] ?? '');
$email = $old['email'] ?? ($userData['email'] ?? '');
$status = $old['status'] ?? ($userData['status'] ?? 'aktif');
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
        .page { max-width: 760px; margin: 0 auto; padding: 28px; }
        h1 { margin: 0 0 6px; color: #116530; }
        p { margin: 0 0 18px; color: #667085; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 22px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        label { display: block; margin: 16px 0 7px; font-weight: 700; }
        input, select { width: 100%; height: 42px; padding: 0 12px; border: 1px solid #d0d5dd; border-radius: 8px; box-sizing: border-box; }
        .field-error { margin-top: 5px; color: #dc2626; font-size: 13px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
        .btn { border: 0; border-radius: 8px; padding: 10px 14px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn-green { background: #116530; color: #fff; }
        .btn-gray { background: #f2f4f7; color: #344054; }
        .hint { margin-top: 6px; font-size: 13px; color: #667085; }
    </style>
</head>
<body>
    <main class="page">
        <h1><?= Security::e($title) ?></h1>
        <p><?= $isEdit ? 'Edit akun kasir.' : 'Tambah akun kasir baru.' ?></p>

        <section class="box">
            <form action="<?= Security::e(base_url($formAction)) ?>" method="POST">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= Security::e($username) ?>">
                <?php if (isset($errors['username'])): ?>
                    <div class="field-error"><?= Security::e($errors['username']) ?></div>
                <?php endif; ?>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= Security::e($email) ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="field-error"><?= Security::e($errors['email']) ?></div>
                <?php endif; ?>

                <?php if (!$isEdit): ?>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <div class="hint">Minimal 8 karakter.</div>
                    <?php if (isset($errors['password'])): ?>
                        <div class="field-error"><?= Security::e($errors['password']) ?></div>
                    <?php endif; ?>

                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation">
                    <?php if (isset($errors['password_confirmation'])): ?>
                        <div class="field-error"><?= Security::e($errors['password_confirmation']) ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
                <?php if (isset($errors['status'])): ?>
                    <div class="field-error"><?= Security::e($errors['status']) ?></div>
                <?php endif; ?>

                <div class="actions">
                    <button type="submit" class="btn btn-green">Simpan</button>
                    <a href="<?= Security::e(base_url('/admin/user')) ?>" class="btn btn-gray">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>