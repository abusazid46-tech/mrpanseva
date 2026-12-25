<?php
// AJAX: provider status of one UTI coupon order (plain JSON endpoint, no encryption).
session_start();
require_once('./includes/config.php');
require_once('./includes/digikolkata.php');
header('Content-Type: application/json; charset=UTF-8');

if (empty($_SESSION['username']) || empty($_POST['check_order'])) {
    echo json_encode(['status' => false, 'message' => 'Invalid request']);
    exit;
}

$u = $conn->prepare("SELECT usertype FROM loginusers WHERE username = ?");
$u->execute([$_SESSION['username']]);
$type = $u->fetchColumn();

$o = $conn->prepare("SELECT user FROM couponreq WHERE order_id = ?");
$o->execute([$_POST['check_order']]);
$owner = $o->fetchColumn();
if ($type === false || $owner === false || (strtolower($type) !== 'mainadmin' && $owner !== $_SESSION['username'])) {
    echo json_encode(['status' => false, 'message' => 'Order not found']);
    exit;
}

$ch = curl_init(DK_API_BASE . 'uti_status.php');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_TIMEOUT => 30,
    CURLOPT_POSTFIELDS => json_encode(['api_key' => app_key('DK_API_KEY', DK_API_KEY), 'order_id' => $_POST['check_order']]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
]);
$raw = curl_exec($ch);
curl_close($ch);
echo json_encode(['status' => true, 'response' => $raw === false ? 'Provider not reachable' : $raw]);
