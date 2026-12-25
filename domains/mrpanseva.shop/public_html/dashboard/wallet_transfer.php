<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');  

if(checkAdmin($udata['type']) == false){
    ?>
    <script>
        window.location='index.php';
    </script>
    <?php
    die();
}

date_default_timezone_set('Asia/Kolkata');

$sender_id = $udata['id'];
$sender_phone = $udata['phone'];
$sender_balance = floatval($udata['balance']);

$error_message = '';
$success_message = '';

// --- WALLET TRANSFER LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transfer_btn'])) {
    
    $receiver_identity = trim(getSafe($_POST['receiver_username'] ?? ''));
    $amount = floatval(getSafe($_POST['amount'] ?? 0));
    $remarks = trim(getSafe($_POST['remarks'] ?? 'Wallet Transfer'));

    // 1. वैलिडेशन चेक
    if (empty($receiver_identity) || $amount <= 0) {
        $error_message = "Please enter a valid receiver and amount greater than 0.";
    } 
    // खुद को ट्रांसफर करने से रोकना
    elseif ($receiver_identity === $sender_phone || $receiver_identity === $udata['email']) {
        $error_message = "You cannot transfer funds to your own account!";
    } 
    // पर्याप्त बैलेंस चेक
    elseif ($sender_balance < $amount) {
        $error_message = "Insufficient Wallet Balance! You have ₹" . number_format($sender_balance, 2);
    } else {
        
        // 2. रिसीवर (पैसे पाने वाले) को ढूंढें
        $receiver_sql = "SELECT * FROM users WHERE phone='$receiver_identity' OR email='$receiver_identity' LIMIT 1";
        $receiver_result = mysqli_query($ak47_conn, $receiver_sql);

        if ($receiver_result && mysqli_num_rows($receiver_result) == 1) {
            $receiver_data = mysqli_fetch_assoc($receiver_result);
            $receiver_phone = $receiver_data['phone'];
            $receiver_current_bal = floatval($receiver_data['balance']);

            // 3. डेटाबेस ट्रांजैक्शन शुरू करें (ताकि पैसे बीच में न फंसें)
            mysqli_begin_transaction($ak47_conn);

            try {
                // नए बैलेंस की गणना
                $sender_new_bal = $sender_balance - $amount;
                $receiver_new_bal = $receiver_current_bal + $amount;

                // A. भेजने वाले के वॉलेट से पैसे काटें (Minus)
                $deduct_sql = "UPDATE users SET balance = balance - $amount WHERE id = '$sender_id'";
                if (!mysqli_query($ak47_conn, $deduct_sql)) {
                    throw new Exception("Failed to deduct amount from your wallet.");
                }

                // B. पाने वाले के वॉलेट में पैसे जोड़ें (Plus)
                $add_sql = "UPDATE users SET balance = balance + $amount WHERE id = '".$receiver_data['id']."'";
                if (!mysqli_query($ak47_conn, $add_sql)) {
                    throw new Exception("Failed to credit amount to receiver wallet.");
                }

                // C. भेजने वाले की वॉलेट हिस्ट्री लॉग (Debit)
                $sender_remark = "Transferred to " . $receiver_phone . " (" . $remarks . ")";
                $log_sender = "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) 
                               VALUES ('$sender_phone', '$amount', '$sender_new_bal', '$sender_remark', '1', 'debit')";
                if (!mysqli_query($ak47_conn, $log_sender)) {
                    throw new Exception("Sender history logging failed.");
                }

                // D. पाने वाले की वॉलेट हिस्ट्री लॉग (Credit)
                $receiver_remark = "Received from " . $sender_phone . " (" . $remarks . ")";
                $log_receiver = "INSERT INTO `wallethistory` (`userid`, `amount`, `balance`, `purpose`, `status`, `type`) 
                                 VALUES ('$receiver_phone', '$amount', '$receiver_new_bal', '$receiver_remark', '1', 'credit')";
                if (!mysqli_query($ak47_conn, $log_receiver)) {
                    throw new Exception("Receiver history logging failed.");
                }

                // सब कुछ सही होने पर कमिट करें
                mysqli_commit($ak47_conn);
                $success_message = "₹" . number_format($amount, 2) . " Transferred Successfully to " . $receiver_phone;

            } catch (Exception $e) {
                // कोई भी एरर आने पर ट्रांजैक्शन रोलबैक (कैंसिल) करें
                mysqli_rollback($ak47_conn);
                $error_message = "Transfer Failed: " . $e->getMessage();
            }

        } else {
            $error_message = "Receiver Account Not Found! Please check Phone/Email.";
        }
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="avatar avatar-xl me-3 bg-200 rounded-circle text-center d-flex align-items-center justify-content-center">
                        <span class="fas fa-paper-plane text-primary fs-2"></span>
                    </div>
                    <div>
                        <h4 class="text-primary fw-bold mb-0">Peer-to-Peer Wallet Transfer</h4>
                        <p class="mb-0 fs-11 text-muted">Instantly transfer funds to another user's wallet using their Phone or Email identifier.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card h-100 shadow-none border border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-share-square me-2"></i>Send Money Instantly</h5>
            </div>
            <div class="card-body bg-white p-4">
                
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-coins fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Your Current Balance: <strong class="fs-10">₹<?= number_format($sender_balance, 2); ?></strong></p>
                </div>

                <form method="POST" autocomplete="off" id="transferForm">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-900">Receiver Phone Number or Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-200 text-700"><i class="fas fa-user-plus"></i></span>
                            <input type="text" class="form-control shadow-none border-200" name="receiver_username" placeholder="Enter recipient phone or email" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-900">Amount to Transfer (₹) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-200 text-success fw-bold"><i class="fas fa-rupee-sign"></i></span>
                            <input type="number" step="0.01" class="form-control shadow-none border-200 fw-bold" name="amount" placeholder="0.00" min="1" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">Remarks / Description</label>
                        <input type="text" class="form-control shadow-none border-200" name="remarks" placeholder="e.g. Friendly Loan, Business Payment">
                    </div>

                    <button class="btn btn-primary w-100 py-2 fw-bold shadow-none" type="submit" name="transfer_btn">
                        <span class="fas fa-paper-plane me-2"></span>Transfer Funds Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('transferForm').addEventListener('submit', function() {
        Swal.fire({
            title: 'Processing Transaction...',
            html: 'Securing ledger logs and moving balances, please hold...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });

    <?php if(!empty($error_message)): ?>
        Swal.fire('Error', '<?= addslashes($error_message); ?>', 'error');
    <?php endif; ?>

    <?php if(!empty($success_message)): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= addslashes($success_message); ?>',
            showConfirmButton: true
        }).then(() => { 
            window.location.href = window.location.pathname; 
        });
    <?php endif; ?>
</script>

<style>
    .form-control { padding: 0.65rem 1rem; border-radius: 0.4rem; }
    .card { border-radius: 0.75rem; overflow: hidden; }
</style>

<?php include('footer.php'); ?>