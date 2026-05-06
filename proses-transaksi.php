<?php
include "koneksi.php";
function hitungDiskon($harga, $diskon) {
    $potongan = $harga * ($diskon / 100);
    return $harga - $potongan;
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $harga = mysqli_real_escape_string($conn, $_POST['harga'] ?? '');
    $diskon = mysqli_real_escape_string($conn, $_POST['diskon'] ?? '');
    $bayar = mysqli_real_escape_string($conn, $_POST['bayar'] ?? '');

    if ($harga === '' || $diskon === '' || $bayar === '') {
        echo "Semua field harus diisi.";
    } else {
        $total = hitungDiskon($harga, $diskon);
        $kembalian = hitungKembalian($bayar, $total);

        $sql = "INSERT INTO transaksi VALUES (NULL, NOW(), '$total', '$bayar', '$kembalian', '1')";
        if (!mysqli_query($conn, $sql)) {
            echo "Error: " . mysqli_error($conn);
        } else {
            echo "Total: Rp $total <br>";
            echo "Kembalian: Rp $kembalian";
        }
    }
}
?>
