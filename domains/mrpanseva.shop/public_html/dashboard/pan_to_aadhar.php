<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Set timezone once
date_default_timezone_set("Asia/Kolkata");

// Initialize variables
$resdata = null;
$error_message = '';
$fee = 50; // Default fee as per your UI description (₹50.00)

// Fetch Fee from Database (Service Charge)
$fee_query = mysqli_query($ak47_conn, "SELECT `pan_uid_verify` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['pan_uid_verify'] !== '' && $fee_row['pan_uid_verify'] !== null) {
        $fee = $fee_row['pan_uid_verify'];
    }
}

// Check if form is submitted (Button name changed to match HTML: find_aadhar_btn)
if (isset($_POST['find_aadhar_btn'])) {
    $pan_no = strtoupper(trim($_POST['pan_no']));

    // Basic PAN validation
    if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i', $pan_no)) {
        $error_message = "Invalid PAN format.";
    } else {
        $api_key = urlencode($apicentre_key);
        $username = $udata['phone'];
        $wallet_amount = (float)$udata['balance'];

        // Check wallet balance
        if ($wallet_amount < $fee) {
            ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Insufficient Balance',
                        text: 'Your wallet balance is too low to process this request',
                    }).then(() => {
                        window.location.href = 'wallet.php';
                    });
                });
            </script>
            <?php
            exit;
        }

        // Call New API
        $curl = curl_init();
        $url = APICENTRE_URL . "/api/pan_to_aadhaar?api_key=" . $api_key . "&pan_number=" . urlencode($pan_no);
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            $error_message = "cURL Error: $err";
        } else {
            $json = json_decode($response, true);

            // Check for success status from new API
            if ((string)($json['status'] ?? '') === '200' && !empty($json['data']['aadhaar_number'])) {
                
                $name = $json['data']['name'] ?? '';
                $aadhaar_no = $json['data']['aadhaar_number'] ?? '';
                $dob = $json['data']['dob'] ?? '';
                $gender = $json['data']['Gender'] ?? ($json['data']['gender'] ?? '');
                $timestamp = date("Y-m-d H:i:s");

                // Start transaction
                mysqli_begin_transaction($ak47_conn);

                try {
                    // 1. Deduct fee from the wallet
                    $clean_username = mysqli_real_escape_string($ak47_conn, $username);
                    $debit = mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $fee WHERE phone='$clean_username'");
                    
                    // 2. Update wallet history
                    $new_balance = $wallet_amount - $fee;
                    $remark = "PAN to Aadhaar Find: $pan_no";
                    $stmt2 = mysqli_prepare($ak47_conn, "INSERT INTO wallethistory (userid, amount, balance, purpose, status, type) VALUES (?, ?, ?, ?, '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt2, "sdds", $username, $fee, $new_balance, $remark);
                    mysqli_stmt_execute($stmt2);

                    // 3. Insert into PAN fetch history (Mapping aadhaar_number to fathername column or keeping it as per your table)
                    $insert_sql = "INSERT INTO pan_fetch_history (userid, pan_no, name, fathername, dob, created_at) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt_save = mysqli_prepare($ak47_conn, $insert_sql);
                    // Yahan hum aadhaar_no ko store kar rahe hain
                    mysqli_stmt_bind_param($stmt_save, "ssssss", $username, $pan_no, $name, $aadhaar_no, $dob, $timestamp);
                    mysqli_stmt_execute($stmt_save);

                    mysqli_commit($ak47_conn);

                    // Set response data for display
                    $resdata = [
                        'status' => 'success',
                        'pan_no' => $pan_no,
                        'aadhaar_no' => $aadhaar_no,
                        'name' => $name,
                        'gender' => $gender,
                        'dob' => $dob,
                        'fetch_time' => date('d/m/Y g:i:s A')
                    ];

                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database error: " . $e->getMessage();
                }
            } else {
                $error_message = $json['message'] ?? "Failed to verify PAN.";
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
                        <span class="fas fa-id-card-alt text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Identity Services</h6>
                        <h4 class="text-primary fw-bold mb-0">PAN To <span class="fw-medium">Aadhaar Find</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="pan_to_aadhar_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View Search History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-body-tertiary border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search me-2"></i>Find Aadhaar by PAN</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <?php if ($error_message): ?>
                    <div class="alert alert-danger border-0"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <?php if ($resdata): ?>
                    <!-- Success Result Display -->
                    <div class="alert alert-success border-0 mb-4">
                        <h6 class="alert-heading fw-bold"><i class="fas fa-check-circle me-2"></i>Details Found Successfully!</h6>
                        <hr>
                        <div class="fs-10">
                            <div class="d-flex justify-content-between mb-1"><span>PAN:</span> <strong><?php echo $resdata['pan_no']; ?></strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>Aadhaar No:</span> <strong class="text-danger"><?php echo $resdata['aadhaar_no']; ?></strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>Full Name:</span> <strong><?php echo $resdata['name']; ?></strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>DOB:</span> <strong><?php echo $resdata['dob']; ?></strong></div>
                            <div class="d-flex justify-content-between mb-1"><span>Gender:</span> <strong><?php echo $resdata['gender']; ?></strong></div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successful search.</p>
                </div>
                
                <form method="POST" autocomplete="off" id="panToAadharForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">PAN Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold text-uppercase" name="pan_no" maxlength="10" placeholder="e.g. ABCDE1234F" required autofocus>
                        </div>
                    </div>
                    
                    <button type="submit" name="find_aadhar_btn" class="btn btn-primary w-100 fw-bold shadow-none py-2" onclick="showLoader('Searching Database...')">
                        <i class="fas fa-fingerprint me-2"></i> Get Linked Aadhaar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showLoader(txt) {
        var pan = document.getElementsByName('pan_no')[0].value;
        if(pan !== "") {
            Swal.fire({
                title: txt,
                html: 'Connecting to server, please wait...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });
        }
    }
</script>

<?php include('footer.php'); ?>