<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन कॉन्फ़िगरेशन
date_default_timezone_set("Asia/Kolkata"); 

// डिफ़ॉल्ट फ़ीस सेटिंग्स
$fee = 50.00; 

// Fetch Fee from Database
$fee_query = mysqli_query($ak47_conn, "SELECT `up_rashan_uid` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['up_rashan_uid'] !== '' && $fee_row['up_rashan_uid'] !== null) {
        $fee = (float)$fee_row['up_rashan_uid'];
    }
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

// FORM SUBMISSION CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['get_ration_uid_btn'])) {

    $rationNumber = trim($_POST['ration_number'] ?? '');

    if (!preg_match('/^[0-9]{12}$/', $rationNumber)) {
        $error_message = "Please enter a valid 12-digit UP Ration Number";
    } 
    elseif ($wallet_amount < $fee) {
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

        $api_key = urlencode($apicentre_key);
        $url = APICENTRE_URL . "/api/upration2uid?api_key=" . $api_key . "&ration_no=" . urlencode($rationNumber);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
        ));

        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);

        if ($curl_error) {
            $error_message = "API Server Connection Failed";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if ((string)($resdata['status'] ?? '') === '200' && !empty($resdata['family'])) {

                mysqli_begin_transaction($ak47_conn);

                try {
                    // 1. बैलेंस काटें
                    $debit_fee = $wallet_amount - $fee;
                    $update_wallet = mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    if (!$update_wallet) {
                        throw new Exception("Wallet deduction failed.");
                    }

                    // 2. वॉलेट हिस्ट्री लॉग बनाएँ
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'UP Ration To UID', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);
                    mysqli_stmt_close($stmt_wallet);

                    $application_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('UPR2UID_' . time()));
                    $clean_ration = mysqli_real_escape_string($ak47_conn, $resdata['ration_no'] ?? $rationNumber);
                    $current_date = date('Y-m-d H:i:s');

                    // 3. फॅमिली के पूरे डेटा को JSON फॉर्मेट में सुरक्षित करें ताकि एक ही कॉलम में सभी सदस्यों का डेटा सेव हो सके
                    $family_json_data = mysqli_real_escape_string($ak47_conn, json_encode($resdata['family']));
                    
                    // मुख्य सदस्य का UID या पहला UID (सुरक्षित रूप से स्टोर करने के लिए)
                    $first_uid = mysqli_real_escape_string($ak47_conn, $resdata['family'][0]['uid'] ?? $clean_ration);

                    // 4. डेटाबेस में इन्सर्ट क्वेरी
                    $insert_sql = "INSERT INTO `up_rashan_uid_history` (`application_no`, `username`, `ration_no`, `aadhar_no`, `bank_name`, `status_msg`, `family_data`, `date`) 
                                   VALUES ('$application_no', '$appliedby', '$clean_ration', '$first_uid', 'Ration Family Details', 'Success', '$family_json_data', '$current_date')";
                    
                    if (!mysqli_query($ak47_conn, $insert_sql)) {
                        throw new Exception("Failed to save history log into SQL.");
                    }

                    mysqli_commit($ak47_conn);
                    $success_message = "Family Details Fetched & Saved Successfully!";

                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Transaction Failed: " . $e->getMessage();
                    $resdata = [];
                }

            } else {
                $error_message = $resdata['message'] ?? 'Data Not Found for this Ration Number.';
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
                        <span class="fas fa-users text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Identity & Family Services</h6>
                        <h4 class="text-primary fw-bold mb-0">UP Ration <span class="fw-medium">To UID</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="up_ration_to_uid_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View Family History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Form -->
    <div class="col-lg-<?php echo (!empty($resdata['family'])) ? '6' : '6 mx-auto'; ?>" id="formContainer">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-body-tertiary border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search me-2"></i>Find UID by UP Ration</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successful fetch.</p>
                </div>
                
                <form method="POST" autocomplete="off" id="upRationForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Ration Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            <input type="text" class="form-control shadow-none" name="ration_number" id="ration_number" placeholder="Enter UP Ration Number" value="<?php echo htmlspecialchars($_POST['ration_number'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100 fw-bold shadow-none py-2" type="button" onclick="confirmFetch()">
                        <i class="fas fa-users me-2"></i> Fetch Family Details
                    </button>
                    <button type="submit" name="get_ration_uid_btn" id="realSubmit" class="d-none"></button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Family Details Result Display -->
    <?php if (!empty($resdata['family'])): ?>
    <div class="col-lg-6 mt-3 mt-lg-0" id="resultContainer">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-success">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-success fw-bold"><i class="fas fa-users me-2"></i>Family Members List</h5>
                <span class="badge bg-success fs-10">Ration: <?php echo htmlspecialchars($resdata['ration_no'] ?? ''); ?></span>
            </div>
            <div class="card-body bg-body-tertiary p-3">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered fs-10 mb-0 bg-white align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name / Relation</th>
                                <th>DOB / Gender</th>
                                <th>UID (Aadhaar)</th>
                                <th>Father Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resdata['family'] as $member): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($member['name'] ?? ''); ?></strong><br>
                                    <span class="badge bg-secondary-subtle text-secondary"><?php echo htmlspecialchars($member['relation'] ?? ''); ?></span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($member['dob'] ?? ''); ?><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($member['gender'] ?? ''); ?></span>
                                </td>
                                <td>
                                    <!-- यहाँ मास्क हटाकर पूरा UID दिखाया गया है और डेटाबेस में भी पूरा सेव किया गया है -->
                                    <code><?php echo htmlspecialchars($member['uid'] ?? ''); ?></code>
                                </td>
                                <td><?php echo htmlspecialchars($member['father_name'] ?? ''); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 text-end">
                    <small class="text-muted">Application No: <?php echo htmlspecialchars($resdata['application_no'] ?? ''); ?></small>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmFetch() {
        let rationNo = document.getElementById('ration_number').value.trim();
        if(rationNo === '') {
            Swal.fire('Warning', 'Please enter a Ration Number.', 'warning');
            return;
        }

        Swal.fire({
            title: 'Fetching Family Data...',
            html: 'Please wait while we connect to server.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        document.getElementById('realSubmit').click();
    }

    // Execute server-side error messages if any
    <?php if(!empty($error_message) && empty($resdata['family'])): ?>
        Swal.fire('Failed', '<?php echo addslashes($error_message); ?>', 'warning');
    <?php endif; ?>
</script>

<?php include('footer.php'); ?>