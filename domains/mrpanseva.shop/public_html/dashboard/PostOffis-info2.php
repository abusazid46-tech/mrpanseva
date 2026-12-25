<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 

// फीस सेटिंग्स
$fee = 1.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `post_name_check_fee` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    $fee = (float)($fee_row['post_name_check_fee'] ?? 1.00);
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_post_btn'])) {
    $postName = trim($_POST['post_name'] ?? '');

    if (strlen($postName) < 3) {
        $error_message = "Please enter at least 3 characters of the Post Office name.";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Wallet Balance Low!', 'Please Recharge Now!', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($flexsecure_key);
        $url = "https://" . $flexsecureapiurl . "/api/postoffice_details.php?token=$api_key&post=" . urlencode($postName);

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
            $error_message = "API Server Connection Failed";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if (isset($resdata['status']) && ($resdata['status'] == 'success' || $resdata['status'] == true) && !empty($resdata['post_office'])) {
                mysqli_begin_transaction($ak47_conn);
                try {
                    // Wallet Deduction
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    
                    // Wallet History
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'Post Office Name Search', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    // Service History
                    $app_no = 'PO' . time();
                    $search_q = mysqli_real_escape_string($ak47_conn, $postName);
                    $count = count($resdata['post_office']);
                    $current_date = date('Y-m-d H:i:s');

                    $insert_sql = "INSERT INTO `postoffice_name_history` (`application_no`, `username`, `search_name`, `total_found`, `date`) 
                                   VALUES ('$app_no', '$appliedby', '$search_q', '$count', '$current_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "Post Office details fetched successfully!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Transaction Failed: " . $e->getMessage();
                }
            } else {
                $error_message = $resdata['message'] ?? 'No Post Office found with this name.';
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
                    <div class="icon-item bg-primary-subtle shadow-none me-3"><span class="fas fa-mail-bulk text-primary fs-4"></span></div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Postal Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Search Post Office <span class="text-info fw-medium">by Name</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="postoffice_history_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-history me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-top border-4 border-primary shadow-sm">
            <div class="card-header bg-light text-center border-bottom">
                <h5 class="mb-0 text-primary fw-bold">Find Pincode & Branch Details</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-info-circle fs-3 me-3 text-info"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted per search.</p>
                </div>
                <form method="POST" id="poForm" autocomplete="off">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Post Office Name / Branch Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control shadow-none fw-bold" name="post_name" placeholder="e.g. BARELI or LUCKNOW" required autofocus>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold shadow-none py-2" type="submit" name="search_post_btn">
                        <i class="fas fa-paper-plane me-2"></i> Search Details
                    </button>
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
                <h5 class="mb-0 text-white"><i class="fas fa-check-circle me-2"></i> Search Results Found</h5>
                <span class="badge bg-white text-success fw-bold"><?= count($resdata['post_office']) ?> Records Found</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm table-striped fs-10 mb-0">
                        <thead class="bg-200">
                            <tr>
                                <th class="py-2">Office Name</th>
                                <th class="py-2">Pincode</th>
                                <th class="py-2">Branch Type</th>
                                <th class="py-2">District</th>
                                <th class="py-2">State</th>
                                <th class="py-2">Delivery</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resdata['post_office'] as $po): ?>
                            <tr>
                                <td class="py-2 fw-bold text-primary"><?= $po['Name'] ?></td>
                                <td class="py-2 fw-bold text-dark"><?= $po['Pincode'] ?></td>
                                <td class="py-2"><?= $po['BranchType'] ?></td>
                                <td class="py-2"><?= $po['District'] ?></td>
                                <td class="py-2"><?= $po['State'] ?></td>
                                <td class="py-2">
                                    <span class="badge badge-subtle-<?= $po['DeliveryStatus'] == 'Delivery' ? 'success' : 'danger' ?>">
                                        <?= $po['DeliveryStatus'] ?>
                                    </span>
                                </td>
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
    document.getElementById('poForm').addEventListener('submit', function() {
        Swal.fire({
            title: 'Searching Records...',
            html: 'Fetching postal database, please wait...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });
    <?php if(!empty($error_message)) echo "Swal.fire('Error', '$error_message', 'error');"; ?>
    <?php if(!empty($success_message)) echo "Swal.fire('Success', '$success_message', 'success');"; ?>
</script>

<?php include('footer.php'); ?>