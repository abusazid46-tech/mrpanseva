<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Fetch Fee (Default to 5 if not set or empty in DB)
$fee = 5;
$fee_query = mysqli_query($ak47_conn, "SELECT `aadhaar_2_pan_link` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['aadhaar_2_pan_link'] !== '' && $fee_row['aadhaar_2_pan_link'] !== null) {
        $fee = $fee_row['aadhaar_2_pan_link'];
    }
}

$resdata = [];
$error_message = "";

if (isset($_POST['uidNumber'])) {

    $uidNumber = trim($_POST['uidNumber']);
    $appliedby = $udata['phone'];

    // Aadhaar Validation (Strict 12 Digits Check)
    if (!preg_match('/^[0-9]{12}$/', $uidNumber)) {
        $error_message = "Invalid Aadhaar Number";
    } else {

        // Wallet Balance Check
        if ($udata['balance'] >= $fee) {

            $debit_fee = $udata['balance'] - $fee;
            $api_key = urlencode($flexsecure_key);

            // AADHAAR PAN LINK STATUS API
            $url = "https://" . $flexsecureapiurl . "/api/aadhar_pan_status.php?token=$api_key&aadhaar_number=$uidNumber";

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
            
            if (curl_errno($curl)) {
                $error_message = "Server Connection Failed";
            }
            curl_close($curl);

            if (empty($error_message)) {
                $resdata = json_decode($response, true);

                // SUCCESS RESPONSE CHECK
        // SUCCESS RESPONSE CHECK
if (isset($resdata['status']) && ($resdata['status'] == true || $resdata['status'] == 'true')) {

    // 1. Deduct Balance safely
    $update_wallet = mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");

    if ($update_wallet) {
        // 2. Insert Record in Wallet History
        mysqli_query($ak47_conn, "INSERT INTO wallethistory(userid, amount, balance, purpose, status, type) 
        VALUES('$appliedby', '$fee', '$debit_fee', 'PAN LINK STATUS CHECK', '1', 'Debit')");

        // 3. NEW: Save Audit Log Data in List table
        $api_msg = mysqli_real_escape_string($ak47_conn, $resdata['message'] ?? 'Successfully Processed');
        mysqli_query($ak47_conn, "INSERT INTO aadhaar_pan_link_records(userid, aadhaar_number, message, status) 
        VALUES('$appliedby', '$uidNumber', '$api_msg', 'Success')");
    }

} else {
    // Optional: Agar aap fail transactions ka log bhi rakhna chahein
    $api_msg = mysqli_real_escape_string($ak47_conn, $resdata['message'] ?? 'Status check failed');
    mysqli_query($ak47_conn, "INSERT INTO aadhaar_pan_link_records(userid, aadhaar_number, message, status) 
    VALUES('$appliedby', '$uidNumber', '$api_msg', 'Failed')");
    
    $error_message = $resdata['message'] ?? 'Status check failed or invalid details.';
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
                    <div class="icon-item bg-warning-subtle shadow-none me-3">
                        <span class="fas fa-id-badge text-warning fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-warning fs-10 mb-0">PAN Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Aadhaar PAN <span class="text-warning fw-medium">Link Find</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-2 mt-md-0">
                    <a href="aadhaar_pan_link_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 mb-4">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search me-2"></i>Aadhaar PAN Link Find</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-warning border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-warning"></i>
                    <p class="mb-0 fs-11">Current service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successfully processing.</p>
                </div>

                    <form method="POST" class="row g-3">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label font-weight-500 text-dark">Aadhaar Number</label>
                                <input type="text" name="uidNumber" class="form-control" placeholder="Enter 12 Digit Aadhaar Number" required maxlength="12" minlength="12" pattern="[0-9]{12}">
                            </div>

                            <hr class="text-muted">
                            
                          
                               
                                <div class="col-6">
                                    <button type="submit" class="btn btn-success w-100 btn-custom-success">
                                        <i class="bx bx-link-alt me-1"></i> Find Status
                                    </button>
                                </div>
                           
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: RESULT SECTION -->
        <div class="col-lg-7 mb-4">
            <?php if (!empty($error_message)) { ?>
                <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4" role="alert">
                    <i class="bx bx-block me-1"></i> <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php } ?>

            <?php if (isset($resdata['status']) && ($resdata['status'] == true || $resdata['status'] == 'true')) { ?>
                <div class="card result-card" id="printSection">
                    <div class="result-header bg-dark p-3 rounded-top d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white" style="font-size: 16px;"><i class="bx bx-shield-quarter me-1"></i> Integration Link Audit</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <tbody>
                                    <tr>
                                        <th width="35%" class="text-secondary">Aadhaar Reference</th>
                                        <td class="text-dark font-weight-500">XXXXXXXX<?php echo substr($uidNumber, -4); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-secondary">Seeding Message</th>
                                        <td>
                                            <b style="color:#198754; font-size: 15px;">
                                                <?php echo htmlspecialchars($resdata['message'] ?? 'Successfully Processed'); ?>
                                            </b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>
</div>

<?php include('footer.php'); ?>