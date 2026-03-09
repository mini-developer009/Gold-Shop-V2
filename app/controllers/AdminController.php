<?php
class AdminController {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'admin/login');
            exit;
        }
    }
    
    public function index() {
        $db = Database::getInstance()->conn;
        $db_sms = Database::getInstance()->conn_sms; 
        
        $stmtRate = $db->query("SELECT * FROM gold_rates ORDER BY date DESC LIMIT 1");
        $latestRate = $stmtRate->fetch();
        $stmtAllRates = $db->query("SELECT * FROM gold_rates ORDER BY date DESC");
        $allRates = $stmtAllRates->fetchAll();
        
        $customerQuery = "SELECT dm.debtor_no AS id, cp.name, cp.address, cp.phone, cp.fax AS nid_no, cp.email, dm.tax_id AS primary_phone FROM 0_debtors_master dm JOIN 0_crm_contacts cc ON dm.debtor_no = cc.entity_id JOIN 0_crm_persons cp ON cc.person_id = cp.id WHERE cc.type = 'customer' AND cc.action = 'general' ORDER BY cp.name ASC";
        $customers = $db->query($customerQuery)->fetchAll();
        $totalCustomers = count($customers);
        
        $locations = $db->query("SELECT loc_code, location_name, fax FROM 0_locations")->fetchAll();
        
        $ledgerQuery = "SELECT l.*, dm.name AS debtor_master_name, cp.name AS customer_name, dm.debtor_no, dm.debtor_ref, cp.phone, dm.tax_id AS primary_phone, cp.address, cp.fax AS nid_no, loc.location_name AS locker_name FROM ledger_entries l JOIN 0_debtors_master dm ON l.supplier_id = dm.debtor_no JOIN 0_crm_contacts cc ON dm.debtor_no = cc.entity_id JOIN 0_crm_persons cp ON cc.person_id = cp.id LEFT JOIN 0_locations loc ON l.locker_code = loc.loc_code WHERE cc.type = 'customer' AND cc.action = 'general' ORDER BY l.date DESC";
        $rawLedgers = $db->query($ledgerQuery)->fetchAll();

        $templates = $db->query("SELECT id, occasion AS title, massage AS message, action AS status FROM wish_massage ORDER BY id DESC")->fetchAll();

        $smsLogsRaw = $db_sms->query("SELECT mobile_no, sms_status, created_at FROM send_sms ORDER BY id DESC")->fetchAll();
        $sms_logs = [];
        foreach($smsLogsRaw as $log) {
            if(!isset($sms_logs[$log['mobile_no']])) {
                $sms_logs[$log['mobile_no']] = $log;
            }
        }

        $ledgers = [];
        $due_ledgers = []; 
        $today = new DateTime();
        $today_date_only = new DateTime($today->format('Y-m-d'));
        
        foreach($rawLedgers as $row) {
            $issueDate = new DateTime($row['date']);
            $interval = $issueDate->diff($today);
            $months_passed = ($interval->y * 12) + $interval->m;

            $last_pay_diff_days = 9999;
            if (!empty($row['last_payment_date'])) {
                $last_pay_diff_days = (new DateTime($row['last_payment_date']))->diff($today)->days;
            } else {
                $last_pay_diff_days = $issueDate->diff($today)->days;
            }

            $ageStr = '';
            if($interval->y > 0) $ageStr .= $interval->y . ' বছর ';
            if($interval->m > 0) $ageStr .= $interval->m . ' মাস ';
            if($interval->d > 0) $ageStr .= $interval->d . ' দিন';
            if($ageStr == '') $ageStr = '০ দিন';
            $row['age_string'] = $ageStr;

            $loan = (float)$row['loan_amount'];
            $rate = (float)$row['interest_rate'];
            $calculated_remant = (float)$row['remant'];

            if ($loan > 0 && $rate > 0) {
                $base_interest = $loan * ($rate / 100);
                $penalty = 0;
                if (!empty($row['delivery_date'])) {
                    $graceEnd = (new DateTime($row['delivery_date']))->modify('+5 days');
                    if ($today_date_only >= new DateTime($graceEnd->format('Y-m-d'))) { $penalty = $base_interest * 0.5; }
                }
                $calculated_remant += ($base_interest * $months_passed) + $penalty;
            }
            $row['calculated_remant'] = $calculated_remant;

            $mobile = !empty($row['phone']) ? $row['phone'] : ($row['primary_phone'] ?? '');
            $row['actual_phone'] = $mobile;
            
            if($mobile && isset($sms_logs[$mobile])) {
                $row['sms_status'] = $sms_logs[$mobile]['sms_status'];
                $row['sms_time'] = $sms_logs[$mobile]['created_at'];
            } else {
                $row['sms_status'] = null;
                $row['sms_time'] = null;
            }

            $total_due = ($loan + $calculated_remant) - (float)$row['paid_amount'];
            
            $row['is_closed'] = ($total_due <= 0);
            $ledgers[] = $row;

            if ($total_due > 0 && $months_passed >= 3 && $last_pay_diff_days >= 90) {
                $due_ledgers[] = $row;
            }
        }
        
        require 'app/views/admin/dashboard.php';
    }

    public function saveTemplate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("INSERT INTO wish_massage (occasion, massage, action) VALUES (?, ?, 0)");
            $stmt->execute([$_POST['title'], $_POST['message']]);
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }

    public function updateTemplate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("UPDATE wish_massage SET occasion = ?, massage = ? WHERE id = ?");
            $stmt->execute([$_POST['title'], $_POST['message'], $_POST['template_id']]);
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }

    public function toggleTemplateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $id = $_POST['id'];
            $current_status = $_POST['current_status'];

            if ($current_status == 0) {
                $db->query("UPDATE wish_massage SET action = 0"); 
                $stmt = $db->prepare("UPDATE wish_massage SET action = 1 WHERE id = ?");
                $stmt->execute([$id]);
            } else {
                $stmt = $db->prepare("UPDATE wish_massage SET action = 0 WHERE id = ?");
                $stmt->execute([$id]);
            }
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }

    public function sendManualSms() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $db_sms = Database::getInstance()->conn_sms;

            $mobile = $_POST['phone'];
            $template_id = $_POST['template_id'];
            $ledger_id = $_POST['ledger_id'];

            $user_account = $db_sms->query("SELECT * FROM user_account LIMIT 1")->fetch();
            if(!$user_account) { echo json_encode(['success'=>false, 'msg'=>'No API Account found.']); exit; }

            $stmt = $db->prepare("SELECT massage FROM wish_massage WHERE id = ?");
            $stmt->execute([$template_id]);
            $template = $stmt->fetch();
            if(!$template) { echo json_encode(['success'=>false, 'msg'=>'Template not found.']); exit; }

            $message_text = $template['massage'];
            $masking_name = urlencode($user_account["masking_name"]);
            $user_password = urlencode($user_account["masking_user_password"]);

            $url = "https://msg.mram.com.bd/smsapi?api_key=". $user_password ."&type=text&contacts=". $mobile ."&senderid=". $masking_name ."&msg=" . urlencode($message_text);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 30,
            ));
            $sms_send_result = curl_exec($curl);
            curl_close($curl);

            if(substr($sms_send_result, 0, 17) == "SMS SUBMITTED: ID"){
                $db_sms->prepare("INSERT INTO send_sms (massege, mobile_no, from_name, sms_status, failed_sms_status) VALUES (?, ?, 'Manual', '1', '0')")->execute([$message_text, $mobile]);
                $db->prepare("UPDATE ledger_entries SET last_due_sms_date = CURDATE() WHERE id=?")->execute([$ledger_id]);
                echo json_encode(['success'=>true, 'msg'=>'এসএমএস সফলভাবে পাঠানো হয়েছে!']);
            } else {
                $db_sms->prepare("INSERT INTO send_sms (massege, mobile_no, from_name, sms_status, failed_sms_status) VALUES (?, ?, 'Manual', '0', '1')")->execute([$message_text, $mobile]);
                echo json_encode(['success'=>false, 'msg'=>'এসএমএস পাঠানো ব্যর্থ হয়েছে! API Error.']);
            }
            exit;
        }
    }

    public function triggerAutoSMS() {
        $db = Database::getInstance()->conn;
        $db_sms = Database::getInstance()->conn_sms;

        $user_account = $db_sms->query("SELECT * FROM user_account LIMIT 1")->fetch();
        if(!$user_account) { echo json_encode(['status'=>'error', 'msg'=>'No Account']); exit; }

        $template = $db->query("SELECT massage AS message FROM wish_massage WHERE action = 1 LIMIT 1")->fetch();
        if(!$template) { echo json_encode(['status'=>'error', 'msg'=>'No active template']); exit; }
        
        $message_text = $template['message'];
        $masking_name = urlencode($user_account["masking_name"]);
        $user_password = urlencode($user_account["masking_user_password"]);
        
        $use_sms = $user_account['use_sms'];
        $remaining_sms = $user_account['remaining_sms'];
        $failed_sms_count = $user_account['failed_sms_count'];

        if(strlen($message_text) == strlen(utf8_decode($message_text))){ $lengthParSms = 160; } else { $lengthParSms = 70; }

        $query = "SELECT l.id, l.date, l.last_payment_date, dm.tax_id AS phone FROM ledger_entries l JOIN 0_debtors_master dm ON l.supplier_id = dm.debtor_no WHERE l.loan_amount > 0 AND (l.last_due_sms_date IS NULL OR DATEDIFF(CURDATE(), l.last_due_sms_date) >= 30)";
        
        $ledgers = $db->query($query)->fetchAll();
        $today = new DateTime();
        $sent_count = 0;

        foreach($ledgers as $row) {
            if($remaining_sms < 1 || $sent_count >= 5) break; 
            
            $issueDate = new DateTime($row['date']);
            $months_passed = ($issueDate->diff($today)->y * 12) + $issueDate->diff($today)->m;
            $last_pay_diff_days = 9999;
            if (!empty($row['last_payment_date'])) {
                $last_pay_diff_days = (new DateTime($row['last_payment_date']))->diff($today)->days;
            } else {
                $last_pay_diff_days = $issueDate->diff($today)->days;
            }

            if($months_passed >= 3 && $last_pay_diff_days >= 90 && !empty($row['phone'])) {
                $mobile = $row['phone'];
                $url = "https://msg.mram.com.bd/smsapi?api_key=". $user_password ."&type=texte&contacts=". $mobile ."&senderid=". $masking_name ."&msg=" . urlencode($message_text);
                
                $curl = curl_init();
                curl_setopt_array($curl, array( CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => "GET", CURLOPT_HTTPHEADER => array("cache-control: no-cache")));
                $sms_send_result = curl_exec($curl);
                curl_close($curl);

                $sms_cost = ceil(strlen($message_text) / $lengthParSms);

                if(substr($sms_send_result, 0, 17) == "SMS SUBMITTED: ID"){    
                    $use_sms += $sms_cost;
                    $remaining_sms -= $sms_cost;
                    $db_sms->prepare("INSERT INTO send_sms (massege, mobile_no, from_name, remaing_sms, sms_status, failed_sms_status) VALUES (?, ?, ?, ?, '1', '0')")->execute([$message_text, $mobile, 'AutoSystem', $remaining_sms]);
                    $db->prepare("UPDATE ledger_entries SET last_due_sms_date = CURDATE() WHERE id=?")->execute([$row['id']]);
                    $sent_count++;
                } else {
                    $failed_sms_count++;
                    $db_sms->prepare("INSERT INTO send_sms (massege, mobile_no, from_name, remaing_sms, sms_status, failed_sms_status) VALUES (?, ?, ?, ?, '0', '1')")->execute([$message_text, $mobile, 'AutoSystem', $remaining_sms]);
                }
                $db_sms->prepare("UPDATE user_account SET use_sms=?, remaining_sms=?, failed_sms_count=? WHERE id=?")->execute([$use_sms, $remaining_sms, $failed_sms_count, $user_account['id']]);
            }
        }
        echo json_encode(['status' => 'success', 'sent' => $sent_count]);
        exit;
    }

    public function storeRate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("INSERT INTO gold_rates (date, carat_22_per_gram, carat_21_per_gram, carat_18_per_gram, traditional_per_gram) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_POST['date'], $_POST['carat_22_per_gram'], $_POST['carat_21_per_gram'], $_POST['carat_18_per_gram'], $_POST['traditional_per_gram']]);
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }
    public function updateRate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("UPDATE gold_rates SET date=?, carat_22_per_gram=?, carat_21_per_gram=?, carat_18_per_gram=?, traditional_per_gram=? WHERE id=?");
            $stmt->execute([$_POST['date'], $_POST['carat_22_per_gram'], $_POST['carat_21_per_gram'], $_POST['carat_18_per_gram'], $_POST['traditional_per_gram'], $_POST['rate_id']]);
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }
    public function deleteRate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rate_id'])) {
            $db = Database::getInstance()->conn;
            $stmt = $db->prepare("DELETE FROM gold_rates WHERE id=?");
            $stmt->execute([$_POST['rate_id']]);
            header('Location: ' . ROOT_URL . 'admin?success=1');
            exit;
        }
    }
}