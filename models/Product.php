<?php
class Product {
    private $conn;
    private $table_name = "product";

    public $id;
    public $nama;
    public $jumlah;
    public $harga;
    public $barcode;
    public $tanggal;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create product
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nama=:nama, jumlah=:jumlah, harga=:harga, 
                      barcode=:barcode, tanggal=:tanggal";
        
        $stmt = $this->conn->prepare($query);

        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->jumlah = htmlspecialchars(strip_tags($this->jumlah));
        $this->harga = htmlspecialchars(strip_tags($this->harga));
        $this->barcode = htmlspecialchars(strip_tags($this->barcode));
        $this->tanggal = htmlspecialchars(strip_tags($this->tanggal));

        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jumlah", $this->jumlah);
        $stmt->bindParam(":harga", $this->harga);
        $stmt->bindParam(":barcode", $this->barcode);
        $stmt->bindParam(":tanggal", $this->tanggal);

        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    // Get all products
    public function read() {
        $query = "SELECT id, nama, jumlah, harga, barcode, tanggal 
                  FROM " . $this->table_name . " 
                  ORDER BY nama ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Update product
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET nama = :nama, jumlah = :jumlah, harga = :harga, 
                      barcode = :barcode, tanggal = :tanggal
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->jumlah = htmlspecialchars(strip_tags($this->jumlah));
        $this->harga = htmlspecialchars(strip_tags($this->harga));
        $this->barcode = htmlspecialchars(strip_tags($this->barcode));
        $this->tanggal = htmlspecialchars(strip_tags($this->tanggal));

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":jumlah", $this->jumlah);
        $stmt->bindParam(":harga", $this->harga);
        $stmt->bindParam(":barcode", $this->barcode);
        $stmt->bindParam(":tanggal", $this->tanggal);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete product
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>