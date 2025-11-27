<?php
class Transaction {
    private $conn;
    private $table_name = "transaction";

    public $id;
    public $id_product;
    public $jumlah_beli;
    public $total;
    public $bayar;
    public $kembalian;
    public $tanggal_transaksi;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create transaction
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET id_product=:id_product, jumlah_beli=:jumlah_beli, 
                      total=:total, bayar=:bayar, kembalian=:kembalian, 
                      tanggal_transaksi=:tanggal_transaksi";
        
        $stmt = $this->conn->prepare($query);

        $this->id_product = htmlspecialchars(strip_tags($this->id_product));
        $this->jumlah_beli = htmlspecialchars(strip_tags($this->jumlah_beli));
        $this->total = htmlspecialchars(strip_tags($this->total));
        $this->bayar = htmlspecialchars(strip_tags($this->bayar));
        $this->kembalian = htmlspecialchars(strip_tags($this->kembalian));
        $this->tanggal_transaksi = htmlspecialchars(strip_tags($this->tanggal_transaksi));

        $stmt->bindParam(":id_product", $this->id_product);
        $stmt->bindParam(":jumlah_beli", $this->jumlah_beli);
        $stmt->bindParam(":total", $this->total);
        $stmt->bindParam(":bayar", $this->bayar);
        $stmt->bindParam(":kembalian", $this->kembalian);
        $stmt->bindParam(":tanggal_transaksi", $this->tanggal_transaksi);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Get all transactions with product name
    public function read() {
        $query = "SELECT t.*, p.nama as product_name 
                  FROM " . $this->table_name . " t
                  LEFT JOIN product p ON t.id_product = p.id
                  ORDER BY t.tanggal_transaksi DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>