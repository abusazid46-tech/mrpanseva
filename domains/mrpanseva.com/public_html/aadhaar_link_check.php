<?php
// AJAX: sync one Aadhaar Mobile Link request with the provider.
session_start();
require_once('./includes/config.php');
require_once('./includes/function.php');
require_once('./includes/aadhaar_link.php');
header('Content-Type: application/json; charset=UTF-8');

if (empty($_SESSION['username']) || empty($_POST['order_id'])) {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$u = $conn->prepare("SELECT id, usertype FROM loginusers WHERE username = ?");
$u->execute([$_SESSION['username']]);
$user = $u->fetch(PDO::FETCH_ASSOC);

$o = $conn->prepare("SELECT user_id FROM aadhaar_link_orders WHERE order_id = ?");
$o->execute([$_POST['order_id']]);
$owner = $o->fetchColumn();

if (!$user || $owner === false || (strtolower($user['usertype']) !== 'mainadmin' && $owner != $user['id'])) {
    echo json_encode(['status' => false, 'message' => 'Order not found']);
    exit;
}

$r = al_sync($conn, $_POST['order_id']);
echo json_encode(['status' => true, 'order_status' => $r['status'], 'srn_number' => $r['srn_number'], 'remark' => $r['remark']]);
