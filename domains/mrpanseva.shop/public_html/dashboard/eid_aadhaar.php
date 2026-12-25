<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन कॉन्फ़िगरेशन
date_default_timezone_set("Asia/Kolkata"); 

// डिफ़ॉल्ट फ़ीस सेटिंग्स
$fee = 25.00; 


$resdata = [];
$error_message = '';$success_message = '';
$appliedby =$udata['phone'];
$wallet_amount = (float)$udata['balance'];

$step_view = 1; // 1 = Enter EID & Mobile, 2 = Enter OTP

// FORM SUBMISSION CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // STEP 1: GENERATE OTP REQUEST
    if (isset($_POST['generate_otp_btn'])) {
        $eid = trim($_POST['eid'] ?? '');
        $mobile = trim($_POST['mobileNumber'] ?? '');

        // इनपुट वैलिडेशन
        if (empty($eid)) {$error_message = "Please enter Enrolment ID (EID)";
        } elseif (empty($mobile) || !preg_match('/^[0-9]{10}$/', $mobile)) {$error_message = "Invalid 10-digit Mobile Number Format";
        } elseif ($wallet_amount <$fee) {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire('Wallet Balance Low!', 'Please Recharge Now!', 'error').then(() => {
                    window.location='wallet.php';
                });
            });
            </script>";
            exit;
        } else {
            $api_key = urlencode($flexsecure_key);
            $url = "https://webapi.in.net/api/eid_info.php?token=$api_key&step=generate_otp&eid=$eid&mobileNumber=$mobile";

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
            ));

            $response = curl_exec($curl);
            $curl_error = curl_error($curl);
            curl_close($curl);

            if ($curl_error) {$error_message = "API Server Connection Failed";
            } else {
                $api_response = json_decode($response, true) ?? [];

                if (isset($api_response['status']) && $api_response['status'] == true) {$success_message = $api_response['message'] ?? 'OTP sent successfully';$otpTxnId = $api_response['txnId'] ?? '';$step_view = 2; // Move to OTP verification step
                } else {
                    $error_message =$api_response['message'] ?? 'Failed to generate OTP.';
                }
            }
        }
    }

    // STEP 2: VERIFY OTP & FETCH DETAILS
    elseif (isset($_POST['verify_otp_btn'])) {
        $eid = trim($_POST['eid'] ?? '');
        $mobile = trim($_POST['mobileNumber'] ?? '');
        $otp = trim($_POST['otp'] ?? '');
        $otpTxnId = trim($_POST['otpTxnId'] ?? '');

        if (empty($otp) || !preg_match('/^[0-9]{4,6}$/', $otp)) {$error_message = "Please enter a valid OTP";
            $step_view = 2;
        } elseif ($wallet_amount <$fee) {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire('Wallet Balance Low!', 'Please Recharge Now!', 'error').then(() => {
                    window.location='wallet.php';
                });
            });
            </script>";
            exit;
        } else {
            $api_key = urlencode($flexsecure_key);
            $url = "https://webapi.in.net/api/eid_info.php?token=$api_key&step=verify_otp&eid=$eid&mobileNumber=$mobile&otp=$otp&otpTxnId=" . urlencode($otpTxnId);

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
            ));

            $response = curl_exec($curl);
            $curl_error = curl_error($curl);
            curl_close($curl);

            if ($curl_error) {$error_message = "API Server Connection Failed";
                $step_view = 2;
            } else {
                $resdata = json_decode($response, true) ?? [];

                if (isset($resdata['status']) && $resdata['status'] == true && !empty($resdata['data'])) {

                    // डेटाबेस ट्रांजैक्शन सुरक्षा प्रणाली
                    mysqli_begin_transaction($ak47_conn);

                    try {
                        // 1. बैलेंस कम करें
                        $debit_fee = $wallet_amount -$fee;
                        $update_wallet = mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                        if (!$update_wallet) {
                            throw new Exception("Wallet deduction failed.");
                        }

                        // 2. वॉलेट हिस्ट्री लॉग जेनरेट करें
                        $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'EID to Aadhaar Search', '1', 'Debit')");
                        mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee,$debit_fee);
                        mysqli_stmt_execute($stmt_wallet);
                        mysqli_stmt_close($stmt_wallet);

                        $fullName = mysqli_real_escape_string($ak47_conn,$resdata['data']['Name'] ?? 'N/A');
                        $full_aadhar = mysqli_real_escape_string($ak47_conn, $resdata['data']['Aadhar'] ?? 'N/A');$application_no = 'EID' . time();
                        $current_date = date('Y-m-d H:i:s');

                        // 3. डेटाबेस में रिकॉर्ड सेव करें
                        $insert_sql = "INSERT INTO `eid_uid_history` (`application_no`, `username`, `eid_no`, `aadhaar_no`, `full_name`, `date`) 
                                       VALUES ('$application_no', '$appliedby', '$eid', '$full_aadhar', '$fullName', '$current_date')";
                        
                        if (!mysqli_query($ak47_conn,$insert_sql)) {
                            throw new Exception("Failed to save history log into SQL.");
                        }

                        mysqli_commit($ak47_conn);$success_message = "Aadhaar Details Fetched Successfully!";
                        $step_view = 3; // Success Result View

                    } catch (Exception $e) {
                        mysqli_rollback($ak47_conn);$error_message = "Transaction Failed: " . $e->getMessage();$step_view = 2;
                    }

                } else {
                    $error_message = $resdata['message'] ?? 'Invalid OTP or Data Not Found.';$step_view = 2;
                }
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
                    <div class="icon-item bg-primary-subtle shadow-none me-3">
                        <span class="fas fa-id-card text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Aadhaar Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Find Aadhaar <span class="text-info fw-medium">via EID</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="eid_aadhaar_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-fingerprint me-2 text-primary"></i>EID to Aadhaar Recovery</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted upon successful fetching.</p>
                </div>
                
                <?php if ($step_view == 1): ?>
                <!-- STEP 1 FORM -->
                <form method="POST" id="eidForm" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-900">Enrolment ID (EID) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-barcode"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold" id="eid" name="eid" placeholder="Enter Enrolment ID (EID)" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Registered Mobile Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-phone"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold" id="mobileNumber" name="mobileNumber" placeholder="Enter 10-digit mobile number" maxlength="10" required>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100 fw-bold shadow-none py-2" type="submit" name="generate_otp_btn">
                        <i class="fas fa-paper-plane me-2"></i> Send OTP
                    </button>
                </form>
                <?php endif; ?>

                <?php if ($step_view == 2): ?>
                <!-- STEP 2 FORM: OTP VERIFICATION -->
                <form method="POST" id="otpForm" autocomplete="off">
                    <input type="hidden" name="eid" value="<?= htmlspecialchars($_POST['eid'] ?? ''); ?>">
                    <input type="hidden" name="mobileNumber" value="<?= htmlspecialchars($_POST['mobileNumber'] ?? ''); ?>">
                    <input type="hidden" name="otpTxnId" value="<?= htmlspecialchars($otpTxnId ?? ''); ?>">

                    <div class="alert alert-success py-2 mb-3 fs-10">
                        <i class="fas fa-check-circle me-1"></i> OTP has been sent successfully.
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Enter OTP <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-key"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold text-center fs-8" id="otp" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required autofocus>
                        </div>
                    </div>
                    
                    <button class="btn btn-success w-100 fw-bold shadow-none py-2" type="submit" name="verify_otp_btn">
                        <i class="fas fa-check-double me-2"></i> Verify OTP & Fetch Details
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="eid_aadhaar.php" class="text-muted fs-10"><i class="fas fa-arrow-left me-1"></i> Start Over / Change EID</a>
                    </div>
                </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php if (($step_view == 3 || !empty($resdata)) && isset($resdata['data'])): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border">
            <div class="card-header bg-success text-white py-2">
                <h5 class="mb-0 text-white"><i class="fas fa-check-circle me-2"></i> Aadhaar Information Fetched</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped fs-10 mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Aadhaar Number</th>
                                <td class="fw-bold text-primary fs-8">
                                    <?= htmlspecialchars($resdata['data']['Aadhar'] ?? 'N/A'); ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td class="fw-bold text-success fs-9">
                                    <?= htmlspecialchars($resdata['data']['Name'] ?? 'N/A'); ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Mobile Number</th>
                                <td class="text-muted">
                                    <?= htmlspecialchars($resdata['data']['Mobile'] ?? 'N/A'); ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge bg-success px-2 py-1">Success</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 text-center">
                    <a href="eid_aadhaar.php" class="btn btn-sm btn-primary fw-bold"><i class="fas fa-search me-1"></i> Search Another EID</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('eid')?.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    document.getElementById('mobileNumber')?.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    document.getElementById('eidForm')?.addEventListener('submit', function() {
        Swal.fire({
            title: 'Generating OTP...',
            html: 'Please wait while we request OTP on your mobile...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });

    document.getElementById('otpForm')?.addEventListener('submit', function() {
        Swal.fire({
            title: 'Verifying OTP...',
            html: 'Fetching Aadhaar details securely, please wait...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });

    <?php if(!empty($error_message)): ?>
        Swal.fire('Error', '<?= addslashes($error_message); ?>', 'error');
    <?php endif; ?>

    <?php if(!empty($success_message) &&$step_view != 2): ?>
        Swal.fire('Success', '<?= addslashes($success_message); ?>', 'success');
    <?php endif; ?>
</script>

<?php include('footer.php'); ?>