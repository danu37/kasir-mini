<?php
include "koneksi.php";

function formatRupiah($nilai) {
    return "Rp " . number_format((float) $nilai, 0, ',', '.');
}

function normalisasiKeranjang($rawJson) {
    $decoded = json_decode($rawJson, true);
    if (!is_array($decoded)) return [];
    $cartMap = [];
    foreach ($decoded as $item) {
        $id = isset($item['id']) ? (int) $item['id'] : 0;
        $qty = isset($item['qty']) ? (int) $item['qty'] : 0;
        if ($id <= 0 || $qty <= 0) continue;
        if (!isset($cartMap[$id])) $cartMap[$id] = 0;
        $cartMap[$id] += $qty;
    }
    return $cartMap;
}

$message = '';
$messageType = '';
$submittedDiskon = isset($_POST['diskon']) ? (float) $_POST['diskon'] : 0;
$submittedBayar = isset($_POST['bayar']) ? (int) $_POST['bayar'] : 0;
$submittedCartJson = $_POST['cart_json'] ?? '[]';
$initialCartJson = $submittedCartJson;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $diskonPersen = max(0, min(100, $submittedDiskon));
    $bayar = max(0, $submittedBayar);
    $cartMap = normalisasiKeranjang($submittedCartJson);

    if (count($cartMap) === 0) {
        $message = "Keranjang masih kosong.";
        $messageType = "error";
    } else {
        $mulaiTransaksi = false;
        try {
            $ids = implode(',', array_map('intval', array_keys($cartMap)));
            mysqli_begin_transaction($conn);
            $mulaiTransaksi = true;

            $queryBarang = mysqli_query($conn, "SELECT id, nama_barang, harga, stok FROM barang WHERE id IN ($ids) FOR UPDATE");
            if (!$queryBarang) throw new Exception("Gagal mengambil data barang.");

            $dbBarang = [];
            while ($row = mysqli_fetch_assoc($queryBarang)) {
                $idBarang = (int) $row['id'];
                $dbBarang[$idBarang] = [
                    'id' => $idBarang,
                    'nama_barang' => $row['nama_barang'],
                    'harga' => (int) $row['harga'],
                    'stok' => (int) $row['stok']
                ];
            }

            $subtotal = 0;
            foreach ($cartMap as $idBarang => $qty) {
                if (!isset($dbBarang[$idBarang])) throw new Exception("Barang dengan ID #$idBarang tidak ditemukan.");
                if ($qty > $dbBarang[$idBarang]['stok']) {
                    $namaBarang = $dbBarang[$idBarang]['nama_barang'];
                    throw new Exception("Stok untuk $namaBarang tidak mencukupi.");
                }
                $subtotal += $dbBarang[$idBarang]['harga'] * $qty;
            }

            if ($subtotal <= 0) throw new Exception("Subtotal tidak valid.");

            $nominalDiskon = (int) round($subtotal * ($diskonPersen / 100));
            $total = max(0, $subtotal - $nominalDiskon);
            if ($bayar < $total) throw new Exception("Nominal bayar kurang dari total.");
            $kembalian = $bayar - $total;

            $updateStokStmt = mysqli_prepare($conn, "UPDATE barang SET stok = stok - ? WHERE id = ?");
            if (!$updateStokStmt) throw new Exception("Gagal menyiapkan query update stok.");
            foreach ($cartMap as $idBarang => $qty) {
                mysqli_stmt_bind_param($updateStokStmt, "ii", $qty, $idBarang);
                if (!mysqli_stmt_execute($updateStokStmt)) throw new Exception("Gagal memperbarui stok barang.");
            }
            mysqli_stmt_close($updateStokStmt);

            $insertTransaksiStmt = mysqli_prepare($conn, "INSERT INTO transaksi VALUES (NULL, NOW(), ?, ?, ?, '1')");
            if (!$insertTransaksiStmt) throw new Exception("Gagal menyiapkan query transaksi.");
            mysqli_stmt_bind_param($insertTransaksiStmt, "iii", $total, $bayar, $kembalian);
            if (!mysqli_stmt_execute($insertTransaksiStmt)) throw new Exception("Gagal menyimpan transaksi.");
            mysqli_stmt_close($insertTransaksiStmt);

            mysqli_commit($conn);
            $message = "Transaksi berhasil. Total " . formatRupiah($total) . ", kembalian " . formatRupiah($kembalian) . ".";
            $messageType = "success";
            $submittedDiskon = 0;
            $submittedBayar = 0;
            $initialCartJson = '[]';
        } catch (Exception $e) {
            if ($mulaiTransaksi) mysqli_rollback($conn);
            $message = $e->getMessage();
            $messageType = "error";
        }
    }
}

