<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/penjualan.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
</head>

<body>

<!-- ══ SIDEBAR ══ -->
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
    <a class="nav-item active" href="penjualan.php"><i class="ti ti-chart-bar"></i>Penjualan</a>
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

<!-- ══ MAIN ══ -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Laporan Penjualan</h1>
            <p>Rekap & rincian transaksi penjualan</p>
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

        <!-- TOOLBAR -->
        <div class="toolbar">
            <div class="search-box">
                <i class="ti ti-search"></i>
                <input type="text" placeholder="Cari transaksi, produk...">
            </div>
            <div class="date-box">
                <i class="ti ti-calendar"></i>
                <input type="date" value="2025-05-01">
            </div>
            <span style="font-size:12px;color:var(--muted)">s/d</span>
            <div class="date-box">
                <i class="ti ti-calendar"></i>
                <input type="date" value="2025-05-31">
            </div>
            <select class="select-box">
                <option>Semua Status</option>
                <option>Lunas</option>
                <option>Proses</option>
                <option>Batal</option>
            </select>
            <select class="select-box">
                <option>Semua Kategori</option>
                <option>Minuman</option>
                <option>Makanan Instan</option>
                <option>Snack</option>
                <option>Rokok</option>
            </select>
            <div class="toolbar-sep"></div>
            <button class="btn-outline"><i class="ti ti-download"></i>Export</button>
            <button class="btn-outline"><i class="ti ti-printer"></i>Cetak</button>
            <button class="btn-primary"><i class="ti ti-plus"></i>Tambah Penjualan</button>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card c1">
                <div class="stat-icon ic1"><i class="ti ti-currency-dollar"></i></div>
                <div class="stat-label">Total Penjualan</div>
                <div class="stat-value">Rp 84,6 Jt</div>
                <div class="stat-change up"><i class="ti ti-trending-up"></i>+18% dari bulan lalu</div>
            </div>
            <div class="stat-card c2">
                <div class="stat-icon ic2"><i class="ti ti-receipt"></i></div>
                <div class="stat-label">Jumlah Transaksi</div>
                <div class="stat-value">2.847</div>
                <div class="stat-change up"><i class="ti ti-trending-up"></i>+243 transaksi</div>
            </div>
            <div class="stat-card c3">
                <div class="stat-icon ic3"><i class="ti ti-check"></i></div>
                <div class="stat-label">Transaksi Lunas</div>
                <div class="stat-value">2.663</div>
                <div class="stat-change up"><i class="ti ti-trending-up"></i>93,5% dari total</div>
            </div>
            <div class="stat-card c4">
                <div class="stat-icon ic4"><i class="ti ti-x"></i></div>
                <div class="stat-label">Transaksi Batal</div>
                <div class="stat-value">92</div>
                <div class="stat-change down"><i class="ti ti-trending-down"></i>3,2% pembatalan</div>
            </div>
        </div>

        <!-- GRAFIK + RINGKASAN -->
        <div class="grid-2">

            <!-- Grafik penjualan dengan tab -->
            <div class="card">
                <div class="tab-bar">
                    <button class="tab-btn active" onclick="switchTab(this,'harian')">Harian</button>
                    <button class="tab-btn" onclick="switchTab(this,'mingguan')">Mingguan</button>
                    <button class="tab-btn" onclick="switchTab(this,'bulanan')">Bulanan</button>
                    <div style="flex:1"></div>
                    <div style="padding:10px 16px;font-size:11px;color:var(--muted);align-self:center">
                        Mei 2025
                    </div>
                </div>
                <div class="tab-content show" id="tab-harian">
                    <div class="chart-wrap"><canvas id="chartHarian"></canvas></div>
                </div>
                <div class="tab-content" id="tab-mingguan">
                    <div class="chart-wrap"><canvas id="chartMingguan"></canvas></div>
                </div>
                <div class="tab-content" id="tab-bulanan">
                    <div class="chart-wrap"><canvas id="chartBulanan"></canvas></div>
                </div>
            </div>

            <!-- Ringkasan & donut -->
            <div class="card" style="display:flex;flex-direction:column">
                <div class="card-header">
                    <div>
                        <div class="card-title">Ringkasan Penjualan</div>
                        <div class="card-subtitle">Berdasarkan metode bayar</div>
                    </div>
                </div>
                <div class="mini-donut">
                    <canvas id="chartBayar"></canvas>
                    <div class="legend-row">
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#D32F2F"></div>
                            <span class="legend-name">Tunai</span>
                            <span class="legend-pct">58%</span>
                            <span class="legend-val">Rp 49,1 Jt</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#FF6F00"></div>
                            <span class="legend-name">QRIS</span>
                            <span class="legend-pct">27%</span>
                            <span class="legend-val">Rp 22,8 Jt</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#1565C0"></div>
                            <span class="legend-name">Transfer</span>
                            <span class="legend-pct">15%</span>
                            <span class="legend-val">Rp 12,7 Jt</span>
                        </div>
                    </div>
                </div>

                <div class="card-header" style="border-top:1px solid var(--border)">
                    <div class="card-title">Top Kategori</div>
                </div>
                <div class="progress-rows">
                    <div class="prog-item">
                        <div class="prog-header">
                            <span class="prog-name">Minuman</span>
                            <span class="prog-val">Rp 27,1 Jt</span>
                        </div>
                        <div class="prog-track"><div class="prog-fill" style="width:100%"></div></div>
                    </div>
                    <div class="prog-item">
                        <div class="prog-header">
                            <span class="prog-name">Makanan Instan</span>
                            <span class="prog-val">Rp 22,8 Jt</span>
                        </div>
                        <div class="prog-track"><div class="prog-fill" style="width:84%"></div></div>
                    </div>
                    <div class="prog-item">
                        <div class="prog-header">
                            <span class="prog-name">Snack</span>
                            <span class="prog-val">Rp 15,2 Jt</span>
                        </div>
                        <div class="prog-track"><div class="prog-fill" style="width:56%"></div></div>
                    </div>
                    <div class="prog-item">
                        <div class="prog-header">
                            <span class="prog-name">Rokok</span>
                            <span class="prog-val">Rp 11,8 Jt</span>
                        </div>
                        <div class="prog-track"><div class="prog-fill" style="width:44%"></div></div>
                    </div>
                    <div class="prog-item" style="margin-bottom:0">
                        <div class="prog-header">
                            <span class="prog-name">Lainnya</span>
                            <span class="prog-val">Rp 7,7 Jt</span>
                        </div>
                        <div class="prog-track"><div class="prog-fill" style="width:28%"></div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL TRANSAKSI -->
        <div class="card" style="margin-bottom:16px">
            <div class="card-header">
                <div>
                    <div class="card-title">Riwayat Transaksi</div>
                    <div class="card-subtitle">Menampilkan 10 dari 2.847 transaksi</div>
                </div>
                <div style="display:flex;gap:8px">
                    <select class="select-box" style="font-size:12px;padding:5px 10px">
                        <option>10 per halaman</option>
                        <option>25 per halaman</option>
                        <option>50 per halaman</option>
                    </select>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Waktu</th>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Diskon</th>
                            <th>Total Bayar</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050128</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">09:42 WIB</div></td>
                            <td><div class="item-name">Indomie Goreng</div><div class="item-sub">+2 item lainnya</div></td>
                            <td style="font-weight:600">5 pcs</td>
                            <td>Rp 15.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:var(--red)">Rp 15.000</td>
                            <td><span class="pill pill-green">Tunai</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050127</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">09:38 WIB</div></td>
                            <td><div class="item-name">Aqua Botol 600ml</div><div class="item-sub">1 item</div></td>
                            <td style="font-weight:600">12 pcs</td>
                            <td>Rp 48.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 2.000</td>
                            <td style="font-weight:700;color:var(--red)">Rp 46.000</td>
                            <td><span class="pill pill-orange">QRIS</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050126</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">09:21 WIB</div></td>
                            <td><div class="item-name">Susu Ultra 200ml</div><div class="item-sub">3 item</div></td>
                            <td style="font-weight:600">3 pcs</td>
                            <td>Rp 22.500</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:var(--red)">Rp 22.500</td>
                            <td><span class="pill pill-blue">Transfer</span></td>
                            <td><span class="pill pill-orange">Proses</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050125</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">09:05 WIB</div></td>
                            <td><div class="item-name">Mie Sedaap</div><div class="item-sub">1 item</div></td>
                            <td style="font-weight:600">8 pcs</td>
                            <td>Rp 24.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:#888">Rp 24.000</td>
                            <td><span class="pill pill-green">Tunai</span></td>
                            <td><span class="pill pill-red">Batal</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050124</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">08:57 WIB</div></td>
                            <td><div class="item-name">Teh Botol Sosro</div><div class="item-sub">+1 item lainnya</div></td>
                            <td style="font-weight:600">6 pcs</td>
                            <td>Rp 18.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 500</td>
                            <td style="font-weight:700;color:var(--red)">Rp 17.500</td>
                            <td><span class="pill pill-orange">QRIS</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050123</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">08:44 WIB</div></td>
                            <td><div class="item-name">Gula Pasir 1kg</div><div class="item-sub">1 item</div></td>
                            <td style="font-weight:600">2 pcs</td>
                            <td>Rp 29.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:var(--red)">Rp 29.000</td>
                            <td><span class="pill pill-green">Tunai</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050122</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">08:31 WIB</div></td>
                            <td><div class="item-name">Kopi Kapal Api</div><div class="item-sub">+4 item lainnya</div></td>
                            <td style="font-weight:600">10 pcs</td>
                            <td>Rp 55.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 5.000</td>
                            <td style="font-weight:700;color:var(--red)">Rp 50.000</td>
                            <td><span class="pill pill-blue">Transfer</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050121</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">08:20 WIB</div></td>
                            <td><div class="item-name">Snack Chitato</div><div class="item-sub">2 item</div></td>
                            <td style="font-weight:600">4 pcs</td>
                            <td>Rp 36.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:var(--red)">Rp 36.000</td>
                            <td><span class="pill pill-orange">QRIS</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050120</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">08:11 WIB</div></td>
                            <td><div class="item-name">Rokok Sampoerna</div><div class="item-sub">1 item</div></td>
                            <td style="font-weight:600">3 bks</td>
                            <td>Rp 75.000</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:var(--red)">Rp 75.000</td>
                            <td><span class="pill pill-green">Tunai</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                        <tr>
                            <td style="font-weight:700;color:var(--red)">#TRX-2025050119</td>
                            <td><div style="font-size:12.5px;font-weight:500">07 Mei 2025</div><div style="font-size:11px;color:var(--muted)">08:02 WIB</div></td>
                            <td><div class="item-name">Minyak Goreng Bimoli</div><div class="item-sub">1 item</div></td>
                            <td style="font-weight:600">1 ltr</td>
                            <td>Rp 18.500</td>
                            <td style="color:#2E7D32;font-weight:600">Rp 0</td>
                            <td style="font-weight:700;color:var(--red)">Rp 18.500</td>
                            <td><span class="pill pill-green">Tunai</span></td>
                            <td><span class="pill pill-green">Lunas</span></td>
                            <td><div class="action-btns"><div class="act-icon"><i class="ti ti-eye"></i></div><div class="act-icon"><i class="ti ti-printer"></i></div><div class="act-icon"><i class="ti ti-trash"></i></div></div></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <div class="pagination-info">Menampilkan 1–10 dari 2.847 transaksi</div>
                <div class="pagination-btns">
                    <button class="pg-btn"><i class="ti ti-chevron-left"></i></button>
                    <button class="pg-btn active">1</button>
                    <button class="pg-btn">2</button>
                    <button class="pg-btn">3</button>
                    <button class="pg-btn" style="font-size:11px;width:auto;padding:0 10px">...</button>
                    <button class="pg-btn">285</button>
                    <button class="pg-btn"><i class="ti ti-chevron-right"></i></button>
                </div>
            </div>
        </div>

    </div><!-- /content -->
