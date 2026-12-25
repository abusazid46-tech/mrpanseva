<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 

// फीस सेटिंग्स
$fee = 1.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `pincode_check_fee` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    $fee = (float)($fee_row['pincode_check_fee'] ?? 1.00);
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_pincode_btn'])) {
    $pincode = trim($_POST['pincode_no'] ?? '');

    if (!preg_match('/^[0-9]{6}$/', $pincode)) {
        $error_message = "Invalid 6-digit Pincode Format";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Low Balance!', 'Please recharge now.', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($flexsecure_key);
        $url = "https://" . $flexsecureapiurl . "/api/pincode_details.php?token=$api_key&pincode_no=$pincode";

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30,
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);

        if ($curl_error) {
            $error_message = "API Connection Failed";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if (isset($resdata['status']) && $resdata['status'] == true && !empty($resdata['post_office'])) {
                mysqli_begin_transaction($ak47_conn);
                try {
                    // Wallet Deduction
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    
                    // History Log
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'Pincode Details Check', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    // Pincode History
                    $app_no = 'PIN' . time();
                    $state = mysqli_real_escape_string($ak47_conn, $resdata['post_office'][0]['State'] ?? 'N/A');
                    $district = mysqli_real_escape_string($ak47_conn, $resdata['post_office'][0]['District'] ?? 'N/A');
                    $count = (int)$resdata['count'];
                    $c_date = date('Y-m-d H:i:s');

                    $insert_sql = "INSERT INTO `pincode_history` (`application_no`, `username`, `pincode`, `state`, `district`, `total_offices`, `date`) 
                                   VALUES ('$app_no', '$appliedby', '$pincode', '$state', '$district', '$count', '$c_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "Post Office Data Found!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database Error Occurred";
                }
            } else {
                $error_message = $resdata['message'] ?? 'Data not found for this pincode.';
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
                    <div class="icon-item bg-primary-subtle shadow-none me-3"><span class="fas fa-map-marker-alt text-primary fs-4"></span></div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Utility Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Pincode / Post Office <span class="text-info fw-medium">Finder</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="pincode_history_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-history me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-top border-4 border-primary shadow-sm">
            <div class="card-header bg-light text-center border-bottom">
                <h5 class="mb-0 text-primary fw-bold">Search Post Office by Pincode</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-info-circle fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted per search.</p>
                </div>
                <form method="POST" id="pincodeForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Enter Pincode</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search-location"></i></span>
                            <input type="text" class="form-control fw-bold" name="pincode_no" placeholder="e.g. 110001" maxlength="6" required autofocus>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold py-2" type="submit" name="check_pincode_btn">Search Offices</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata) && isset($resdata['post_office'])): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border">
            <div class="card-header bg-success py-2 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white"><i class="fas fa-list me-2"></i> Results for Pincode: <?= $resdata['pincode'] ?></h5>
                <span class="badge bg-white text-success fw-bold">Total: <?= $resdata['count'] ?> Offices</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0">
                        <thead class="bg-200">
                            <tr>
                                <th class="py-2">Office Name</th>
                                <th class="py-2">Branch Type</th>
                                <th class="py-2">Delivery Status</th>
                                <th class="py-2">District</th>
                                <th class="py-2">State</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resdata['post_office'] as $office): ?>
                            <tr>
                                <td class="py-2 fw-bold text-primary"><?= $office['Name'] ?></td>
                                <td class="py-2"><?= $office['BranchType'] ?></td>
                                <td class="py-2">
                                    <span class="badge badge-subtle-<?= $office['DeliveryStatus'] == 'Delivery' ? 'success' : 'warning' ?>">
                                        <?= $office['DeliveryStatus'] ?>
                                    </span>
                                </td>
                                <td class="py-2"><?= $office['District'] ?></td>
                                <td class="py-2"><?= $office['State'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('pincodeForm').addEventListener('submit', function() {
        Swal.fire({ title: 'Searching...', html: 'Fetching Pincode details...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
    <?php if($error_message) echo "Swal.fire('Error', '$error_message', 'error');"; ?>
    <?php if($success_message) echo "Swal.fire('Success', '$success_message', 'success');"; ?>
</script>

<?php include('footer.php'); ?>