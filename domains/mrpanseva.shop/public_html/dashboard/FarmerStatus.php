<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Fetch Fee
$fee_query = mysqli_query($ak47_conn, "SELECT `Agri_farmer_Status_AllState` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['Agri_farmer_Status_AllState'] !== '' && $fee_row['Agri_farmer_Status_AllState'] !== null) {
        $fee = $fee_row['Agri_farmer_Status_AllState'];
    }
}

$resdata = [];
$error_message = "";
$success_message = "";

if (isset($_POST['uidNumber'])) {

    $uidNumber = trim($_POST['uidNumber']);
    $state_name = trim($_POST['state_name']);
    $appliedby = $udata['phone'];

    if (!preg_match('/^[0-9]{12}$/', $uidNumber)) {
        $error_message = "Invalid Aadhaar Number";
    } else if ($udata['balance'] < $fee) {
        $error_message = "Wallet Balance Low";
    } else {
        $debit_fee = $udata['balance'] - $fee;
        $api_key = urlencode($flexsecure_key);
        $url = "https://" . $flexsecureapiurl . "/api/farmer_status?token=" . $api_key . "&uid=" . $uidNumber . "&state=" . urlencode($state_name);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            $error_message = curl_error($curl);
        }
        curl_close($curl);

        $resdata = json_decode(trim($response), true);

        if (
            json_last_error() == JSON_ERROR_NONE &&
            isset($resdata['status']) &&
            $resdata['status'] == true &&
            isset($resdata['data'])
        ) {
            $data = $resdata['data'];

            // Safe variables for SQL Insertion
            $db_farmerName = mysqli_real_escape_with_null($ak47_conn, $data['farmerName'] ?? '');
            $db_farmerNumber = mysqli_real_escape_with_null($ak47_conn, $data['farmerNumber'] ?? '');
            $db_centralId = mysqli_real_escape_with_null($ak47_conn, $data['centralId'] ?? '');
            $db_approvalStatus = mysqli_real_escape_with_null($ak47_conn, $data['approvalStatus'] ?? '');
            $db_regStatus = mysqli_real_escape_with_null($ak47_conn, $data['registrationStatus'] ?? '');
            
            // Format dates safely for MySQL
            $db_enrollDate = !empty($data['enrollmentDate']) ? date("Y-m-d H:i:s", strtotime($data['enrollmentDate'])) : NULL;
            $db_verifyDate = !empty($data['verifiedOn']) ? date("Y-m-d H:i:s", strtotime($data['verifiedOn'])) : NULL;

            // 1. Save data to SQL Database
            $insert_query = "INSERT INTO `agristack_history` 
                (`userid`, `aadhaar_number`, `farmer_name`, `farmer_number`, `central_id`, `approval_status`, `registration_status`, `state_name`, `enrollment_date`, `verified_on`) 
                VALUES 
                ('$appliedby', '$uidNumber', " . 
                ($db_farmerName ? "'$db_farmerName'" : "NULL") . ", " . 
                ($db_farmerNumber ? "'$db_farmerNumber'" : "NULL") . ", " . 
                ($db_centralId ? "'$db_centralId'" : "NULL") . ", " . 
                ($db_approvalStatus ? "'$db_approvalStatus'" : "NULL") . ", " . 
                ($db_regStatus ? "'$db_regStatus'" : "NULL") . ", " . 
                "'$state_name', " . 
                ($db_enrollDate ? "'$db_enrollDate'" : "NULL") . ", " . 
                ($db_verifyDate ? "'$db_verifyDate'" : "NULL") . ")";

            if (mysqli_query($ak47_conn, $insert_query)) {
                // 2. Debit Wallet Balance
                mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");

                // 3. Add to Wallet History Log
                mysqli_query($ak47_conn, "INSERT INTO wallethistory (userid,amount,balance,purpose,status,type) VALUES ('$appliedby', '$fee', '$debit_fee', 'AgriStack Status Check', '1', 'Debit')");
                
                $success_message = "Data saved in SQL and Wallet debited successfully!";
            } else {
                $error_message = "Database Error: Failed to save record.";
            }

        } else {
            $error_message = $resdata['message'] ?? "No Record Found";
        }
    }
}

