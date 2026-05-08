<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/transaksi.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>

<!-- SIDEBAR -->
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
    <a class="nav-item" href="kasir.php"><i class="ti ti-cash-register"></i>Kasir <span class="nav-badge">Live</span></a>
    <a class="nav-item" href="barang.php"><i class="ti ti-packages"></i>Barang</a>
    <a class="nav-item active" href="transaksi.php"><i class="ti ti-receipt"></i>Transaksi</a>
    <a class="nav-item" href="tampil-transaksi.php"><i class="ti ti-history"></i>Riwayat</a>
    <div style="margin-top:12px"></div>
    <div class="sidebar-section">Laporan</div>
    <a class="nav-item" href="penjualan.php"><i class="ti ti-chart-bar"></i>Penjualan</a>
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

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Transaksi Manual</h1>
            <p>Input harga, diskon, dan nominal bayar secara langsung</p>
        </div>
        <div class="topbar-right">
            <a class="topbar-btn" href="tampil-transaksi.php">
                <i class="ti ti-history"></i>Riwayat
            </a>
            <a class="topbar-btn" href="admin.php">
                <i class="ti ti-arrow-left"></i>Dashboard
            </a>
            <div class="topbar-divider"></div>
            <div class="topbar-profile">
                <div class="topbar-avatar">AD</div>
                <div class="topbar-profile-info">
                    <span class="topbar-profile-name">Administrator</span>
                    <span class="topbar-profile-role">Super Admin</span>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="form-wrapper">

            <div class="info-banner">
                <i class="ti ti-info-circle"></i>
                Untuk transaksi berbasis produk, gunakan halaman <a href="kasir.php" style="color:var(--red);font-weight:700;margin-left:4px">Kasir</a>.
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-header-icon"><i class="ti ti-receipt"></i></div>
                    <div>
                        <div class="card-title">Form Transaksi</div>
                        <div class="card-subtitle">Isi semua field di bawah ini</div>
                    </div>
                </div>
                <div class="form-body">
                    <form method="POST" action="proses-transaksi.php" id="transaksiForm">

                        <!-- HARGA -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="ti ti-tag"></i> Harga Barang
                            </label>
                            <div class="input-wrap">
                                <span class="input-prefix">Rp</span>
                                <input class="form-input has-prefix" type="number"
                                    name="harga" id="harga"
                                    min="0" step="500" placeholder="0" required>
                            </div>
                            <span class="form-hint">Masukkan harga sebelum diskon</span>
                        </div>

                        <!-- DISKON -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="ti ti-discount"></i> Diskon
                            </label>
                            <div class="input-wrap">
                                <input class="form-input has-suffix" type="number"
                                    name="diskon" id="diskon"
                                    min="0" max="100" step="1" placeholder="0" required>
                                <span class="input-suffix">%</span>
                            </div>
                            <span class="form-hint">Antara 0 – 100 persen</span>
                        </div>

                        <div class="form-divider"></div>

                        <!-- PREVIEW SUMMARY -->
                        <div class="summary-preview" id="summaryPreview">
                            <div class="summary-row">
                                <span>Harga</span>
                                <strong id="prevHarga">Rp 0</strong>
                            </div>
                            <div class="summary-row">
                                <span>Diskon</span>
                                <strong id="prevDiskon">− Rp 0</strong>
                            </div>
                            <div class="summary-row total-row">
                                <span>Total</span>
                                <strong id="prevTotal">Rp 0</strong>
                            </div>
                            <div class="summary-row kembali-row" id="kembalianRow">
                                <span>Kembalian</span>
                                <strong id="prevKembalian">Rp 0</strong>
                            </div>
                        </div>

                        <!-- BAYAR -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="ti ti-cash"></i> Nominal Bayar
                            </label>
                            <div class="input-wrap">
                                <span class="input-prefix">Rp</span>
                                <input class="form-input has-prefix" type="number"
                                    name="bayar" id="bayar"
                                    min="0" step="1000" placeholder="0" required>
                            </div>
                            <span class="form-hint">Harus lebih besar atau sama dengan total</span>
                        </div>

                        <button type="submit" class="submit-btn">
                            <i class="ti ti-credit-card"></i>
                            Proses Transaksi
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const hargaInput  = document.getElementById('harga');
    const diskonInput = document.getElementById('diskon');
    const bayarInput  = document.getElementById('bayar');

    const prevHarga    = document.getElementById('prevHarga');
    const prevDiskon   = document.getElementById('prevDiskon');
    const prevTotal    = document.getElementById('prevTotal');
    const prevKembalian = document.getElementById('prevKembalian');
    const kembalianRow  = document.getElementById('kembalianRow');

    function fmt(n) {
        return "Rp " + Number(n || 0).toLocaleString("id-ID");
    }

    function updateSummary() {
        const harga   = Math.max(0, Number(hargaInput.value) || 0);
        const diskon  = Math.min(100, Math.max(0, Number(diskonInput.value) || 0));
        const bayar   = Math.max(0, Number(bayarInput.value) || 0);

        const nomDiskon  = Math.round(harga * diskon / 100);
        const total      = Math.max(0, harga - nomDiskon);
        const kembalian  = bayar - total;

        prevHarga.textContent    = fmt(harga);
        prevDiskon.textContent   = "− " + fmt(nomDiskon);
        prevTotal.textContent    = fmt(total);

        if (kembalian >= 0) {
            kembalianRow.className   = 'summary-row kembali-row';
            prevKembalian.textContent = fmt(kembalian);
        } else {
            kembalianRow.className   = 'summary-row kembali-kurang';
            prevKembalian.textContent = "Kurang " + fmt(Math.abs(kembalian));
        }
    }

    hargaInput.addEventListener('input', updateSummary);
    diskonInput.addEventListener('input', updateSummary);
    bayarInput.addEventListener('input', updateSummary);

    document.getElementById('transaksiForm').addEventListener('submit', function(e) {
        const harga  = Number(hargaInput.value) || 0;
        const diskon = Math.min(100, Math.max(0, Number(diskonInput.value) || 0));
        const bayar  = Number(bayarInput.value) || 0;
        const total  = Math.max(0, harga - Math.round(harga * diskon / 100));

        if (bayar < total) {
            alert('Nominal bayar kurang dari total. Silakan periksa kembali.');
            e.preventDefault();
        }
    });

    updateSummary();
</script>

</body>
</html>
