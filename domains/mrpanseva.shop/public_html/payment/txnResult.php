<?php
// Gateway redirect_url fallback (the QR modal normally settles the order first)
require_once('lib/Config_RechPay.php');

$order_id = trim($_POST['order_id'] ?? $_POST['orderId'] ?? $_GET['order_id'] ?? '');
if ($order_id === '') {
    exit("Invalid Access");
}

$state = pgSettleOrder($order_id);
$back  = rtrim($websiteUrl, '/') . '/dashboard/addwallet.php';

$map = ['SUCCESS' => 'SUCCESS', 'ALREADY_DONE' => 'ALREADY_DONE', 'PENDING' => 'PENDING'];
header("Location: $back?txn_status=" . ($map[$state] ?? 'FAILED'));
exit;
