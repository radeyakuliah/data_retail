<?php 
class database {
    private $host = "localhost";
    private $dbname = "data_retail";
    private $username = "root";
    private $password = "";

    public $conn;

    public function connect() {
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Gagal terhubung: " . $this->conn->connect_error);
        }

        return $this->conn;
    }
}
?>

