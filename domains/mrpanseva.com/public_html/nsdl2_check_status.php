<?php
// AJAX: sync one NSDL Server 2 order with DigiKolkata (button + auto check on the history page).
session_start();
require_once('./includes/config.php');
require_once('./includes/function.php');
require_once('./includes/digikolkata.php');
require_once('./includes/nsdl2.php');
header('Content-Type: application/json; charset=UTF-8');

if (empty($_SESSION['username']) || empty($_POST['order_id'])) {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$u = $conn->prepare("SELECT id, usertype FROM loginusers WHERE username = ?");
$u->execute([$_SESSION['username']]);
$user = $u->fetch(PDO::FETCH_ASSOC);

$order_id = get_safe($_POST['order_id']);
$o = $conn->prepare("SELECT user_id FROM ekycpancard WHERE order_id = ? AND server = 2");
$o->execute([$order_id]);
$order = $o->fetch(PDO::FETCH_ASSOC);

if (!$user || !$order || (strtolower($user['usertype']) !== 'mainadmin' && $order['user_id'] != $user['id'])) {
    echo json_encode(['status' => false, 'message' => 'Order not found']);
    exit;
}

$r = nsdl2_check_status($conn, $order_id);
echo json_encode(['status' => true, 'order_status' => $r['status'], 'ack_no' => $r['ack_no'], 'remark' => $r['remark']]);
