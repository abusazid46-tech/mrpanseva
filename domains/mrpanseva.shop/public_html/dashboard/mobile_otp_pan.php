<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// ================= INIT VARIABLES =================
date_default_timezone_set("Asia/Kolkata");
$resdata = null;
$step  = $_POST['step'] ?? 'send';
$state = $_POST['state'] ?? '';
$phone = $_POST['phone'] ?? '';

$user_id  = $udata['id'];
$username = $udata['phone'];

// 1. Dynamic Fee Loader
$fee = 50; 
$fee_query = mysqli_query($ak47_conn, "SELECT `pan_otp_find` FROM `service_free` WHERE `id` = 1 LIMIT 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if (!empty($fee_row['pan_otp_find'])) {
        $fee = (float)$fee_row['pan_otp_find'];
    }
}

$showOtp = false;
$error_message = '';
$success_message = '';

// ================= API CALL HELPER =================
function callApi($url){
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// ================= ACTION 1: SEND OTP =================
$api_key = urlencode($flexsecure_key);


if ($step == 'send' && isset($_POST['phone'])) {
    $current_wallet = (float)$udata['balance'];

    if($current_wallet >= $fee){
        $phone = preg_replace('/\D/', '', $_POST['phone']);

        if(strlen($phone) != 10){
            $error_message = "Invalid 10-Digit Mobile Number";
        } else {
            $url = "https://" . $flexsecureapiurl . "/api/number-otp-pan.php?token=$api_key&action=send_otp&phone_number=$phone";
            $res = callApi($url);

            if (!empty($res) && isset($res['status']) && $res['status'] == true) {
                $state = $res['state'] ?? '';
                $showOtp = true;
                $success_message = "OTP Sent successfully.";
            } else {
                $error_message = $res['message'] ?? 'Failed to send OTP.';
            }
        }
    } else {
        $error_message = "Insufficient Balance! Required: ₹$fee";
    }
}

// ================= ACTION 2: VERIFY OTP =================
if ($step == 'verify' && !empty($_POST['otp'])) {
    $otp = preg_replace('/\D/', '', $_POST['otp']);
    $current_wallet = (float)$udata['balance'];

    if($current_wallet < $fee) {
        $error_message = "Insufficient wallet funds.";
    } else {
        $url = "https://webapi.in.net/api/number-otp-pan.php?token=$api_key&action=verify_otp&phone_number=$phone&otp=$otp&state=$state";
        $api_res = callApi($url);

        if (!empty($api_res) && isset($api_res['status']) && $api_res['status'] == true) {
            
            $p_data = $api_res['data'];
            $pan    = $p_data['pan_number'] ?? '';
            $name   = $p_data['name'] ?? '';
            $dob    = $p_data['dob'] ?? '';
            $gender = $p_data['gender'] ?? '';

            // --- DATABASE TRANSACTIONS ---
            mysqli_begin_transaction($ak47_conn);
            try {
                // 1. Deduct Balance
                $new_balance = $current_wallet - $fee;
                mysqli_query($ak47_conn, "UPDATE `users` SET `balance` = '$new_balance' WHERE `id`='$user_id'");

                // 2. Insert History
                $app_no = 'OTP' . time();
                $date_now = date('Y-m-d H:i:s');
                $remark = "PAN Find via OTP: $phone | PAN: $pan";
                
                mysqli_query($ak47_conn, "INSERT INTO `pan_find` (application_no, username, aadhaar_no, full_pan, date) VALUES ('$app_no','$username','$phone','$pan','$date_now')");

                // 3. Wallet History
                mysqli_query($ak47_conn, "INSERT INTO `wallethistory` (userid, amount, balance, purpose, status, type) VALUES ('$username', '$fee', '$new_balance', '$remark', '1', 'Debit')");

                mysqli_commit($ak47_conn);
                
                $resdata = $p_data;
                $success_message = "PAN Fetched Successfully!";
                $showOtp = false;
            } catch (Exception $e) {
                mysqli_rollback($ak47_conn);
                $error_message = "DB Error: " . $e->getMessage();
            }
        } else {
            $error_message = $api_res['message'] ?? 'Invalid OTP or Expired.';
            $showOtp = true; // Stay on OTP screen
        }
    }
}
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary-subtle shadow-none border border-primary">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="icon-item bg-primary text-white me-3"><i class="fas fa-search-location"></i></div>
                    <div>
                        <h4 class="mb-0 text-primary fw-bold">PAN Card Finder (Mobile OTP)</h4>
                        <p class="mb-0 small">Find PAN Number securely. Charge: <strong class="text-danger">₹<?= $fee; ?></strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 justify-content-center">
        <!-- Form Section -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 border-top border-4 border-primary">
                <div class="card-header bg-light"><h5 class="mb-0 fw-bold">Authentication</h5></div>
                <div class="card-body">
                    
                    <?php if (!$showOtp): ?>
                        <form method="POST">
                            <input type="hidden" name="step" value="send">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Mobile Number</label>
                                <input type="text" class="form-control form-control-lg" name="phone" value="<?= $phone ?>" maxlength="10" placeholder="Enter Linked Mobile" required>
                            </div>
                            <button class="btn btn-primary w-100 fw-bold" type="submit" onclick="showLoader('Sending OTP...')">Send OTP</button>
                        </form>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="step" value="verify">
                            <input type="hidden" name="phone" value="<?= $phone ?>">
                            <input type="hidden" name="state" value="<?= $state ?>">
                            <div class="alert alert-info py-2 small">OTP sent to <b><?= $phone ?></b></div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Enter 4 or 6 Digit OTP</label>
                                <input type="text" class="form-control form-control-lg text-center fw-bold" name="otp" maxlength="6" placeholder="******" required autofocus>
                            </div>
                            <button class="btn btn-success w-100 fw-bold" type="submit" onclick="showLoader('Verifying...')">Verify & Fetch PAN</button>
                            <a href="" class="btn btn-link w-100 btn-sm mt-2">Resend/Cancel</a>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- Result Section -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 border-top border-4 border-success">
                <div class="card-header bg-light"><h5 class="mb-0 fw-bold">Result Data</h5></div>
                <div class="card-body">
                    <?php if ($resdata): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <tr class="bg-light"><th>Field</th><th>Details</th></tr>
                                <tr><td>PAN Number</td><td class="fw-bold text-danger fs-5"><?= $resdata['pan_number'] ?></td></tr>
                                <tr><td>Name</td><td class="text-uppercase"><?= $resdata['name'] ?></td></tr>
                                <tr><td>DOB</td><td><?= $resdata['dob'] ?></td></tr>
                                <tr><td>Gender</td><td><?= ($resdata['gender']=='M' ? 'MALE' : 'FEMALE') ?></td></tr>
                                <tr><td>Status</td><td class="text-success fw-bold">SUCCESS</td></tr>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-id-card fa-3x mb-3 opacity-25"></i>
                            <p>Enter mobile and verify OTP to see PAN details here.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showLoader(txt) {
    Swal.fire({ title: txt, allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
}
<?php if($error_message): ?>
    Swal.fire({ icon: 'error', title: 'Error', text: '<?= $error_message ?>' });
<?php endif; ?>
<?php if($success_message): ?>
    Swal.fire({ icon: 'success', title: 'Success', text: '<?= $success_message ?>', timer: 2000, showConfirmButton: false });
<?php endif; ?>
</script>

<?php include('footer.php'); ?>