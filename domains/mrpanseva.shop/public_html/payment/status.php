<?php
// Polled by the QR modal: checks the order with the gateway and credits the wallet on success
require('lib/Config_RechPay.php');
header('Content-Type: application/json');

if (!isset($_SESSION['phone'])) {
    echo json_encode(['state' => 'ERROR', 'message' => 'Please login again.']);
    exit;
}

$order_id = trim($_POST['order_id'] ?? '');
if ($order_id === '') {
    echo json_encode(['state' => 'ERROR', 'message' => 'Missing order.']);
    exit;
}

$state = pgSettleOrder($order_id, $_SESSION['phone']);
// Treat "already credited" as success for the modal
echo json_encode(['state' => $state === 'ALREADY_DONE' ? 'SUCCESS' : $state]);
