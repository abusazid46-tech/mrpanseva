<?php

require_once(__DIR__ . '/../../includes/config.php');

// Gateway settings live in the `settings` table (pg_url = gateway domain, pg_token = API user_token)
$pgBaseUrl = rtrim(preg_replace('#^https?://#i', '', trim($webdata['pg_url'] ?? '')), '/');
$pgToken   = trim($webdata['pg_token'] ?? '');

// POST JSON to a gateway endpoint, returns decoded array (or null on failure)
function pgRequest($endpoint, array $payload) {
    global $pgBaseUrl;
    $ch = curl_init('https://' . $pgBaseUrl . $endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return $res === false ? null : json_decode($res, true);
}

// Ask the gateway for the current state of an order.
// Returns ['state' => 'SUCCESS'|'PENDING'|'FAILED'|'ERROR', 'amount' => float, 'utr' => string]
function pgCheckOrder($order_id) {
    $resp = pgRequest('/api/check-order-sts', ['order_id' => (string)$order_id]);
    if (!$resp || empty($resp['status'])) {
        return ['state' => 'ERROR', 'amount' => 0, 'utr' => ''];
    }
    $r = $resp['result'] ?? [];
    $success = strtoupper($resp['status']) === 'COMPLETED'
        && strtoupper($r['status'] ?? '') === 'TXN_SUCCESS';
    $failed = in_array(strtoupper($r['status'] ?? ''), ['TXN_FAILURE', 'FAILED', 'EXPIRED'], true)
        || in_array(strtoupper($resp['status']), ['FAILED', 'FAILURE', 'EXPIRED'], true);

    return [
        'state'  => $success ? 'SUCCESS' : ($failed ? 'FAILED' : 'PENDING'),
        'amount' => (float)($r['amount'] ?? 0),
        'utr'    => (string)($r['utr'] ?? ''),
    ];
}

// Verify an order with the gateway and credit the wallet exactly once.
// $phone limits the order to its owner (pass '' to skip the ownership check).
// Returns 'SUCCESS' | 'ALREADY_DONE' | 'PENDING' | 'FAILED' | 'NOT_FOUND' | 'ERROR'
function pgSettleOrder($order_id, $phone = '') {
    global $ak47_conn;

    $order_esc = mysqli_real_escape_string($ak47_conn, $order_id);
    $owner_sql = $phone !== '' ? " AND phone='" . mysqli_real_escape_string($ak47_conn, $phone) . "'" : '';

    $row = mysqli_fetch_assoc(mysqli_query($ak47_conn, "SELECT * FROM wallet WHERE txn_id='$order_esc'$owner_sql LIMIT 1"));
    if (!$row) return 'NOT_FOUND';
    if ($row['status'] === 'success') return 'ALREADY_DONE';

    // Never trust the browser: confirm the payment with the gateway
    $chk = pgCheckOrder($order_id);
    if ($chk['state'] === 'ERROR')   return 'ERROR';
    if ($chk['state'] === 'PENDING') return 'PENDING';
    if ($chk['state'] === 'FAILED') {
        mysqli_query($ak47_conn, "UPDATE wallet SET status='rejected', RESPMSG='FAILED' WHERE txn_id='$order_esc' AND status='pending'");
        return 'FAILED';
    }

    mysqli_begin_transaction($ak47_conn);

    // Lock the row so a double poll / redirect can't credit twice
    $row = mysqli_fetch_assoc(mysqli_query($ak47_conn, "SELECT * FROM wallet WHERE txn_id='$order_esc' LIMIT 1 FOR UPDATE"));
    if (!$row || $row['status'] === 'success') {
        mysqli_rollback($ak47_conn);
        return $row ? 'ALREADY_DONE' : 'NOT_FOUND';
    }
    if (abs((float)$row['amount'] - $chk['amount']) > 0.009) {
        mysqli_rollback($ak47_conn);
        return 'ERROR';
    }

    $utr = mysqli_real_escape_string($ak47_conn, $chk['utr']);
    if ($utr !== '' && mysqli_num_rows(mysqli_query($ak47_conn, "SELECT id FROM wallet WHERE BANKTXNID='$utr'")) > 0) {
        mysqli_rollback($ak47_conn);
        return 'ERROR';
    }

    $amount = (float)$row['amount'];
    $user   = mysqli_real_escape_string($ak47_conn, $row['phone']);
    $ok = mysqli_query($ak47_conn, "UPDATE wallet SET status='success', BANKTXNID='$utr', PAYMENTMODE='UPI', RESPMSG='SUCCESS' WHERE txn_id='$order_esc'")
       && mysqli_query($ak47_conn, "UPDATE users SET balance = balance + $amount WHERE phone='$user'");

    if ($ok) {
        mysqli_commit($ak47_conn);
        return 'SUCCESS';
    }
    mysqli_rollback($ak47_conn);
    return 'ERROR';
}
