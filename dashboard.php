<?php 
include 'database.php';
include 'produk.php';
include 'transaksi.php';

$db = new database();
$conn = $db->connect();

$produk = new produk($conn);
$transaksi = new transaksi($conn);

echo "<h2>Dashboard Inventaris Retail</h2>";

$produk->tampilProduk();
?>