$products = [];
$queryProduk = mysqli_query($conn, "SELECT id, nama_barang, harga, stok FROM barang ORDER BY nama_barang ASC");
if ($queryProduk) {
    while ($row = mysqli_fetch_assoc($queryProduk)) {
        $products[] = [
            'id' => (int) $row['id'],
            'nama_barang' => $row['nama_barang'],
            'harga' => (int) $row['harga'],
            'stok' => (int) $row['stok']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/kasir.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="ti ti-building-store"></i></div>
        <div class="logo-text">
            <h2>Kasir Mini</h2>
            <span>Sistem Point of Sale</span>
        </div>
    </div>
    <div class="sidebar-divider"></div>
    <div class="sidebar-section">Menu Utama</div>
    <a class="nav-item" href="admin.php"><i class="ti ti-layout-dashboard"></i>Dashboard</a>
    <a class="nav-item active" href="kasir.php"><i class="ti ti-cash-register"></i>Kasir <span class="nav-badge">Live</span></a>
    <a class="nav-item" href="barang.php"><i class="ti ti-packages"></i>Barang</a>
    <a class="nav-item" href="transaksi.php"><i class="ti ti-receipt"></i>Transaksi</a>
    <a class="nav-item" href="tampil-transaksi.php"><i class="ti ti-history"></i>Riwayat</a>
    <div style="margin-top:12px"></div>
    <div class="sidebar-section">Laporan</div>
    <a class="nav-item" href="#"><i class="ti ti-chart-bar"></i>Penjualan</a>
    <a class="nav-item" href="statistik.php"><i class="ti ti-report-analytics"></i>Statistik</a>
    <div class="sidebar-bottom">
        <div class="user-card">
            <div class="avatar">AD</div>
            <div class="user-info">
                <div class="user-name">Administrator</div>
                <div class="user-role">Super Admin</div>
            </div>
            <button class="logout-btn" onclick="window.location='logout.php'">
                <i class="ti ti-logout"></i>
            </button>
        </div>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Kasir</h1>
            <p>Pilih barang dan proses pembayaran pelanggan</p>
        </div>
        <div class="topbar-right">
            <a class="topbar-btn" href="tampil-transaksi.php">
                <i class="ti ti-history"></i>Riwayat
            </a>
            <a class="topbar-btn" href="admin.php">
                <i class="ti ti-arrow-left"></i>Dashboard
            </a>
        </div>
    </div>

    <div class="content">

        <?php if ($message !== ''): ?>
        <div class="alert <?php echo $messageType === 'error' ? 'alert-error' : 'alert-success'; ?>">
            <i class="ti <?php echo $messageType === 'error' ? 'ti-alert-circle' : 'ti-circle-check'; ?>"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <div class="kasir-layout">

            <!-- PANEL BARANG -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title"><i class="ti ti-packages" style="margin-right:6px;color:var(--red)"></i>Daftar Barang</span>
                    <span class="card-count" id="productCount"><?php echo count($products); ?> item</span>
                </div>
                <div class="search-wrap">
                    <div class="search-box">
                        <i class="ti ti-search"></i>
                        <input id="searchBarang" type="text" placeholder="Cari nama barang...">
                    </div>
                </div>
                <div class="product-grid" id="productGrid"></div>
            </div>

            <!-- PANEL KERANJANG + BAYAR -->
            <div style="display:flex;flex-direction:column;gap:16px">

                <div class="card">
                    <div class="card-header">
                        <span class="card-title"><i class="ti ti-shopping-cart" style="margin-right:6px;color:var(--red)"></i>Keranjang</span>
                        <span class="card-count" id="cartCount">0 item</span>
                    </div>
                    <div class="cart-body" id="cartList"></div>
                </div>

                <div class="card">
                    <div class="summary-box" id="summaryBox">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong id="subtotalText">Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Diskon</span>
                            <strong id="diskonText">- Rp 0</strong>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total Bayar</span>
                            <strong id="totalText">Rp 0</strong>
                        </div>
                        <div class="summary-row kembalian-plus" id="kembalianRow">
                            <span>Kembalian</span>
                            <strong id="kembalianText">Rp 0</strong>
                        </div>
                    </div>

                    <form id="kasirForm" method="POST">
                        <input id="cartJsonInput" type="hidden" name="cart_json" value="[]">
                        <div class="payment-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Diskon (%)</label>
                                    <input id="diskonInput" class="form-input" type="number" name="diskon"
                                        min="0" max="100" step="1"
                                        value="<?php echo htmlspecialchars((string) $submittedDiskon); ?>"
                                        placeholder="0">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nominal Bayar</label>
                                    <div class="input-prefix-wrap">
                                        <span class="input-prefix">Rp</span>
                                        <input id="bayarInput" class="form-input" type="number" name="bayar"
                                            min="0" step="1000"
                                            value="<?php echo htmlspecialchars((string) $submittedBayar); ?>"
                                            placeholder="0" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="submit-btn">
                                <i class="ti ti-credit-card"></i>
                                Proses Transaksi
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    const products = <?php echo json_encode($products, JSON_UNESCAPED_UNICODE); ?>;
    const initialCartRaw = <?php echo json_encode($initialCartJson, JSON_UNESCAPED_UNICODE); ?>;

    const searchBarang  = document.getElementById('searchBarang');
    const productGrid   = document.getElementById('productGrid');
    const cartList      = document.getElementById('cartList');
    const diskonInput   = document.getElementById('diskonInput');
    const bayarInput    = document.getElementById('bayarInput');
    const kasirForm     = document.getElementById('kasirForm');
    const cartJsonInput = document.getElementById('cartJsonInput');
    const subtotalText  = document.getElementById('subtotalText');
    const diskonText    = document.getElementById('diskonText');
    const totalText     = document.getElementById('totalText');
    const kembalianText = document.getElementById('kembalianText');
    const kembalianRow  = document.getElementById('kembalianRow');
    const cartCount     = document.getElementById('cartCount');
    const productCount  = document.getElementById('productCount');

    const cart = {};

    function formatRupiah(n) {
        return "Rp " + Number(n || 0).toLocaleString("id-ID");
    }

    function getProductById(id) {
        return products.find(p => Number(p.id) === Number(id));
    }

    function renderProducts() {
        const keyword = searchBarang.value.trim().toLowerCase();
        const filtered = products.filter(p => p.nama_barang.toLowerCase().includes(keyword));
        productCount.textContent = filtered.length + " item";

        if (filtered.length === 0) {
            productGrid.innerHTML = `<div class="no-result"><i class="ti ti-mood-empty"></i>Barang tidak ditemukan</div>`;
            return;
        }

        productGrid.innerHTML = filtered.map(item => {
            const habis = Number(item.stok) <= 0;
            const lowStock = Number(item.stok) > 0 && Number(item.stok) <= 5;
            const stockClass = habis ? '' : lowStock ? 'stock-warn' : '';
            const stockIcon = habis ? 'ti-x' : lowStock ? 'ti-alert-triangle' : 'ti-stack-2';
            return `
                <div class="product-card ${habis ? 'habis' : ''}">
                    <div>
                        <div class="prod-name">${item.nama_barang}</div>
                        <div class="prod-price">${formatRupiah(item.harga)}</div>
                    </div>
                    <div class="prod-stock ${stockClass}">
                        <i class="ti ${stockIcon}"></i>
                        ${habis ? 'Stok Habis' : 'Stok: ' + item.stok}
                    </div>
                    <button class="add-btn" data-id="${item.id}" ${habis ? 'disabled' : ''}>
                        <i class="ti ti-plus"></i> Tambah
                    </button>
                </div>
            `;
        }).join('');

        document.querySelectorAll('.add-btn').forEach(btn => {
            btn.addEventListener('click', () => tambahKeKeranjang(Number(btn.dataset.id), 1));
        });
    }

    function getSubtotal() {
        return Object.values(cart).reduce((t, i) => t + i.harga * i.qty, 0);
    }

    function getDiskonPersen() {
        return Math.min(100, Math.max(0, Number(diskonInput.value) || 0));
    }

    function getRingkasan() {
        const subtotal = getSubtotal();
        const diskonPersen = getDiskonPersen();
        const nominalDiskon = Math.round(subtotal * (diskonPersen / 100));
        const total = Math.max(0, subtotal - nominalDiskon);
        const bayar = Number(bayarInput.value) || 0;
        const kembalian = bayar - total;
        return { subtotal, nominalDiskon, total, bayar, kembalian };
    }

    function sinkronCartInput() {
        const items = Object.values(cart).map(i => ({ id: i.id, qty: i.qty }));
        cartJsonInput.value = JSON.stringify(items);
    }

    function renderCart() {
        const items = Object.values(cart);
        const totalItems = items.reduce((t, i) => t + i.qty, 0);
        cartCount.textContent = totalItems + " item";

        if (items.length === 0) {
            cartList.innerHTML = `
                <div class="cart-empty">
                    <i class="ti ti-shopping-cart-off"></i>
                    Keranjang masih kosong
                </div>`;
        } else {
            cartList.innerHTML = items.map(item => `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.nama_barang}</div>
                        <div class="cart-item-price">${item.qty} × ${formatRupiah(item.harga)}</div>
                    </div>
                    <div class="qty-controls">
                        <button type="button" class="qty-btn" data-action="minus" data-id="${item.id}">−</button>
                        <span class="qty-val">${item.qty}</span>
                        <button type="button" class="qty-btn" data-action="plus" data-id="${item.id}"
                            ${item.qty >= item.stok ? 'disabled' : ''}>+</button>
                    </div>
                    <div class="cart-item-total">${formatRupiah(item.qty * item.harga)}</div>
                    <button type="button" class="remove-btn" data-action="remove" data-id="${item.id}">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            `).join('');
        }

        const r = getRingkasan();
        subtotalText.textContent = formatRupiah(r.subtotal);
        diskonText.textContent   = "− " + formatRupiah(r.nominalDiskon);
        totalText.textContent    = formatRupiah(r.total);

        if (r.kembalian >= 0) {
            kembalianRow.className = 'summary-row kembalian-plus';
            kembalianText.textContent = formatRupiah(r.kembalian);
        } else {
            kembalianRow.className = 'summary-row kembalian-minus';
            kembalianText.textContent = "Kurang " + formatRupiah(Math.abs(r.kembalian));
        }

        sinkronCartInput();

        document.querySelectorAll('.cart-body [data-action]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = Number(btn.dataset.id);
                const action = btn.dataset.action;
                if (action === 'plus')   tambahKeKeranjang(id, 1);
                if (action === 'minus')  tambahKeKeranjang(id, -1);
                if (action === 'remove') hapusDariKeranjang(id);
            });
        });
    }

    function tambahKeKeranjang(id, delta) {
        const product = getProductById(id);
        if (!product) return;
        const existingQty = cart[id] ? cart[id].qty : 0;
        const nextQty = existingQty + delta;
        if (nextQty <= 0) { delete cart[id]; renderCart(); return; }
        if (nextQty > Number(product.stok)) return;
        cart[id] = {
            id: Number(product.id),
            nama_barang: product.nama_barang,
            harga: Number(product.harga),
            stok: Number(product.stok),
            qty: nextQty
        };
        renderCart();
    }

    function hapusDariKeranjang(id) {
        delete cart[id];
        renderCart();
    }

    function restoreInitialCart() {
        let parsed = [];
        try { parsed = JSON.parse(initialCartRaw); } catch(e) { return; }
        if (!Array.isArray(parsed)) return;
        parsed.forEach(item => {
            const id = Number(item.id) || 0;
            const qty = Number(item.qty) || 0;
            const product = getProductById(id);
            if (!product || qty <= 0) return;
            cart[id] = {
                id: Number(product.id),
                nama_barang: product.nama_barang,
                harga: Number(product.harga),
                stok: Number(product.stok),
                qty: Math.min(qty, Number(product.stok))
            };
        });
    }

    kasirForm.addEventListener('submit', e => {
        if (Object.keys(cart).length === 0) {
            alert('Keranjang masih kosong.');
            e.preventDefault(); return;
        }
        const r = getRingkasan();
        if (r.bayar < r.total) {
            alert('Nominal bayar kurang dari total belanja.');
            e.preventDefault(); return;
        }
        sinkronCartInput();
    });

    searchBarang.addEventListener('input', renderProducts);
    diskonInput.addEventListener('input', renderCart);
    bayarInput.addEventListener('input', renderCart);

    restoreInitialCart();
    renderProducts();
    renderCart();
</script>

</body>
</html>
