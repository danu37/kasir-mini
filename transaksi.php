<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Transaksi</h1>
        <p>Masukkan harga, diskon, dan nominal bayar untuk memproses transaksi.</p>
        <form method="POST" action="proses-transaksi.php">
            <label>
                Harga
                <input type="number" name="harga" required>
            </label>
            <label>
                Diskon (%)
                <input type="number" name="diskon" required>
            </label>
            <label>
                Bayar
                <input type="number" name="bayar" required>
            </label>
            <button type="submit">Proses</button>
        </form>
    </div>
</body>
</html>
