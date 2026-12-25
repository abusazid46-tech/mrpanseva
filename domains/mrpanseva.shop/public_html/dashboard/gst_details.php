<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata");

// Fee settings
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

// Each APICentre detail field arrives as {"value": ...}
function gstVal($details, $key) {
    $v = $details[$key]['value'] ?? '';
    return is_array($v) ? implode(', ', array_map('strval', $v)) : (string)$v;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_gst_btn'])) {
    $gstNo = strtoupper(trim($_POST['gst_number'] ?? ''));

    if (!preg_match("/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/", $gstNo)) {
        $error_message = "Invalid GST Number Format!";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Low Balance!', 'Please recharge your wallet.', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($apicentre_key);
        $url = APICENTRE_URL . "/api/gst_details?api_key=" . $api_key . "&gst=" . urlencode($gstNo);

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

            if ((string)($resdata['status'] ?? '') === '200' && !empty($resdata['details'])) {
                $d = $resdata['details'];
                mysqli_begin_transaction($ak47_conn);
                try {
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");

                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'GST Detail Check', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    $app_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('GST' . time()));
                    $legal_name = mysqli_real_escape_string($ak47_conn, gstVal($d, 'legal_name'));
                    $trade_name = mysqli_real_escape_string($ak47_conn, gstVal($d, 'trade_name'));
                    $status_gst = mysqli_real_escape_string($ak47_conn, gstVal($d, 'status'));
                    $c_date = date('Y-m-d H:i:s');

                    $insert_sql = "INSERT INTO `gst_history` (`application_no`, `username`, `gstin`, `legal_name`, `trade_name`, `gst_status`, `date`)
                                   VALUES ('$app_no', '$appliedby', '$gstNo', '$legal_name', '$trade_name', '$status_gst', '$c_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "GST Details Fetched Successfully!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Transaction Failed";
                    $resdata = [];
                }
            } else {
                $error_message = $resdata['message'] ?? 'Invalid GSTIN or Data Not Found.';
                $resdata = [];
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
                        <h4 class="text-primary fw-bold mb-0">GST <span class="text-info fw-medium">Details</span></h4>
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
                <h5 class="mb-0 text-primary fw-bold">GSTIN Search</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0 fs-11">Search Charge: <strong>₹<?= number_format($fee, 2); ?></strong></div>
                <form method="POST" id="gstForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Enter 15-Character GSTIN</label>
                        <input type="text" class="form-control fw-bold text-uppercase" name="gst_number" placeholder="e.g. 20DPVPP9203R1Z1" maxlength="15" value="<?= htmlspecialchars($_POST['gst_number'] ?? '') ?>" required>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold py-2" type="submit" name="check_gst_btn">Fetch GST Details</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata['details'])):
    $d = $resdata['details'];
    $isActive = strcasecmp(gstVal($d, 'status'), 'Active') === 0;
    $regDate = gstVal($d, 'registration_date');
?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-<?= $isActive ? 'success' : 'danger' ?>">
            <div class="card-header bg-<?= $isActive ? 'success' : 'danger' ?> text-white py-2">
                <h5 class="mb-0 text-white">GST Details: <?= htmlspecialchars($resdata['gst'] ?? '') ?></h5>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless fs-10 mb-0">
                    <tr><th width="40%">Legal Name:</th><td class="fw-bold text-900"><?= htmlspecialchars(gstVal($d, 'legal_name')) ?></td></tr>
                    <tr><th>Constitution:</th><td><?= htmlspecialchars(gstVal($d, 'constitution')) ?></td></tr>
                    <tr><th>GST Status:</th><td><span class="badge badge-subtle-<?= $isActive ? 'success' : 'danger' ?>"><?= htmlspecialchars(gstVal($d, 'status')) ?></span></td></tr>
                    <tr><th>Taxpayer Type:</th><td><?= htmlspecialchars(gstVal($d, 'tax_payer_type')) ?></td></tr>
                    <tr><th>Registration Date:</th><td><?= $regDate ? htmlspecialchars(date('d-m-Y', strtotime($regDate))) : 'N/A' ?></td></tr>
                    <tr><th>State Jurisdiction:</th><td><?= htmlspecialchars(gstVal($d, 'state_jurisdiction')) ?></td></tr>
                </table>
                <small class="text-muted d-block mt-2">Application No: <?= htmlspecialchars($resdata['application_no'] ?? '') ?></small>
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
    <?php if($error_message) echo "Swal.fire('Error', " . json_encode($error_message) . ", 'error');"; ?>
    <?php if($success_message) echo "Swal.fire('Success', " . json_encode($success_message) . ", 'success');"; ?>
</script>

<?php include('footer.php'); ?>
