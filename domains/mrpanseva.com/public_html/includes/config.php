<?php
declare(strict_types=1);

//error_reporting(E_ALL);
date_default_timezone_set("Asia/Kolkata"); // India time (GMT+5:30)
include('dbconfig.php');

try {
    $dsn = "$driver:host=$servername;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $conn = new PDO($dsn, $username, $password, $options);
    
    $wsql = $conn->prepare("SELECT * FROM settings WHERE weburl = ?");
    $wsql->execute([$_SERVER['SERVER_NAME']]);
    $webdata = $wsql->fetch();
    
    if ($webdata === false) {
        throw new Exception("No data found for id 1 in settings");
    }

    $msql = $conn->prepare("SELECT * FROM settings WHERE id = ?");
    $msql->execute([1]);
    $mw_data = $msql->fetch();
    
    if ($mw_data === false) {
        throw new Exception("No data found for id 1 in settings");
    }
     $apitoken = "3af6259fd8f3d7d18fe6ecaef9c9c00f0ca0500599152f34ab0c7fd0badb2c28";
    $secret = "PeFC_SJ3!v^l_bVw";
    $site_short = rtrim(preg_replace('#([^ ])[^ ]* *#i', '$1', $webdata['webname']), " ");
    $site_short = strtoupper($site_short);
    $site_short = "";
    $order_id = random_int(100000, 999999);
    $pin_id = random_int(1000, 9999);
    $pay_id = "PY" . random_int(1000, 9999);
    $date_time = date('Y-m-d H:i:s', time());
    $date = date('Y-m-d',time());
    
// Generate a new CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

} catch (PDOException $e) {
    echo "Database connection failed: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit();
} catch (Exception $e) {
    echo "Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit();
}

if (substr($_SERVER['SERVER_NAME'], 0, 4) === 'www.') {
    header('Location: ' . $socket . substr($_SERVER['SERVER_NAME'], 4));
    exit();
}
?>



