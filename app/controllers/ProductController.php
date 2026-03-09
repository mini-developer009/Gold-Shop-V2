<?php
class ProductController {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /gold/admin/login');
            exit;
        }
    }
    public function storeProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stock_id = 'PRD-' . time();
            $description = $_POST['name'] . ' - ' . $_POST['carat'] . ' ক্যারেট, ' . $_POST['weight_gram'] . ' গ্রাম';
            $stmtStock = $db->prepare("INSERT INTO 0_stock_master (stock_id, description, category_id, tax_type_id) VALUES (?, ?, 1, 1)");
            $stmtStock->execute([$stock_id, $description]);
            if (!empty($_POST['locker_no'])) {
                $loc_code = 'LOC-' . time();
                $stmtLoc = $db->prepare("INSERT INTO 0_locations (loc_code, location_name) VALUES (?, ?)");
                $stmtLoc->execute([$loc_code, $_POST['locker_no']]);
            }
            header('Location: /gold/admin?success=1');
            exit;
        }
    }
}