<?php 
class produk {
    protected $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    public function tambahProduk($nama, $jenis, $harga, $stok) {

        if ($stok < 0 || $harga < 0) {
            echo "input tidak valid";
            return;
        }

        $query = "INSERT INTO produk (nama_produk, jenis_produk, harga, stok) VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssdi", $nama, $jenis, $harga, $stok);

        if ($stmt->execute()) {
            echo "Produk berhasil ditambahkan <br>";
        }
    }

    public function tampilProduk() {
        $query = "SELECT * FROM produk";
        $result = $this->conn->query($query);

        while ($row = $result->fetch_assoc()) {
            echo "id = " . $row['id'] . "<br>";
            echo "nama = " . $row['nama_produk'] . "<br>";
            echo "jenis = " . $row['jenis_produk'] . "<br>";
            echo "harga = " . $row['harga'] . "<br>";
            echo "stok = " . $row['stok'] . "<br>";

            if ($row['stok'] < 5) {
                echo "<b>Stok Menipis!</b><br>";
            }

            echo "<hr>";
        }
    }
}
?>