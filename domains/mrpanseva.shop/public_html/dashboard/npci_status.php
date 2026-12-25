<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन कॉन्फ़िगरेशन
date_default_timezone_set("Asia/Kolkata"); 

// डिफ़ॉल्ट फ़ीस सेटिंग्स
$fee = 10.00; 

// Fetch Fee from Database
$fee_query = mysqli_query($ak47_conn, "SELECT `npci_status_check` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['npci_status_check'] !== '' && $fee_row['npci_status_check'] !== null) {
        $fee = (float)$fee_row['npci_status_check'];
    }
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

// FORM SUBMISSION CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_npci_btn'])) {

    $uidNumber = trim($_POST['aadhar_number'] ?? '');

    // इनपुट वैलिडेशन
    if (!preg_match('/^[0-9]{12}$/', $uidNumber)) {
        $error_message = "Invalid 12-digit Aadhaar Number Format";
    } 
    // बैलेंस वैलिडेशन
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
        $url = APICENTRE_URL . "/api/npci_status?api_key=" . $api_key . "&aadhaar=" . urlencode($uidNumber);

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

            // Map the APICentre response into the structure used below
            if ((string)($resdata['status'] ?? '') === '200' && !empty($resdata['npcidata'])) {
                $npci = $resdata['npcidata'];
                $resdata['data'] = [
                    'aadhaar_number' => $resdata['aadhaar'] ?? $uidNumber,
                    'npci_status'    => (($npci['status'] ?? '') === 'A') ? 'Active' : (($npci['status'] ?? '') === '' ? 'N/A' : 'Inactive'),
                    'last_updated'   => $npci['last_Updated_Date'] ?? '',
                    'bank_name'      => $npci['bank_Name'] ?? 'N/A',
                ];
            }

            if (!empty($resdata['data'])) {

                // डेटाबेस ट्रांजैक्शन सुरक्षा प्रणाली
                mysqli_begin_transaction($ak47_conn);

                try {
                    // 1. बैलेंस कम करें
                    $debit_fee = $wallet_amount - $fee;
                    $update_wallet = mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    if (!$update_wallet) {
                        throw new Exception("Wallet deduction failed.");
                    }

                    // 2. वॉलेट हिस्ट्री लॉग जेनरेट करें
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'Npci Status Check', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);
                    mysqli_stmt_close($stmt_wallet);

                    // नए JSON कीज़ के वेरिएबल्स (bank_name, npci_status)
                    $bank_name = mysqli_real_escape_string($ak47_conn, $resdata['data']['bank_name'] ?? 'N/A');
                    $status_msg = mysqli_real_escape_string($ak47_conn, $resdata['data']['npci_status'] ?? 'Active');
                    
                    // सुरक्षा के लिए आधार नंबर के आखिरी 4 अंक दिखाकर बाकी मास्क करें
                    $masked_aadhar = 'XXXX-XXXX-' . substr($uidNumber, -4);
                    
                    $application_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('NP' . time()));
                    $current_date = date('Y-m-d H:i:s');

                    // 3. डेटाबेस में रिकॉर्ड सेव करें
                    $insert_sql = "INSERT INTO `npci_status_history` (`application_no`, `username`, `aadhar_no`, `bank_name`, `status_msg`, `date`) 
                                   VALUES ('$application_no', '$appliedby', '$masked_aadhar', '$bank_name', '$status_msg', '$current_date')";
                    
                    if (!mysqli_query($ak47_conn, $insert_sql)) {
                        throw new Exception("Failed to save history log into SQL.");
                    }

                    mysqli_commit($ak47_conn);
                    $success_message = "NPCI Bank Mapping Status Fetched & Saved!";

                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Transaction Failed: " . $e->getMessage();
                    $resdata = [];
                }

            } else {
                $error_message = $resdata['message'] ?? 'Data Not Found for this ID.';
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
                        <span class="fas fa-university text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Banking Services</h6>
                        <h4 class="text-primary fw-bold mb-0">NPCI / Bank <span class="text-info fw-medium">Status</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="npci_status_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search-dollar me-2 text-primary"></i>Check Bank Linking Status</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted upon successful fetching.</p>
                </div>
                
                <form method="POST" id="npciForm" autocomplete="off">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Aadhaar Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-fingerprint"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold" id="aadhar_number" name="aadhar_number" placeholder="Enter 12-digit Aadhaar number" maxlength="12" required autofocus>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100 fw-bold shadow-none py-2" type="submit" name="check_npci_btn">
                        <i class="fas fa-university me-2"></i> Fetch NPCI Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata) && isset($resdata['data'])): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border">
            <div class="card-header bg-success text-white py-2">
                <h5 class="mb-0 text-white"><i class="fas fa-check-circle me-2"></i> Mapping Information Found</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped fs-10 mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">Aadhaar Number</th>
                                <td class="fw-bold text-900">
                                    <?php 
                                        $raw_aadhar = $resdata['data']['aadhaar_number'] ?? 'XXXXXXXXXXXX';
                                        echo 'XXXX-XXXX-' . substr($raw_aadhar, -4);
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Bank Seeding Status</th>
                                <td>
                                    <span class="badge bg-success px-2 py-1">
                                        <?= htmlspecialchars($resdata['data']['npci_status'] ?? 'Active'); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Last Updated Date</th>
                                <td class="text-muted">
                                    <?php 
                                        $update_date = $resdata['data']['last_updated'] ?? '';
                                        echo $update_date ? date('d M Y, h:i A', strtotime($update_date)) : 'N/A';
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Linked Bank Name</th>
                                <td class="fw-bold text-primary fs-9"><?= htmlspecialchars($resdata['data']['bank_name'] ?? 'N/A'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('aadhar_number').addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    document.getElementById('npciForm').addEventListener('submit', function() {
        Swal.fire({
            title: 'Connecting NPCI Gateways...',
            html: 'Fetching live bank mapping records, please wait...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });

    <?php if(!empty($error_message)): ?>
        Swal.fire('Error', '<?= $error_message; ?>', 'error');
    <?php endif; ?>

    <?php if(!empty($success_message)): ?>
        Swal.fire('Success', '<?= $success_message; ?>', 'success');
    <?php endif; ?>
</script>

<?php include('footer.php'); ?>