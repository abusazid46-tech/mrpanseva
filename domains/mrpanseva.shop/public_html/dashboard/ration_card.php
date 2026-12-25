<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 

// फ़ीस सेटिंग्स
$fee = 10.00; 
$fee_query = mysqli_query($ak47_conn, "SELECT `ration_check_fee` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    $fee = (float)($fee_row['ration_check_fee'] ?? 10.00);
}

$resdata = [];
$error_message = '';
$success_message = '';
$appliedby = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_rc_btn'])) {
    $rcid = trim($_POST['rcid'] ?? '');

    if (empty($rcid) || $rcid == "0") {
        $error_message = "कृपया RC ID दर्ज करें!";
    } elseif ($wallet_amount < $fee) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>document.addEventListener('DOMContentLoaded', function() {
                  Swal.fire('Low Balance!', 'Please recharge now.', 'error').then(() => { window.location='wallet.php'; });
              });</script>";
        exit;
    } else {
        $api_key = urlencode($apicentre_key);
        $card_type = ($_POST['card_type'] ?? '1') === '2' ? '2' : '1';
        // नया API URL यहाँ सेट किया गया है
        $url = APICENTRE_URL . "/api/ration_pdf/ration?api_key=" . $api_key . "&rationno=" . urlencode($rcid) . "&card_type=" . $card_type;

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        curl_close($curl);

        if ($curl_error) {
            $error_message = "API Connection Failed";
        } else {
            $resdata = json_decode($response, true) ?? [];

            if ((string)($resdata['status'] ?? '') === '200' && !empty($resdata['pdf_url'])) {
                mysqli_begin_transaction($ak47_conn);
                try {
                    // वॉलेट से पैसा काटना
                    $debit_fee = $wallet_amount - $fee;
                    mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                    
                    // वॉलेट हिस्ट्री
                    $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, 'Bihar Ration PDF Download', '1', 'Debit')");
                    mysqli_stmt_bind_param($stmt_wallet, "sdd", $appliedby, $fee, $debit_fee);
                    mysqli_stmt_execute($stmt_wallet);

                    // सर्च हिस्ट्री / डेटा सेव करना (ration_pdf_history टेबल का उपयोग)
                    $app_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('R PDF' . time()));
                    $fps_id = '';
                    $head_family = '';
                    $mobile = '';
                    $c_date = date('Y-m-d H:i:s');
                    $pdf  = mysqli_real_escape_string($ak47_conn, $resdata['pdf_url']);
                    $rcid = mysqli_real_escape_string($ak47_conn, $rcid);
                    $insert_sql = "INSERT INTO `ration_pdf_history` (`application_no`, `username`, `rcid`, `fps_id`, `head_family`, `mobile`, `pdf`, `date`) 
                                   VALUES ('$app_no', '$appliedby', '$rcid', '$fps_id', '$head_family', '$mobile', '$pdf', '$c_date')";
                    mysqli_query($ak47_conn, $insert_sql);

                    mysqli_commit($ak47_conn);
                    $success_message = "Ration PDF Fetched Successfully!";
                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database Error Occurred";
                }
            } else {
                $error_message = $resdata['message'] ?? 'Data not found for this RC ID.';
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
                    <div class="icon-item bg-primary-subtle shadow-none me-3"><span class="fas fa-file-pdf text-primary fs-4"></span></div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Bihar Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Bihar Ration <span class="text-info fw-medium">PDF Download</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="ration_pdf_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-history me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-top border-4 border-primary shadow-sm">
            <div class="card-header bg-light text-center border-bottom">
                <h5 class="mb-0 text-primary fw-bold">Download Ration PDF</h5>
            </div>
            <div class="card-body p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-info-circle fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted per download.</p>
                </div>
                <form method="POST" id="pdfForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Enter RC ID / Ration Number</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-barcode"></i></span>
                            <input type="text" class="form-control fw-bold" name="rcid" placeholder="e.g. 102370149625512300000076" value="<?= htmlspecialchars($_POST['rcid'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Card Design</label>
                        <select class="form-select" name="card_type">
                            <option value="1">Photo Design</option>
                            <option value="2">Simple Design</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100 fw-bold py-2" type="submit" name="check_rc_btn">Fetch & Download PDF</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($resdata) && (string)($resdata['status'] ?? '') === '200' && !empty($resdata['pdf_url'])): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border">
            <div class="card-header bg-success py-2 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white"><i class="fas fa-check-circle me-2"></i> Ration Details Summary</h5>
                <span class="badge bg-white text-success fw-bold">Ration No: <?= htmlspecialchars($_POST['rcid'] ?? '') ?></span>
            </div>
            <div class="card-body">
                <p class="mb-0 text-muted">Application No: <strong><?= htmlspecialchars($resdata['application_no'] ?? '') ?></strong></p>

                <div class="text-center mt-4">
                    <?php if (!empty($resdata['pdf_url'])): ?>
                        <a href="<?= htmlspecialchars($resdata['pdf_url']) ?>" target="_blank" rel="noopener" class="btn btn-danger fw-bold px-4 py-2 shadow-sm">
                            <i class="fas fa-file-pdf me-2"></i> Download PDF Document
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('pdfForm').addEventListener('submit', function() {
        Swal.fire({ title: 'Processing...', html: 'Fetching ration PDF data from server...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
    });
    <?php if($error_message) echo "Swal.fire('Error', " . json_encode($error_message) . ", 'error');"; ?>
    <?php if($success_message) echo "Swal.fire('Success', " . json_encode($success_message) . ", 'success');"; ?>
</script>

<?php include('footer.php'); ?>