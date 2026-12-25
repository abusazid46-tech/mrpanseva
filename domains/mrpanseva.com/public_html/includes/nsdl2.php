<?php
// NSDL Server 2 helpers: rates, commission, refund and status sync. Needs $conn and digikolkata.php.
const NSDL2_DEFAULT_RATE = 107;

function nsdl2_rate($user) {
    return (isset($user['pnsdlekyc_2']) && $user['pnsdlekyc_2'] !== '') ? (float) $user['pnsdlekyc_2'] : NSDL2_DEFAULT_RATE;
}

// Pays each upline the difference between the rate below them and their own rate.
function nsdl2_pay_commission($conn, $order) {
    $get = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
    $get->execute([$order['username']]);
    $prev = $get->fetch(PDO::FETCH_ASSOC);
    $depth = 0;

    while ($prev && $prev['createby'] !== '' && $depth++ < 5) {
        $get->execute([$prev['createby']]);
        $up = $get->fetch(PDO::FETCH_ASSOC);
        if (!$up || strtolower($up['usertype']) === 'mainadmin') {
            break;
        }
        $com = nsdl2_rate($prev) - nsdl2_rate($up);
        if ($com > 0) {
            $after = $up['balance'] + $com;
            $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?")->execute([$after, $up['id']]);
            $conn->prepare("INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                VALUES (?, ?, ?, 'COMMISSION', 'credit', ?, ?, ?, ?, 'success')")
                ->execute([date('Y-m-d H:i:s'), $up['username'], $prev['username'], $com, $after,
                    'COM' . $order['order_id'], 'OrderId:' . $order['order_id'] . ' NSDL Server 2 Commission Credit Rs.' . $com]);
        }
        $prev = $up;
    }
}

function nsdl2_refund($conn, $order_id) {
    $debit = $conn->prepare("SELECT * FROM paymentreq WHERE reference = ? AND type = 'debit'");
    $debit->execute([$order_id]);
    $debit = $debit->fetch(PDO::FETCH_ASSOC);
    $done = $conn->prepare("SELECT id FROM paymentreq WHERE reference = ? AND mode = 'NSDL REFUND'");
    $done->execute([$order_id]);
    if (!$debit || $done->fetch()) {
        return;
    }
    $bal = $conn->prepare("SELECT balance FROM loginusers WHERE username = ?");
    $bal->execute([$debit['user']]);
    $balance = $bal->fetchColumn();
    if ($balance === false) {
        return;
    }
    $after = $balance + $debit['amount'];
    $conn->prepare("UPDATE loginusers SET balance = ? WHERE username = ?")->execute([$after, $debit['user']]);
    $conn->prepare("INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
        VALUES (?, ?, ?, 'NSDL REFUND', 'credit', ?, ?, ?, 'NSDL PAN REFUND', 'success')")
        ->execute([date('Y-m-d H:i:s'), $debit['user'], $debit['bank'], $debit['amount'], $after, $order_id]);
}

// Applies a final result once; the Pending guard makes callback + status checks safe to overlap.
function nsdl2_apply_result($conn, $order_id, $success, $ack_no, $remark) {
    $conn->beginTransaction();
    if ($success) {
        $upd = $conn->prepare("UPDATE ekycpancard SET status = 'Success', ack_no = ?, remark = ?, commission_done = 1
            WHERE order_id = ? AND server = 2 AND status IN ('Pending', '')");
        $upd->execute([$ack_no, $remark !== '' ? $remark : 'Application Submitted Successfully', $order_id]);
        if ($upd->rowCount() === 1) {
            $o = $conn->prepare("SELECT * FROM ekycpancard WHERE order_id = ?");
            $o->execute([$order_id]);
            nsdl2_pay_commission($conn, $o->fetch(PDO::FETCH_ASSOC));
        }
    } else {
        $upd = $conn->prepare("UPDATE ekycpancard SET status = 'Failed', remark = ?
            WHERE order_id = ? AND server = 2 AND status IN ('Pending', '')");
        $upd->execute([$remark !== '' ? $remark : 'Application failed', $order_id]);
        if ($upd->rowCount() === 1) {
            nsdl2_refund($conn, $order_id);
        }
    }
    $conn->commit();
}

// NSDL answers "No Record Found" while the applicant is still filling the form; that is not a real failure.
function nsdl2_is_not_submitted_yet($cause) {
    return stripos((string) $cause, 'No Record Found') !== false;
}

// Asks DigiKolkata for the current state of one order and applies it. Returns the local status.
function nsdl2_check_status($conn, $order_id) {
    list($code, $res) = dk_call('pan_status.php', ['tid' => $order_id]);
    @file_put_contents(__DIR__ . '/../nsdl2_status.log',
        date('Y-m-d H:i:s') . " $order_id HTTP $code " . json_encode($res) . "\n", FILE_APPEND);
    if ($code === 200 && ($res['status'] ?? '') === 'success') {
        $ts    = strtolower($res['transaction_status'] ?? '');
        $cause = (string) ($res['reject_cause'] ?? '');
        if ($ts === 'success') {
            nsdl2_apply_result($conn, $order_id, true, (string) ($res['ack_no'] ?? ''), '');
        } elseif (($ts === 'failed' || $ts === 'refunded') && !nsdl2_is_not_submitted_yet($cause)) {
            nsdl2_apply_result($conn, $order_id, false, '', $cause);
        }
    }
    $s = $conn->prepare("SELECT status, ack_no, remark FROM ekycpancard WHERE order_id = ?");
    $s->execute([$order_id]);
    return $s->fetch(PDO::FETCH_ASSOC);
}
