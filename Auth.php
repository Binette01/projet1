<?php
class Auth {
    private $db;

    public function register($username, $email, $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT); 
        $query = "INSERT INTO Utilisateur (username, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$username, $email, $hashed_password]); 
    }

    public function login($username, $password) {
        $query = "SELECT * FROM Utilisateur WHERE username = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_start(); ;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role']; ;
            return true;
        }
        return false;
    }
}
?>