<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php'); // Dashboard layout ke liye header file

$user_id  = $udata['id'] ?? '';
$username = $udata['phone'] ?? '';

// 1. Dynamic Fee Loader Structure
$fee = 50; 
$fee_query = mysqli_query($ak47_conn, "SELECT `pan_otp_find` FROM `service_free` WHERE `id` = 1 LIMIT 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['pan_otp_find'] !== '' && $fee_row['pan_otp_find'] !== null) {
        $fee = (float)$fee_row['pan_otp_find'];
    }
}

$error_message = '';
$success_message = '';
$api_result = null;

// Form submit hone par API call aur Wallet deduction logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['find_pan_btn'])) {
    $full_name = mysqli_real_escape_string($ak47_conn, $_POST['full_name']);
    $mobile_no = mysqli_real_escape_string($ak47_conn, $_POST['mobile_no']);

    // Database se user ka current balance fetch karein
    $chk_user = mysqli_query($ak47_conn, "SELECT `balance` FROM `users` WHERE `id` = '$user_id' LIMIT 1");
    $user_row = mysqli_fetch_assoc($chk_user);
    $current_wallet = isset($user_row['balance']) ? (float)$user_row['balance'] : 0.00;
    
    if (empty($full_name) || !preg_match('/^[0-9]{10}$/', $mobile_no)) {
        $error_message = "Please enter the name and a valid 10-digit mobile number.";
    } 
    // Wallet Balance Check Condition
    elseif ($current_wallet < $fee) {
        $error_message = "Insufficient Wallet Balance! Required: {$fee} Coins. Available: {$current_wallet} Coins.";
    } 
    else {
        // API Configuration
        $api_token = urlencode($apicentre_key);
        $encoded_name = urlencode($full_name);
        
        // Dynamic API URL generation
        $api_url = APICENTRE_URL . "/api/mobile_to_pan?api_key={$api_token}&Name={$encoded_name}&MobileNo=" . urlencode($mobile_no);

        // cURL or file_get_contents se API request trigger karna
        $response = @file_get_contents($api_url);

        if ($response !== false) {
            $api_result = json_decode($response, true);

            if (isset($api_result['status']) && (string)$api_result['status'] === '200' && !empty($api_result['pan_number'])) {
                
                // --- FIXED SEQUENCE ORDER: Pehle variables initiate karein ---
                $pan = mysqli_real_escape_string($ak47_conn, $api_result['pan_number'] ?? '');
                $txn_id = mysqli_real_escape_string($ak47_conn, $api_result['application_no'] ?? ("MOB2PAN_" . strtoupper(uniqid())));
                $date = date('Y-m-d H:i:s');
                
                // --- FIXED: INSERT LOG DATABASE (Aadhaar_no me mobile_no save kiya) ---
                mysqli_query($ak47_conn, "INSERT INTO `pan_find` (application_no, username, aadhaar_no, full_pan, date) VALUES ('$txn_id','$username','$mobile_no','$pan','$date')");

                // --- FIXED: WALLET DEDUCTION LOGIC (Balance Column Sync) ---
                $new_wallet_balance = $current_wallet - $fee;
                mysqli_query($ak47_conn, "UPDATE `users` SET `balance` = '$new_wallet_balance' WHERE `id` = '$user_id'");
                
                // --- FIXED: WALLET HISTORY LOGIC ---
                $remarks = "Mobile to PAN Find Charge for: " . $full_name;
                $history_query = "INSERT INTO `wallet_history` (`user_id`, `amount`, `type`, `old_balance`, `new_balance`, `tx_id`, `remarks`, `date`) 
                                  VALUES ('$user_id', '$fee', 'minus', '$current_wallet', '$new_wallet_balance', '$txn_id', '$remarks', '$date')";
                
                mysqli_query($ak47_conn, $history_query);

                $success_message = "PAN Details Fetched & Wallet Debited Successfully!";
            } else {
                $error_message = $api_result['message'] ?? "API responded with a failure status.";
            }
        } else {
            $error_message = "Unable to connect to the verification server. Please try again.";
        }
    }
}
?>