// Helper function to escape SQL strings safely
function mysqli_real_escape_with_null($conn, $value) {
    if ($value === null || $value === '') {
        return null;
    }
    return mysqli_real_escape_string($conn, trim($value));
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
                        <h4 class="text-primary fw-bold mb-0">Farmer <span class="text-success fw-medium">Card Print & History</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Alert -->
<?php if (!empty($success_message)) { ?>
    <div class="alert alert-success border-0 d-flex align-items-center mb-3" role="alert">
        <span class="fas fa-check-circle fs-3 me-2"></span>
        <p class="mb-0"><?php echo htmlspecialchars($success_message); ?></p>
    </div>
<?php } ?>

<!-- Error Alert -->
<?php if (!empty($error_message)) { ?>
    <div class="alert alert-danger border-0 d-flex align-items-center mb-3" role="alert">
        <span class="fas fa-exclamation-circle fs-3 me-2"></span>
        <p class="mb-0"><?php echo htmlspecialchars($error_message); ?></p>
    </div>
<?php } ?>

<!-- Grid Row (Form & Preview Card) -->
<div class="row justify-content-center g-4 mb-4">
    <!-- Left Side: Form Card -->
    <div class="col-lg-5">
        <div class="card h-100 border-0 shadow-sm border-top border-4 border-success">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold text-center"><i class="fas fa-leaf me-2 text-success"></i>Generate Verification Card</h5>
            </div>
            <div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-success border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-success"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> All State Agriculture Verification Matrix Integrated.</p>
                </div>
                               
                <form action="" method="POST" class="row g-3">
                    <div class="col-12 mb-3">
                        <label for="uidNumber" class="form-label font-weight-500 text-dark">Enter Aadhaar Number</label>
                        <input name="uidNumber" type="text" id="uidNumber" value="<?php echo isset($_POST['uidNumber']) ? htmlspecialchars($_POST['uidNumber']) : ''; ?>" maxlength="12" minlength="12" placeholder="Enter 12 Digit Aadhaar" class="form-control" required pattern="[0-9]{12}">
                    </div>
                    
                    <div class="col-12 mb-4">
                        <label for="state_name" class="form-label font-weight-500 text-dark">Select State</label>
                        <select name="state_name" id="state_name" class="form-control" required>
                            <option value="">-- Choose State --</option>
                            <option value="maharashtra">Maharashtra</option>
                            <option value="haryana">Haryana</option>
                            <option value="bihar">Bihar</option>
                            <option value="madhya pradesh">Madhya Pradesh</option>
                            <option value="chhattisgarh">Chhattisgarh</option>
                            <option value="punjab">Punjab</option>
                            <option value="assam">Assam</option>
                            <option value="mizoram">Mizoram</option>
                            <option value="arunachal pradesh">Arunachal Pradesh</option>
                            <option value="andhra pradesh">Andhra Pradesh</option>
                            <option value="telangana">Telangana</option>
                            <option value="tripura">Tripura</option>
                            <option value="uttarakhand">Uttarakhand</option>
                            <option value="jharkhand">Jharkhand</option>
                            <option value="kerala">Kerala</option>
                            <option value="rajasthan">Rajasthan</option>
                            <option value="west bengal">West Bengal</option>
                            <option value="tamil nadu">Tamil Nadu</option>
                            <option value="karnataka">Karnataka</option>
                            <option value="odisha">Odisha</option>
                            <option value="gujarat">Gujarat</option>
                            <option value="uttar pradesh">Uttar Pradesh</option>
                            <option value="himachal pradesh">Himachal Pradesh</option>
                        </select>
                    </div>
                    
                    <div class="col-12">
                        <hr class="mt-0 mb-4">
                        <div class="row align-items-center">
                            <div class="col-6">
                                <input class="form-control font-weight-600 text-success bg-light border-0" value="Fee: ₹ <?php echo htmlspecialchars($fee); ?>" readonly style="box-shadow: none;">
                            </div>
                            <div class="col-6 text-end">
                                <button type="submit" class="btn btn-success w-100 btn-submit-green" name="submit" id="submit">
                                    <i class="bx bx-check-circle"></i> Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Side: Premium Preview Table -->
    <div class="col-lg-7">
        <?php if (isset($resdata['status']) && !empty($resdata['data'])) { 
            $data = $resdata['data'];
        ?>
            <div class="card shadow-sm border-0 rounded-3 h-100" id="printSection">
                <div class="card-header bg-success py-3 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0 text-white font-weight-600"><i class="bx bx-data me-1"></i> AgriStack Verification Result</h5>
                    <button onclick="window.print()" class="btn btn-sm btn-light d-flex align-items-center gap-1 text-success fw-bold">
                        <i class="bx bx-printer"></i> Print Statement
                    </button>
                </div>

                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <tbody>
                                <tr>
                                    <th width="35%">Status Message</th>
                                    <td class="font-weight-600 text-success"><?= htmlspecialchars($resdata['message'] ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Aadhaar Number</th>
                                    <td class="font-weight-500 text-secondary">[Aadhaar Redacted]</td>
                                </tr>
                                <tr>
                                    <th>Approval Status</th>
                                    <td><span class="badge bg-success-subtle text-success border px-2 py-1 font-weight-500 text-uppercase"><?= htmlspecialchars($data['approvalStatus'] ?? 'N/A') ?></span></td>
                                </tr>
                                <tr>
                                    <th>Farmer Name</th>
                                    <td class="font-weight-600 text-dark"><?= htmlspecialchars($data['farmerName'] ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Enrollment Date</th>
                                    <td class="small text-muted"><?= !empty($data['enrollmentDate']) ? date("d-m-Y h:i A", strtotime($data['enrollmentDate'])) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Verified On</th>
                                    <td class="small text-muted"><?= !empty($data['verifiedOn']) ? date("d-m-Y h:i A", strtotime($data['verifiedOn'])) : 'N/A' ?></td>
                                </tr>
                                <tr>
                                    <th>Farmer Number</th>
                                    <td><code><?= htmlspecialchars($data['farmerNumber'] ?? 'N/A') ?></code></td>
                                </tr>
                                <tr>
                                    <th>Central ID</th>
                                    <td class="text-primary font-weight-500"><?= htmlspecialchars($data['centralId'] ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <th>Registration Status</th>
                                    <td><?= htmlspecialchars($data['registrationStatus'] ?? 'N/A') ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } else { ?>
            <!-- Default Empty State Card -->
            <div class="card shadow-sm border-0 rounded-3 text-center p-5 h-100" style="display: flex; align-items: center; justify-content: center;">
                <div class="text-muted">
                    <i class="bx bx-search-alt-2 display-4 mb-3 text-secondary"></i>
                    <p class="mb-0 fs-5">Enter details and click submit to fetch farmer information.</p>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<!-- ================= LIST VIEW (HISTORY TABLE) ================= -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light border-bottom py-3">
                <h5 class="mb-0 text-dark font-weight-600"><i class="fas fa-history me-2 text-primary"></i> Recent Verifications History</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-dark font-weight-600">
                            <tr>
                                <th>#ID</th>
                                <th>Aadhaar</th>
                                <th>Farmer Name</th>
                                <th>Farmer Number</th>
                                <th>Central ID</th>
                                <th>State</th>
                                <th>Approval Status</th>
                                <th>Verified On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $curr_user = $udata['phone'];
                            // Query to get recent 10 records for logged-in user
                            $list_query = mysqli_query($ak47_conn, "SELECT * FROM `agristack_history` WHERE `userid` = '$curr_user' ORDER BY `id` DESC LIMIT 10");
                            
                            if (mysqli_num_rows($list_query) > 0) {
                                while ($row = mysqli_fetch_assoc($list_query)) {
                            ?>
                                <tr>
                                    <td><strong>#<?= $row['id'] ?></strong></td>
                                    <td class="text-secondary">[Aadhaar Redacted]</td>
                                    <td class="font-weight-600 text-dark"><?= htmlspecialchars($row['farmer_name'] ?? 'N/A') ?></td>
                                    <td><code><?= htmlspecialchars($row['farmer_number'] ?? 'N/A') ?></code></td>
                                    <td class="text-primary font-weight-500"><?= htmlspecialchars($row['central_id'] ?? 'N/A') ?></td>
                                    <td class="text-uppercase"><?= htmlspecialchars($row['state_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success px-2 py-1 font-weight-500 text-uppercase">
                                            <?= htmlspecialchars($row['approval_status'] ?? 'N/A') ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        <?= !empty($row['verified_on']) ? date("d-m-Y h:i A", strtotime($row['verified_on'])) : 'N/A' ?>
                                    </td>
                                </tr>
                            <?php 
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="bx bx-info-circle fs-3 d-block mb-2"></i> No records found in your database history.
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>