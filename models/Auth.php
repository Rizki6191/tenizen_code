<?php
class Auth {
    private $conn;
    private $table_name = "users";

    public $email;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Login user
    public function login() {
        $query = "SELECT id, username, email, password 
                  FROM " . $this->table_name . " 
                  WHERE email = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify password
            if(password_verify($this->password, $row['password'])) {
                return [
                    'id' => $row['id'],
                    'username' => $row['username'],
                    'email' => $row['email']
                ];
            }
        }
        return false;
    }

    // Generate token
    public function generateToken($user_id) {
        $token = bin2hex(random_bytes(32));
        $expiry = time() + (24 * 60 * 60);
        return [
            'token' => $token,
            'expiry' => $expiry
        ];
    }
}
?>