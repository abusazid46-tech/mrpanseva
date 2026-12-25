<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन कॉन्फ़िगरेशन
date_default_timezone_set("Asia/Kolkata"); 

// डिफ़ॉल्ट फ़ीस सेटिंग्स
$charge = 20.00;

// Fetch Fee
$fee_query = mysqli_query($ak47_conn, "SELECT `vehicle_pdf_find` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['vehicle_pdf_find'] !== '' && $fee_row['vehicle_pdf_find'] !== null) {
        $charge = (float)$fee_row['vehicle_pdf_find'];
    }
}

$pdf_link = '';
$error_message = '';
$success_message = '';
$user = $udata['phone'];
$wallet_amount = (float)$udata['balance'];

// FORM SUBMISSION CHECK (POST पैरामीटर्स को HTML के साथ मैप किया गया)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['get_rc_btn'])) {

    $rcno = strtoupper(trim($_POST['vehicle_number'] ?? ''));

    if (empty($rcno)) {
        $error_message = "Vehicle number cannot be empty.";
    } 
    // बैलेंस वैलिडेशन
    elseif ($wallet_amount < $charge) {
        echo '
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire("Low Balance", "Recharge Required to fetch PDF", "error").then(()=>{
                window.location="wallet.php";
            });
        });
        </script>';
        exit;
    } else {

        // ================= API CALL =================
        $apiKey = urlencode($apicentre_key);
        $cardtype = ($_POST['cardtype'] ?? '2') === '1' ? '1' : '2';
        $chiptype = ($_POST['chiptype'] ?? '1') === '2' ? '2' : '1';
        $url = APICENTRE_URL . "/api/rc?api_key=$apiKey&rcno=" . urlencode($rcno) . "&cardtype=$cardtype&chiptype=$chiptype";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_FOLLOWLOCATION => true,
        ]);

        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($curl_error) {
            $error_message = "API Server Timeout: " . $curl_error;
        } else {
            $resdata = json_decode($response, true);
            if ((string)($resdata['status'] ?? '') === '200') {
                $pdf_base64 = $resdata['pdf'] ?? '';

                if (!empty($pdf_base64)) {
                    // Base64 प्रिफिक्स हटाएं
                    $pdf_base64 = str_replace('data:application/pdf;base64,', '', $pdf_base64);
                    $pdfData = base64_decode($pdf_base64);

                    if ($pdfData !== false) {
                        // फोल्डर बनाएं यदि मौजूद नहीं है
                        $folder = "uploads/";
                        if (!is_dir($folder)) {
                            mkdir($folder, 0777, true);
                        }

                        $filename = $rcno . '_' . time() . '.pdf';
                        $filepath = $folder . $filename;

                        // लोकल स्टोरेज में PDF सेव करें
                        file_put_contents($filepath, $pdfData);
                        $pdf_link = $filepath;

                        // ================= SAFE DATABASE TRANSACTION =================
                        mysqli_begin_transaction($ak47_conn);

                        try {
                            // 1. बैलेंस अपडेट करें
                            $newbalance = $wallet_amount - $charge;
                            $update_wallet = mysqli_query($ak47_conn, "UPDATE users SET balance='$newbalance' WHERE phone='$user'");
                            if (!$update_wallet) {
                                throw new Exception("Wallet deduction failed.");
                            }

                            // 2. वॉलेट हिस्ट्री लॉग जोड़ें
                            $remark = "RC PDF Download : " . $rcno;
                            $stmt_wallet = mysqli_prepare($ak47_conn, "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES (?, ?, ?, ?, '1', 'Debit')");
                            mysqli_stmt_bind_param($stmt_wallet, "sdds", $user, $charge, $newbalance, $remark);
                            mysqli_stmt_execute($stmt_wallet);
                            mysqli_stmt_close($stmt_wallet);

                            // 3. डाउनलोड लॉग SQL में सेव करें
                            $application_no = mysqli_real_escape_string($ak47_conn, $resdata['application_no'] ?? ('RC' . time()));
                            $current_date = date('Y-m-d H:i:s');
                            
                            $insert_sql = "INSERT INTO `rc_pdf_history` (`application_no`, `username`, `vehicle_no`, `pdf_path`, `date`) 
                                           VALUES ('$application_no', '$user', '$rcno', '$filepath', '$current_date')";
                            
                            if (!mysqli_query($ak47_conn, $insert_sql)) {
                                throw new Exception("Failed to save PDF log in database.");
                            }

                            mysqli_commit($ak47_conn);
                            $success_message = "RC PRO PDF Generated & Logged Successfully!";

                        } catch (Exception $e) {
                            mysqli_rollback($ak47_conn);
                            $error_message = "Transaction Error: " . $e->getMessage();
                            if (file_exists($filepath)) { unlink($filepath); } // एरर आने पर फ़ाइल डिलीट करें
                            $pdf_link = '';
                        }

                    } else {
                        $error_message = "Invalid PDF Base64 Decoding Data";
                    }
                } else {
                    $error_message = "PDF content stream not found in server response";
                }
            } else {
                $error_message = $resdata['message'] ?? 'RC Data Details Not Found / Server Error';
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
                    <div class="icon-item bg-warning-subtle shadow-none me-3">
                        <span class="fas fa-car-side text-warning fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-warning fs-10 mb-0">RTO Services</h6>
                        <h4 class="text-primary fw-bold mb-0">RC PRO <span class="text-warning fw-medium">PDF Print</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="rc_pro_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-warning">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-file-invoice me-2 text-warning"></i>Fetch RC PRO PDF</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-warning border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-warning"></i>
                    <p class="mb-0 fs-11 text-dark">Service charge: <strong>₹<?= number_format($charge, 2); ?></strong> will be deducted upon successful fetch.</p>
                </div>
                
                <form method="POST" id="rcForm" autocomplete="off">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Vehicle Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-truck-pickup"></i></span>
                            <input type="text" class="form-control shadow-none text-uppercase fw-bold" id="vehicle_number" name="vehicle_number" placeholder="e.g. MH34AA7482" required>
                        </div>
                        <small class="text-500 mt-1 d-block">Enter without spaces.</small>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold text-900">Card Background</label>
                            <select class="form-select shadow-none" name="cardtype">
                                <option value="2">New Background</option>
                                <option value="1">Old Background</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold text-900">Chip</label>
                            <select class="form-select shadow-none" name="chiptype">
                                <option value="1">With Chip</option>
                                <option value="2">Non-Chip</option>
                            </select>
                        </div>
                    </div>

                    <button class="btn btn-warning text-dark w-100 fw-bold shadow-none py-2" type="submit" name="get_rc_btn">
                        <i class="fas fa-download me-2"></i> Get RC PDF
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($pdf_link)): ?>
<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm bg-success-subtle text-success text-center p-3">
            <h5 class="fw-bold mb-2"><i class="fas fa-check-circle me-1"></i> Your PDF File Is Ready!</h5>
            <p class="fs-11 text-900 mb-3">Vehicle Number: <strong class="text-uppercase"><?= htmlspecialchars($rcno); ?></strong></p>
            <a href="<?= htmlspecialchars($pdf_link); ?>" target="_blank" class="btn btn-success fw-bold shadow-none">
                <i class="fas fa-file-pdf me-2"></i> Open / Download PDF
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('vehicle_number').addEventListener('input', function() {
        this.value = this.value.toUpperCase().replace(/\s/g, '');
    });

    document.getElementById('rcForm').addEventListener('submit', function() {
        Swal.fire({
            title: 'Generating PDF...',
            html: 'Connecting with RTO servers to download document, please wait...',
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