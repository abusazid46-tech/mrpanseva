<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 

// डिफ़ॉल्ट फ़ीस
$fee = 1.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `sim_check_fee` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    $fee = (float)($fee_row['sim_check_fee'] ?? 1.00);
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_sim_btn'])) {
    $mobileNumber = trim($_POST['mobile_number'] ?? '');

    if (!preg_match('/^[0-9]{10}$/', $mobileNumber)) {
        $error_message = "Invalid 10-digit Mobile Number";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Low Balance!', 'Please recharge your wallet.', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($flexsecure_key);
        $url = "https://" . $flexsecureapiurl . "/api/sim_details.php?token=$api_key&number=$mobileNumber";

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30,
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);

        if ($curl_error) {
            $error_message = "API Server Error";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if (isset($resdata['status']) && $resdata['status'] == true) {
                mysqli_begin_transaction($ak47_conn);
                try {
                    // Wallet Deduction
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    
                    // Wallet History
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'SIM Info Check', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    // Save History
                    $app_no = 'SIM' . time();
                    $operator = mysqli_real_escape_string($ak47_conn, $resdata['operator']);
                    $circle = mysqli_real_escape_string($ak47_conn, $resdata['circle']);
                    $company = mysqli_real_escape_string($ak47_conn, $resdata['company']);
                    $c_date = date('Y-m-d H:i:s');

                    $insert_sql = "INSERT INTO `sim_history` (`application_no`, `username`, `mobile_no`, `operator`, `circle`, `company`, `date`) 
                                   VALUES ('$app_no', '$appliedby', '$mobileNumber', '$operator', '$circle', '$company', '$c_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "Mobile Details Fetched!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database Error";
                }
            } else {
                $error_message = $resdata['message'] ?? 'Invalid Mobile Number';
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
                    <div class="icon-item bg-primary-subtle shadow-none me-3"><span class="fas fa-sim-card text-primary fs-4"></span></div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Telecom Services</h6>
                        <h4 class="text-primary fw-bold mb-0">SIM / Operator <span class="text-info fw-medium">Info</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="sim_history_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom text-center">
                <h5 class="mb-0 text-primary fw-bold">Mobile Operator Finder</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-warning border-0 fs-11">Charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted.</div>
                <form method="POST" id="simForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">+91</span>
                            <input type="text" class="form-control fw-bold" name="mobile_number" placeholder="Enter 10 Digit Number" maxlength="10" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold" type="submit" name="check_sim_btn">Fetch Details</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata) && isset($resdata['mobile'])): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card border-success">
            <div class="card-header bg-success text-white py-2"><h5 class="mb-0 text-white">SIM Card Information</h5></div>
            <div class="card-body">
                <table class="table table-bordered fs-10 mb-0">
                    <tr><th width="40%">Mobile Number</th><td class="fw-bold"><?= $resdata['mobile'] ?></td></tr>
                    <tr><th>Operator</th><td class="text-primary fw-bold"><?= $resdata['operator'] ?> (<?= $resdata['operator_code'] ?>)</td></tr>
                    <tr><th>Telecom Circle</th><td><?= $resdata['circle'] ?> (<?= $resdata['circle_code'] ?>)</td></tr>
                    <tr><th>Company</th><td><?= $resdata['company'] ?></td></tr>
                    <tr><th>Coordinates</th><td>Lat: <?= $resdata['lat'] ?>, Lon: <?= $resdata['lon'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('simForm').addEventListener('submit', function() {
        Swal.fire({ title: 'Fetching...', html: 'Please wait...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
    <?php if($error_message) echo "Swal.fire('Error', '$error_message', 'error');"; ?>
    <?php if($success_message) echo "Swal.fire('Success', '$success_message', 'success');"; ?>
</script>

<?php include('footer.php'); ?>