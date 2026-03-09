<?php
class HomeController {
    public function index() {
        $db = Database::getInstance()->conn;
        $stmt = $db->query("SELECT * FROM gold_rates ORDER BY date DESC LIMIT 1");
        $goldRate = $stmt->fetch();
        require 'app/views/home.php';
    }
}