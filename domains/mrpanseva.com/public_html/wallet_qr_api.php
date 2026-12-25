<?php
// AJAX for add_wallet3: create a DigiKolkata QR order, or check/credit an existing one.
session_start();
require_once('./includes/config.php');
require_once('./includes/function.php');
require_once('./includes/digikolkata_pay.php');
header('Content-Type: application/json; charset=UTF-8');

function out($a) { echo json_encode($a); exit; }

if (empty($_SESSION['username'])) {
    out(['status' => false, 'message' => 'Please login again']);
}
$u = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
$u->execute([$_SESSION['username']]);
$user = $u->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    out(['status' => false, 'message' => 'User not found']);
}

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $amount = (float) ($_POST['amount'] ?? 0);
    if ($amount < DKP_MIN || $amount > DKP_MAX) {
        out(['status' => false, 'message' => 'Min Rs.' . DKP_MIN . ' - Max Rs.' . DKP_MAX . ' allowed']);
    }
    $amount   = number_format($amount, 2, '.', '');
    $order_id = 'ORD' . time() . random_int(100, 999);
    $remark   = 'Wallet Add by ' . $user['username'];
    $redirect = 'https://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/add_wallet3';

    $res = dkp_call('create-order', [
        'customer_mobile' => $user['mobile_no'],
        'user_token'      => app_key('DKP_TOKEN', DKP_TOKEN),
        'amount'          => $amount,
        'order_id'        => $order_id,
        'redirect_url'    => $redirect,
        'remark1'         => $remark,
        'remark2'         => 'Wallet Recharge',
    ]);
    if (empty($res['status']) || empty($res['result']['qr_data']['qr'])) {
        out(['status' => false, 'message' => $res['message'] ?? 'Gateway error']);
    }

    $conn->prepare("INSERT INTO online_pay (customer_name, mobile, email, amt, orderid, reference, redirect_url, remark, status, qrtoken, date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', '', ?)")
         ->execute([$user['username'], $user['mobile_no'], $user['email_id'], $amount, $order_id, $order_id, $redirect, $remark, date('Y-m-d H:i:s')]);

    out([
        'status'      => true,
        'order_id'    => $order_id,
        'amount'      => $amount,
        'qr'          => $res['result']['qr_data']['qr'],
        'payment_url' => $res['result']['payment_url'] ?? '',
    ]);
}

if ($action === 'status') {
    $order_id = preg_replace('/[^0-9A-Za-z]/', '', $_POST['order_id'] ?? '');
    $own = $conn->prepare("SELECT customer_name FROM online_pay WHERE reference = ?");
    $own->execute([$order_id]);
    if ($own->fetchColumn() !== $user['username']) {
        out(['status' => false, 'message' => 'Order not found']);
    }
    out(['status' => true, 'order_status' => dkp_sync_order($conn, $order_id)]);
}

out(['status' => false, 'message' => 'Invalid request']);
