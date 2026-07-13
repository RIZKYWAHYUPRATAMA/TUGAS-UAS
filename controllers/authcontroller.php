<?php
class AuthController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function register($nama, $no_hp, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        // Catatan: Jika nama kolom di databasemu adalah 'telepon', silakan sesuaikan
        $query = "INSERT INTO users (nama, no_hp, email, password) VALUES (:nama, :no_hp, :email, :password)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':nama', $nama);
        $stmt->bindParam(':no_hp', $no_hp);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);

        return $stmt->execute();
    }

    public function login($email, $password) {
        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            
            
            $_SESSION['user_id']   = $user['id_user'];
            $_SESSION['nama']      = $user['nama'];
            $_SESSION['user_nama'] = $user['nama'];

            
            if ($user['role'] === 'admin' || $user['email'] === 'laluahmadyunadi@gmail.com') {
                $_SESSION['role'] = 'admin'; 
                header("Location: index.php?action=admin_dashboard");
                exit();
            } else {
                $_SESSION['role'] = $user['role']; 
                header("Location: index.php?action=dashboard");
                exit();
            }
        }
        return false;
    }

    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }
}