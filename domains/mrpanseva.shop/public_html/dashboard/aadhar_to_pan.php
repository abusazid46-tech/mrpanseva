<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन सेट करें
date_default_timezone_set("Asia/Kolkata"); 

// डिफ़ॉल्ट फ़ीस सेटिंग्स
$fee = 30.00; 

// Fetch Fee from Database
$fee_query = mysqli_query($ak47_conn, "SELECT `aadhaar_to_pan` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['aadhaar_to_pan'] !== '' && $fee_row['aadhaar_to_pan'] !== null) {
        $fee = (float)$fee_row['aadhaar_to_pan'];
    }
}

$resdata = [];
$error_message = "";
$success_message = "";

// फॉर्म सबमिशन चेक (POST बटन पैरामीटर फिक्स किया गया)
if (isset($_POST['req_pan_btn'])) {

    $uidNumber = trim($_POST['aadhaar_no'] ?? '');
    $appliedby = $udata['phone'];
    $wallet_amount = (float)$udata['balance'];

    // Aadhaar Validation
    if (!preg_match('/^[0-9]{12}$/', $uidNumber)) {
        $error_message = "Invalid Aadhaar Number";
    } else {

        // Wallet Balance Check
        if ($wallet_amount >= $fee) {

            $api_key = urlencode($apicentre_key);
            $url = APICENTRE_URL . "/api/aadhaar_to_pan?api_key=" . $api_key . "&aadhaar_no=" . urlencode($uidNumber);

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false
            ]);

            $response = curl_exec($curl);
            $err = curl_error($curl);
            curl_close($curl);

            if ($err) {
                $error_message = "Server Connection Failed";
            } else {
                $resdata = json_decode($response, true);

                // ===== SUCCESS RESPONSE =====
                if (isset($resdata['status']) && (string)$resdata['status'] === '200' && !empty($resdata['pan_no'])) {
                    
                    // डेटाबेस ट्रांजैक्शन शुरू करें
                    mysqli_begin_transaction($ak47_conn);

                    try {
                        // 1. Deduct Balance
                        $debit = mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $fee WHERE phone = '$appliedby'");
                        if (!$debit) {
                            throw new Exception("Wallet deduction failed.");
                        }

                        // 2. Wallet History Update
                        $debit_fee = $wallet_amount - $fee;
                        $history_purpose = "PAN FIND CHARGE";
                        $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO wallethistory (userid, amount, balance, purpose, status, type) VALUES (?, ?, ?, ?, '1', 'Debit')");
                        mysqli_stmt_bind_param($stmt_wallet, "sdds", $appliedby, $fee, $debit_fee, $history_purpose);
                        mysqli_stmt_execute($stmt_wallet);
                        mysqli_stmt_close($stmt_wallet);

                        // 3. Save to PAN FIND History
                        $application_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('TNX' . time()));
                        $aadhaar_no_db = mysqli_real_escape_string($ak47_conn, $resdata['aadhaar'] ?? $uidNumber);
                        $full_pan = mysqli_real_escape_string($ak47_conn, $resdata['pan_no'] ?? '');
                        
                        // अनडिफाइंड वेरिएबल्स के लिए सुरक्षित फॉलबैक वैल्यू सेट की गई है
                        $half_pan = mysqli_real_escape_string($ak47_conn, substr($full_pan, 0, 5) . 'XXXX' . substr($full_pan, -1));
                        $order_id = 'ORD' . rand(100000, 999999); 
                        $date = date('Y-m-d H:i:s');

                        $insert_query = "INSERT INTO pan_find (application_no, username, aadhaar_no, pan_no, date, order_id, full_pan) 
                                         VALUES ('$application_no', '$appliedby', '$aadhaar_no_db', '$half_pan', '$date', '$order_id', '$full_pan')";
                        
                        if (!mysqli_query($ak47_conn, $insert_query)) {
                            throw new Exception("Failed to save PAN record to database.");
                        }

                        mysqli_commit($ak47_conn);
                        $success_message = "PAN Fetched and Recorded Successfully!";

                    } catch (Exception $e) {
                        mysqli_rollback($ak47_conn);
                        $error_message = "Transaction Error: " . $e->getMessage();
                    }

                } else {
                    $error_message = $resdata['message'] ?? "Something went wrong with API Response";
                }
            }
        } else {
            $error_message = "Wallet Balance Low";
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
                        <h6 class="text-primary fs-10 mb-0">Identity Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Aadhaar To PAN <span class="fw-medium">Request</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="aadhar_to_pan_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> Track Requests</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-body-tertiary border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-paper-plane me-2"></i>Initiate PAN Request</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted for this request.</p>
                </div>
                
                <form method="POST" autocomplete="off" id="reqForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Aadhaar Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-fingerprint"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold tracking-wide" id="aadhaar_no" name="aadhaar_no" maxlength="12" placeholder="Enter 12-digit Aadhaar No." required autofocus>
                        </div>
                    </div>
                    
                    <button type="submit" name="req_pan_btn" class="btn btn-primary w-100 fw-bold shadow-none py-2">
                        <i class="fas fa-cloud-upload-alt me-2"></i> Submit Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // इनपुट फ़ील्ड में सिर्फ नंबर ही टाइप हों
    document.getElementById('aadhaar_no').addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // सबमिशन पर SweetAlert लोडर दिखाना
    document.getElementById('reqForm').addEventListener('submit', function(e) {
        Swal.fire({
            title: 'Submitting Request...',
            html: 'Connecting to API server, please wait...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });

    // PHP मैसेजेस को पॉपअप के माध्यम से ट्रिगर करना
    <?php if(!empty($error_message)): ?>
        Swal.fire('Error', '<?= $error_message; ?>', 'error');
    <?php endif; ?>

    <?php if(!empty($success_message)): ?>
        Swal.fire({
            title: 'Success!',
            text: '<?= $success_message; ?>',
            icon: 'success'
        }).then(() => {
            window.location.href = 'aadhar_to_pan_list.php';
        });
    <?php endif; ?>
</script>

<?php include('footer.php'); ?>