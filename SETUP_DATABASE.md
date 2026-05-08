# Panduan Setup Database Kasir Mini

## 📋 Persyaratan
- MySQL Server (versi 5.7 atau lebih tinggi)
- phpMyAdmin atau MySQL Client
- Server Web (Apache/Nginx)
- PHP 7.4 atau lebih tinggi

---

## 🚀 Langkah-Langkah Setup Database

### 1. Buka phpMyAdmin
- Buka browser Anda
- Akses `http://localhost/phpmyadmin`
- Login dengan username `root` (password kosong jika belum diset)

### 2. Import File SQL
**Cara 1: Menggunakan phpMyAdmin**
- Klik tab **Import**
- Pilih file `database/kasir_mini.sql`
- Klik tombol **Go** atau **Import**
- Tunggu hingga proses selesai

**Cara 2: Menggunakan MySQL Client**
```bash
mysql -u root -p < database/kasir_mini.sql
```
(Tekan Enter jika password kosong)

**Cara 3: Menggunakan Terminal/Command Prompt**
```bash
# Windows
cd c:\laragon\www\kasir-mini
mysql -u root kasir_mini < database/kasir_mini.sql

# Linux/Mac
mysql -u root -p kasir_mini < database/kasir_mini.sql
```

### 3. Verifikasi Database
Jalankan query ini di phpMyAdmin:
```sql
USE kasir_mini;
SHOW TABLES;
```

Seharusnya menampilkan tabel-tabel berikut:
- users
- barang
- transaksi
- detail_transaksi
- kategori_barang

---

## 🔐 Data Login Default

Setelah database berhasil dibuat, Anda dapat login dengan akun berikut:

| Username | Password | Role  | Nama Lengkap        |
|----------|----------|-------|---------------------|
| admin    | 12345    | admin | Administrator       |
| kasir1   | 12345    | kasir | Kasir Pertama       |
| kasir2   | 12345    | kasir | Kasir Kedua         |

**⚠️ PERHATIAN:** Ganti password ini untuk keamanan dalam production!

---

## 📦 Struktur Tabel

### Tabel: users
```
id (INT, PRIMARY KEY, AUTO_INCREMENT)
username (VARCHAR 100, UNIQUE)
password (VARCHAR 255)
role (ENUM: admin, kasir)
nama_lengkap (VARCHAR 150)
email (VARCHAR 100)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

### Tabel: barang
```
id (INT, PRIMARY KEY, AUTO_INCREMENT)
nama_barang (VARCHAR 200)
harga (INT)
stok (INT)
sku (VARCHAR 100, UNIQUE)
deskripsi (TEXT)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

### Tabel: transaksi
```
id (INT, PRIMARY KEY, AUTO_INCREMENT)
tanggal (DATETIME)
total (INT)
bayar (INT)
kembalian (INT)
user_id (INT, FOREIGN KEY)
status (ENUM: completed, pending, cancelled)
catatan (TEXT)
created_at (TIMESTAMP)
```

### Tabel: detail_transaksi
```
id (INT, PRIMARY KEY, AUTO_INCREMENT)
transaksi_id (INT, FOREIGN KEY)
barang_id (INT, FOREIGN KEY)
jumlah (INT)
harga_satuan (INT)
subtotal (INT)
diskon (INT)
created_at (TIMESTAMP)
```

### Tabel: kategori_barang
```
id (INT, PRIMARY KEY, AUTO_INCREMENT)
nama_kategori (VARCHAR 100, UNIQUE)
deskripsi (TEXT)
created_at (TIMESTAMP)
```

---

## 🔧 Konfigurasi Koneksi

File konfigurasi database ada di: `config.php`

**Parameter Konfigurasi:**
```php
DB_HOST     = localhost
DB_USER     = root
DB_PASS     = (kosong)
DB_NAME     = kasir_mini
DB_PORT     = 3306
APP_TIMEZONE = Asia/Jakarta
```

Jika Anda perlu mengubah konfigurasi (misalnya password database), edit file `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password_here'); // Ubah di sini
define('DB_NAME', 'kasir_mini');
```

---

## 📝 Helper Functions yang Tersedia

File `config.php` menyediakan beberapa helper functions:

```php
// Menjalankan query SELECT
$result = executeQuery("SELECT * FROM barang");

// Menjalankan query INSERT/UPDATE/DELETE
executeStatement("INSERT INTO barang VALUES (...)");

// Mengamankan input dari SQL Injection
$aman = sanitize($input);

// Mengambil satu baris hasil
$data = fetchOne("SELECT * FROM users WHERE id = 1");

// Mengambil semua hasil
$daftar = fetchAll("SELECT * FROM barang");

// Mendapatkan ID terakhir yang di-insert
$id = getLastInsertId();

// Menghitung jumlah baris
$count = countRows("SELECT * FROM transaksi");

// Mendapatkan pesan error
$error = getLastError();
```

---

## ✅ Testing Koneksi

Buat file `test-koneksi.php` di root folder dengan isi:

```php
<?php
require_once 'config.php';

echo "<h2>Status Koneksi Database</h2>";

// Test koneksi
if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Koneksi Gagal: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ Koneksi Berhasil!</p>";
    
    // Test query
    $result = executeQuery("SELECT COUNT(*) as total FROM users");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p>Total Users: " . $row['total'] . "</p>";
    }
    
    // Tampilkan versi MySQL
    $version = fetchOne("SELECT VERSION() as version");
    if ($version) {
        echo "<p>MySQL Version: " . $version['version'] . "</p>";
    }
}

$conn->close();
?>
```

Akses di browser: `http://localhost/kasir-mini/test-koneksi.php`

---

## 🆘 Troubleshooting

### Problem: Koneksi database gagal
**Solusi:**
- Pastikan MySQL Server sudah berjalan
- Periksa konfigurasi di `config.php`
- Verifikasi username dan password database

### Problem: Tabel tidak ditemukan
**Solusi:**
- Pastikan database `kasir_mini` sudah dibuat
- Pastikan file SQL sudah di-import dengan benar
- Jalankan `SHOW TABLES;` di phpMyAdmin untuk verifikasi

### Problem: Character encoding error
**Solusi:**
- File SQL sudah menggunakan UTF-8mb4
- Pastikan konfigurasi MySQL sudah benar
- Lakukan import ulang jika diperlukan

---

## 📞 Support

Jika ada masalah atau pertanyaan, silakan hubungi administrator sistem.

---

**Last Updated:** May 8, 2026
**Version:** 1.0.0
