<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata");

// Fee settings
$fee = 80.00;
$fee_query = mysqli_query($ak47_conn, "SELECT `ll_exam` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['ll_exam'] !== '' && $fee_row['ll_exam'] !== null) {
        $fee = (float)$fee_row['ll_exam'];
    }
}

$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_ll_btn'])) {
    $appNo    = trim($_POST['appno'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $dob      = trim($_POST['dob'] ?? '');

    if ($appNo === '' || $password === '') {
        $error_message = "Application number and password are required.";
    } elseif (!preg_match('/^[0-9]{2}-[0-9]{2}-[0-9]{4}$/', $dob)) {
        $error_message = "Date of birth must be in DD-MM-YYYY format.";
    } elseif ($wallet_amount < $fee) {
        $error_message = "Insufficient wallet balance. Required: ₹" . number_format($fee, 2);
    } else {
        $url = APICENTRE_URL . "/api/ll_exam?api_key=" . urlencode($apicentre_key)
             . "&appno=" . urlencode($appNo) . "&password=" . urlencode($password) . "&dob=" . urlencode($dob);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 60,
        ]);
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);

        if ($curl_error) {
            $error_message = "API Server Connection Failed";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if ((string)($resdata['status'] ?? '') === '200') {
                mysqli_begin_transaction($ak47_conn);
                try {
                    $new_balance = $wallet_amount - $fee;
                    if (!mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='" . mysqli_real_escape_string($ak47_conn, $appliedby) . "'")) {
                        throw new Exception("Wallet deduction failed.");
                    }

                    $remark = "LL Exam : " . $appNo;
                    $stmt = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, ?, '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt, "sdds", $appliedby, $fee, $new_balance, $remark);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $dob_db   = DateTime::createFromFormat('d-m-Y', $dob);
                    $dob_db   = $dob_db ? $dob_db->format('Y-m-d') : null;
                    $order_id = $resdata['order_id'] ?? '';
                    $name     = $udata['name'] ?? '';
                    $stmt = mysqli_prepare($ak47_conn, "INSERT INTO `ll_test_applications` (`retailer_id`, `retailer_name`, `application_no`, `password`, `dob`, `status`, `created_at`, `order_id`, `fee`) VALUES (?, ?, ?, ?, ?, 1, NOW(), ?, ?)");
                    mysqli_stmt_bind_param($stmt, "ssssssd", $appliedby, $name, $appNo, $password, $dob_db, $order_id, $fee);
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Failed to save the request.");
                    }
                    mysqli_stmt_close($stmt);

                    mysqli_commit($ak47_conn);
                    $success_message = "LL exam request submitted. Order ID: " . $order_id;
                    $wallet_amount = $new_balance;
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Transaction Failed: " . $e->getMessage();
                }
            } else {
                $error_message = $resdata['message'] ?? 'Request Failed';
            }
        }
    }
}

// ================= CHECK STATUS (and credit the refund once) =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_status_btn'])) {
    $rowId = (int)($_POST['row_id'] ?? 0);
    $phoneEsc = mysqli_real_escape_string($ak47_conn, $appliedby);

    mysqli_begin_transaction($ak47_conn);
    $row = mysqli_fetch_assoc(mysqli_query($ak47_conn, "SELECT * FROM `ll_test_applications` WHERE `id`=$rowId AND `retailer_id`='$phoneEsc' LIMIT 1 FOR UPDATE"));

    if (!$row || empty($row['order_id'])) {
        mysqli_rollback($ak47_conn);
        $error_message = "Request not found.";
    } else {
        $curl = curl_init(APICENTRE_URL . "/api/ll_exam_status?order_id=" . urlencode($row['order_id']));
        curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 30]);
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);
        $st = $curl_error ? null : json_decode($response, true);

        if (!$st || empty($st['status'])) {
            mysqli_rollback($ak47_conn);
            $error_message = $st['message'] ?? "Could not fetch status. Try again.";
        } else {
            $apiStatus = strtoupper($st['status']);
            $remark    = mysqli_real_escape_string($ak47_conn, $st['remark'] ?? '');
            $attach    = mysqli_real_escape_string($ak47_conn, $st['attachment_url'] ?? '');
            $newStatus = $apiStatus === 'COMPLETED' ? 2 : ($apiStatus === 'REJECTED' ? 3 : (int)$row['status']);
            $ok = mysqli_query($ak47_conn, "UPDATE `ll_test_applications` SET `status`=$newStatus, `remark`='$remark', `attachment_url`='$attach' WHERE `id`=$rowId");

            // Gateway refunded this order: give the fee back to the wallet, once
            if ($ok && $apiStatus === 'REJECTED' && ($st['is_refunded'] ?? '') == '1' && (int)$row['refunded'] === 0 && (float)$row['fee'] > 0) {
                $refund = (float)$row['fee'];
                $bal = (float)mysqli_fetch_assoc(mysqli_query($ak47_conn, "SELECT balance FROM users WHERE phone='$phoneEsc' FOR UPDATE"))['balance'] + $refund;
                $ok = mysqli_query($ak47_conn, "UPDATE users SET balance=balance+$refund WHERE phone='$phoneEsc'")
                   && mysqli_query($ak47_conn, "UPDATE `ll_test_applications` SET `refunded`=1 WHERE `id`=$rowId")
                   && mysqli_query($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES ('$phoneEsc', '$refund', '$bal', 'LL Exam Refund : " . mysqli_real_escape_string($ak47_conn, $row['application_no']) . "', '1', 'Credit')");
                if ($ok) { $wallet_amount = $bal; }
            }

            if ($ok) {
                mysqli_commit($ak47_conn);
                $success_message = "Status: " . $apiStatus . (!empty($st['remark']) ? " - " . $st['remark'] : '');
            } else {
                mysqli_rollback($ak47_conn);
                $error_message = "Failed to update status.";
            }
        }
    }
}

