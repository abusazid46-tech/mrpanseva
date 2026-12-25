<?php
// Creates a wallet top-up order and returns the QR as JSON (called by dashboard/addwallet.php)
require('lib/Config_RechPay.php');
header('Content-Type: application/json');

function out($arr) { echo json_encode($arr); exit; }

if (!isset($_SESSION['phone']) || empty($udata)) {
    out(['ok' => false, 'message' => 'Please login again.']);
}
if ($pgBaseUrl === '' || $pgToken === '') {
    out(['ok' => false, 'message' => 'Payment gateway is not configured.']);
}

$amount = intval($_POST['amount'] ?? 0);
if ($amount < 50) {
    out(['ok' => false, 'message' => 'Minimum amount is 50.']);
}

$phone    = $udata['phone'];
$email    = $udata['email'] ?? '';
$order_id = 'TXN' . time() . rand(100, 999);

$ins = mysqli_prepare($ak47_conn, "INSERT INTO wallet(phone,amount,txn_id,email,status) VALUES(?,?,?,?,'pending')");
mysqli_stmt_bind_param($ins, 'siss', $phone, $amount, $order_id, $email);
if (!mysqli_stmt_execute($ins)) {
    out(['ok' => false, 'message' => 'Database error.']);
}

$resp = pgRequest('/api/create-order', [
    'customer_mobile' => (string)$phone,
    'user_token'      => $pgToken,
    'amount'          => (string)$amount,
    'order_id'        => $order_id,
    'redirect_url'    => rtrim($websiteUrl, '/') . '/payment/txnResult.php',
    'remark1'         => 'Wallet TopUp',
    'remark2'         => (string)$phone,
]);

$res = $resp['result'] ?? [];
if (!$resp || empty($resp['status']) || empty($res['payment_url'])) {
    mysqli_query($ak47_conn, "UPDATE wallet SET status='rejected', RESPMSG='CREATE_FAILED' WHERE txn_id='" . mysqli_real_escape_string($ak47_conn, $order_id) . "'");
    out(['ok' => false, 'message' => $resp['message'] ?? 'Gateway not reachable.']);
}

out([
    'ok'          => true,
    'order_id'    => $order_id,
    'amount'      => $amount,
    'payment_url' => $res['payment_url'],
    'qr'          => $res['qr_data']['qr'] ?? '',
]);
