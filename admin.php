<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kasir Mini</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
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
        <a class="nav-item active" href="admin.php"><i class="ti ti-layout-dashboard"></i>Dashboard</a>
        <a class="nav-item" href="kasir.php"><i class="ti ti-cash-register"></i>Kasir <span class="nav-badge">Live</span></a>
        <a class="nav-item" href="barang.php"><i class="ti ti-packages"></i>Barang</a>
        <a class="nav-item" href="transaksi.php"><i class="ti ti-receipt"></i>Transaksi</a>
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

    <div class="main">
        <div class="topbar">
            <div class="topbar-left">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang kembali, Administrator!</p>
            </div>
            <div class="topbar-right">
                <div class="topbar-search"><i class="ti ti-search"></i>Cari...</div>
                <div class="notif-btn">
                    <i class="ti ti-bell"></i>
                    <div class="notif-dot"></div>
                </div>
                <div class="topbar-divider"></div>
                <a href="profile.php"">
                <div class="topbar-profile">
                    <div class="topbar-av-+atar">AD</div>
                    <div class="topbar-profile-info">
                        <span class="topbar-profile-name">Administrator</span>
                        <span class="topbar-profile-role">Super Admin</span>
                    </div>
                </div>
                </a>
            </div>
        </div>

        <div class="content">
            <div class="stats-grid">
                <div class="stat-card c1">
                    <div class="stat-icon ic1"><i class="ti ti-currency-dollar"></i></div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">Rp 4,8 Jt</div>
                    <div class="stat-change up"><i class="ti ti-trending-up"></i>+12% dari kemarin</div>
                </div>
                <div class="stat-card c2">
                    <div class="stat-icon ic2"><i class="ti ti-shopping-cart"></i></div>
                    <div class="stat-label">Transaksi Hari Ini</div>
                    <div class="stat-value">128</div>
                    <div class="stat-change up"><i class="ti ti-trending-up"></i>+8 transaksi</div>
                </div>
                <div class="stat-card c3">
                    <div class="stat-icon ic3"><i class="ti ti-packages"></i></div>
                    <div class="stat-label">Total Barang</div>
                    <div class="stat-value">342</div>
                    <div class="stat-change down"><i class="ti ti-trending-down"></i>5 stok habis</div>
                </div>
                <div class="stat-card c4">
                    <div class="stat-icon ic4"><i class="ti ti-users"></i></div>
                    <div class="stat-label">Pelanggan</div>
                    <div class="stat-value">57</div>
                    <div class="stat-change up"><i class="ti ti-trending-up"></i>+3 baru</div>
                </div>
            </div>

            <div class="grid-2">
                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Transaksi Terbaru</span>
                        <a class="card-action" href="tampil-transaksi.php">Lihat semua <i class="ti ti-arrow-right"></i></a>
                    </div>
                    <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Waktu</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="item-name">Indomie Goreng</div>
                                    <div class="item-sub">×5 pcs</div>
                                </td>
                                <td style="color:var(--muted);font-size:12px">09:42</td>
                                <td style="font-weight:600;color:var(--red)">Rp 15.000</td>
                                <td><span class="pill pill-green">Lunas</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="item-name">Aqua Botol</div>
                                    <div class="item-sub">×12 pcs</div>
                                </td>
                                <td style="color:var(--muted);font-size:12px">09:38</td>
                                <td style="font-weight:600;color:var(--red)">Rp 48.000</td>
                                <td><span class="pill pill-green">Lunas</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="item-name">Susu Ultra</div>
                                    <div class="item-sub">×3 pcs</div>
                                </td>
                                <td style="color:var(--muted);font-size:12px">09:21</td>
                                <td style="font-weight:600;color:var(--red)">Rp 22.500</td>
                                <td><span class="pill pill-orange">Proses</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="item-name">Mie Sedaap</div>
                                    <div class="item-sub">×8 pcs</div>
                                </td>
                                <td style="color:var(--muted);font-size:12px">09:05</td>
                                <td style="font-weight:600;color:var(--red)">Rp 24.000</td>
                                <td><span class="pill pill-red">Batal</span></td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <span class="card-title">Aksi Cepat</span>
                    </div>
                    <div class="quick-actions">
                        <a class="qa-btn" href="kasir.php">
                            <div class="qa-icon ic1"><i class="ti ti-cash-register"></i></div>
                            <div>
                                <div class="qa-label">Buka Kasir</div>
                                <div class="qa-desc">Mulai transaksi</div>
                            </div>
                        </a>
                        <a class="qa-btn" href="barang.php">
                            <div class="qa-icon ic2"><i class="ti ti-plus"></i></div>
                            <div>
                                <div class="qa-label">Tambah Barang</div>
                                <div class="qa-desc">Input produk baru</div>
                            </div>
                        </a>
                        <a class="qa-btn" href="tampil-barang.php">
                            <div class="qa-icon ic3"><i class="ti ti-eye"></i></div>
                            <div>
                                <div class="qa-label">Lihat Barang</div>
                                <div class="qa-desc">Kelola stok</div>
                            </div>
                        </a>
                        <a class="qa-btn" href="transaksi.php">
                            <div class="qa-icon ic4"><i class="ti ti-file-text"></i></div>
                            <div>
                                <div class="qa-label">Laporan</div>
                                <div class="qa-desc">Rekap harian</div>
                            </div>
                        </a>
                    </div>

                    <div class="card-header" style="border-top:1px solid var(--border)">
                        <span class="card-title">Penjualan Mingguan</span>
                    </div>
                    <div class="bar-chart">
                        <div class="bar-row"><span class="bar-day">Sen</span>
                            <div class="bar-track"><div class="bar-fill" style="width:72%"></div></div>
                            <span class="bar-val">Rp 3,6Jt</span>
                        </div>
                        <div class="bar-row"><span class="bar-day">Sel</span>
                            <div class="bar-track"><div class="bar-fill" style="width:55%"></div></div>
                            <span class="bar-val">Rp 2,8Jt</span>
                        </div>
                        <div class="bar-row"><span class="bar-day">Rab</span>
                            <div class="bar-track"><div class="bar-fill" style="width:90%"></div></div>
                            <span class="bar-val">Rp 4,8Jt</span>
                        </div>
                        <div class="bar-row"><span class="bar-day">Kam</span>
                            <div class="bar-track"><div class="bar-fill" style="width:40%"></div></div>
                            <span class="bar-val">Rp 2,0Jt</span>
                        </div>
                        <div class="bar-row"><span class="bar-day">Jum</span>
                            <div class="bar-track"><div class="bar-fill" style="width:65%"></div></div>
                            <span class="bar-val">Rp 3,2Jt</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Aktivitas Terkini</span>
                    <a class="card-action" href="tampil-transaksi.php">Lihat semua <i class="ti ti-arrow-right"></i></a>
                </div>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="act-dot" style="background:#2E7D32"></div>
                        <div class="act-info">
                            <div class="act-title">Transaksi berhasil — 5 item</div>
                            <div class="act-time">2 menit lalu</div>
                        </div>
                        <div class="act-amount">+Rp 45.000</div>
                    </div>
                    <div class="activity-item">
                        <div class="act-dot" style="background:#1565C0"></div>
                        <div class="act-info">
                            <div class="act-title">Barang baru ditambahkan: Teh Botol Sosro</div>
                            <div class="act-time">15 menit lalu</div>
                        </div>
                        <div class="act-amount" style="color:var(--muted)">Stok: 50</div>
                    </div>
                    <div class="activity-item">
                        <div class="act-dot" style="background:#E65100"></div>
                        <div class="act-info">
                            <div class="act-title">Stok hampir habis — Gula Pasir (sisa 3)</div>
                            <div class="act-time">32 menit lalu</div>
                        </div>
                        <div class="act-amount" style="color:#E65100">Peringatan</div>
                    </div>
                    <div class="activity-item">
                        <div class="act-dot" style="background:#C62828"></div>
                        <div class="act-info">
                            <div class="act-title">Transaksi dibatalkan oleh kasir</div>
                            <div class="act-time">1 jam lalu</div>
                        </div>
                        <div class="act-amount" style="color:#888">-Rp 12.000</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
