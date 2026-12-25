<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set('Asia/Kolkata');

// ================= INIT & FEE CONFIG =================
$charge = 25.00; // Default Fee
$fee_query = mysqli_query($ak47_conn, "SELECT `voter_otp_pdf` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if (!empty($fee_row['voter_otp_pdf'])) {
        $charge = floatval($fee_row['voter_otp_pdf']);
    }
}

if (!function_exists('clean')) {
    function clean($conn, $data) {
        return mysqli_real_escape_string($conn, trim($data));
    }
}

$user = clean($ak47_conn, $udata['phone']);
$API_KEY = urlencode($flexsecure_key);

$showOtpForm = false;
$showPdfButton = false;
$epic = '';
$pdfFile = '';
$error_message = '';
$status = '';

// Session state persistent rakhne ke liye check
if (!empty($_SESSION['otp_sent']) && !empty($_SESSION['otp_epic'])) {
    $showOtpForm = true;
    $epic = $_SESSION['otp_epic'];
}

// API Curl Handler
function callApi($url){
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 120,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// ================= FORM POST PROCESSING =================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. SEND OTP REQUEST
    if (isset($_POST['send_otp_btn'])) {
        $epic = strtoupper(clean($ak47_conn, $_POST['epic_no'] ?? ''));

        if (!empty($epic)) {
            $url = "https://" . $flexsecureapiurl . "/api/voter_pdf.php?token=$API_KEY&voter_no=" . urlencode($epic);
            $resdata = callApi($url);

            if (isset($resdata['status']) && $resdata['status'] == "100") {
                $_SESSION['otp_sent'] = true;
                $_SESSION['otp_epic'] = $epic;
                $showOtpForm = true;
                $status = "otp_sent_success";
            } else {
                $error_message = $resdata['message'] ?? 'Failed to send OTP. Try again.';
            }
        } else {
            $error_message = "Please enter a valid EPIC Number.";
        }
    }

    // 2. VERIFY OTP & GENERATE PDF REQUEST
    elseif (isset($_POST['verify_otp_btn'])) {
        $epic = strtoupper(clean($ak47_conn, $_POST['epic_hidden'] ?? ''));
        $otp  = clean($ak47_conn, $_POST['otp_code'] ?? '');

        if (!empty($epic) && !empty($otp)) {
            if ($udata['balance'] >= $charge) {
                $url = "https://" . $flexsecureapiurl . "/api/voter_pdf.php?token=$API_KEY&voter_no=" . urlencode($epic) . "&otp=" . urlencode($otp);
                $resdata = callApi($url);

                if (isset($resdata['status']) && $resdata['status'] == "100") {
                    if (empty($resdata['pdf_base64'])) {
                        $error_message = "OTP Verified but PDF Data not received from API.";
                    } else {
                        // Create directory structure dynamically if missing
                        if (!is_dir("pdf")) {
                            mkdir("pdf", 0777, true);
                        }

                        $safeEpic = preg_replace('/[^a-zA-Z0-9]/', '_', $epic);
                        $fileName = "uploads/vot_pdfs/" . $safeEpic . "_" . time() . ".pdf";
                        
                        // Save physical file asset 
                        file_put_contents($fileName, base64_decode($resdata['pdf_base64']));
                        $pdfFile = $fileName;

                        // Transaction Database Operations Begin
                        mysqli_begin_transaction($ak47_conn);
                        
                        $date_time = date('Y-m-d H:i:s');
                        $remark = "Voter Card OTP PDF Processed for EPIC: " . $epic;
                        $newbalance = $udata['balance'] - $charge;

                        // A. Insert Log into main tracking list for reports
                        $voter_name = clean($ak47_conn, $resdata['name'] ?? 'VOTER CARD');
                        $insert_list = mysqli_query($ak47_conn, "INSERT INTO `voter_pdf` 
                            (`username`, `epicno`, `name`, `pdfpath`, `status`, `created_at`) 
                            VALUES ('$user', '$epic', '$voter_name', '$pdfFile', 'Success', '$date_time')");

                        // B. Log into wallet audit logs
                        $insert_wallet = mysqli_query($ak47_conn, "INSERT INTO `wallethistory`
                            (`userid`,`amount`,`balance`,`purpose`,`status`,`type`)
                            VALUES ('$user','$charge','$newbalance','$remark','1','Debit')");

                        // C. Deduct active account balance metrics safely
                        $update_user = mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $charge WHERE phone = '$user' AND balance >= $charge");

                        if ($insert_list && $insert_wallet && $update_user && mysqli_affected_rows($ak47_conn) > 0) {
                            mysqli_commit($ak47_conn);
                            
                            unset($_SESSION['otp_sent']);
                            unset($_SESSION['otp_epic']);
                            
                            $showPdfButton = true;
                            $showOtpForm = false;
                            $status = "pdf_download_success";
                        } else {
                            mysqli_rollback($ak47_conn);
                            $error_message = "Database synchronization error. Order Aborted.";
                        }
                    }
                } else {
                    $error_message = $resdata['message'] ?? 'Invalid OTP entered or verification expired.';
                    // Clear state to enforce fresh start on single failure
                    unset($_SESSION['otp_sent']);
                    unset($_SESSION['otp_epic']);
                    $showOtpForm = false;
                }
            } else {
                $error_message = "Insufficient Wallet Balance! Please recharge.";
            }
        } else {
            $error_message = "Mandatory execution targets are missing.";
        }
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-info-subtle shadow-none me-3">
                        <span class="fas fa-file-pdf text-info fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-info fs-10 mb-0">Election Commission</h6>
                        <h4 class="text-primary fw-bold mb-0">Voter Card <span class="fw-medium">PDF Download</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-control form-control-sm bg-white border-200 shadow-sm px-3">
                            <span class="fas fa-wallet text-success me-2"></span>
                            <span class="fw-bold text-success">Balance: ₹<?php echo number_format((float)($udata['balance'] ?? 0), 2); ?></span>
                        </div>
                        <a href="voter_pdf_list.php" class="btn btn-sm btn-outline-info shadow-none fw-bold"><i class="fas fa-list me-1"></i> View Download History</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-info">
            <div class="card-header bg-body-tertiary border-bottom">
                <h5 class="mb-0 text-info fw-bold text-center"><i class="fas fa-download me-2"></i>Download Original Voter PDF</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                
                <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-info"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($charge, 2); ?></strong>. Deducted only when target PDF fetches successfully.</p>
                </div>
                
                <?php if (!$showOtpForm && !$showPdfButton): ?>
                <!-- STEP 1: REQUEST OTP FORM -->
                <form method="POST" autocomplete="off" id="sendOtpForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">EPIC Number (Voter ID) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-id-card text-info"></i></span>
                            <input type="text" class="form-control shadow-none text-uppercase text-dark fw-bold" name="epic_no" placeholder="e.g., ABC1234567" required autofocus>
                        </div>
                    </div>
                    
                    <button type="submit" name="send_otp_btn" class="btn btn-info text-white w-100 fw-bold shadow-none py-2" onclick="showLoader('Sending OTP Requests...')">
                        <i class="fas fa-paper-plane me-2"></i> Get OTP
                    </button>
                </form>
                <?php endif; ?>

                <?php if ($showOtpForm): ?>
                <!-- STEP 2: VERIFY OTP FORM -->
                <form method="POST" autocomplete="off" id="verifyOtpForm">
                    <input type="hidden" name="epic_hidden" value="<?php echo htmlspecialchars($epic); ?>">
                    
                    <div class="alert alert-warning border-0 fs-11 mb-3 py-2">
                        <i class="fas fa-info-circle me-2"></i> OTP has been dispatched to the mobile number registered with EPIC: <strong><?php echo htmlspecialchars($epic); ?></strong>.
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Enter 6-Digit OTP Code <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key text-warning"></i></span>
                            <input type="text" class="form-control shadow-none tracking-wide text-center fw-bolder text-dark" maxlength="6" pattern="\d{6}" name="otp_code" placeholder="· · · · · ·" required autofocus>
                        </div>
                    </div>
                    
                    <button type="submit" name="verify_otp_btn" class="btn btn-success w-100 fw-bold shadow-none py-2" onclick="showLoader('Verifying Code & Downloading PDF...')">
                        <i class="fas fa-check-double me-2"></i> Verify & Download
                    </button>
                </form>
                <?php endif; ?>

                <?php if ($showPdfButton): ?>
                <!-- STEP 3: SUCCESSFUL DOWNLOAD REDIRECT BUTTON -->
                <div class="text-center py-3">
                    <div class="mb-3 text-success">
                        <i class="fas fa-check-circle display-4"></i>
                    </div>
                    <h5 class="fw-bold text-success mb-3">Your Digital Voter ID File is Ready!</h5>
                    <a href="<?php echo htmlspecialchars($pdfFile); ?>" target="_blank" class="btn btn-lg btn-primary shadow-sm px-4 fw-bold">
                        <i class="fas fa-file-download me-2"></i> Open / Download PDF File
                    </a>
                    <div class="mt-4">
                        <a href="" class="btn btn-link btn-sm text-secondary">Download Another Card</a>
                    </div>
                </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showLoader(txt) {
    let timerInterval;
    Swal.fire({
        title: txt,
        html: 'Processing backend pipelines, please do not close or refresh this view.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
}
</script>

<?php 
// SweetAlert Interceptors for App Messaging
if (!empty($status) && $status === "otp_sent_success") {
    echo "<script>
        setTimeout(function() {
            Swal.fire({
                title: 'OTP Transmitted!',
                text: 'OTP has been triggered successfully to the linked profile.',
                icon: 'success',
                confirmButtonText: 'Enter OTP Now'
            });
        }, 100);
    </script>";
}

if (!empty($status) && $status === "pdf_download_success") {
    echo "<script>
        setTimeout(function() {
            Swal.fire({
                title: 'Generated!',
                text: 'Voter card data parsed and saved inside local storage schemas successfully.',
                icon: 'success',
                confirmButtonText: 'Awesome'
            });
        }, 100);
    </script>";
}

if (!empty($error_message)) {
    echo "<script>
        setTimeout(function() {
            Swal.fire({
                title: 'Execution Failed!',
                text: '" . addslashes($error_message) . "',
                icon: 'error',
                confirmButtonText: 'Dismiss'
            });
        }, 100);
    </script>";
}

include('footer.php'); 
?>