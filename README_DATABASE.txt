════════════════════════════════════════════════════════════
  KASIR MINI - PANDUAN SETUP DATABASE
════════════════════════════════════════════════════════════

📁 FILE-FILE DATABASE:
├── database/kasir_mini.sql ........... File SQL database lengkap
├── config.php ....................... Konfigurasi database + helper functions
├── koneksi.php ...................... File koneksi (sudah diupdate)
├── test-koneksi.php ................. Tool untuk test koneksi
└── SETUP_DATABASE.md ................ Dokumentasi lengkap

════════════════════════════════════════════════════════════
🚀 SETUP CEPAT:
════════════════════════════════════════════════════════════

1. IMPORT DATABASE:
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Login dengan username: root (password kosong)
   - Klik Import
   - Pilih file: database/kasir_mini.sql
   - Klik Go/Import

2. TEST KONEKSI:
   - Buka browser: http://localhost/kasir-mini/test-koneksi.php
   - Jika tampil status ✅ BERHASIL, database sudah siap

3. LOGIN APLIKASI:
   - Buka: http://localhost/kasir-mini/login.php
   - Username: admin (atau kasir1)
   - Password: 12345

════════════════════════════════════════════════════════════
🔐 DATA LOGIN DEFAULT:
════════════════════════════════════════════════════════════

ADMIN:
  Username: admin
  Password: 12345

KASIR:
  Username: kasir1
  Password: 12345
  
  Username: kasir2
  Password: 12345

⚠️  GANTI PASSWORD INI UNTUK PRODUCTION!

════════════════════════════════════════════════════════════
📊 TABEL DATABASE:
════════════════════════════════════════════════════════════

1. users ..................... Data pengguna (admin, kasir)
2. barang .................... Data barang/produk
3. transaksi ................. Riwayat transaksi penjualan
4. detail_transaksi .......... Detail item dalam transaksi
5. kategori_barang ........... Kategori produk

════════════════════════════════════════════════════════════
🔧 KONFIGURASI DATABASE:
════════════════════════════════════════════════════════════

Edit file: config.php

Host: localhost
User: root
Pass: (kosong)
DB: kasir_mini
Port: 3306
Timezone: Asia/Jakarta

Jika menggunakan password, ubah baris:
  define('DB_PASS', 'your_password_here');

════════════════════════════════════════════════════════════
✅ HELPER FUNCTIONS (di config.php):
════════════════════════════════════════════════════════════

executeQuery($query)      - Jalankan SELECT query
executeStatement($query)  - Jalankan INSERT/UPDATE/DELETE
sanitize($input)          - Amankan input dari SQL injection
fetchOne($query)          - Ambil 1 baris hasil
fetchAll($query)          - Ambil semua hasil
getLastInsertId()         - Ambil ID terakhir
countRows($query)         - Hitung jumlah baris
getLastError()            - Ambil pesan error

Contoh penggunaan:
  $users = fetchAll("SELECT * FROM users");
  $data = fetchOne("SELECT * FROM barang WHERE id = 1");

════════════════════════════════════════════════════════════
📝 SAMPLE DATA:
════════════════════════════════════════════════════════════

Database sudah dilengkapi dengan:
✓ 3 user (1 admin + 2 kasir)
✓ 10 produk sample
✓ Siap untuk transaksi

════════════════════════════════════════════════════════════
🆘 TROUBLESHOOTING:
════════════════════════════════════════════════════════════

MASALAH: Koneksi Gagal
SOLUSI: Pastikan MySQL running dan config.php benar

MASALAH: Tabel tidak ditemukan
SOLUSI: Pastikan file SQL sudah di-import

MASALAH: Character encoding error
SOLUSI: Database sudah menggunakan UTF-8mb4

════════════════════════════════════════════════════════════
📞 TESTING TOOLS:
════════════════════════════════════════════════════════════

- test-koneksi.php ............. Cek status koneksi database
- phpMyAdmin .................... http://localhost/phpmyadmin

════════════════════════════════════════════════════════════

Untuk dokumentasi lengkap, lihat file: SETUP_DATABASE.md

Last Updated: May 8, 2026
Version: 1.0.0