<div class="container-fluid py-4">
    
    <!-- Top Header Title Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-100 shadow-none border">
                <div class="row gx-0 flex-between-center p-3">
                    <div class="col-sm-auto d-flex align-items-center">
                        <div class="avatar avatar-xl me-3 bg-200 rounded-circle text-center d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <span class="fas fa-search-plus text-primary fs-2"></span>
                        </div>
                        <div>
                            <h4 class="text-primary fw-bold mb-0">Mobile To PAN Finder</h4>
                            <p class="mb-0 fs-11 text-muted">Find linked PAN card details securely. <strong class="text-danger">Service Cost: <?= $fee; ?> Coins</strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 justify-content-center mb-4">
        <!-- Input Form Section -->
        <div class="col-lg-5">
            <div class="card h-100 shadow-none border border-top border-4 border-primary">
                <div class="card-header bg-light border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-mobile-alt me-2"></i>Search PAN Information</h5>
                </div>
                <div class="card-body bg-white p-4">
                    <form method="POST" autocomplete="off" onsubmit="showLoader('Fetching PAN Details...')">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-800 small">Full Name (As per Document)</label>
                            <input type="text" class="form-control shadow-none border-200 text-uppercase fw-semibold" name="full_name" placeholder="e.g.RANI KUMAR" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-800 small">Registered Mobile Number</label>
                            <input type="text" class="form-control shadow-none border-200" name="mobile_no" maxlength="10" pattern="[0-9]{10}" placeholder="e.g. 9876543210" required>
                        </div>

                        <div class="mt-4">
                            <button class="btn btn-primary w-100 py-2 fw-bold shadow-none" name="find_pan_btn" type="submit">
                                <span class="fas fa-search me-2"></span>Find PAN Card -<?= $fee; ?> Free
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Result Display Section -->
        <div class="col-lg-7">
            <div class="card h-100 shadow-none border border-top border-4 border-success">
                <div class="card-header bg-light border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-success"><i class="fas fa-id-card me-2"></i>Response Data / Results</h5>
                </div>
                <div class="card-body bg-white p-4 d-flex flex-column justify-content-center">
                    
                    <?php if ($api_result && isset($api_result['status']) && $api_result['status'] === true): ?>
                        <!-- Success View Structure -->
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 text-dark">
                                <tbody>
                                    <tr>
                                        <td class="bg-light fw-bold text-secondary" style="width: 35%;">Search Status</td>
                                        <td><span class="badge bg-success-subtle text-success px-2 py-1 fw-bold fs-12 border border-success"><i class="fas fa-check-circle me-1"></i><?= htmlspecialchars($api_result['message'] ?? 'Success'); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-light fw-bold text-secondary">Applicant Name</td>
                                        <td class="text-uppercase fw-bold text-primary"><?= htmlspecialchars($api_result['name'] ?? ''); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-light fw-bold text-secondary">Mobile No.</td>
                                        <td class="fw-medium text-monospace"><?= htmlspecialchars(trim($api_result['mobile_no'] ?? '')); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-light fw-bold text-secondary">PAN Number</td>
                                        <td class="fw-bold text-danger text-monospace fs-5 text-uppercase">
                                            <?php 
                                            // Safely fetch and display standard alphanumeric format or response text
                                            echo htmlspecialchars($api_result['pan_number'] ?? ''); 
                                            ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="bg-light fw-bold text-secondary">Application Ref</td>
                                        <td class="small font-monospace text-muted"><?= htmlspecialchars($api_result['application_no'] ?? ''); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="bg-light fw-bold text-secondary">Points Debited</td>
                                        <td class="fw-bold text-warning-emphasis"><i class="fas fa-coins me-1"></i><?= $fee; ?> Coins</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- Default Empty View Structure -->
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-database fa-3x mb-3 text-200"></i>
                            <h6 class="fw-bold mb-1 text-700">No Active Query Data</h6>
                            <p class="small text-muted mx-auto mb-0" style="max-width: 320px;">
                                Input parameters fill karke submit karein. Wallet deduction aur API response data real-time yahan load hoga.
                            </p>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 Alerts Implementation -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function showLoader(txt) {
    Swal.fire({
        title: txt,
        text: 'Please wait while connecting to gateway...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
}

<?php if(!empty($error_message)): ?>
    Swal.fire({
        icon: 'error',
        title: 'Query Failed',
        text: '<?= addslashes($error_message); ?>',
        confirmButtonText: 'OK'
    });
<?php endif; ?>

<?php if(!empty($success_message)): ?>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '<?= addslashes($success_message); ?>',
        showConfirmButton: false,
        timer: 1500
    });
<?php endif; ?>
</script>

<style>
    .form-control { padding: 0.65rem 1rem; border-radius: 0.375rem; }
    .card { border-radius: 0.75rem; overflow: hidden; }
    .text-monospace { font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
    .fs-11 { font-size: 13px !important; }
    .fs-12 { font-size: 12px !important; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
</style>

<?php include('footer.php'); ?>