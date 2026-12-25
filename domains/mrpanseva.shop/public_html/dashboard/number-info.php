<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 

// फीस सेटिंग्स
$fee = 5.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `number_info_fee` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    $fee = (float)($fee_row['number_info_fee'] ?? 5.00);
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_number_btn'])) {
    $mobile = trim($_POST['mobile_no'] ?? '');

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $error_message = "Invalid 10-digit Mobile Number!";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Low Balance!', 'Please recharge now.', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($flexsecure_key);
        $url = "https://" . $flexsecureapiurl . "/api/number_details.php?token=$api_key&number=$mobile";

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

            if (isset($resdata['status']) && $resdata['status'] == 'success' && !empty($resdata['results'])) {
                mysqli_begin_transaction($ak47_conn);
                try {
                    // Wallet Update
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    
                    // Wallet History
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'Mobile Number Info Check', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    // Search History
                    $app_no = 'NUM' . time();
                    $m_num = mysqli_real_escape_string($ak47_conn, $mobile);
                    $total = (int)($resdata['total_records'] ?? count($resdata['results']));
                    $c_date = date('Y-m-d H:i:s');

                    $insert_sql = "INSERT INTO `number_info_history` (`application_no`, `username`, `mobile_no`, `total_found`, `date`) 
                                   VALUES ('$app_no', '$appliedby', '$m_num', '$total', '$c_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "Records found successfully!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database Error";
                }
            } else {
                $error_message = $resdata['message'] ?? 'No records found for this number.';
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
                    <div class="icon-item bg-primary-subtle shadow-none me-3"><span class="fas fa-id-card text-primary fs-4"></span></div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Search Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Mobile <span class="text-info fw-medium">Ownership Info</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="number_info_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-history me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-light text-center border-bottom">
                <h5 class="mb-0 text-primary fw-bold">Enter Mobile Number to Search</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0 fs-11">Charge: <strong>₹<?= number_format($fee, 2); ?></strong> per successful search.</div>
                <form method="POST" id="numForm" autocomplete="off">
                    <div class="mb-4">
                        <label class="form-label fw-bold">10-Digit Mobile Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">+91</span>
                            <input type="text" class="form-control fw-bold" name="mobile_no" placeholder="81460XXXXX" maxlength="10" required autofocus>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold py-2" type="submit" name="search_number_btn">Search Records</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata['results'])): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-10">
        <h5 class="mb-3 text-800"><i class="fas fa-database me-2"></i> Found <?= htmlspecialchars($resdata['total_records'] ?? count($resdata['results'])) ?> Records</h5>
        <div class="row g-3">
            <?php foreach ($resdata['results'] as $row): 
                // एड्रेस को साफ़ करने के लिए ! को हटाकर कोमा लगायें
                $clean_address = str_replace('!', ', ', $row['address'] ?? '');
               
            ?>
            <div class="col-md-6">
                <div class="card border shadow-none h-100">
                    <div class="card-body fs-10">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar avatar-xl me-2">
                                <div class="avatar-name rounded-circle"><span><?= substr($row['name'] ?? 'U', 0, 1) ?></span></div>
                            </div>
                            <div>
                                <h6 class="mb-0 text-primary fw-bold"><?= htmlspecialchars($row['name'] ?? '') ?></h6>
                                <p class="mb-0 small text-600">Circle: <?= htmlspecialchars($row['circle'] ?? 'N/A') ?></p>
                            </div>
                        </div>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th class="ps-0 text-700" width="35%">Father Name:</th><td class="text-900"><?= htmlspecialchars($row['fname'] ?? '') ?></td></tr>
                            <tr><th class="ps-0 text-700">Mobile:</th><td class="text-900 fw-bold"><?= htmlspecialchars($row['mobile'] ?? '') ?></td></tr>
                            <tr><th class="ps-0 text-700">Aadhaar Ref:</th><td class="text-muted"><?= htmlspecialchars($row['aadhar'] ?? '') ?></td></tr>
                            <tr><th class="ps-0 text-700">Address:</th><td class="text-800 small"><?= htmlspecialchars($clean_address) ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('numForm').addEventListener('submit', function() {
        Swal.fire({ title: 'Searching...', html: 'Fetching KYC data from records...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
    <?php if($error_message) echo "Swal.fire('Error', " . json_encode($error_message) . ", 'error');"; ?>
    <?php if($success_message) echo "Swal.fire('Success', " . json_encode($success_message) . ", 'success');"; ?>
</script>

<?php include('footer.php'); ?>