</div><!-- /main -->

<script>
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.font.size   = 11;
Chart.defaults.color       = '#757575';

// ── Tab switch ──
function switchTab(el, id) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('show'));
    el.classList.add('active');
    document.getElementById('tab-'+id).classList.add('show');
}

// ── Chart Harian ──
const labels31 = Array.from({length:31},(_,i)=>(i+1)+'');
const dataHarian = labels31.map(()=> +(Math.random()*4+1.2).toFixed(2));
new Chart(document.getElementById('chartHarian'),{
    type:'bar',
    data:{
        labels:labels31,
        datasets:[{
            label:'Penjualan (Jt)',
            data:dataHarian,
            backgroundColor: dataHarian.map(v=> v>=4?'#D32F2F':'#FFCDD2'),
            borderRadius:5, borderSkipped:false
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:false},tooltip:{callbacks:{label:c=>'Rp '+c.raw+' Jt'}}},
        scales:{
            x:{grid:{display:false},ticks:{maxTicksLimit:16}},
            y:{grid:{color:'#FFF0F0'},ticks:{callback:v=>'Rp '+v+'Jt'}}
        }
    }
});

// ── Chart Mingguan ──
new Chart(document.getElementById('chartMingguan'),{
    type:'line',
    data:{
        labels:['Minggu 1','Minggu 2','Minggu 3','Minggu 4'],
        datasets:[{
            label:'Penjualan (Jt)',
            data:[18.2,22.6,24.1,19.7],
            borderColor:'#D32F2F',
            backgroundColor:'rgba(211,47,47,0.08)',
            borderWidth:2, pointRadius:5, pointHoverRadius:7,
            fill:true, tension:0.35
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:false}},
        scales:{
            x:{grid:{display:false}},
            y:{grid:{color:'#FFF0F0'},ticks:{callback:v=>'Rp '+v+'Jt'}}
        }
    }
});

