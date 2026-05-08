<?php 
    class transaksi {
        private $conn;

        public function __construct($database) {
            $this->conn = $database;
        }

        public function transaksiKeluar($id_produk, $jumlah) {

            $cek = $this->conn->query (
                "SELECT stok FROM produk WHERE id = $id_produk"
            );

            $data = $cek->fetch_assoc();

            if ($jumlah > $data['stok']) {
                echo "Stok tidak mencukupi.";
                return;
            }

            $update = "UPDATE produk SET stok = stok - $jumlah WHERE id = $id_produk";

            $this->conn->query($update);

            $insert = "INSERT INTO transaksi(id_produk, jumlah) VALUES($id_produk, $jumlah)";

            $this->conn->query($insert);

            echo "Transaksi berhasil.";
        }
    }
?>