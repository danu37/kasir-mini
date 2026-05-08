<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/statistik.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body>

<!-- ════════════ SIDEBAR ════════════ -->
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
    <a class="nav-item" href="tampil-transaksi.php"><i class="ti ti-history"></i>Riwayat</a>
    <div style="margin-top:12px"></div>
    <div class="sidebar-section">Laporan</div>
    <a class="nav-item" href="penjualan.php"><i class="ti ti-chart-bar"></i>Penjualan</a>
    <a class="nav-item active" href="statistik.php"><i class="ti ti-report-analytics"></i>Statistik</a>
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

<!-- ════════════ MAIN ════════════ -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Statistik</h1>
            <p>Analisis performa penjualan & tren bisnis</p>
        </div>
        <div class="topbar-right">
            <div class="topbar-search"><i class="ti ti-search"></i>Cari...</div>
            <div class="notif-btn">
                <i class="ti ti-bell"></i>
                <div class="notif-dot"></div>
            </div>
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

    <!-- CONTENT -->
    <div class="content">

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <span class="filter-label">Periode:</span>
            <button class="filter-btn" onclick="setFilter(this,'hari')">Hari Ini</button>
            <button class="filter-btn" onclick="setFilter(this,'minggu')">Minggu Ini</button>
            <button class="filter-btn active" onclick="setFilter(this,'bulan')">Bulan Ini</button>
            <button class="filter-btn" onclick="setFilter(this,'tahun')">Tahun Ini</button>
            <div class="filter-separator"></div>
            <button class="export-btn"><i class="ti ti-download"></i>Export CSV</button>
            <button class="export-btn"><i class="ti ti-printer"></i>Cetak</button>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card c1">
                <div class="stat-icon ic1"><i class="ti ti-currency-dollar"></i></div>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value">Rp 84,6 Jt</div>
                <div class="stat-change up"><i class="ti ti-trending-up"></i>+18% dari bulan lalu</div>
            </div>
            <div class="stat-card c2">
                <div class="stat-icon ic2"><i class="ti ti-shopping-cart"></i></div>
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value">2.847</div>
                <div class="stat-change up"><i class="ti ti-trending-up"></i>+243 transaksi</div>
            </div>
            <div class="stat-card c3">
                <div class="stat-icon ic3"><i class="ti ti-receipt-2"></i></div>
                <div class="stat-label">Rata-rata per Transaksi</div>
                <div class="stat-value">Rp 29.700</div>
                <div class="stat-change down"><i class="ti ti-trending-down"></i>-2% dari bulan lalu</div>
            </div>
            <div class="stat-card c4">
                <div class="stat-icon ic4"><i class="ti ti-packages"></i></div>
                <div class="stat-label">Item Terjual</div>
                <div class="stat-value">11.482</div>
                <div class="stat-change up"><i class="ti ti-trending-up"></i>+5% dari bulan lalu</div>
            </div>
        </div>

        <!-- KPI ROW -->
        <div class="card" style="margin-bottom:16px">
            <div class="kpi-row">
                <div class="kpi-item">
                    <div class="kpi-label">Jam Tersibuk</div>
                    <div class="kpi-value">10:00–12:00</div>
                    <div class="kpi-sub">Peak penjualan harian</div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Hari Terlaris</div>
                    <div class="kpi-value">Rabu</div>
                    <div class="kpi-sub">Avg. Rp 4,8 Jt / Rabu</div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Produk Aktif</div>
                    <div class="kpi-value">342</div>
                    <div class="kpi-sub">37 belum pernah terjual</div>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Tingkat Pembatalan</div>
                    <div class="kpi-value">3,2%</div>
                    <div class="kpi-sub">92 transaksi dibatalkan</div>
                    <span class="kpi-badge down"><i class="ti ti-trending-down"></i>Naik 0.4%</span>
                </div>
                <div class="kpi-item">
                    <div class="kpi-label">Pelanggan Baru</div>
                    <div class="kpi-value">57</div>
                    <div class="kpi-sub">Total 348 pelanggan</div>
                    <span class="kpi-badge up"><i class="ti ti-trending-up"></i>+19%</span>
                </div>
            </div>
        </div>

        <!-- GRAFIK PENDAPATAN + KATEGORI -->
        <div class="grid-2">
            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Tren Pendapatan Harian</div>
                        <div class="card-subtitle">30 hari terakhir</div>
                    </div>
                </div>
                <div class="chart-wrap">
                    <canvas id="chartPendapatan"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Penjualan per Kategori</div>
                        <div class="card-subtitle">Berdasarkan jumlah item</div>
                    </div>
                </div>
                <div class="donut-wrap">
                    <canvas id="chartKategori"></canvas>
                    <div class="legend-list">
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#D32F2F"></div>
                            <span class="legend-name">Minuman</span>
                            <span class="legend-pct">32%</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#FF6F00"></div>
                            <span class="legend-name">Makanan Instan</span>
                            <span class="legend-pct">27%</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#388E3C"></div>
                            <span class="legend-name">Snack</span>
                            <span class="legend-pct">18%</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#1565C0"></div>
                            <span class="legend-name">Rokok</span>
                            <span class="legend-pct">14%</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#7B1FA2"></div>
                            <span class="legend-name">Lainnya</span>
                            <span class="legend-pct">9%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GRAFIK JAM + PERBANDINGAN MINGGUAN -->
        <div class="grid-2" style="margin-bottom:16px">
            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Transaksi per Jam</div>
                        <div class="card-subtitle">Rata-rata hari kerja</div>
                    </div>
                </div>
                <div class="chart-wrap">
                    <canvas id="chartJam"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Perbandingan Minggu</div>
                        <div class="card-subtitle">Minggu ini vs minggu lalu</div>
                    </div>
                </div>
                <div class="chart-wrap">
                    <canvas id="chartMinggu"></canvas>
                </div>
            </div>
        </div>

        <!-- TOP PRODUK + HEATMAP -->
        <div class="grid-2" style="margin-bottom:16px">

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Top 5 Produk Terlaris</span>
                    <a class="card-action" href="tampil-barang.php">Semua produk <i class="ti ti-arrow-right"></i></a>
                </div>
                <div class="rank-list">
                    <div class="rank-item">
                        <div class="rank-no gold">1</div>
                        <div class="rank-info">
                            <div class="rank-name">Indomie Goreng</div>
                            <div class="rank-track"><div class="rank-fill" style="width:100%"></div></div>
                        </div>
                        <div class="rank-val">1.240 pcs</div>
                    </div>
                    <div class="rank-item">
                        <div class="rank-no silver">2</div>
                        <div class="rank-info">
                            <div class="rank-name">Aqua Botol 600ml</div>
                            <div class="rank-track"><div class="rank-fill" style="width:82%"></div></div>
                        </div>
                        <div class="rank-val">1.018 pcs</div>
                    </div>
                    <div class="rank-item">
                        <div class="rank-no bronze">3</div>
                        <div class="rank-info">
                            <div class="rank-name">Teh Botol Sosro</div>
                            <div class="rank-track"><div class="rank-fill" style="width:68%"></div></div>
                        </div>
                        <div class="rank-val">843 pcs</div>
                    </div>
                    <div class="rank-item">
                        <div class="rank-no">4</div>
                        <div class="rank-info">
                            <div class="rank-name">Mie Sedaap</div>
                            <div class="rank-track"><div class="rank-fill" style="width:54%"></div></div>
                        </div>
                        <div class="rank-val">671 pcs</div>
                    </div>
                    <div class="rank-item">
                        <div class="rank-no">5</div>
                        <div class="rank-info">
                            <div class="rank-name">Susu Ultra 200ml</div>
                            <div class="rank-track"><div class="rank-fill" style="width:41%"></div></div>
                        </div>
                        <div class="rank-val">510 pcs</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Heatmap Penjualan</div>
                        <div class="card-subtitle">Intensitas per hari & jam</div>
                    </div>
                </div>
                <div class="heatmap-wrap">
                    <div class="heatmap-labels-top">
                        <span>07</span><span>08</span><span>09</span><span>10</span>
                        <span>11</span><span>12</span><span>13</span><span>14</span>
                        <span>15</span><span>16</span><span>17</span><span>18</span>
                    </div>
                    <!-- Senin -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Sen</span>
                        <div class="heatmap-cell h1"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h1"></div>
                    </div>
                    <!-- Selasa -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Sel</span>
                        <div class="heatmap-cell h1"></div>
                        <div class="heatmap-cell h1"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h1"></div>
                    </div>
                    <!-- Rabu -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Rab</span>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h2"></div>
                    </div>
                    <!-- Kamis -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Kam</span>
                        <div class="heatmap-cell h0"></div>
                        <div class="heatmap-cell h1"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h1"></div>
                        <div class="heatmap-cell h0"></div>
                    </div>
                    <!-- Jumat -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Jum</span>
                        <div class="heatmap-cell h1"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h2"></div>
                    </div>
                    <!-- Sabtu -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Sab</span>
                        <div class="heatmap-cell h2"></div>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                    </div>
                    <!-- Minggu -->
                    <div class="heatmap-row">
                        <span class="heatmap-day">Min</span>
                        <div class="heatmap-cell h3"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h6"></div>
                        <div class="heatmap-cell h5"></div>
                        <div class="heatmap-cell h4"></div>
                        <div class="heatmap-cell h3"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL PERFORMA BARANG -->
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <span class="card-title">Performa Barang Bulan Ini</span>
                <a class="card-action" href="tampil-barang.php">Lihat semua <i class="ti ti-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Terjual</th>
                        <th>Pendapatan</th>
                        <th>Stok</th>
                        <th>Tren</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><div class="item-name">Indomie Goreng</div><div class="item-sub">Kode: MKN-001</div></td>
                        <td style="color:var(--muted);font-size:12px">Makanan Instan</td>
                        <td style="font-weight:600">1.240 pcs</td>
                        <td style="font-weight:600;color:var(--red)">Rp 3,7 Jt</td>
                        <td><span class="pill pill-green">142 pcs</span></td>
                        <td style="color:#2E7D32;font-size:13px"><i class="ti ti-trending-up"></i> +12%</td>
                    </tr>
                    <tr>
                        <td><div class="item-name">Aqua Botol 600ml</div><div class="item-sub">Kode: MNM-004</div></td>
                        <td style="color:var(--muted);font-size:12px">Minuman</td>
                        <td style="font-weight:600">1.018 pcs</td>
                        <td style="font-weight:600;color:var(--red)">Rp 4,1 Jt</td>
                        <td><span class="pill pill-green">88 pcs</span></td>
                        <td style="color:#2E7D32;font-size:13px"><i class="ti ti-trending-up"></i> +7%</td>
                    </tr>
                    <tr>
                        <td><div class="item-name">Teh Botol Sosro</div><div class="item-sub">Kode: MNM-007</div></td>
                        <td style="color:var(--muted);font-size:12px">Minuman</td>
                        <td style="font-weight:600">843 pcs</td>
                        <td style="font-weight:600;color:var(--red)">Rp 2,5 Jt</td>
                        <td><span class="pill pill-orange">21 pcs</span></td>
                        <td style="color:#2E7D32;font-size:13px"><i class="ti ti-trending-up"></i> +4%</td>
                    </tr>
                    <tr>
                        <td><div class="item-name">Gula Pasir 1kg</div><div class="item-sub">Kode: BHN-003</div></td>
                        <td style="color:var(--muted);font-size:12px">Bahan Pokok</td>
                        <td style="font-weight:600">312 pcs</td>
                        <td style="font-weight:600;color:var(--red)">Rp 4,6 Jt</td>
                        <td><span class="pill pill-red">3 pcs</span></td>
                        <td style="color:#C62828;font-size:13px"><i class="ti ti-trending-down"></i> -8%</td>
                    </tr>
                    <tr>
                        <td><div class="item-name">Susu Ultra 200ml</div><div class="item-sub">Kode: MNM-012</div></td>
                        <td style="color:var(--muted);font-size:12px">Minuman</td>
                        <td style="font-weight:600">510 pcs</td>
                        <td style="font-weight:600;color:var(--red)">Rp 3,8 Jt</td>
                        <td><span class="pill pill-green">67 pcs</span></td>
                        <td style="color:#2E7D32;font-size:13px"><i class="ti ti-trending-up"></i> +2%</td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<script>
