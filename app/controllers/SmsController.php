<?php
class SmsController {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'admin/login');
            exit;
        }
    }

    // View SMS Logs from DB 2
    public function logs() {
        $db_sms = Database::getInstance()->conn_sms;
        $logs = $db_sms->query("SELECT * FROM send_sms ORDER BY id DESC LIMIT 200")->fetchAll();
        require 'app/views/admin/sms_logs.php';
    }

    // View Templates from DB 1
    public function templates() {
        $db = Database::getInstance()->conn;
        $templates = $db->query("SELECT * FROM wish_messages ORDER BY id DESC")->fetchAll();
        require 'app/views/admin/sms_templates.php';
    }

    // Save New Template
    public function saveTemplate() {
        $db = Database::getInstance()->conn;
        $stmt = $db->prepare("INSERT INTO wish_messages (title, message, status) VALUES (?, ?, 0)");
        $stmt->execute([$_POST['title'], $_POST['message']]);
        header('Location: ' . ROOT_URL . 'admin/message/template?success=1');
        exit;
    }

    // Activate a Template
    public function activateTemplate() {
        $db = Database::getInstance()->conn;
        $db->query("UPDATE wish_messages SET status = 0"); // Deactivate all
        $stmt = $db->prepare("UPDATE wish_messages SET status = 1 WHERE id = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: ' . ROOT_URL . 'admin/message/template?activated=1');
        exit;
    }

    // BACKGROUND AUTOMATIC SMS Logic (Cron Charai)
    public function triggerAutoSms() {
        $db = Database::getInstance()->conn;
        $db_sms = Database::getInstance()->conn_sms;

        // 1. Get API info from DB 2
        $user_account = $db_sms->query("SELECT * FROM user_account LIMIT 1")->fetch();
        if(!$user_account || $user_account['remaining_sms'] < 1) { echo "No SMS Balance"; exit; }

        // 2. Get Active Template from DB 1
        $template = $db->query("SELECT * FROM wish_messages WHERE status = 1 LIMIT 1")->fetch();
        if(!$template) { echo "No Active Template"; exit; }

        $message_text = $template['message'];
        $is_bangla_sms = (strlen($message_text) != strlen(utf8_decode($message_text)));
        $lengthParSms = $is_bangla_sms ? 70 : 160;
        $sms_cost = ceil(strlen($message_text) / $lengthParSms);

        $masking_name = urlencode($user_account['masking_name']);
        $user_password = urlencode($user_account['masking_user_password']);
        
        $use_sms = $user_account['use_sms'];
        $remaining_sms = $user_account['remaining_sms'];
        $failed_sms_count = $user_account['failed_sms_count'];

        // 3. Find customers with 3 Months due & No SMS in last 30 days
        $query = "SELECT l.id, l.date, l.loan_amount, l.remant, dm.tax_id AS phone, cp.name 
                  FROM ledger_entries l 
                  JOIN 0_debtors_master dm ON l.supplier_id = dm.debtor_no
                  JOIN 0_crm_contacts cc ON dm.debtor_no = cc.entity_id 
                  JOIN 0_crm_persons cp ON cc.person_id = cp.id
                  WHERE cc.type = 'customer' AND cc.action = 'general'
                  AND l.loan_amount > 0
                  AND (l.last_due_sms_date IS NULL OR DATEDIFF(CURDATE(), l.last_due_sms_date) >= 30)";
                  
        $ledgers = $db->query($query)->fetchAll();
        $today = new DateTime();
        $sent_count = 0;

        foreach($ledgers as $row) {
            if($remaining_sms < 1 || $sent_count >= 5) break; // Send max 5 SMS per load to avoid server timeout

            $issueDate = new DateTime($row['date']);
            $months_passed = ($issueDate->diff($today)->y * 12) + $issueDate->diff($today)->m;

            if($months_passed >= 3 && !empty($row['phone'])) {
                $mobile = $row['phone'];
                
                // API Hit
                $url = "https://msg.mram.com.bd/smsapi?api_key=". $user_password ."&type=text&contacts=". $mobile ."&senderid=". $masking_name ."&msg=" . urlencode($message_text);
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 10,
                ));
                $response = curl_exec($curl);
                curl_close($curl);

                // Check Response and Save to DB 2 (send_sms)
                if(substr($response, 0, 17) == "SMS SUBMITTED: ID") {
                    $use_sms += $sms_cost;
                    $remaining_sms -= $sms_cost;
                    
                    $stmt = $db_sms->prepare("INSERT INTO send_sms (massege, mobile_no, sms_status, from_name, remaing_sms, failed_sms_status) VALUES (?, ?, '1', 'AutoSystem', ?, '0')");
                    $stmt->execute([$message_text, $mobile, $remaining_sms]);
                    
                    // Update DB 1 Ledger date so we wait 30 days next time
                    $db->prepare("UPDATE ledger_entries SET last_due_sms_date = CURDATE() WHERE id=?")->execute([$row['id']]);
                    $sent_count++;
                } else {
                    $failed_sms_count++;
                    $stmt = $db_sms->prepare("INSERT INTO send_sms (massege, mobile_no, sms_status, from_name, remaing_sms, failed_sms_status) VALUES (?, ?, '0', 'AutoSystem', ?, '1')");
                    $stmt->execute([$message_text, $mobile, $remaining_sms]);
                }
            }
        }
        
        // Update Final SMS Credits
        $db_sms->prepare("UPDATE user_account SET use_sms=?, remaining_sms=?, failed_sms_count=? WHERE id=?")
               ->execute([$use_sms, $remaining_sms, $failed_sms_count, $user_account['id']]);

        echo json_encode(['status' => 'success', 'sent' => $sent_count]);
    }
}