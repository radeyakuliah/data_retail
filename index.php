<?php 
include 'database.php';
include 'produk.php';
include 'transaksi.php';

$db = new database();
$conn = $db->connect();

$produk = new produk($conn);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $produk->tambahProduk($nama, $jenis, $harga, $stok);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Retail</title>
</head>
<body>
    <a href="dashboard.php">Dasboard Inventaris Retail</a>
    <h2>Input Produk</h2>

    <form method="POST">
        <label>Nama Produk</label>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Produk</label>
        <select name="jenis">
            <option value="Laptop">Laptop</option>
            <option value="Smartphone">Smartphone</option>
        </select><br><br>

        <label>Harga</label>
        <input type="number" name="harga" required><br><br>

        <label>Stok</label>
        <input type="number" name="stok" required><br><br>

        <button type="submit" name="submit">
            Tambah Produk
        </button>

        </form>

        <hr>

        <h2>Data Produk</h2>

    <?php
        $produk->tampilProduk();
    ?>

    </form>
</body>
</html>