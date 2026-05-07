<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Kasir Mini</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>Data Barang</h1>
            <div class="nav">
                <a class="button-link" href="barang.php">Tambah Barang</a>
                <a class="button-link" href="admin.php">Kembali ke Admin</a>
            </div>
        </div>
        <ul class="list">
            <?php
            $data = mysqli_query($conn, "SELECT * FROM barang");
            while ($d = mysqli_fetch_array($data)) {
                echo '<li class="card">';
                echo '<strong>' . htmlspecialchars($d['nama_barang']) . '</strong>';
                echo '<div>Rp ' . number_format($d['harga'], 0, ',', '.') . ' | Stok: ' . htmlspecialchars($d['stok']) . '</div>';
                echo '<div class="card-actions"><a class="button-link" href="hapus-barang.php?id=' . $d['id'] . '">Hapus</a></div>';
                echo '</li>';
            }
            ?>
        </ul>
    </div>
</body>
</html>
