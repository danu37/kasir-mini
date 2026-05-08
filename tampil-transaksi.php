<?php
include "koneksi.php";

function formatRupiah($nominal) {
    return "Rp " . number_format((float) $nominal, 0, ',', '.');
}

function pickField($row, $keys, $default = '-') {
    foreach ($keys as $key) {
        if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
            return $row[$key];
        }
    }
    return $default;
}

$rows = [];
$grandTotal = 0;

$query = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY 1 DESC");
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $rows[] = $row;
        $grandTotal += (float) pickField($row, ['total'], 0);
    }
}

$grandBayar = 0;
$grandKembalian = 0;
foreach ($rows as $row) {
    $grandBayar     += (float) pickField($row, ['bayar'], 0);
    $grandKembalian += (float) pickField($row, ['kembalian'], 0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tampil-transaksi.css">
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
    <a class="nav-item" href="kasir.php"><i class="ti ti-cash-register"></i>Kasir <span class="nav-badge">Live</span></a>
    <a class="nav-item" href="barang.php"><i class="ti ti-packages"></i>Barang</a>
    <a class="nav-item" href="transaksi.php"><i class="ti ti-receipt"></i>Transaksi</a>
    <a class="nav-item active" href="tampil-transaksi.php"><i class="ti ti-history"></i>Riwayat</a>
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

<div class="main">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Riwayat Transaksi</h1>
            <p>Daftar semua transaksi yang sudah diproses</p>
        </div>
        <div class="topbar-right">
            <a class="topbar-btn topbar-btn-primary" href="kasir.php">
                <i class="ti ti-plus"></i>Transaksi Baru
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

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card c1">
                <div class="stat-icon ic1"><i class="ti ti-receipt"></i></div>
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value"><?php echo count($rows); ?></div>
            </div>
            <div class="stat-card c2">
                <div class="stat-icon ic2"><i class="ti ti-currency-dollar"></i></div>
                <div class="stat-label">Total Omzet</div>
                <div class="stat-value"><?php echo formatRupiah($grandTotal); ?></div>
            </div>
            <div class="stat-card c3">
                <div class="stat-icon ic3"><i class="ti ti-cash"></i></div>
                <div class="stat-label">Total Kembalian</div>
                <div class="stat-value"><?php echo formatRupiah($grandKembalian); ?></div>
            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="ti ti-history"></i>Data Transaksi
                </span>
                <span class="card-badge"><?php echo count($rows); ?> record</span>
            </div>

            <?php if (count($rows) > 0): ?>
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="ti ti-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari ID atau tanggal transaksi...">
                </div>
            </div>
            <?php endif; ?>

            <?php if (count($rows) === 0): ?>
                <div class="empty-state">
                    <i class="ti ti-receipt-off"></i>
                    <p>Belum ada riwayat transaksi</p>
                    <span>Transaksi yang sudah diproses akan muncul di sini</span>
                </div>
            <?php else: ?>
            <div class="table-wrap">
                <table id="transaksiTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Bayar</th>
                            <th class="text-right">Kembalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                        <?php
                            $id = pickField($row, ['id', 'id_transaksi'], '-');
                            $waktuRaw = pickField($row, ['tanggal', 'waktu', 'created_at', 'tgl'], '-');
                            $waktu = '-'; $waktuSub = '';
                            if ($waktuRaw !== '-') {
                                $ts = strtotime($waktuRaw);
                                if ($ts) {
                                    $waktu    = date('d M Y', $ts);
                                    $waktuSub = date('H:i', $ts);
                                } else {
                                    $waktu = $waktuRaw;
                                }
                            }
                            $total     = (float) pickField($row, ['total'], 0);
                            $bayar     = (float) pickField($row, ['bayar'], 0);
                            $kembalian = (float) pickField($row, ['kembalian'], 0);
                        ?>
                        <tr>
                            <td><span class="chip">#<?php echo htmlspecialchars((string) $id); ?></span></td>
                            <td>
                                <div class="waktu-text"><?php echo htmlspecialchars($waktu); ?></div>
                                <?php if ($waktuSub): ?>
                                <div class="waktu-sub"><i class="ti ti-clock" style="font-size:10px"></i> <?php echo $waktuSub; ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-right amount-total"><?php echo formatRupiah($total); ?></td>
                            <td class="text-right amount-bayar"><?php echo formatRupiah($bayar); ?></td>
                            <td class="text-right amount-kembalian"><?php echo formatRupiah($kembalian); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="tfoot-row">
                            <td colspan="2" style="font-weight:700;color:var(--text)">
                                <i class="ti ti-sigma" style="font-size:14px;vertical-align:middle;margin-right:4px;color:var(--red)"></i>
                                Grand Total (<?php echo count($rows); ?> transaksi)
                            </td>
                            <td class="text-right"><?php echo formatRupiah($grandTotal); ?></td>
                            <td class="text-right"><?php echo formatRupiah($grandBayar); ?></td>
                            <td class="text-right" style="color:#2E7D32"><?php echo formatRupiah($grandKembalian); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#transaksiTable tbody tr');
            rows.forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    }
</script>

</body>
</html>