// ── Filter button ──
function setFilter(el, period) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
}

// ── Chart defaults ──
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.font.size   = 11;
Chart.defaults.color       = '#757575';

// ── 1. Tren Pendapatan ──
const days = [];
for (let i = 30; i >= 1; i--) {
    const d = new Date(); d.setDate(d.getDate() - i);
    days.push(d.getDate() + '/' + (d.getMonth()+1));
}
const pendapatanData = days.map(() => (Math.random() * 4 + 1.5).toFixed(2));

new Chart(document.getElementById('chartPendapatan'), {
    type: 'line',
    data: {
        labels: days,
        datasets: [{
            label: 'Pendapatan (Jt)',
            data: pendapatanData,
            borderColor: '#D32F2F',
            backgroundColor: 'rgba(211,47,47,0.08)',
            borderWidth: 2,
            pointRadius: 2,
            pointHoverRadius: 5,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: {
            callbacks: { label: ctx => 'Rp ' + ctx.raw + ' Jt' }
        }},
        scales: {
            x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } },
            y: { grid: { color: '#FFF0F0' }, ticks: { callback: v => 'Rp '+v+'Jt' } }
        }
    }
});

// ── 2. Kategori Donut ──
new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: ['Minuman','Makanan Instan','Snack','Rokok','Lainnya'],
        datasets: [{
            data: [32, 27, 18, 14, 9],
            backgroundColor: ['#D32F2F','#FF6F00','#388E3C','#1565C0','#7B1FA2'],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        cutout: '68%',
        plugins: { legend: { display: false }, tooltip: {
            callbacks: { label: ctx => ctx.label + ': ' + ctx.raw + '%' }
        }}
    }
});

