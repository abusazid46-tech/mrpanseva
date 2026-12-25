<?php
// Aadhaar Mobile Link service, fulfilled through the aadhaar_workflow retailer API (api/v1).
// Reuses the wallet helpers in uti.php. The full Aadhaar number is only sent to the API, never stored here.
require_once __DIR__ . '/apikeys.php';
require_once __DIR__ . '/uti.php';

const AL_DEFAULT_BASE = 'http://localhost/root/aadhaar_workflow/api/v1';

function al_base() {
    return rtrim(app_key('AADHAAR_API_BASE', AL_DEFAULT_BASE), '/');
}

function al_rate() {
    return (float) app_key('AADHAAR_LINK_RATE', '0');
}

function al_table($conn) {
    $conn->exec("CREATE TABLE IF NOT EXISTS `aadhaar_link_orders` (
        `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `order_id` VARCHAR(40) NOT NULL,
        `user_id` INT NOT NULL,
        `username` VARCHAR(50) NOT NULL,
        `customer_name` VARCHAR(150) NOT NULL,
        `aadhaar_last4` VARCHAR(4) NOT NULL,
        `mobile` VARCHAR(10) NOT NULL,
        `amount` DECIMAL(10,2) NOT NULL DEFAULT 0,
        `old_balance` DECIMAL(15,2) NOT NULL DEFAULT 0,
        `new_balance` DECIMAL(15,2) NOT NULL DEFAULT 0,
        `application_no` VARCHAR(40) NULL,
        `srn_number` VARCHAR(60) NULL,
        `status` VARCHAR(20) NOT NULL DEFAULT 'Pending',
        `remark` VARCHAR(255) NULL,
        `created_at` DATETIME NOT NULL,
        UNIQUE KEY `order_id` (`order_id`),
        KEY `user_id` (`user_id`)
    )");
}

// Returns [http_code, decoded_json_or_null].
function al_call($method, $endpoint, $payload = null) {
    $ch = curl_init(al_base() . '/' . $endpoint . ($method === 'GET' && $payload ? '?' . http_build_query($payload) : ''));
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . app_key('AADHAAR_API_KEY', ''), 'Content-Type: application/json'],
    ];
    if ($method === 'POST') {
        $opts[CURLOPT_POST]       = true;
        $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
    }
    curl_setopt_array($ch, $opts);
    $res  = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, $res === false ? null : json_decode($res, true)];
}

function al_error($code, $res) {
    return $res['message'] ?? 'Service error (HTTP ' . $code . ')';
}

// Gives the charge back once; the Pending -> Failed guard makes this safe to call from any path.
function al_fail_and_refund($conn, $order_id, $remark) {
    $conn->beginTransaction();
    $upd = $conn->prepare("UPDATE aadhaar_link_orders SET status = 'Failed', remark = ? WHERE order_id = ? AND status = 'Pending'");
    $upd->execute([mb_substr($remark, 0, 250), $order_id]);
    if ($upd->rowCount() === 1) {
        $o = $conn->prepare("SELECT user_id, username, amount FROM aadhaar_link_orders WHERE order_id = ?");
        $o->execute([$order_id]);
        $o = $o->fetch(PDO::FETCH_ASSOC);
        if ($o['amount'] > 0) {
            $conn->prepare("UPDATE loginusers SET balance = CAST(balance AS DECIMAL(15,2)) + ? WHERE id = ?")->execute([$o['amount'], $o['user_id']]);
            $b = $conn->prepare("SELECT balance FROM loginusers WHERE id = ?");
            $b->execute([$o['user_id']]);
            uti_ledger($conn, $o['username'], 'credit', $o['amount'], (float) $b->fetchColumn(), $order_id, 'Aadhaar Mobile Link refund', 'AADHAAR LINK REFUND');
        }
    }
    $conn->commit();
}

// Submits a new request. Returns [ok, message].
function al_submit($conn, $user, $name, $aadhaar, $mobile) {
    $name    = trim(preg_replace('/\s+/', ' ', $name));
    $aadhaar = preg_replace('/\D/', '', $aadhaar);
    $mobile  = preg_replace('/\D/', '', $mobile);
    if ($name === '' || strlen($aadhaar) !== 12 || strlen($mobile) !== 10) {
        return [false, 'Enter the name, a 12-digit Aadhaar number and a 10-digit mobile number'];
    }
    if (app_key('AADHAAR_API_KEY', '') === '') {
        return [false, 'Service is not configured yet. Contact admin.'];
    }

    $rate = al_rate();
    $old  = (float) $user['balance'];
    $new  = $old;
    if ($rate > 0) {
        $new = uti_debit($conn, $user['id'], $rate);
        if ($new === false) {
            return [false, 'Insufficient wallet balance'];
        }
    }
    $ref = 'AML' . order_txn_id();
    if ($rate > 0) {
        uti_ledger($conn, $user['username'], 'debit', $rate, $new, $ref, 'Aadhaar Mobile Link - ' . substr($aadhaar, -4), 'AADHAAR LINK');
    }
    $conn->prepare("INSERT INTO aadhaar_link_orders (order_id, user_id, username, customer_name, aadhaar_last4, mobile, amount, old_balance, new_balance, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())")
         ->execute([$ref, $user['id'], $user['username'], strtoupper($name), substr($aadhaar, -4), $mobile, $rate, $old, $new]);

    list($code, $res) = al_call('POST', 'applications-create.php', ['name' => $name, 'aadhaar' => $aadhaar, 'mobile' => $mobile]);
    if ($code === 200 && ($res['status'] ?? false) && !empty($res['application_no'])) {
        $conn->prepare("UPDATE aadhaar_link_orders SET application_no = ? WHERE order_id = ?")->execute([$res['application_no'], $ref]);
        return [true, 'Request submitted. Order ' . $ref];
    }
    if ($code >= 400 && $code < 500) {
        al_fail_and_refund($conn, $ref, al_error($code, $res));
        return [false, al_error($code, $res) . ($rate > 0 ? ' (charge refunded)' : '')];
    }
    // Timeout or server error: the request may have reached the provider, so keep it pending for admin to verify.
    $conn->prepare("UPDATE aadhaar_link_orders SET remark = 'No confirmation from provider' WHERE order_id = ?")->execute([$ref]);
    return [false, 'No confirmation from the provider. Your order ' . $ref . ' is kept pending; contact admin before retrying.'];
}

// Syncs one order with the provider. Returns the local row (status, srn_number, remark).
function al_sync($conn, $order_id) {
    $q = $conn->prepare("SELECT * FROM aadhaar_link_orders WHERE order_id = ?");
    $q->execute([$order_id]);
    $o = $q->fetch(PDO::FETCH_ASSOC);
    if ($o && $o['status'] === 'Pending' && $o['application_no']) {
        list($code, $res) = al_call('GET', 'applications-status.php', ['application_no' => $o['application_no']]);
        $a = $res['application'] ?? null;
        if ($code === 200 && $a) {
            if ($a['status'] === 'success') {
                $conn->prepare("UPDATE aadhaar_link_orders SET status = 'Success', srn_number = ?, remark = ? WHERE order_id = ? AND status = 'Pending'")
                     ->execute([$a['srn_number'], $a['backend_remark'] ?: 'Completed', $order_id]);
            } elseif ($a['status'] === 'rejected') {
                al_fail_and_refund($conn, $order_id, $a['reject_reason'] ?: 'Rejected');
            }
        }
        $q->execute([$order_id]);
        $o = $q->fetch(PDO::FETCH_ASSOC);
    }
    return $o;
}
