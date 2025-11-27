<?php
class Student {
    private $conn;
    private $table_name = "students";

    public $nis;
    public $nama;
    public $gender;
    public $alamat;
    public $tanggal_lahir;
    public $foto;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create student
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nis=:nis, nama=:nama, gender=:gender, alamat=:alamat, 
                      tanggal_lahir=:tanggal_lahir, foto=:foto";
        
        $stmt = $this->conn->prepare($query);

        $this->nis = htmlspecialchars(strip_tags($this->nis));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->gender = htmlspecialchars(strip_tags($this->gender));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->tanggal_lahir = htmlspecialchars(strip_tags($this->tanggal_lahir));
        $this->foto = htmlspecialchars(strip_tags($this->foto));

        $stmt->bindParam(":nis", $this->nis);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":tanggal_lahir", $this->tanggal_lahir);
        $stmt->bindParam(":foto", $this->foto);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Get all students
    public function read() {
        $query = "SELECT nis, nama, gender, alamat, tanggal_lahir, foto 
                  FROM " . $this->table_name . " 
                  ORDER BY nama ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Get single student
    public function readOne() {
        $query = "SELECT nis, nama, gender, alamat, tanggal_lahir, foto 
                  FROM " . $this->table_name . " 
                  WHERE nis = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->nis);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->nama = $row['nama'];
            $this->gender = $row['gender'];
            $this->alamat = $row['alamat'];
            $this->tanggal_lahir = $row['tanggal_lahir'];
            $this->foto = $row['foto'];
            return true;
        }
        return false;
    }

    // Update student
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET nama = :nama, gender = :gender, alamat = :alamat, 
                      tanggal_lahir = :tanggal_lahir, foto = :foto
                  WHERE nis = :nis";

        $stmt = $this->conn->prepare($query);

        $this->nis = htmlspecialchars(strip_tags($this->nis));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->gender = htmlspecialchars(strip_tags($this->gender));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->tanggal_lahir = htmlspecialchars(strip_tags($this->tanggal_lahir));
        $this->foto = htmlspecialchars(strip_tags($this->foto));

        $stmt->bindParam(":nis", $this->nis);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":gender", $this->gender);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":tanggal_lahir", $this->tanggal_lahir);
        $stmt->bindParam(":foto", $this->foto);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete student
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE nis = ?";
        
        $stmt = $this->conn->prepare($query);
        $this->nis = htmlspecialchars(strip_tags($this->nis));
        $stmt->bindParam(1, $this->nis);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>