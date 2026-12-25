<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Set timezone once
date_default_timezone_set("Asia/Kolkata");

// Initialize variables
$resdata = null;
$error_message = '';
$fee = 20; // Default fee if query fails

// Fetch Fee
$fee_query = mysqli_query($ak47_conn, "SELECT `pan_details_verify` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['pan_details_verify'] !== '' && $fee_row['pan_details_verify'] !== null) {
        $fee = $fee_row['pan_details_verify'];
    }
}

// Check if PAN is submitted
if (isset($_POST['verify_pan'])) {
    // CRITICAL FIX: Reading the correct input name 'pan_number' from the form
    $pan_no = strtoupper(trim($_POST['pan_number']));

    // Basic PAN validation (length and pattern)
    if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i', $pan_no)) {
        $error_message = "Invalid PAN format.";
    } else {
        $api_key = urlencode($apicentre_key);
        $username = $udata['phone'];
        $wallet_amount = (float)$udata['balance'];

        // Check wallet balance
        if ($wallet_amount < $fee) {
            ?>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Insufficient Balance',
                        text: 'Your wallet balance is too low to process this request',
                    }).then(() => {
                        window.location.href = 'wallet.php';
                    });
                });
            </script>
            <?php
            exit;
        }

        // Call API
        $curl = curl_init();
        $url = APICENTRE_URL . "/api/pan_details?api_key=" . $api_key . "&panno=" . urlencode($pan_no);
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => ["cache-control: no-cache"],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            $error_message = "cURL Error: $err";
        } else {
            $json = json_decode($response, true);

            if (isset($json['status']) && (string)$json['status'] === '200' && !empty($json['name'])) {
                // Prepare data
                $name = $json['name'] ?? '';
                $fathername = $json['father'] ?? '';
                $gender = $json['gender'] ?? '';
                $dob = $json['dob'] ?? '';
                $aadhaarLinked = 'N/A'; // not returned by this API
                $aadhar = '';
                $timestamp = date("Y-m-d H:i:s");

                // Start transaction
                mysqli_begin_transaction($ak47_conn);

                try {
                    // 1. Deduct fee from the wallet
                    $clean_username = mysqli_real_escape_string($ak47_conn, $username);
                    $debit = mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $fee WHERE phone='$clean_username'");
                    if (!$debit) {
                        throw new Exception("Wallet deduction failed: " . mysqli_error($ak47_conn));
                    }

                    // 2. Update wallet history
                    $new_balance = $wallet_amount - $fee;
                    $stmt2 = mysqli_prepare($ak47_conn, "INSERT INTO wallethistory (userid, amount, balance, purpose, status, type) VALUES (?, ?, ?, 'PAN Details Verify', '1', 'Debit')");
                    if (!$stmt2) {
                        throw new Exception("Wallet history setup failed: " . mysqli_error($ak47_conn));
                    }
                    mysqli_stmt_bind_param($stmt2, "sdd", $username, $fee, $new_balance);
                    mysqli_stmt_execute($stmt2);
                    mysqli_stmt_close($stmt2);

                    // 3. CRITICAL FIX: Saved PAN Data inside transaction using correct $ak47_conn
                    $insert_sql = "INSERT INTO pan_fetch_history (userid, pan_no, name, fathername, dob, gender, aadhaar_linked, aadhar_ref, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt_save = mysqli_prepare($ak47_conn, $insert_sql);
                    if (!$stmt_save) {
                        throw new Exception("PAN history setup failed: " . mysqli_error($ak47_conn));
                    }
                    mysqli_stmt_bind_param($stmt_save, "sssssssss", $username, $pan_no, $name, $fathername, $dob, $gender, $aadhaarLinked, $aadhar, $timestamp);
                    mysqli_stmt_execute($stmt_save);
                    mysqli_stmt_close($stmt_save);

                    // Commit transaction only if all statements passed successfully
                    mysqli_commit($ak47_conn);

                    // Set response data for display
                    $resdata = [
                        'statusCode' => 100,
                        'pan_no' => $pan_no,
                        'name' => $name,
                        'fathername' => $fathername,
                        'gender' => $gender,
                        'dob' => $dob,
                        'aadhaarLinked' => $aadhaarLinked,
                        'aadhar' => $aadhar,
                        'fetch_time' => date('d/m/Y g:i:s A')
                    ];

                } catch (Exception $e) {
                    mysqli_rollback($ak47_conn);
                    $error_message = "Database error: " . $e->getMessage();
                }
            } else {
                $error_message = $json['message'] ?? "Failed to verify PAN.";
            }
        }
    }
}
?>

