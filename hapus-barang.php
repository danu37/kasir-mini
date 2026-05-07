<?php
include "koneksi.php";

// Validasi parameter id dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: tampil-barang.php");
    exit;
}

// Hapus data barang berdasarkan id
$stmt = mysqli_prepare($conn, "DELETE FROM barang WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Kembali ke halaman daftar barang tanpa ubah tampilan
header("Location: tampil-barang.php");
exit;
?>
