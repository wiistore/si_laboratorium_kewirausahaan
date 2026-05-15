<?php

$title = $title ?? 'Login';
$flash = $flash ?? [];
$old = $old ?? [];

$error = $flash['error'] ?? null;
$success = $flash['success'] ?? null;
$username = $old['username'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($title) ?> - <?= Security::e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= Security::e(asset_url('css/auth.css')) ?>">
</head>
<body>
    <main class="auth-page">
        <section class="auth-left">
            <div class="auth-left-bg"></div>

            <div class="brand-box">
                <div class="brand-logo">
                    <img src="<?= Security::e(asset_url('images/logo.png')) ?>" alt="Logo" onerror="this.style.display='none'">
                    <span>🛒</span>
                </div>

                <p class="brand-kicker">SISTEM KASIR</p>
                <h1>KOPERASI SEKOLAH</h1>
                <div class="brand-line"></div>

                <p class="brand-desc">
                    Kelola koperasi sekolah dengan lebih mudah, cepat, dan terstruktur.
                </p>
            </div>

            <div class="brand-illustration">
                <div class="monitor">
                    <div class="monitor-top">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <div class="monitor-body">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>

                <div class="scanner"></div>
                <div class="basket">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>

            <div class="feature-row">
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <div>
                        <strong>Aman</strong>
                        <span>Data terjamin keamanannya</span>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">▦</div>
                    <div>
                        <strong>Terstruktur</strong>
                        <span>Data rapi dan mudah dikelola</span>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">⚡</div>
                    <div>
                        <strong>Cepat</strong>
                        <span>Proses transaksi lebih efisien</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="auth-right">
            <div class="login-card">
                <div class="login-icon">🔒</div>

                <div class="login-header">
                    <h2>Login</h2>
                    <p>Masuk untuk mengakses sistem kasir koperasi sekolah</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <?= Security::e($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?= Security::e($success) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= Security::e(base_url('/login')) ?>" method="POST" class="login-form">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <span class="input-icon">👤</span>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="<?= Security::e($username) ?>"
                                placeholder="Masukkan username Anda"
                                autocomplete="username"
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <span class="input-icon">🔐</span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                            >
                            <button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan password">
                                👁
                            </button>
                        </div>
                    </div>

                    <div class="form-help">
                        <label class="remember">
                            <input type="checkbox" disabled>
                            <span>Ingat saya</span>
                        </label>
                        <span class="forgot-text">Hubungi admin jika lupa password</span>
                    </div>

                    <button type="submit" class="login-button">
                        <span>↪</span>
                        Login
                    </button>
                </form>
            </div>

            <footer class="auth-footer">
                © <?= date('Y') ?> Koperasi Sekolah. All rights reserved.
            </footer>
        </section>
    </main>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (button) {
            button.addEventListener('click', function () {
                var target = document.getElementById(button.dataset.target);

                if (!target) {
                    return;
                }

                target.type = target.type === 'password' ? 'text' : 'password';
            });
        });
    </script>
</body>
</html>