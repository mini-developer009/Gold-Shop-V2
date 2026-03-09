<?php
class LedgerController {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'admin/login');
            exit;
        }
    }
    
    public function storeLedger() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("INSERT INTO ledger_entries (serial_no, supplier_id, date, jewelry_type, amount, locker_code, delivery_date, loan_amount, interest_rate, remant, shop_date, shop_delivery_date, shop_loan_amount, shop_interest_rate, shop_remant) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $serial = 'LEDG-' . time(); 
            
            $stmt->execute([
                $serial,
                $_POST['customer_id'],
                $_POST['date'],
                $_POST['jewelry_type'],
                $_POST['amount'] ?: 0,
                $_POST['locker_no'] ?? '',
                !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null,
                $_POST['loan_amount'] ?: 0,
                $_POST['interest_rate'] ?: 0,
                $_POST['remant'] ?: 0,
                !empty($_POST['shop_date']) ? $_POST['shop_date'] : null,
                !empty($_POST['shop_delivery_date']) ? $_POST['shop_delivery_date'] : null,
                $_POST['shop_loan_amount'] ?: 0,
                $_POST['shop_interest_rate'] ?: 0,
                $_POST['shop_remant'] ?: 0
            ]);
            
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }
    
    public function updateLedger() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("UPDATE ledger_entries SET date=?, jewelry_type=?, amount=?, locker_code=?, delivery_date=?, loan_amount=?, interest_rate=?, remant=?, shop_date=?, shop_delivery_date=?, shop_loan_amount=?, shop_interest_rate=?, shop_remant=? WHERE id=?");
            
            $stmt->execute([
                $_POST['date'],
                $_POST['jewelry_type'],
                $_POST['amount'] ?: 0,
                $_POST['locker_no'] ?? '',
                !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null,
                $_POST['loan_amount'] ?: 0,
                $_POST['interest_rate'] ?: 0,
                $_POST['remant'] ?: 0,
                !empty($_POST['shop_date']) ? $_POST['shop_date'] : null,
                !empty($_POST['shop_delivery_date']) ? $_POST['shop_delivery_date'] : null,
                $_POST['shop_loan_amount'] ?: 0,
                $_POST['shop_interest_rate'] ?: 0,
                $_POST['shop_remant'] ?: 0,
                $_POST['ledger_id']
            ]);
            
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }
    
    public function payLedger() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            
            $payment_date = !empty($_POST['payment_date']) ? $_POST['payment_date'] : date('Y-m-d');
            $payment_amount = $_POST['payment_amount'];

            $stmt = $db->prepare("UPDATE ledger_entries SET paid_amount = paid_amount + ?, last_payment_date = ?, last_payment_amount = ? WHERE id=?");
            $stmt->execute([
                $payment_amount,
                $payment_date,
                $payment_amount,
                $_POST['ledger_id']
            ]);
            
            echo json_encode([
                'success' => true, 
                'paid' => $payment_amount,
                'last_payment_date' => $payment_date,
                'last_payment_amount' => $payment_amount
            ]);
            exit;
        }
    }
    
    public function getCustomerHistory() {
        if (isset($_GET['id'])) {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("SELECT * FROM ledger_entries WHERE supplier_id = ? ORDER BY date DESC");
            $stmt->execute([$_GET['id']]);
            $rawHistory = $stmt->fetchAll();
            
            $history = [];
            $today = new DateTime();
            $today_date_only = new DateTime($today->format('Y-m-d'));
            
            foreach($rawHistory as $row) {
                $loan = (float)$row['loan_amount'];
                $rate = (float)$row['interest_rate'];
                $calculated_remant = (float)$row['remant'];

                if ($loan > 0 && $rate > 0) {
                    $base_interest = $loan * ($rate / 100);
                    $issueDate = new DateTime($row['date']);
                    $interval = $issueDate->diff($today);
                    $months_passed = ($interval->y * 12) + $interval->m;
                    
                    $penalty = 0;
                    if (!empty($row['delivery_date'])) {
                        $deliveryDate = new DateTime($row['delivery_date']);
                        $graceEnd = (clone $deliveryDate)->modify('+5 days');
                        $grace_date_only = new DateTime($graceEnd->format('Y-m-d'));
                        
                        if ($today_date_only >= $grace_date_only) {
                            $penalty = $base_interest * 0.5;
                        }
                    }
                    $calculated_remant += ($base_interest * $months_passed) + $penalty;
                }
                
                $row['calculated_remant'] = $calculated_remant;
                $history[] = $row;
            }
            
            header('Content-Type: application/json');
            echo json_encode($history);
            exit;
        }
    }

    public function getLockerHistory() {
        if (isset($_GET['code'])) {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("SELECT l.*, dm.debtor_ref AS customer_name FROM ledger_entries l JOIN 0_debtors_master dm ON l.supplier_id = dm.debtor_no WHERE l.locker_code = ? AND l.shop_loan_amount > 0 ORDER BY l.shop_date DESC");
            $stmt->execute([$_GET['code']]);
            $rawHistory = $stmt->fetchAll();
            
            $history = [];
            $today = new DateTime();
            $today_date_only = new DateTime($today->format('Y-m-d'));
            
            foreach($rawHistory as $row) {
                $loan = (float)$row['shop_loan_amount'];
                $rate = (float)$row['shop_interest_rate'];
                $calculated_remant = (float)$row['shop_remant'];

                if ($loan > 0 && $rate > 0 && !empty($row['shop_date'])) {
                    $base_interest = $loan * ($rate / 100);
                    $issueDate = new DateTime($row['shop_date']);
                    $interval = $issueDate->diff($today);
                    $months_passed = ($interval->y * 12) + $interval->m;
                    
                    $penalty = 0;
                    if (!empty($row['shop_delivery_date'])) {
                        $deliveryDate = new DateTime($row['shop_delivery_date']);
                        $graceEnd = (clone $deliveryDate)->modify('+5 days');
                        $grace_date_only = new DateTime($graceEnd->format('Y-m-d'));
                        
                        if ($today_date_only >= $grace_date_only) {
                            $penalty = $base_interest * 0.5;
                        }
                    }
                    $calculated_remant += ($base_interest * $months_passed) + $penalty;
                }
                
                $row['shop_calculated_remant'] = $calculated_remant;
                $history[] = $row;
            }
            
            header('Content-Type: application/json');
            echo json_encode($history);
            exit;
        }
    }
}