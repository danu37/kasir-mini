<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Barang - Kasir Mini</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/barang.css">
  <link rel="stylesheet" href="assets/css/responsive.css">
</head>
<body>

<!-- ===== SIDEBAR ===== -->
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
  <a class="nav-item active" href="tampil-barang.php"><i class="ti ti-packages"></i>Barang</a>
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

<!-- ===== MAIN ===== -->
<div class="main">
  <div class="topbar">
    <div class="topbar-left">
      <h1>Data Barang</h1>
      <p>Kelola seluruh produk dan stok barang</p>
    </div>
    <div class="topbar-right">
      <div class="topbar-search"><i class="ti ti-search"></i>Cari...</div>
      <div class="notif-btn"><i class="ti ti-bell"></i><div class="notif-dot"></div></div>
    </div>
  </div>

  <div class="content">

    <!-- Summary Chips -->
    <div class="summary-chips">
      <div class="chip">
        <div class="chip-icon ci1"><i class="ti ti-packages"></i></div>
        <div class="chip-info"><div class="chip-val">24</div><div class="chip-lbl">Total Barang</div></div>
      </div>
      <div class="chip">
        <div class="chip-icon ci2"><i class="ti ti-circle-check"></i></div>
        <div class="chip-info"><div class="chip-val">18</div><div class="chip-lbl">Stok Tersedia</div></div>
      </div>
      <div class="chip">
        <div class="chip-icon ci3"><i class="ti ti-alert-triangle"></i></div>
        <div class="chip-info"><div class="chip-val">4</div><div class="chip-lbl">Stok Menipis</div></div>
      </div>
      <div class="chip">
        <div class="chip-icon" style="background:#FFEBEE"><i class="ti ti-ban" style="color:#C62828"></i></div>
        <div class="chip-info"><div class="chip-val">2</div><div class="chip-lbl">Stok Habis</div></div>
      </div>
    </div>

    <!-- Toolbar -->
    <div class="page-toolbar">
      <div class="toolbar-left">
        <div class="search-box">
          <i class="ti ti-search"></i>
          <input type="text" id="searchInput" placeholder="Cari nama barang..." oninput="filterTable()">
        </div>
        <select class="filter-select" id="filterKategori" onchange="filterTable()">
          <option value="">Semua Kategori</option>
          <option value="Makanan">Makanan</option>
          <option value="Minuman">Minuman</option>
          <option value="Snack">Snack</option>
          <option value="Bumbu">Bumbu</option>
        </select>
        <select class="filter-select" id="filterStok" onchange="filterTable()">
          <option value="">Semua Stok</option>
          <option value="tersedia">Tersedia</option>
          <option value="menipis">Menipis</option>
          <option value="habis">Habis</option>
        </select>
      </div>
      <button class="btn-tambah" onclick="bukaModal()">
        <i class="ti ti-plus"></i> Tambah Barang
      </button>
    </div>

    <!-- Table Card -->
    <div class="card">
      <div class="card-header">
        <span class="card-title">Daftar Barang</span>
        <span class="total-badge" id="totalBadge">24 barang</span>
      </div>
      <div class="table-wrap">
      <table id="tabelBarang">
        <thead>
          <tr>
            <th style="width:40px">No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Status</th>
            <th style="width:130px">Aksi</th>
          </tr>
        </thead>
        <tbody id="tableBody">
          <!-- Diisi oleh JS -->
        </tbody>
      </table>
      </div>
      <div class="pagination">
        <span class="page-info" id="pageInfo">Menampilkan 1–10 dari 24 barang</span>
        <div class="page-btns">
          <div class="page-btn active">1</div>
          <div class="page-btn">2</div>
          <div class="page-btn">3</div>
          <div class="page-btn"><i class="ti ti-chevron-right" style="font-size:13px"></i></div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ===== MODAL TAMBAH BARANG ===== -->
<div class="modal-overlay" id="modalOverlay" onclick="tutupModalOutside(event)">
  <div class="modal">
    <div class="modal-head">
      <div>
        <h2>Tambah Barang Baru</h2>
        <p>Isi form di bawah untuk menambah produk</p>
      </div>
      <button class="modal-close" onclick="tutupModal()"><i class="ti ti-x"></i></button>
    </div>
    <div class="modal-body">
      <form id="formBarang" method="POST" action="barang.php">
        <div class="form-grid">
          <div class="form-group full">
            <label>Nama Barang</label>
            <input type="text" name="nama" placeholder="Contoh: Indomie Goreng" required>
          </div>
          <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
              <option value="">-- Pilih --</option>
              <option value="Makanan">Makanan</option>
              <option value="Minuman">Minuman</option>
              <option value="Snack">Snack</option>
              <option value="Bumbu">Bumbu</option>
            </select>
          </div>
          <div class="form-group">
            <label>Stok Awal</label>
            <input type="number" name="stok" placeholder="0" min="0" required>
          </div>
          <div class="form-group">
            <label>Harga Beli (Rp)</label>
            <div class="input-prefix">
              <span>Rp</span>
              <input type="number" name="harga_beli" placeholder="0" min="0" required>
            </div>
          </div>
          <div class="form-group">
            <label>Harga Jual (Rp)</label>
            <div class="input-prefix">
              <span>Rp</span>
              <input type="number" name="harga_jual" placeholder="0" min="0" required>
            </div>
          </div>
          <div class="form-group full">
            <label>Deskripsi (Opsional)</label>
            <textarea name="deskripsi" placeholder="Keterangan tambahan tentang barang..."></textarea>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="tutupModal()">Batal</button>
      <button class="btn-save" onclick="document.getElementById('formBarang').submit()">
        <i class="ti ti-device-floppy"></i> Simpan Barang
      </button>
    </div>
  </div>
