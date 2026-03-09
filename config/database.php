<?php
define('ROOT_URL', '/gold/'); // আপনার প্রজেক্ট ফোল্ডারের নাম পরিবর্তন হলে শুধু এখানে চেঞ্জ করবেন

class Database {
    public $conn;      
    public $conn_sms;  
    private static $instance = null;

    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host=localhost;dbname=gold-shop;charset=utf8mb4", "root", "");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            $this->conn_sms = new PDO("mysql:host=localhost;dbname=gold-shop_sms;charset=utf8mb4", "root", "");
            $this->conn_sms->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn_sms->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            die("Database Connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
}
?>