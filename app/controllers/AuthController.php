<?php
class AuthController {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /gold/admin');
            exit;
        }
        require 'app/views/admin/login.php';
    }
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $stmt = $db->prepare("SELECT * FROM 0_users WHERE user_id = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            if ($user && $user['password'] === md5($password)) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['real_name'];
                header('Location: /gold/admin');
                exit;
            } else {
                header('Location: /gold/admin/login?error=1');
                exit;
            }
        }
    }
    public function logout() {
        session_destroy();
        header('Location: /gold/admin/login');
        exit;
    }
}