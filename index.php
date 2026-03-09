<?php
session_start();
require_once 'config/database.php';

$request = $_SERVER['REQUEST_URI'];
$path = str_replace(ROOT_URL, '/', $request); 
$path = explode('?', $path)[0];

switch ($path) {
    case '/':
    case '/home':
        require 'app/controllers/HomeController.php';
        (new HomeController())->index();
        break;
    case '/admin/login':
        require 'app/controllers/AuthController.php';
        (new AuthController())->login();
        break;
    case '/admin/authenticate':
        require 'app/controllers/AuthController.php';
        (new AuthController())->authenticate();
        break;
    case '/admin/logout':
        require 'app/controllers/AuthController.php';
        (new AuthController())->logout();
        break;
    case '/admin':
        require 'app/controllers/AdminController.php';
        (new AdminController())->index();
        break;
        
    // ════════ SMS ROUTES ════════
    case '/admin/auto-sms':
        require 'app/controllers/AdminController.php';
        (new AdminController())->triggerAutoSMS();
        break;
    case '/admin/sms/send-manual':
        require 'app/controllers/AdminController.php';
        (new AdminController())->sendManualSms();
        break;
    case '/admin/sms/template/save':
        require 'app/controllers/AdminController.php';
        (new AdminController())->saveTemplate();
        break;
    case '/admin/sms/template/update':
        require 'app/controllers/AdminController.php';
        (new AdminController())->updateTemplate();
        break;
    case '/admin/sms/template/toggle':
        require 'app/controllers/AdminController.php';
        (new AdminController())->toggleTemplateStatus();
        break;

    // ════════ GOLD RATE ROUTES ════════
    case '/admin/rate/store':
        require 'app/controllers/AdminController.php';
        (new AdminController())->storeRate();
        break;
    case '/admin/rate/update':
        require 'app/controllers/AdminController.php';
        (new AdminController())->updateRate();
        break;
    case '/admin/rate/delete':
        require 'app/controllers/AdminController.php';
        (new AdminController())->deleteRate();
        break;

    // ════════ LEDGER ROUTES ════════
    case '/admin/ledger/store':
        require 'app/controllers/LedgerController.php';
        (new LedgerController())->storeLedger();
        break;
    case '/admin/ledger/update':
        require 'app/controllers/LedgerController.php';
        (new LedgerController())->updateLedger();
        break;
    case '/admin/ledger/pay':
        require 'app/controllers/LedgerController.php';
        (new LedgerController())->payLedger();
        break;
    case '/admin/ledger/customer-history':
        require 'app/controllers/LedgerController.php';
        (new LedgerController())->getCustomerHistory();
        break;
    case '/admin/ledger/locker-history':
        require 'app/controllers/LedgerController.php';
        (new LedgerController())->getLockerHistory();
        break;
    default:
        http_response_code(404);
        echo "<h1 style='text-align:center; font-family: sans-serif; margin-top:50px;'>404 - পেজ পাওয়া যায়নি</h1>";
        break;
}