// ── 3. Transaksi per Jam ──
const hours = ['07','08','09','10','11','12','13','14','15','16','17','18','19','20'];
const trxJam = [12,28,45,87,102,98,54,62,74,88,65,42,30,18];

new Chart(document.getElementById('chartJam'), {
    type: 'bar',
    data: {
        labels: hours.map(h => h+':00'),
        datasets: [{
            label: 'Transaksi',
            data: trxJam,
            backgroundColor: hours.map((_, i) =>
                (i >= 3 && i <= 5) || (i >= 8 && i <= 9) ? '#D32F2F' : '#FFCDD2'),
            borderRadius: 5,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { grid: { color: '#FFF0F0' } }
        }
    }
});

// ── 4. Perbandingan Mingguan ──
const namaHari = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
const mingguIni   = [3.6, 2.8, 4.8, 2.0, 3.2, 5.1, 4.4];
const mingguLalu  = [3.1, 3.0, 4.1, 2.5, 2.8, 4.6, 3.9];

new Chart(document.getElementById('chartMinggu'), {
    type: 'bar',
    data: {
        labels: namaHari,
        datasets: [
            {
                label: 'Minggu Ini',
                data: mingguIni,
                backgroundColor: '#D32F2F',
                borderRadius: 5,
                borderSkipped: false
            },
            {
                label: 'Minggu Lalu',
                data: mingguLalu,
                backgroundColor: '#FFCDD2',
                borderRadius: 5,
                borderSkipped: false
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: { boxWidth: 10, padding: 12 }
            },
            tooltip: {
                callbacks: { label: ctx => ctx.dataset.label + ': Rp ' + ctx.raw + ' Jt' }
            }
        },
        scales: {
            x: { grid: { display: false } },
            y: { grid: { color: '#FFF0F0' }, ticks: { callback: v => v+'Jt' } }
        }
    }
});
</script>

</body>
</html>
