<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Step 1: Fetch dynamic service fee from config
$fee = 20.00; // Default fallback fee
$fee_query = mysqli_query($ak47_conn, "SELECT `AgriFarmerCard` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['AgriFarmerCard'] !== '' && $fee_row['AgriFarmerCard'] !== null) {
        $fee = (float)$fee_row['AgriFarmerCard'];
    }
}

$alert_message = '';

// Step 2: Form submit handling
if (isset($_POST['get_card_btn'])) {
    $uidNumber = mysqli_real_escape_string($ak47_conn, trim($_POST['aadhar_number']));
    $state_code = mysqli_real_escape_string($ak47_conn, trim($_POST['state_code']));
    

    $appliedby = $udata['phone'];
    $current_balance = (float)$udata['balance'];
    $debit_fee = $current_balance - $fee;

    if (!preg_match('/^[0-9]{12}$/', $uidNumber) || !preg_match('/^[A-Za-z]{2}$/', $state_code)) {
        $alert_message = "Swal.fire('Error', 'Enter a valid 12-digit Aadhaar number and state.', 'error');";
    } elseif ($current_balance >= $fee) {
        $api_key = urlencode($apicentre_key);
        $state_name = strtoupper($state_code);
        
        // API Endpoint setup
        $url = APICENTRE_URL . "/api/farmer?api_key=" . $api_key . "&aadhaar=" . urlencode($uidNumber) . "&state=" . urlencode($state_name);
        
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
            // Processing dynamic response JSON
            $resdata = json_decode($response, true);
            
            // Mapping fields based on your exact response structure
            $name = mysqli_real_escape_string($ak47_conn, $resdata['name'] ?? 'N/A');
            $pdf = mysqli_real_escape_string($ak47_conn, $resdata['pdf'] ?? '');
            $message = mysqli_real_escape_string($ak47_conn, $resdata['message'] ?? 'Card generated successfully.');
            $app_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? '');

            if ((string)($resdata['status'] ?? '') === '200' && !empty($pdf)) {
                // 1. Update User Balance
                mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $fee WHERE phone = '$appliedby'");
                
                // 2. Insert into wallet ledger
                mysqli_query($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) 
                               VALUES ('$appliedby', '$fee', '$debit_fee', 'AgriStack PDF', '1', 'Debit')");
                
                // 3. Save masked identifier data for security compilation
                $masked_id = "XXXX-XXXX-" . substr($uidNumber, -4);
                $date_now = date('Y-m-d H:i:s');
                
                $insert_history = "INSERT INTO `farmer_pdf_history` (`userid`, `aadhaar_number`, `farmer_name`, `state`, `pdf_url`, `charge`, `status`, `application_no`, `created_at`) 
                                   VALUES ('$appliedby', '$masked_id', '$name', '$state_name', '$pdf', '$fee', 'Success', '$app_no', '$date_now')";
                mysqli_query($ak47_conn, $insert_history);

                // Show dynamic success popup with data target trigger
                $alert_message = "
                    Swal.fire({
                        title: 'Generated!',
                        text: '$message for $name',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonColor: '#2c7be5',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '<i class=\"fas fa-download me-1\"></i> View/Download PDF',
                        cancelButtonText: 'Okay'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            var pdfWindow = window.open();
                            pdfWindow.document.write('<iframe width=\"100%\" height=\"100%\" src=\"' + '$pdf' + '\"></iframe>');
                        }
                    });
                ";
            } else {
                $error_msg = mysqli_real_escape_string($ak47_conn, $resdata['message'] ?? 'API response structure processing failed.');
                $alert_message = "Swal.fire('Notice', '$error_msg', 'info');";
            }
        }
    } else {
        $alert_message = "
            Swal.fire({
                title: 'Wallet Balance is Low!',
                text: 'Please recharge your wallet to access this service.',
                icon: 'error',
                confirmButtonText: 'Recharge Now'
            }).then(() => {
                window.location='wallet.php';
            });
        ";
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-success-subtle shadow-none me-3">
                        <span class="fas fa-tractor text-success fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-success fs-10 mb-0">Agri Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Farmer <span class="text-success fw-medium">Card Print</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="FarmerPdf_List.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-success">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-leaf me-2 text-success"></i>Generate Farmer Card</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-success border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-success"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successful PDF generation.</p>
                </div>
                
                <form method="POST" id="farmerForm" onsubmit="showProcessingLoader()">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-900">Aadhaar Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-id-card"></i></span>
                            <input type="text" class="form-control shadow-none" name="aadhar_number" id="aadhar_number" placeholder="Enter 12-digit number" maxlength="12" pattern="\d{12}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Select State <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-map-marker-alt"></i></span>
                            <select class="form-select shadow-none" name="state_code" required>
                                <option value="" disabled selected>Select State Code...</option>
                                <option value="an">Andaman and Nicobar Islands (AN)</option>
                                <option value="ap">Andhra Pradesh (AP)</option>
                                <option value="ar">Arunachal Pradesh (AR)</option>
                                <option value="as">Assam (AS)</option>
                                <option value="br">Bihar (BR)</option>
                                <option value="ch">Chandigarh (CH)</option>
                                <option value="cg">Chhattisgarh (CG)</option>
                                <option value="dn">Dadra and Nagar Haveli and Daman and Diu (DN)</option>
                                <option value="dl">Delhi (DL)</option>
                                <option value="ga">Goa (GA)</option>
                                <option value="gj">Gujarat (GJ)</option>
                                <option value="hr">Haryana (HR)</option>
                                <option value="hp">Himachal Pradesh (HP)</option>
                                <option value="jk">Jammu and Kashmir (JK)</option>
                                <option value="jh">Jharkhand (JH)</option>
                                <option value="ka">Karnataka (KA)</option>
                                <option value="kl">Kerala (KL)</option>
                                <option value="la">Ladakh (LA)</option>
                                <option value="ld">Lakshadweep (LD)</option>
                                <option value="mp">Madhya Pradesh (MP)</option>
                                <option value="mh">Maharashtra (MH)</option>
                                <option value="mn">Manipur (MN)</option>
                                <option value="ml">Meghalaya (ML)</option>
                                <option value="mz">Mizoram (MZ)</option>
                                <option value="nl">Nagaland (NL)</option>
                                <option value="od">Odisha (OD)</option>
                                <option value="py">Puducherry (PY)</option>
                                <option value="pb">Punjab (PB)</option>
                                <option value="rj">Rajasthan (RJ)</option>
                                <option value="sk">Sikkim (SK)</option>
                                <option value="tn">Tamil Nadu (TN)</option>
                                <option value="tg">Telangana (TG)</option>
                                <option value="tr">Tripura (TR)</option>
                                <option value="up">Uttar Pradesh (UP)</option>
                                <option value="uk">Uttarakhand (UK)</option>
                                <option value="wb">West Bengal (WB)</option>
                            </select>
                        </div>
                    </div>
                    
                    <button class="btn btn-success w-100 fw-bold shadow-none py-2" type="submit" name="get_card_btn">
                        <i class="fas fa-file-pdf me-2"></i> Generate Card PDF
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showProcessingLoader() {
        Swal.fire({
            title: 'Verifying Agristack Record...',
            html: 'Fetching information and compiling PDF. Please wait...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }
    <?php if(!empty($alert_message)) { echo $alert_message; } ?>
</script>

<?php include('footer.php'); ?>