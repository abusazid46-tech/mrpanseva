<?php
require_once __DIR__ . '/apikeys.php';
// DigiKolkata payment gateway (QR add-money). Put your gateway user token below.
const DKP_BASE  = 'https://pay.digikolkata.in/api/';
const DKP_TOKEN = '245e0e9e11da308e44396a1292201b4b';
const DKP_MIN   = 1;
const DKP_MAX   = 5000;

function dkp_call($endpoint, $payload) {
    $ch = curl_init(DKP_BASE . $endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 30,
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res === false ? null : json_decode($res, true);
}

// Syncs one online_pay order with the gateway; credits the wallet once on success.
// Returns the order's status after the check: pending, Success, Failed, Duplicate UTR, Amount Mismatch.
function dkp_sync_order($conn, $order_id) {
    $o = $conn->prepare("SELECT * FROM online_pay WHERE reference = ?");
    $o->execute([$order_id]);
    $order = $o->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        return null;
    }
    if (strtolower($order['status']) !== 'pending') {
        return $order['status'];
    }

    $res = dkp_call('check-order-sts', ['order_id' => $order_id]);
    $r   = $res['result'] ?? [];
    $top = strtoupper((string) ($res['status'] ?? ''));
    $txn = strtoupper((string) ($r['status'] ?? ''));

    if ($top === 'COMPLETED' && $txn === 'TXN_SUCCESS') {
        $utr    = trim((string) ($r['utr'] ?? ''));
        $amount = (float) ($r['amount'] ?? 0);
        $final  = 'Success';

        $dup = $conn->prepare("SELECT COUNT(*) FROM online_pay WHERE utrno = ? AND reference != ?");
        $dup->execute([$utr, $order_id]);
        if ($utr === '' || $dup->fetchColumn() > 0) {
            $final = 'Duplicate UTR';
        } elseif (abs($amount - (float) $order['amt']) > 0.01) {
            $final = 'Amount Mismatch';
        }

        $conn->beginTransaction();
        $upd = $conn->prepare("UPDATE online_pay SET status = ?, utrno = ? WHERE reference = ? AND status = 'pending'");
        $upd->execute([$final, $utr, $order_id]);
        if ($upd->rowCount() === 1 && $final === 'Success') {
            $conn->prepare("UPDATE loginusers SET balance = balance + ? WHERE username = ?")
                 ->execute([$order['amt'], $order['customer_name']]);
            $b = $conn->prepare("SELECT balance FROM loginusers WHERE username = ?");
            $b->execute([$order['customer_name']]);
            $conn->prepare("INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
                VALUES (NOW(), ?, 'QR', 'ONLINE', 'CREDIT', ?, ?, ?, 'Wallet Topup via DigiKolkata QR', 'SUCCESS')")
                 ->execute([$order['customer_name'], $order['amt'], $b->fetchColumn(), $utr]);
        }
        $conn->commit();
    } elseif (in_array($top, ['FAILED', 'FAILURE', 'REJECTED'], true) || in_array($txn, ['TXN_FAILURE', 'TXN_FAILED', 'FAILED'], true)) {
        $conn->prepare("UPDATE online_pay SET status = 'Failed' WHERE reference = ? AND status = 'pending'")->execute([$order_id]);
    }

    $st = $conn->prepare("SELECT status FROM online_pay WHERE reference = ?");
    $st->execute([$order_id]);
    return $st->fetchColumn();
}