// This user's recent requests
$history = mysqli_query($ak47_conn, "SELECT * FROM `ll_test_applications` WHERE `retailer_id`='" . mysqli_real_escape_string($ak47_conn, $appliedby) . "' ORDER BY `id` DESC LIMIT 50");
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-warning-subtle shadow-none me-3"><span class="fas fa-car text-warning fs-4"></span></div>
                    <div>
                        <h6 class="text-warning fs-10 mb-0">RTO Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Learner Licence <span class="text-warning fw-medium">Exam</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 justify-content-center mb-4">
    <div class="col-lg-5">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-warning">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center">Submit LL Exam Request</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-warning border-0 fs-11">Service charge: <strong>₹<?= number_format($fee, 2); ?></strong> is deducted only when the request is accepted.</div>
                <form method="POST" id="llForm" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Application Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control fw-bold" name="appno" value="<?= htmlspecialchars($_POST['appno'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Application Password <span class="text-danger">*</span></label>
                        <input type="text" class="form-control fw-bold" name="password" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Date of Birth <span class="text-danger">*</span></label>
                        <input type="text" class="form-control fw-bold" id="dob" name="dob" placeholder="DD-MM-YYYY" maxlength="10" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>" required>
                    </div>
                    <button class="btn btn-warning text-dark w-100 fw-bold py-2" type="submit" name="submit_ll_btn">Submit Request</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-header bg-light border-bottom"><h6 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-primary"></i>My Requests</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0 fs-10">
                        <thead class="bg-light"><tr><th class="ps-3">Date</th><th>Application No</th><th>DOB</th><th>Order ID</th><th>Status</th><th class="pe-3"></th></tr></thead>
                        <tbody>
                            <?php if ($history && mysqli_num_rows($history) > 0): while ($h = mysqli_fetch_assoc($history)): ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars($h['created_at']) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($h['application_no']) ?></td>
                                <td><?= htmlspecialchars($h['dob'] ?? '') ?></td>
                                <td class="font-monospace"><?= htmlspecialchars($h['order_id'] ?? '') ?></td>
                                <td>
                                    <?php if ((int)$h['status'] === 2): ?>
                                        <span class="badge bg-success">Completed</span>
                                        <?php if (!empty($h['attachment_url'])): ?><a href="<?= htmlspecialchars($h['attachment_url']) ?>" target="_blank" rel="noopener" class="ms-1">View</a><?php endif; ?>
                                    <?php elseif ((int)$h['status'] === 3): ?>
                                        <span class="badge bg-danger">Rejected</span>
                                        <small class="text-muted d-block"><?= htmlspecialchars($h['remark'] ?? '') ?><?= $h['refunded'] ? ' (refunded)' : '' ?></small>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-3">
                                    <?php if ((int)$h['status'] === 1 && !empty($h['order_id'])): ?>
                                    <form method="POST" class="m-0">
                                        <input type="hidden" name="row_id" value="<?= (int)$h['id'] ?>">
                                        <button type="submit" name="check_status_btn" class="btn btn-xs btn-outline-primary py-0 px-2">Check</button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" class="text-center py-3 text-muted">No requests yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('dob').addEventListener('input', function () {
        let v = this.value.replace(/[^0-9]/g, '').slice(0, 8);
        if (v.length > 4) v = v.slice(0, 2) + '-' + v.slice(2, 4) + '-' + v.slice(4);
        else if (v.length > 2) v = v.slice(0, 2) + '-' + v.slice(2);
        this.value = v;
    });
    document.getElementById('llForm').addEventListener('submit', function() {
        Swal.fire({ title: 'Submitting...', html: 'Please wait...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
    <?php if ($error_message) echo "Swal.fire('Error', " . json_encode($error_message) . ", 'error');"; ?>
    <?php if ($success_message) echo "Swal.fire('Success', " . json_encode($success_message) . ", 'success');"; ?>
</script>

<?php include('footer.php'); ?>
