<?php

$title = $title ?? 'Transaksi';
$user = $user ?? [];
$barangs = $barangs ?? [];
$metodePembayaran = $metodePembayaran ?? [
    'cash' => 'Cash',
    'qris' => 'QRIS',
    'transfer' => 'Transfer',
    'ewallet' => 'E-Wallet',
];
$flash = $flash ?? [];

$success = $flash['success'] ?? null;
$error = $flash['error'] ?? null;

$role = $user['role'] ?? Session::role();
$isAdmin = $role === 'admin';
$dashboardUrl = $isAdmin ? '/admin/dashboard' : '/kasir/dashboard';
$backUrl = $isAdmin ? '/admin/transaksi' : '/kasir/transaksi';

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
            padding: 24px;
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
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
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

        .btn-red {
            background: #dc2626;
            color: #fff;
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

        .pos-layout {
            display: grid;
            grid-template-columns: 1.35fr .85fr;
            gap: 18px;
        }

        .box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .06);
        }

        .search-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-bottom: 14px;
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

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 700;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-height: 610px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .product-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 13px;
            background: #ffffff;
            cursor: pointer;
            transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
        }

        .product-card:hover {
            border-color: #116530;
            box-shadow: 0 10px 20px rgba(17, 101, 48, .10);
            transform: translateY(-1px);
        }

        .product-card.disabled {
            opacity: .55;
            cursor: not-allowed;
            background: #f9fafb;
        }

        .product-name {
            display: block;
            margin-bottom: 6px;
            color: #172033;
            font-weight: 800;
            line-height: 1.35;
        }

        .product-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            color: #667085;
            font-size: 13px;
        }

        .product-price {
            margin-top: 10px;
            color: #116530;
            font-size: 16px;
            font-weight: 900;
        }

        .cart-empty {
            padding: 28px 10px;
            text-align: center;
            color: #667085;
            border: 1px dashed #d0d5dd;
            border-radius: 12px;
            background: #f8fafc;
        }

        .cart-list {
            display: grid;
            gap: 10px;
            max-height: 360px;
            overflow-y: auto;
            margin-bottom: 14px;
        }

        .cart-item {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            background: #fff;
        }

        .cart-item-top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .cart-item-name {
            font-weight: 800;
            color: #172033;
            line-height: 1.35;
        }

        .cart-item-code {
            margin-top: 3px;
            font-size: 12px;
            color: #667085;
        }

        .cart-remove {
            border: 0;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            cursor: pointer;
            font-weight: 800;
            padding: 6px 9px;
        }

        .qty-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .qty-control button {
            width: 30px;
            height: 30px;
            border: 0;
            border-radius: 8px;
            background: #eaf7ee;
            color: #116530;
            cursor: pointer;
            font-weight: 900;
        }

        .qty-control span {
            min-width: 28px;
            text-align: center;
            font-weight: 800;
        }

        .subtotal {
            font-weight: 900;
            color: #116530;
        }

        .payment-box {
            border-top: 1px solid #eef2f7;
            padding-top: 14px;
            display: grid;
            gap: 13px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 16px;
        }

        .total-row strong {
            font-size: 24px;
            color: #116530;
        }

        .change-row {
            padding: 12px 14px;
            border-radius: 10px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-weight: 800;
        }

        .form-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 4px;
        }

        .hint {
            font-size: 13px;
            color: #667085;
            line-height: 1.45;
        }

        @media (max-width: 1040px) {
            .pos-layout {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                max-height: none;
            }
        }

        @media (max-width: 620px) {
            .page {
                padding: 16px;
            }

            .top {
                align-items: flex-start;
                flex-direction: column;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="top">
            <div>
                <h1><?= Security::e($title) ?></h1>
                <p>
                    Kasir: <?= Security::e($user['username'] ?? '-') ?>.
                    Pilih barang, cek total, lalu simpan transaksi.
                </p>
            </div>

            <form action="<?= Security::e(base_url('/logout')) ?>" method="POST">
                <button type="submit" class="btn btn-red">Logout</button>
            </form>
        </div>

        <div class="nav">
            <a class="btn btn-soft" href="<?= Security::e(base_url($dashboardUrl)) ?>">Dashboard</a>

            <?php if ($isAdmin): ?>
                <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/barang')) ?>">Barang</a>
                <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/restock')) ?>">Restock</a>
                <a class="btn btn-soft" href="<?= Security::e(base_url('/admin/riwayat-transaksi')) ?>">Riwayat</a>
            <?php else: ?>
                <a class="btn btn-soft" href="<?= Security::e(base_url('/kasir/profil')) ?>">Profil</a>
            <?php endif; ?>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= Security::e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= Security::e($error) ?></div>
        <?php endif; ?>

        <section class="pos-layout">
            <div class="box">
                <div class="search-row">
                    <div>
                        <label for="productSearch">Cari / Scan Barcode</label>
                        <input
                            type="text"
                            id="productSearch"
                            placeholder="Ketik nama, kode barang, atau barcode"
                            autocomplete="off"
                        >
                    </div>
                </div>

                <?php if (empty($barangs)): ?>
                    <div class="cart-empty">
                        Belum ada barang aktif. Tambahkan barang dan restock dulu.
                    </div>
                <?php else: ?>
                    <div class="product-grid" id="productGrid">
                        <?php foreach ($barangs as $barang): ?>
                            <?php
                                $stok = (int) ($barang['stok'] ?? 0);
                                $isDisabled = $stok <= 0;
                            ?>

                            <button
                                type="button"
                                class="product-card <?= $isDisabled ? 'disabled' : '' ?>"
                                data-id="<?= Security::e($barang['id']) ?>"
                                data-kode="<?= Security::e($barang['kode_barang']) ?>"
                                data-barcode="<?= Security::e($barang['barcode'] ?? '') ?>"
                                data-nama="<?= Security::e($barang['nama']) ?>"
                                data-harga="<?= Security::e($barang['harga_jual']) ?>"
                                data-stok="<?= Security::e($stok) ?>"
                                data-satuan="<?= Security::e($barang['satuan'] ?? 'pcs') ?>"
                                <?= $isDisabled ? 'disabled' : '' ?>
                            >
                                <span class="product-name"><?= Security::e($barang['nama']) ?></span>

                                <span class="product-meta">
                                    <span>Kode: <?= Security::e($barang['kode_barang']) ?></span>
                                    <span>Barcode: <?= Security::e($barang['barcode'] ?: '-') ?></span>
                                    <span>Stok: <?= Security::e($stok) ?> <?= Security::e($barang['satuan'] ?? '') ?></span>
                                </span>

                                <span class="product-price">
                                    <?= Security::e(Security::rupiah($barang['harga_jual'])) ?>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="box">
                <h2 style="margin-top:0;color:#116530;">Keranjang</h2>

                <form action="<?= Security::e(base_url('/transaksi/store')) ?>" method="POST" id="transactionForm">
                    <input type="hidden" name="cart_json" id="cartJson">

                    <div id="cartList" class="cart-list">
                        <div class="cart-empty">
                            Keranjang masih kosong.
                        </div>
                    </div>

                    <div class="payment-box">
                        <div class="total-row">
                            <span>Total Bayar</span>
                            <strong id="totalText">Rp 0</strong>
                        </div>

                        <div>
                            <label for="metode_pembayaran">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran">
                                <?php foreach ($metodePembayaran as $value => $label): ?>
                                    <option value="<?= Security::e($value) ?>">
                                        <?= Security::e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="cashInputWrap">
                            <label for="nominal_bayar">Nominal Bayar</label>
                            <input
                                type="number"
                                name="nominal_bayar"
                                id="nominal_bayar"
                                min="0"
                                step="1"
                                placeholder="Masukkan uang dari pembeli"
                            >
                            <div class="hint">Wajib diisi untuk pembayaran cash.</div>
                        </div>

                        <div class="change-row">
                            <span>Kembalian</span>
                            <span id="changeText">Rp 0</span>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-gray" id="clearCartBtn">
                                Kosongkan
                            </button>

                            <button type="submit" class="btn btn-green">
                                Simpan Transaksi
                            </button>
                        </div>

                        <div class="hint">
                            Total final tetap dihitung ulang oleh backend. Data harga dari browser tidak dipercaya.
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script>
        (function () {
            var cart = {};
            var productSearch = document.getElementById('productSearch');
            var productGrid = document.getElementById('productGrid');
            var cartList = document.getElementById('cartList');
            var cartJson = document.getElementById('cartJson');
            var totalText = document.getElementById('totalText');
            var metodePembayaran = document.getElementById('metode_pembayaran');
            var nominalBayar = document.getElementById('nominal_bayar');
            var cashInputWrap = document.getElementById('cashInputWrap');
            var changeText = document.getElementById('changeText');
            var clearCartBtn = document.getElementById('clearCartBtn');
            var transactionForm = document.getElementById('transactionForm');

            function rupiah(value) {
                return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
            }

            function getTotal() {
                var total = 0;

                Object.keys(cart).forEach(function (id) {
                    total += cart[id].harga * cart[id].qty;
                });

                return total;
            }

            function renderCart() {
                var ids = Object.keys(cart);
                var total = getTotal();

                cartJson.value = JSON.stringify(ids.map(function (id) {
                    return {
                        id_barang: cart[id].id,
                        qty: cart[id].qty
                    };
                }));

                totalText.textContent = rupiah(total);

                if (ids.length === 0) {
                    cartList.innerHTML = '<div class="cart-empty">Keranjang masih kosong.</div>';
                    updatePayment();
                    return;
                }

                cartList.innerHTML = ids.map(function (id) {
                    var item = cart[id];
                    var subtotal = item.harga * item.qty;

                    return '' +
                        '<div class="cart-item">' +
                            '<div class="cart-item-top">' +
                                '<div>' +
                                    '<div class="cart-item-name">' + escapeHtml(item.nama) + '</div>' +
                                    '<div class="cart-item-code">' + escapeHtml(item.kode) + ' • Stok: ' + item.stok + ' ' + escapeHtml(item.satuan) + '</div>' +
                                '</div>' +
                                '<button type="button" class="cart-remove" data-action="remove" data-id="' + item.id + '">×</button>' +
                            '</div>' +
                            '<div class="qty-row">' +
                                '<div class="qty-control">' +
                                    '<button type="button" data-action="minus" data-id="' + item.id + '">-</button>' +
                                    '<span>' + item.qty + '</span>' +
                                    '<button type="button" data-action="plus" data-id="' + item.id + '">+</button>' +
                                '</div>' +
                                '<div class="subtotal">' + rupiah(subtotal) + '</div>' +
                            '</div>' +
                        '</div>';
                }).join('');

                updatePayment();
            }

            function addToCart(button) {
                var id = String(button.dataset.id);
                var stok = parseInt(button.dataset.stok || '0', 10);

                if (stok <= 0) {
                    alert('Stok barang kosong.');
                    return;
                }

                if (!cart[id]) {
                    cart[id] = {
                        id: parseInt(id, 10),
                        kode: button.dataset.kode || '',
                        barcode: button.dataset.barcode || '',
                        nama: button.dataset.nama || '',
                        harga: parseFloat(button.dataset.harga || '0'),
                        stok: stok,
                        satuan: button.dataset.satuan || 'pcs',
                        qty: 0
                    };
                }

                if (cart[id].qty >= cart[id].stok) {
                    alert('Qty tidak boleh melebihi stok.');
                    return;
                }

                cart[id].qty += 1;
                renderCart();
            }

            function updateQty(id, type) {
                if (!cart[id]) {
                    return;
                }

                if (type === 'plus') {
                    if (cart[id].qty >= cart[id].stok) {
                        alert('Qty tidak boleh melebihi stok.');
                        return;
                    }

                    cart[id].qty += 1;
                }

                if (type === 'minus') {
                    cart[id].qty -= 1;

                    if (cart[id].qty <= 0) {
                        delete cart[id];
                    }
                }

                if (type === 'remove') {
                    delete cart[id];
                }

                renderCart();
            }

            function updatePayment() {
                var total = getTotal();
                var method = metodePembayaran.value;
                var paid = parseFloat(nominalBayar.value || '0');

                cashInputWrap.style.display = method === 'cash' ? 'block' : 'none';

                if (method !== 'cash') {
                    nominalBayar.value = '';
                    changeText.textContent = rupiah(0);
                    return;
                }

                changeText.textContent = rupiah(Math.max(0, paid - total));
            }

            function filterProducts(keyword) {
                keyword = keyword.toLowerCase().trim();

                if (!productGrid) {
                    return;
                }

                productGrid.querySelectorAll('.product-card').forEach(function (card) {
                    var haystack = [
                        card.dataset.kode || '',
                        card.dataset.barcode || '',
                        card.dataset.nama || ''
                    ].join(' ').toLowerCase();

                    card.style.display = haystack.indexOf(keyword) !== -1 ? '' : 'none';
                });
            }

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            if (productGrid) {
                productGrid.addEventListener('click', function (event) {
                    var button = event.target.closest('.product-card');

                    if (!button || button.disabled) {
                        return;
                    }

                    addToCart(button);
                });
            }

            cartList.addEventListener('click', function (event) {
                var button = event.target.closest('button');

                if (!button) {
                    return;
                }

                updateQty(button.dataset.id, button.dataset.action);
            });

            productSearch.addEventListener('input', function () {
                filterProducts(productSearch.value);
            });

            metodePembayaran.addEventListener('change', updatePayment);
            nominalBayar.addEventListener('input', updatePayment);

            clearCartBtn.addEventListener('click', function () {
                if (Object.keys(cart).length === 0) {
                    return;
                }

                if (confirm('Kosongkan keranjang?')) {
                    cart = {};
                    renderCart();
                }
            });

            transactionForm.addEventListener('submit', function (event) {
                if (Object.keys(cart).length === 0) {
                    event.preventDefault();
                    alert('Keranjang masih kosong.');
                    return;
                }

                if (metodePembayaran.value === 'cash') {
                    var total = getTotal();
                    var paid = parseFloat(nominalBayar.value || '0');

                    if (paid < total) {
                        event.preventDefault();
                        alert('Nominal bayar kurang.');
                    }
                }
            });

            renderCart();
        })();
    </script>
</body>
</html>