<?php
// Callback / browser-return endpoint for NSDL Server 2 (DigiKolkata API).
require_once('./includes/config.php');
require_once('./includes/function.php');
require_once('./includes/digikolkata.php');
require_once('./includes/nsdl2.php');

// Browser redirect after the applicant finishes on NSDL: only carries encrypted `data`.
if (!isset($_POST['tid']) && isset($_POST['data'])) {
    header('Location: nsdlekycpanhistory_2');
    exit;
}

$post = $_POST;
if (empty($post['tid'])) {
    $json = json_decode(file_get_contents('php://input'), true);
    if (is_array($json)) {
        $post = $json;
    }
}

$order_id = strip_tags((string) ($post['tid'] ?? ''));
$status   = strtolower(strip_tags((string) ($post['status'] ?? '')));
$ack_no   = strip_tags((string) ($post['ack_no'] ?? ''));
$cause    = strip_tags((string) ($post['reject_cause'] ?? ''));

if ($order_id === '' || !in_array($status, ['success', 'failed'], true)) {
    http_response_code(400);
    exit('Invalid callback');
}

$find = $conn->prepare("SELECT id FROM ekycpancard WHERE order_id = ? AND server = 2");
$find->execute([$order_id]);
if (!$find->fetch()) {
    http_response_code(404);
    exit('Unknown order');
}

if ($status === 'failed' && nsdl2_is_not_submitted_yet($cause)) {
    exit('OK'); // applicant still on the NSDL form; keep Pending
}

nsdl2_apply_result($conn, $order_id, $status === 'success', $ack_no, $cause);
echo 'OK';
