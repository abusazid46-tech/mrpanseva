<?php
// UTI coupon service via the DigiKolkata partner API. Needs $conn and digikolkata.php.
const UTI_MIN_QTY = 2;

function uti_types() {
    return [1 => 'Physical', 2 => 'E-Coupon'];
}

// Default selling price per coupon (API Key Setup); a user's own price, when set, overrides it.
function uti_default_rate($type) {
    $r = app_key('UTI_RATE_' . (int) $type, '');
    return $r !== '' ? (float) $r : 107.0;
}

function uti_rate($type, $user = null) {
    $own = $user['uti_rate_' . (int) $type] ?? '';
    return ($own !== '' && $own !== null && is_numeric($own)) ? (float) $own : uti_default_rate($type);
}

function uti_psa_table($conn) {
    $conn->exec("CREATE TABLE IF NOT EXISTS `uti_psa` (
        `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `user_id` INT NOT NULL,
        `username` VARCHAR(50) NOT NULL,
        `vle_id` VARCHAR(60) NOT NULL,
        `registration_code` VARCHAR(30) NULL,
        `vle_name` VARCHAR(150) NOT NULL,
        `mobile` VARCHAR(15) NOT NULL,
        `created_at` DATETIME NOT NULL,
        UNIQUE KEY `vle_id` (`vle_id`)
    )");
}

// Calls a UTI endpoint; returns [http_code, decoded_json].
function uti_call($endpoint, $payload) {
    return dk_call($endpoint, $payload);
}

function uti_error($code, $res) {
    return $res['error'] ?? $res['message'] ?? 'API Error (HTTP ' . $code . ')';
}

// Debits the wallet atomically; returns the new balance or false when funds are short.
function uti_debit($conn, $user_id, $amount) {
    $u = $conn->prepare("UPDATE loginusers SET balance = CAST(balance AS DECIMAL(15,2)) - ? WHERE id = ? AND CAST(balance AS DECIMAL(15,2)) >= ?");
    $u->execute([$amount, $user_id, $amount]);
    if ($u->rowCount() !== 1) {
        return false;
    }
    $b = $conn->prepare("SELECT balance FROM loginusers WHERE id = ?");
    $b->execute([$user_id]);
    return (float) $b->fetchColumn();
}

function uti_ledger($conn, $username, $type, $amount, $balance, $reference, $remark, $mode) {
    $conn->prepare("INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'success')")
        ->execute([date('Y-m-d H:i:s'), $username, $username, $mode, $type, $amount, $balance, $reference, $remark]);
}

// Buys coupons for one of the user's PSAs. Returns [ok, message].
function uti_buy($conn, $user, $vle_id, $qty, $type) {
    $types = uti_types();
    if (!isset($types[$type]) || $qty < UTI_MIN_QTY) {
        return [false, 'Quantity must be at least ' . UTI_MIN_QTY];
    }
    $p = $conn->prepare("SELECT vle_name FROM uti_psa WHERE vle_id = ? AND user_id = ?");
    $p->execute([$vle_id, $user['id']]);
    $psa = $p->fetch(PDO::FETCH_ASSOC);
    if (!$psa) {
        return [false, 'PSA not found'];
    }

    $rate   = uti_rate($type, $user);
    $amount = $rate * $qty;
    $old    = (float) $user['balance'];
    $new    = uti_debit($conn, $user['id'], $amount);
    if ($new === false) {
        return [false, 'Insufficient wallet balance'];
    }

    $ref = 'UTI' . order_txn_id();
    uti_ledger($conn, $user['username'], 'debit', $amount, $new, $ref,
        'UTI ' . $types[$type] . ' Coupon x' . $qty . ' - ' . $vle_id, 'UTI COUPON');

    list($code, $res) = uti_call('uti_coupon_buy.php', ['vle_id' => $vle_id, 'qty' => $qty, 'type' => $type]);
    $ok = $code === 200 && ($res['status'] ?? '') === 'success';
    $msg = $ok ? ($res['message'] ?? 'Coupons purchased') : uti_error($code, $res);

    // A 5xx may still have gone through at the provider; keep it pending for a manual status check.
    $state = $ok ? 'approved' : ($code >= 500 || $code === 0 ? 'pending' : 'failed');
    $conn->prepare("INSERT INTO couponreq (order_id, user, vle_id, vle_name, type, qty, rate, amount, old_bal, new_bal, date_time, datetime, remark, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)")
         ->execute([$ok ? ($res['order_id'] ?? $ref) : $ref, $user['username'], $vle_id, $psa['vle_name'], $types[$type], $qty, $rate,
             $amount, $old, $new, date('Y-m-d'), date('Y-m-d H:i:s'), $msg, $state]);

    if ($state === 'failed') {
        $back = $new + $amount;
        $conn->prepare("UPDATE loginusers SET balance = balance + ? WHERE id = ?")->execute([$amount, $user['id']]);
        uti_ledger($conn, $user['username'], 'credit', $amount, $back, $ref, 'UTI coupon refund: ' . $msg, 'UTI REFUND');
    }
    return [$ok, $msg];
}

// One-time charge for creating the PSA; admin can change it on the API Key Setup page.
function uti_activation_fee() {
    return (float) app_key('UTI_ACTIVATION_FEE', '0');
}

function uti_user_psa($conn, $user_id) {
    $q = $conn->prepare("SELECT * FROM uti_psa WHERE user_id = ? ORDER BY id LIMIT 1");
    $q->execute([$user_id]);
    return $q->fetch(PDO::FETCH_ASSOC);
}

function uti_redirect($page) {
    echo '<script>window.location = "' . $page . '"</script>';
    exit;
}

function uti_subscription_table($conn) {
    $conn->exec("CREATE TABLE IF NOT EXISTS `uti_subscription` (
        `user_id` INT NOT NULL PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL,
        `fee` DECIMAL(10,2) NOT NULL DEFAULT 0,
        `activated_at` DATETIME NOT NULL
    )");
}

function uti_has_subscription($conn, $user_id) {
    uti_subscription_table($conn);
    $q = $conn->prepare("SELECT COUNT(*) FROM uti_subscription WHERE user_id = ?");
    $q->execute([$user_id]);
    return $q->fetchColumn() > 0;
}

// Without a subscription every UTI page sends the user to activation.
function uti_require_subscription($conn, $user) {
    if (!uti_has_subscription($conn, $user['id'])) {
        uti_redirect('uti_activate');
    }
}

// Buying coupons also needs a PSA; a subscriber without one is sent to the PSA page.
function uti_require_psa($conn, $user) {
    uti_require_subscription($conn, $user);
    if (!uti_user_psa($conn, $user['id'])) {
        uti_redirect('uti_psa');
    }
}

// Profile `state` holds the state_db id; the UTI API wants the state code. States UTI does not list map to null.
function uti_state_code($state_id) {
    static $map = [
        2 => 37, 3 => 12, 4 => 18, 5 => 10, 6 => 4, 9 => 7, 10 => 30, 11 => 24, 12 => 6, 13 => 2,
        14 => 1, 15 => 29, 16 => 32, 18 => 23, 19 => 27, 20 => 14, 21 => 17, 22 => 15, 24 => 21,
        26 => 3, 27 => 8, 28 => 11, 29 => 33, 30 => 16, 31 => 9, 32 => 19, 33 => 22, 34 => 5,
        35 => 20, 36 => 36,
    ];
    $id = trim((string) $state_id);
    return ctype_digit($id) && isset($map[(int) $id]) ? $map[(int) $id] : null;
}

// API field => [label, value, valid?] built from the user's profile; mirrors uti_psa_create.
function uti_profile_requirements($conn, $user_id) {
    $pq = $conn->prepare("SELECT * FROM loginusers WHERE id = ?");
    $pq->execute([$user_id]);
    $p   = $pq->fetch(PDO::FETCH_ASSOC);
    $pan = strtoupper(trim($p['pan_no']));
    return [
        'vle_name'  => ['Name', trim($p['owner_name']), trim($p['owner_name']) !== ''],
        'vle_mob'   => ['Mobile (10 digits)', trim($p['mobile_no']), (bool) preg_match('/^[0-9]{10}$/', trim($p['mobile_no']))],
        'vle_email' => ['Email', trim($p['email_id']), (bool) filter_var(trim($p['email_id']), FILTER_VALIDATE_EMAIL)],
        'vle_shop'  => ['Shop Name', trim($p['shop_name']), trim($p['shop_name']) !== ''],
        'vle_loc'   => ['Address / City', trim($p['address']), trim($p['address']) !== ''],
        'vle_state' => ['State', (string) uti_state_code($p['state']), uti_state_code($p['state']) !== null],
        'vle_pin'   => ['Pincode (6 digits)', trim($p['pin_code']), (bool) preg_match('/^[0-9]{6}$/', trim($p['pin_code']))],
        'vle_uid'   => ['Aadhaar No. (12 digits)', trim($p['uid_no']), (bool) preg_match('/^[0-9]{12}$/', trim($p['uid_no']))],
        'vle_pan'   => ['PAN No.', $pan, (bool) preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)],
    ];
}

function uti_store_psa($conn, $user, $vle_id, $code, $name, $mobile) {
    $conn->prepare("INSERT IGNORE INTO uti_psa (user_id, username, vle_id, registration_code, vle_name, mobile, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())")
         ->execute([$user['id'], $user['username'], $vle_id, $code, $name, $mobile]);
}

// Creates the user's PSA straight from the profile. Returns [ok, message].
function uti_create_psa_from_profile($conn, $user) {
    if (uti_user_psa($conn, $user['id'])) {
        return [true, 'PSA already exists'];
    }
    $req = uti_profile_requirements($conn, $user['id']);
    if (in_array(false, array_column($req, 2), true)) {
        return [false, 'Profile is incomplete. Fix the marked items and try again.'];
    }
    $payload = [];
    foreach ($req as $k => $r) {
        $payload[$k] = $r[1];
    }
    $payload['vle_state'] = (int) $payload['vle_state'];
    $payload['vle_pin']   = (int) $payload['vle_pin'];
    $payload['vle_loc']   = mb_substr(preg_replace('/\s+/', ' ', $payload['vle_loc']), 0, 50);

    $base = 'PSA' . str_pad($user['id'], 6, '0', STR_PAD_LEFT);
    $code = 0;
    $res  = null;
    for ($try = 0; $try < 3; $try++) {
        $payload['vle_id'] = $try === 0 ? $base : $base . rand(10, 99);
        list($code, $res) = uti_call('uti_psa_create.php', $payload);
        if ($code === 200 && ($res['status'] ?? '') === 'success') {
            uti_store_psa($conn, $user, $res['vle_id'] ?? $payload['vle_id'], $res['registration_code'] ?? null, $payload['vle_name'], $payload['vle_mob']);
            return [true, $res['message'] ?? 'PSA created'];
        }
        if ($code !== 409) {
            break; // only a duplicate VLE ID is worth retrying with a new id
        }
    }
    // The mobile may already be registered at UTI; link that PSA instead.
    list($c2, $r2) = uti_call('uti_psa_get.php', ['mobile' => $payload['vle_mob']]);
    if ($c2 === 200 && ($r2['status'] ?? '') === 'success' && !empty($r2['vle_id'])) {
        uti_store_psa($conn, $user, $r2['vle_id'], null, $payload['vle_name'], $payload['vle_mob']);
        return [true, 'Existing UTI PSA linked'];
    }
    return [false, uti_error($code, $res)];
}

// Charges the activation fee and starts the subscription. Returns [ok, message].
function uti_activate_subscription($conn, $user) {
    uti_subscription_table($conn);
    if (uti_has_subscription($conn, $user['id'])) {
        return [true, 'Already active'];
    }
    $fee = uti_activation_fee();
    if ($fee > 0) {
        $new = uti_debit($conn, $user['id'], $fee);
        if ($new === false) {
            return [false, 'Insufficient wallet balance. Activation charge is Rs. ' . $fee . '.'];
        }
        uti_ledger($conn, $user['username'], 'debit', $fee, $new, 'UTIACT' . order_txn_id(), 'UTI Service Activation Charge', 'UTI ACTIVATION');
    }
    $conn->prepare("INSERT IGNORE INTO uti_subscription (user_id, username, fee, activated_at) VALUES (?, ?, ?, NOW())")
         ->execute([$user['id'], $user['username'], $fee]);
    return [true, 'UTI service activated'];
}

// Admin: retry the provider purchase for an order left pending (timeout / server error). Returns [ok, message].
function uti_admin_buy_pending($conn, $id) {
    // Lock the row first so a double click can never buy twice at the provider.
    $lock = $conn->prepare("UPDATE couponreq SET status = 'buying' WHERE id = ? AND status = 'pending'");
    $lock->execute([$id]);
    if ($lock->rowCount() !== 1) {
        return [false, 'This order is no longer pending'];
    }
    $q = $conn->prepare("SELECT * FROM couponreq WHERE id = ?");
    $q->execute([$id]);
    $o = $q->fetch(PDO::FETCH_ASSOC);
    $type = array_search($o['type'], uti_types());

    list($code, $res) = uti_call('uti_coupon_buy.php', ['vle_id' => $o['vle_id'], 'qty' => (int) $o['qty'], 'type' => $type]);
    if ($code === 200 && ($res['status'] ?? '') === 'success') {
        $conn->prepare("UPDATE couponreq SET status = 'approved', order_id = ?, remark = ? WHERE id = ?")
             ->execute([$res['order_id'] ?? $o['order_id'], $res['message'] ?? 'Coupons purchased (admin)', $id]);
        return [true, 'Coupons purchased'];
    }
    $msg = uti_error($code, $res);
    $conn->prepare("UPDATE couponreq SET status = 'pending', remark = ? WHERE id = ?")->execute([mb_substr($msg, 0, 250), $id]);
    return [false, $msg];
}

// Admin: reject a pending order and give the amount back to the user. Returns [ok, message].
function uti_admin_reject_pending($conn, $id) {
    $conn->beginTransaction();
    $upd = $conn->prepare("UPDATE couponreq SET status = 'failed', remark = 'Rejected by admin' WHERE id = ? AND status = 'pending'");
    $upd->execute([$id]);
    if ($upd->rowCount() !== 1) {
        $conn->rollBack();
        return [false, 'This order is no longer pending'];
    }
    $q = $conn->prepare("SELECT * FROM couponreq WHERE id = ?");
    $q->execute([$id]);
    $o = $q->fetch(PDO::FETCH_ASSOC);
    $u = $conn->prepare("SELECT id FROM loginusers WHERE username = ?");
    $u->execute([$o['user']]);
    $uid = $u->fetchColumn();
    if ($uid === false) {
        $conn->rollBack();
        return [false, 'User not found'];
    }
    $amount = (float) $o['amount'];
    $conn->prepare("UPDATE loginusers SET balance = CAST(balance AS DECIMAL(15,2)) + ? WHERE id = ?")->execute([$amount, $uid]);
    $b = $conn->prepare("SELECT balance FROM loginusers WHERE id = ?");
    $b->execute([$uid]);
    uti_ledger($conn, $o['user'], 'credit', $amount, (float) $b->fetchColumn(), $o['order_id'], 'UTI coupon rejected by admin - refund', 'UTI REFUND');
    $conn->commit();
    return [true, 'Order rejected and Rs. ' . $amount . ' refunded'];
}
