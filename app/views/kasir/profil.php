<?php

$title = $title ?? 'Profil Saya';
$userData = $userData ?? [];
$flash = $flash ?? [];
$errors = $errors ?? [];
$old = $old ?? [];

$error = $flash['error'] ?? null;
$success = $flash['success'] ?? null;

$username = $old['username'] ?? ($userData['username'] ?? '');
$email = $old['email'] ?? ($userData['email'] ?? '');

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title) ?> - <?= Security::e(APP_NAME) ?></title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f6faf7; color: #172033; }
        .page { max-width: 1000px; margin: 0 auto; padding: 28px; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 22px; }
        h1 { margin: 0 0 6px; color: #116530; }
        p { margin: 0; color: #667085; }
        .nav { display: flex; flex-wrap: wrap; gap: 10px; margin: 18px 0; }
        .nav a, .logout { text-decoration: none; border: 0; padding: 9px 12px; border-radius: 8px; font-weight: 700; cursor: pointer; }
        .nav a { color: #116530; background: #eaf7ee; }
        .logout { color: #fff; background: #dc2626; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px; box-shadow: 0 10px 26px rgba(15, 23, 42, .06); }
        label { display: block; margin: 14px 0 6px; font-weight: 700; }
        input { width: 100%; height: 42px; padding: 0 12px; border: 1px solid #d0d5dd; border-radius: 8px; box-sizing: border-box; }
        button { margin-top: 16px; border: 0; background: #116530; color: #fff; padding: 11px 14px; border-radius: 8px; cursor: pointer; font-weight: 700; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; }
        .error { color: #991b1b; background: #fef2f2; }
        .success { color: #166534; background: #f0fdf4; }
        .field-error { color: #dc2626; font-size: 13px; margin-top: 5px; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } .top { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1>Profil Saya</h1>
                <p>Ubah data akun dan password kamu sendiri.</p>
            </div>

            <form action="<?= Security::e(base_url('/logout')) ?>" method="POST">
                <button type="submit" class="logout">Logout</button>
            </form>
        </div>

        <div class="nav">
            <a href="<?= Security::e(base_url('/kasir/dashboard')) ?>">Dashboard</a>
            <a href="<?= Security::e(base_url('/kasir/transaksi')) ?>">Transaksi</a>
        </div>

        <?php if ($error): ?>
            <div class="alert error"><?= Security::e($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert success"><?= Security::e($success) ?></div>
        <?php endif; ?>

        <section class="grid">
            <div class="box">
                <h2>Informasi Akun</h2>

                <form action="<?= Security::e(base_url('/kasir/profil/update')) ?>" method="POST">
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

                    <button type="submit">Simpan Profil</button>
                </form>
            </div>

            <div class="box">
                <h2>Ubah Password</h2>

                <form action="<?= Security::e(base_url('/kasir/profil/password')) ?>" method="POST">
                    <label for="current_password">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password">
                    <?php if (isset($errors['current_password'])): ?>
                        <div class="field-error"><?= Security::e($errors['current_password']) ?></div>
                    <?php endif; ?>

                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password">
                    <?php if (isset($errors['password'])): ?>
                        <div class="field-error"><?= Security::e($errors['password']) ?></div>
                    <?php endif; ?>

                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation">
                    <?php if (isset($errors['password_confirmation'])): ?>
                        <div class="field-error"><?= Security::e($errors['password_confirmation']) ?></div>
                    <?php endif; ?>

                    <button type="submit">Simpan Password</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>