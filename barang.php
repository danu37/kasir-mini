<?php
include "koneksi.php";
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $harga = mysqli_real_escape_string($conn, $_POST['harga'] ?? '');
    $stok = mysqli_real_escape_string($conn, $_POST['stok'] ?? '');

    if ($nama === '' || $harga === '' || $stok === '') {
        $message = 'Lengkapi semua field.';
    } else {
        $sql = "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', '$harga', '$stok')";
        if (mysqli_query($conn, $sql)) {
            $message = 'Barang berhasil disimpan.';
        } else {
            $message = 'Error: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Tambah Barang</h1>
        <?php if ($message !== ''): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="POST">
            <label>
                Nama
                <input type="text" name="nama" required>
            </label>
            <label>
                Harga
                <input type="number" name="harga" required>
            </label>
            <label>
                Stok
                <input type="number" name="stok" required>
            </label>
            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>
