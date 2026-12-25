<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Step 1: Dynamic Service Fee Configuration
$charge = 30.00; // Default fallback fee (Aap isse service_free table se dynamic bhi kar sakte hain)
$fee_query = mysqli_query($ak47_conn, "SELECT `VoterMobileLink` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if (!empty($fee_row['VoterMobileLink'])) {
        $charge = (float)$fee_row['VoterMobileLink'];
    }
}

$alert_message = '';

// Step 2: Low Balance Check before page rendering or on submission
$user_balance = (float)$udata['balance'];
if ($user_balance < $charge) {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Low Balance',
            text: 'Please Recharge your Wallet. Required Balance: ₹" . number_format($charge, 2) . "',
            confirmButtonText: 'Recharge Now'
        }).then(() => {
            window.location = 'wallet.php';
        });
    });
    </script>";
    exit;
}

// Step 3: Handling Form Submission
if (isset($_POST['initiate_btn'])) {
    $epic_no = mysqli_real_escape_string($ak47_conn, strtoupper(trim($_POST['epic_no'])));
    $mobile_no = mysqli_real_escape_string($ak47_conn, trim($_POST['mobile_no']));
    $appliedby = $udata['phone'];

    if (!preg_match('/^[0-9]{10}$/', $mobile_no)) {
        $alert_message = "Swal.fire('Error', 'Enter a valid 10-digit mobile number.', 'error');";
    } elseif ($user_balance >= $charge) {
        $api_key = urlencode($apicentre_key);
        
        // Dynamic API Endpoint integration
        $url = APICENTRE_URL . "/api/voter_link_instent?api_key=" . $api_key . "&epic=" . urlencode($epic_no) . "&mobile=" . urlencode($mobile_no);
        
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
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            $alert_message = "Swal.fire('Error', 'API server unreachable. Please try again.', 'error');";
        } else {
            $resdata = json_decode($response, true);
            
            $api_epic = mysqli_real_escape_string($ak47_conn, $resdata['epic'] ?? $epic_no);
            $api_mobile = mysqli_real_escape_string($ak47_conn, $resdata['mobile'] ?? $mobile_no);
            $ref_id = mysqli_real_escape_string($ak47_conn, $resdata['ref_id'] ?? 'N/A');
            $app_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? 'N/A');
            $api_message = mysqli_real_escape_string($ak47_conn, $resdata['message'] ?? 'Processing Completed');

            if ((string)($resdata['status'] ?? '') === '200') {
                // 1. New Debit Balance calculation
                $newbalance = $user_balance - $charge;

                // 2. Insert into Wallet Ledger history
                $remark = "Voter Mobile Link : " . $api_epic;
                mysqli_query($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) 
                               VALUES ('$appliedby', '$charge', '$newbalance', '$remark', '1', 'Debit')");

                // 3. Deduct User Wallet Amount
                mysqli_query($ak47_conn, "UPDATE `users` SET `balance` = `balance` - $charge WHERE `phone` = '$appliedby'");

                // 4. Save into Voter Linking DB History
                $date_now = date('Y-m-d H:i:s');
                $insert_query = "INSERT INTO `voter_mobile_link_history` (`userid`, `epic_no`, `mobile_no`, `ref_id`, `application_no`, `charge`, `status`, `message`, `created_at`) 
                                 VALUES ('$appliedby', '$api_epic', '$api_mobile', '$ref_id', '$app_no', '$charge', 'Success', '$api_message', '$date_now')";
                mysqli_query($ak47_conn, $insert_query);

                // Success Popup message
                $alert_message = "
                    Swal.fire({
                        title: 'Linking Successful!',
                        text: '$api_message. Ref ID: $ref_id',
                        icon: 'success',
                        confirmButtonText: 'Great'
                    }).then(() => {
                        window.location = 'voter_mobile_link_list.php';
                    });
                ";
            } else {
                $error_msg = mysqli_real_escape_string($ak47_conn, $resdata['message'] ?? 'API transaction failed.');
                $alert_message = "Swal.fire('Failed', '$error_msg', 'error');";
            }
        }
    } else {
        $alert_message = "Swal.fire('Warning', 'Low balance detected. Please try again after wallet top-up.', 'warning');";
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-success-subtle shadow-none me-3">
                        <span class="fas fa-link text-success fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-success fs-10 mb-0">Election Commission</h6>
                        <h4 class="text-primary fw-bold mb-0">Voter Mobile <span class="fw-medium">Link Instant</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="voter_mobile_link_list.php" class="btn btn-sm btn-outline-success shadow-none fw-bold"><i class="fas fa-list me-1"></i> View Link History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-success">
            <div class="card-header bg-body-tertiary border-bottom">
                <h5 class="mb-0 text-success fw-bold text-center"><i class="fas fa-sync-alt me-2"></i>EPIC Based Mobile Linking</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                
                <div class="alert alert-success border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-success"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($charge, 2); ?></strong> will be deducted only on successful processing.</p>
                </div>
                
                <form method="POST" autocomplete="off" id="initiateForm" onsubmit="showLoader('Linking Mobile Number...')">
                    <div class="mb-3">
                        <label class="form-label fw-bold">EPIC Number (Voter ID) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control shadow-none text-uppercase" name="epic_no" placeholder="e.g., ABC1234567" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Mobile Number to Link <span class="text-danger">*</span></label>
                        <input type="text" class="form-control shadow-none" name="mobile_no" maxlength="10" pattern="\d{10}" placeholder="Enter 10-digit Mobile No." required>
                    </div>

                    <button type="submit" name="initiate_btn" class="btn btn-success w-100 fw-bold shadow-none py-2">
                        <i class="fas fa-paper-plane me-2"></i> Submit Link Request
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showLoader(txt) {
    Swal.fire({
        title: txt,
        html: 'Connecting to servers. Please wait...',
        allowOutsideClick: false,
        didOpen: () => { 
            Swal.showLoading(); 
        }
    });
}
<?php if(!empty($alert_message)) { echo $alert_message; } ?>
</script>

<?php include('footer.php'); ?>