<style>
    .btn-print-blue {
        background-color: #0d6efd;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-print-blue:hover {
        background-color: #0b5ed7;
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #printSection, #printSection * {
            visibility: visible;
        }
        #printSection {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-primary-subtle shadow-none me-3">
                        <span class="fas fa-id-card text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Identity Services</h6>
                        <h4 class="text-primary fw-bold mb-0">PAN To <span class="fw-medium">Full Details</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="pan_full_details_list.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View Details History</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 justify-content-center">
    <div class="col-lg-5 no-print">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-search me-2 text-primary"></i>Fetch PAN Details</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-primary border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-primary"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?= number_format($fee, 2); ?></strong> will be deducted upon successful fetch.</p>
                </div>
                
                <form method="POST" autocomplete="off" id="panForm">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-900">PAN Number <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-keyboard"></i></span>
                            <input type="text" class="form-control shadow-none text-uppercase" name="pan_number" id="pan_number" placeholder="Enter 10-digit PAN" maxlength="10" required>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100 fw-bold shadow-none py-2" type="button" onclick="confirmFetch()">
                        <i class="fas fa-cloud-download-alt me-2"></i> Get PAN Details
                    </button>
                    <button type="submit" name="verify_pan" id="realSubmit" class="d-none"></button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <?php if (!empty($resdata) && $resdata['statusCode'] == 100): ?>
            <div class="card h-100 border-0 shadow-sm border-top border-4 border-success" id="printSection">
                <div class="card-header bg-success-subtle border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-success fw-bold"><i class="fas fa-check-circle me-2"></i> Fetched PAN Account Details</h5>
                    <small class="text-muted fw-semi-bold"><?= $resdata['fetch_time']; ?></small>
                </div>
                <div class="card-body p-4 bg-body-tertiary">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0 bg-white">
                            <tbody>
                                <tr>
                                    <th width="35%" class="text-secondary fw-bold">PAN Number</th>
                                    <td class="fw-bold text-dark text-uppercase"><?= htmlspecialchars($resdata['pan_no']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Full Name</th>
                                    <td class="fw-bold text-dark text-uppercase"><?= htmlspecialchars($resdata['name']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Father Name</th>
                                    <td class="text-dark text-uppercase"><?= htmlspecialchars($resdata['fathername']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Date of Birth</th>
                                    <td class="text-dark"><?= htmlspecialchars($resdata['dob']); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-secondary fw-bold">Gender</th>
                                    <td class="text-dark"><?= htmlspecialchars($resdata['gender']); ?></td>
                                </tr>
                               
                               
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-flex-end mt-3 no-print" style="justify-content: flex-end;">
                        <button class="btn-print-blue d-flex align-items-center gap-2" onclick="printBill()">
                            <i class="fas fa-print"></i> Print Status Receipt
                        </button>
                    </div>

                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmFetch() {
    var panInput = document.getElementById('pan_number').value.trim();
    var panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i;
    
    if(!panPattern.test(panInput)) {
        Swal.fire("Invalid Format", "Please enter a valid 10-digit PAN number format.", "warning");
        return false;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: "₹" + parseFloat(<?= json_encode($fee); ?>).toFixed(2) + " will be deducted from your wallet.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Fetch Details!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('realSubmit').click();
        }
    });
}

function printBill() {
    window.print();
}
</script>

<?php
if (!empty($error_message)) {
    echo '<script>
        $(document).ready(function() {
            Swal.fire("Error", "' . addslashes($error_message) . '", "error");
        });
    </script>';
}
?>

<?php include('footer.php'); ?>