// ── Chart Bulanan ──
const bulan=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
new Chart(document.getElementById('chartBulanan'),{
    type:'bar',
    data:{
        labels:bulan,
        datasets:[{
            label:'Penjualan (Jt)',
            data:[62,55,71,68,84,0,0,0,0,0,0,0],
            backgroundColor:bulan.map((_,i)=>i===4?'#D32F2F':i<5?'#EF9A9A':'#F5F5F5'),
            borderRadius:6, borderSkipped:false
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:false}},
        scales:{
            x:{grid:{display:false}},
            y:{grid:{color:'#FFF0F0'},ticks:{callback:v=>v?'Rp '+v+'Jt':''}}
        }
    }
});

// ── Donut Metode Bayar ──
new Chart(document.getElementById('chartBayar'),{
    type:'doughnut',
    data:{
        labels:['Tunai','QRIS','Transfer'],
        datasets:[{
            data:[58,27,15],
            backgroundColor:['#D32F2F','#FF6F00','#1565C0'],
            borderWidth:0, hoverOffset:8
        }]
    },
    options:{
        responsive:true, cutout:'70%',
        plugins:{
            legend:{display:false},
            tooltip:{callbacks:{label:c=>c.label+': '+c.raw+'%'}}
        }
    }
});
</script>

</body>
</html>