</div>

<script>
  // ===== DATA BARANG CONTOH =====
  const dataBarang = [
    {no:1,nama:'Indomie Goreng',sku:'MKN-001',kategori:'Makanan',hargaJual:3500,hargaBeli:2800,stok:120},
    {no:2,nama:'Aqua Botol 600ml',sku:'MIN-001',kategori:'Minuman',hargaJual:4000,hargaBeli:2500,stok:85},
    {no:3,nama:'Susu Ultra 250ml',sku:'MIN-002',kategori:'Minuman',hargaJual:5500,hargaBeli:4000,stok:0},
    {no:4,nama:'Gula Pasir 1kg',sku:'BMB-001',kategori:'Bumbu',hargaJual:14000,hargaBeli:12000,stok:3},
    {no:5,nama:'Mie Sedaap Goreng',sku:'MKN-002',kategori:'Makanan',hargaJual:3500,hargaBeli:2800,stok:55},
    {no:6,nama:'Teh Botol Sosro',sku:'MIN-003',kategori:'Minuman',hargaJual:5000,hargaBeli:3500,stok:40},
    {no:7,nama:'Chitato Original',sku:'SNK-001',kategori:'Snack',hargaJual:12000,hargaBeli:9000,stok:5},
    {no:8,nama:'Kecap Manis ABC',sku:'BMB-002',kategori:'Bumbu',hargaJual:8500,hargaBeli:6500,stok:18},
    {no:9,nama:'Pocari Sweat 500ml',sku:'MIN-004',kategori:'Minuman',hargaJual:8000,hargaBeli:6000,stok:22},
    {no:10,nama:'Oreo Original',sku:'SNK-002',kategori:'Snack',hargaJual:9500,hargaBeli:7000,stok:0},
    {no:11,nama:'Beras 5kg',sku:'MKN-003',kategori:'Makanan',hargaJual:65000,hargaBeli:58000,stok:12},
    {no:12,nama:'Minyak Goreng 1L',sku:'BMB-003',kategori:'Bumbu',hargaJual:18000,hargaBeli:15000,stok:8},
  ];

  function formatRp(n){return 'Rp '+n.toLocaleString('id-ID')}

  function statusStok(stok){
    if(stok===0) return '<span class="pill pill-red">Habis</span>';
    if(stok<=5) return '<span class="pill pill-orange">Menipis</span>';
    return '<span class="pill pill-green">Tersedia</span>';
  }

  function catBadge(k){
    const map={Makanan:'cat-makanan',Minuman:'cat-minuman',Snack:'cat-snack',Bumbu:'cat-bumbu'};
    return `<span class="cat-badge ${map[k]||''}">${k}</span>`;
  }

  function stokClass(stok){
    if(stok===0) return 'stok-num stok-empty';
    if(stok<=5) return 'stok-num stok-warn';
    return 'stok-num';
  }

  function renderTable(data){
    const tbody = document.getElementById('tableBody');
    if(data.length===0){
      tbody.innerHTML = `<tr><td colspan="8"><div class="empty-state"><i class="ti ti-inbox"></i><p>Tidak ada barang ditemukan</p></div></td></tr>`;
      document.getElementById('totalBadge').textContent = '0 barang';
      return;
    }
    tbody.innerHTML = data.map((b,i)=>`
      <tr>
        <td style="color:var(--muted);text-align:center">${i+1}</td>
        <td>
          <div class="item-name">${b.nama}</div>
          <div class="item-sku">${b.sku}</div>
        </td>
        <td>${catBadge(b.kategori)}</td>
        <td class="harga">${formatRp(b.hargaJual)}</td>
        <td style="color:var(--muted)">${formatRp(b.hargaBeli)}</td>
        <td><span class="${stokClass(b.stok)}">${b.stok}</span> <span style="font-size:11px;color:var(--muted)">pcs</span></td>
        <td>${statusStok(b.stok)}</td>
        <td>
          <div class="action-btns">
            <button class="btn-edit"><i class="ti ti-edit"></i>Edit</button>
            <button class="btn-delete" onclick="hapusBarang(${b.no})"><i class="ti ti-trash"></i>Hapus</button>
          </div>
        </td>
      </tr>
    `).join('');
    document.getElementById('totalBadge').textContent = data.length+' barang';
  }

  function filterTable(){
    const q = document.getElementById('searchInput').value.toLowerCase();
    const kat = document.getElementById('filterKategori').value;
    const stokF = document.getElementById('filterStok').value;
    const hasil = dataBarang.filter(b=>{
      const cocokNama = b.nama.toLowerCase().includes(q);
      const cocokKat = kat==='' || b.kategori===kat;
      let cocokStok = true;
      if(stokF==='tersedia') cocokStok = b.stok>5;
      else if(stokF==='menipis') cocokStok = b.stok>0&&b.stok<=5;
      else if(stokF==='habis') cocokStok = b.stok===0;
      return cocokNama&&cocokKat&&cocokStok;
    });
    renderTable(hasil);
  }

  function hapusBarang(no){
    if(confirm('Yakin ingin menghapus barang ini?')){
      const idx = dataBarang.findIndex(b=>b.no===no);
      if(idx>-1) dataBarang.splice(idx,1);
      filterTable();
    }
  }

  function bukaModal(){
    document.getElementById('modalOverlay').classList.add('show');
  }
  function tutupModal(){
    document.getElementById('modalOverlay').classList.remove('show');
  }
  function tutupModalOutside(e){
    if(e.target===document.getElementById('modalOverlay')) tutupModal();
  }

  // Render awal
  renderTable(dataBarang);
</script>

</body>
</html>
