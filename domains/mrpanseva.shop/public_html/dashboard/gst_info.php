<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 

// फीस सेटिंग्स
$fee = 5.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `gst_check_fee` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    $fee = (float)($fee_row['gst_check_fee'] ?? 5.00);
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_gst_btn'])) {
    $panNo = strtoupper(trim($_POST['pan_number'] ?? ''));

    // PAN format validation (10 characters)
    if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $panNo)) {
        $error_message = "Invalid PAN Number Format!";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Low Balance!', 'Please recharge your wallet.', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($apicentre_key);
        $url = APICENTRE_URL . "/api/pan_to_gst?api_key=" . $api_key . "&pan=" . urlencode($panNo);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);

        if ($curl_error) {
            $error_message = "API Server Timeout";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if ((string)($resdata['status'] ?? '') === '200' && !empty($resdata['items'])) {
                mysqli_begin_transaction($ak47_conn);
                try {
                    // Wallet Debit
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    
                    // Wallet Log
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'GST Detail Check', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    // GST History Log
                    $app_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('GST' . time()));
                    $gstins = mysqli_real_escape_string($ak47_conn, implode(', ', array_column($resdata['items'], 'gstin')));
                    $legal_name = mysqli_real_escape_string($ak47_conn, 'PAN: ' . $panNo);
                    $trade_name = mysqli_real_escape_string($ak47_conn, count($resdata['items']) . ' GSTIN(s) found');
                    $active = in_array('Active', array_column($resdata['items'], 'auth_status'), true);
                    $status_gst = $active ? 'Active' : 'Inactive';
                    $c_date = date('Y-m-d H:i:s');

                    $insert_sql = "INSERT INTO `gst_history` (`application_no`, `username`, `gstin`, `legal_name`, `trade_name`, `gst_status`, `date`) 
                                   VALUES ('$app_no', '$appliedby', '$gstins', '$legal_name', '$trade_name', '$status_gst', '$c_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "GST Details Fetched Successfully!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Transaction Failed";
                }
            } else {
                $error_message = $resdata['message'] ?? 'Invalid GSTIN or Data Not Found.';
            }
        }
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-primary-subtle shadow-none me-3"><span class="fas fa-file-invoice text-primary fs-4"></span></div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Taxation Services</h6>
                        <h4 class="text-primary fw-bold mb-0">PAN to <span class="text-info fw-medium">GST</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="gst_history_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-history me-1"></i> Search History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-top border-4 border-primary shadow-sm">
            <div class="card-header bg-light text-center border-bottom">
                <h5 class="mb-0 text-primary fw-bold">Find GSTINs by PAN</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0 fs-11">Search Charge: <strong>₹<?= number_format($fee, 2); ?></strong></div>
                <form method="POST" id="gstForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Enter 10-Character PAN Number</label>
                        <input type="text" class="form-control fw-bold text-uppercase" name="pan_number" placeholder="e.g. DPVPP9203R" maxlength="10" required>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold py-2" type="submit" name="check_gst_btn">Find GST Numbers</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata['items'])): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-success">
            <div class="card-header bg-success text-white py-2 d-flex justify-content-between">
                <h5 class="mb-0 text-white">GSTINs linked with <?= htmlspecialchars($resdata['pan'] ?? $panNo) ?></h5>
                <span class="badge bg-white text-success"><?= (int)($resdata['count'] ?? count($resdata['items'])) ?> found</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-striped mb-0 fs-10">
                    <thead class="bg-light"><tr><th class="ps-3">#</th><th>GSTIN</th><th>State</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($resdata['items'] as $i => $it): $act = ($it['auth_status'] ?? '') === 'Active'; ?>
                        <tr>
                            <td class="ps-3"><?= $i + 1 ?></td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars($it['gstin'] ?? '') ?></td>
                            <td><?= htmlspecialchars($it['state'] ?? '') ?></td>
                            <td><span class="badge badge-subtle-<?= $act ? 'success' : 'danger' ?>"><?= htmlspecialchars($it['auth_status'] ?? '') ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('gstForm').addEventListener('submit', function() {
        Swal.fire({ title: 'Searching...', html: 'Verifying GSTIN records...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
    <?php if($error_message) echo "Swal.fire('Error', '$error_message', 'error');"; ?>
    <?php if($success_message) echo "Swal.fire('Success', '$success_message', 'success');"; ?>
</script>

<?php include('footer.php'); ?>