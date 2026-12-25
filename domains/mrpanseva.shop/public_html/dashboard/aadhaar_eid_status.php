<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Fetch Fee from Database
$fee = 5;
$fee_query = mysqli_query($ak47_conn, "SELECT `ennrollment_status_check` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['ennrollment_status_check'] !== '' && $fee_row['ennrollment_status_check'] !== null) {
        $fee = $fee_row['ennrollment_status_check'];
    }
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];

// Step 1: Handle form submission & Save to SQL
if (isset($_POST['eid'])) {
    $eid = mysqli_real_escape_string($ak47_conn, trim($_POST['eid']));
    $debit_fee = $udata['balance'] - $fee;
  $api_key = urlencode($flexsecure_key);
    if ($udata['balance'] >= $fee) {
        $url = "https://" . $flexsecureapiurl . "/api/eid_status.php?token=$api_key&eid=$eid";

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        $resdata = json_decode($response, true) ?? [];

        if (isset($resdata['status']) && $resdata['status'] == true && isset($resdata['data']['status']) && $resdata['data']['status'] == true) {
            
            // Extract Success Message
            $success_message = $resdata['data']['message'] ?? $resdata['data']['resMessage'] ?? 'Enrollment Status Fetched Successfully.';
            $safe_status_message = mysqli_real_escape_string($ak47_conn, $success_message);

            // Deduct User Wallet Balance
            mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
            mysqli_query($ak47_conn, "INSERT INTO `wallethistory`(`userid`, `amount`, `balance`, `purpose`, `status`, `type`) 
                VALUES ('$appliedby','$fee','$debit_fee','Aadhaar EID Enrollment Status','1','Debit')");
            
            // SQL SAVE: History table me data save ho raha hai
            mysqli_query($ak47_conn, "INSERT INTO `eid_status_history` (`userid`, `eid`, `status_message`) VALUES ('$appliedby', '$eid', '$safe_status_message')");

        } else {
            $error_message = $resdata['data']['message'] ?? $resdata['message'] ?? $resdata['error'] ?? 'Something went wrong while processing the API request.';
            echo "<script>$(function(){ Swal.fire('Error', '".addslashes($error_message)."', 'error') }); setTimeout(() => { window.location=''; }, 5000);</script>";
        }
    } else {
        echo "<script>$(function(){ Swal.fire('Wallet Balance is Low!', 'Please Recharge Now!', 'error') }); setTimeout(() => { window.location='wallet.php'; }, 1200);</script>";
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
                        <h6 class="text-warning fs-10 mb-0">EID Services</h6>
                        <h4 class="text-primary fw-bold mb-0">EID Enrollment <span class="text-warning fw-medium">Status</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-2 mt-md-0">
                    <a href="aadhaar_eid_status_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center g-3">
    <div class="col-lg-6">
        <div class="card h-100 mb-4 shadow-sm border-0">
            <div class="card-header bg-light border-bottom py-3">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search me-2"></i>EID Enrollment Status Finder</h5>
            </div>
            <div class="card-body bg-white p-4">
                <div class="alert alert-warning border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-warning"></i>
                    <p class="mb-0 fs-11">Current service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successfully processing.</p>
                </div>

                <form action="" method="POST" autocomplete="off">
                    <!-- EID Input Parameter -->
                    <div class="mb-3">
                        <label class="form-label text-900 fw-bold" for="eid">Enrollment ID (EID)</label>
                        <input class="form-control shadow-none font-family-monospace" id="eid" name="eid" type="text" maxlength="28" placeholder="Enter 28-Digit Enrollment ID" required value="<?php echo isset($_POST['eid']) ? htmlspecialchars($_POST['eid']) : ''; ?>">
                        <div class="form-text text-muted fs-12">Format: 14-Digit EID + 14-Digit Date/Time stamps without symbols.</div>
                    </div>

                    <!-- Dispatch Trigger Component -->
                    <div class="mt-4 pt-2">
                        <button class="btn btn-primary w-100 shadow-none text-white fw-bold" type="submit" name="submit">
                            <i class="fas fa-shield-alt me-2"></i>Verify Account Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Execution Status Panel -->
    <?php if (!empty($success_message)) { ?>
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-start border-3 border-success">
            <div class="card-header bg-success-subtle py-3">
                <h5 class="mb-0 text-success fw-bold"><i class="fas fa-check-circle me-2"></i>Response Verification Successful</h5>
            </div>
            <div class="card-body bg-white font-family-monospace fs-11">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <tbody>
                            <tr>
                                <td class="fw-bold text-dark w-30">Status Query</td>
                                <td class="text-success fw-bold">SUCCESS / GENERATED</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-dark">EID Account</td>
                                <td class="text-secondary"><?php echo htmlspecialchars($eid); ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-dark">Response </td>
                                <td class="text-dark fw-medium lh-base"><?php echo htmlspecialchars($success_message); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php include('footer.php'); ?>