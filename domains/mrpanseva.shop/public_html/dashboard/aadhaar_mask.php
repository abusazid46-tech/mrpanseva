<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set('Asia/Kolkata');

// ================= INIT & FEE CONFIG =================
$fee = 5.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `aadhaar_2_pan_mask` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['aadhaar_2_pan_mask'] !== '' && $fee_row['aadhaar_2_pan_mask'] !== null) {
        $fee = floatval($fee_row['aadhaar_2_pan_mask']);
    }
}

if (!function_exists('clean')) {
    function clean($conn, $data) {
        return mysqli_real_escape_string($conn, trim($data));
    }
}

$resdata = [];
$error_message = "";
$status_flag = "";

// Form processing synced across button & raw payload indices
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['find_pan_btn']) || isset($_POST['aadhar_number']))) {

    $uidNumber = clean($ak47_conn, $_POST['aadhar_number'] ?? '');
    $appliedby = clean($ak47_conn, $udata['phone']);

    // Aadhaar Validation Check
    if (!preg_match('/^[0-9]{12}$/', $uidNumber)) {
        $error_message = "Invalid Aadhaar Number format.";
        $status_flag = "error";
    } else {

        // Wallet Balance Check 
        if ($udata['balance'] >= $fee) {

            $debit_fee = $udata['balance'] - $fee;
            $api_key = urlencode($flexsecure_key);
            $date_time = date('Y-m-d H:i:s');

            // PAN MASK API Configuration
            $url = "https://" . $flexsecureapiurl . "/api/aadhar_pan_mask.php?token=$api_key&aadhaar_number=$uidNumber";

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
                CURLOPT_SSL_VERIFYPEER => false,
            ));

            $response = curl_exec($curl);
            
            if (curl_errno($curl)) {
                $error_message = "Server Connection Failed. Gateway Timeout.";
                $status_flag = "error";
            }
            curl_close($curl);

            $resdata = json_decode($response, true);

            // SUCCESS RESPONSE CHECK
            if (isset($resdata['status']) && $resdata['status'] == true) {

                mysqli_begin_transaction($ak47_conn);

                // Sanitize Response Array Parameters
                $pan_no     = clean($ak47_conn, $resdata['half_pan']);
                $status_msg = clean($ak47_conn, $resdata['message'] );

                // 1. Deduct Balance Safely
                $update_user = mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $fee WHERE phone = '$appliedby' AND balance >= $fee");

                // 2. Insert Wallet Ledger Transaction History
                $insert_wallet = mysqli_query($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) 
                    VALUES ('$appliedby', '$fee', '$debit_fee', 'PAN MASK CHECK', '1', 'Debit')");

                // 3. New Entry Added: Save Logs to Track Status Table Configuration
               // Insert query me automatically yahi values chali jayengi:
                    $insert_status = mysqli_query($ak47_conn, "INSERT INTO `aadhar_pan_status` (`user_phone`, `aadhar_no`, `pan_no`, `status_msg`, `charge_debited`, `created_at`) 
                    VALUES ('$appliedby', '$uidNumber', '$pan_no', '$status_msg', '$fee', '$date_time')");

                if ($update_user && $insert_wallet && $insert_status) {
                    mysqli_commit($ak47_conn);
                    $status_flag = "success";
                } else {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database synchronization error. Process Aborted.";
                    $status_flag = "error";
                }

            } else {
                $error_message = $resdata['message'] ?? 'Gateway returned an error response or identity mismatch.';
                $status_flag = "error";
            }

        } else {
            $status_flag = "low_balance";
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
                        <h4 class="text-primary fw-bold mb-0">Aadhar to <span class="text-warning fw-medium">Mask PAN</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-2 mt-md-0">
                    <a href="aadhaar_mask_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 mb-4">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search me-2"></i>Find PAN Details</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-warning border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-warning"></i>
                    <p class="mb-0 fs-11">Current service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successfully processing.</p>
                </div>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Aadhaar Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-fingerprint"></i></span>
                            <input type="text" class="form-control shadow-none" name="aadhar_number" placeholder="Enter 12-digit number" maxlength="12" pattern="\d{12}" value="<?php echo htmlspecialchars($_POST['aadhar_number'] ?? ''); ?>" required>
                        </div>
                    </div>
                    
                    <button class="btn btn-warning w-100 fw-bold shadow-none py-2 text-dark" type="submit" name="find_pan_btn">
                        <i class="fas fa-search-plus me-2"></i> Find Masked PAN
                    </button>
                </form>
             </div>
        </div>
    </div>

        <!-- Dynamic Success Response Panel Card Structure -->
        <?php if (isset($resdata['status']) && $resdata['status'] == true) { ?>
            <div class="card border shadow-none mb-4" id="printSection">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center py-2">
                    <h5 class="mb-0 text-white fs-10"><i class="fas fa-file-invoice me-2"></i>Identity Ledger Statement</h5>
                    <button onclick="printData()" class="btn btn-light btn-sm fw-bold shadow-none py-1 px-3 d-flex align-items-center gap-1">
                        <i class="fas fa-print me-1"></i> Print
                    </button>
                </div>
                <div class="card-body p-4 bg-white">
                    <div class="table-responsive scrollbar">
                        <table class="table table-bordered table-striped mb-0 fs-11 align-middle">
                            <tbody>
                                <tr>
                                    <th width="35%" class="text-secondary fw-bold">Aadhaar Reference</th>
                                    <td class="text-dark font-family-monospace fw-medium"><?php echo htmlspecialchars($uidNumber ?? ''); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Half PAN</th>
                                    <td>
                                        <b class="text-success font-family-monospace text-uppercase fs-9 tracking-wider">
                                            <?php echo htmlspecialchars($resdata['half_pan'] ?? $resdata['pan'] ?? 'N/A'); ?>
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Account Type</th>
                                    <td class="text-secondary fw-medium text-uppercase"><?php echo htmlspecialchars($resdata['type'] ?? 'ATP'); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Network Message</th>
                                    <td class="text-muted italic"><?php echo htmlspecialchars($resdata['message'] ?? 'Successfully Processed'); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<!-- Scripts Module Initialization -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Print Utility Handler for Statement Record Cards
function printData() {
    var divToPrint = document.getElementById("printSection");
    if (!divToPrint) return;
    
    // Create new window interface
    var newWindow = window.open("", "_blank");
    newWindow.document.write('<html><head><title>Print Statement</title>');
    // Add essential bootstrap and clean framework custom stylings for explicit print modes
    newWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
    newWindow.document.write('<style>body{padding:30px;} .btn, button { display:none !important; } .card-header { background-color: #2c7be5 !important; color: white !important; }</style>');
    newWindow.document.write('</head><body>');
    newWindow.document.write(divToPrint.outerHTML);
    newWindow.document.write('</body></html>');
    newWindow.document.close();
    
    // Auto initiate device printer frame
    newWindow.addEventListener('load', function() {
        newWindow.print();
        newWindow.close();
    });
}

document.addEventListener("DOMContentLoaded", function() {
    <?php if ($status_flag === "success") { ?>
        Swal.fire({
            icon: 'success',
            title: 'Record Processed',
            html: '<div class="text-start fs-11">' +
                  '<p class="mb-2 text-secondary"><?php echo htmlspecialchars($resdata['message'] ?? 'PAN linked status verified.'); ?></p>' +
                  '<hr class="my-2">' +
                  '<b>Retrieved Masked PAN:</b> <span class="text-danger fw-bold font-family-monospace text-uppercase ms-1"><?php echo htmlspecialchars($resdata['half_pan'] ?? $resdata['pan'] ?? 'N/A'); ?></span>' +
                  '</div>',
            confirmButtonColor: '#3085d6'
        });
    <?php } elseif ($status_flag === "error") { ?>
        Swal.fire({
            icon: 'error',
            title: 'Verification Failed',
            text: '<?php echo $error_message; ?>',
            confirmButtonColor: '#d33'
        });
    <?php } elseif ($status_flag === "low_balance") { ?>
        Swal.fire({
            icon: 'warning',
            title: 'Insufficient Funds',
            text: 'Your current account wallet balances are lower than the operational cost requirement.',
            confirmButtonColor: '#f8bb86'
        });
    <?php } ?>
});
</script>

<?php include('footer.php'); ?>