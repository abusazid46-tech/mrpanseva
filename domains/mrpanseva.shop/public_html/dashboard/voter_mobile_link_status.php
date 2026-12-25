<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// ================= INIT =================
$fee = 10; // Default fallback amount agar DB me na mile

// Fetch Dynamic Fee Configuration
$fee_query = mysqli_query($ak47_conn, "SELECT `voter_mob_link_status` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['voter_mob_link_status'] !== '' && $fee_row['voter_mob_link_status'] !== null) {
        $fee = (float)$fee_row['voter_mob_link_status'];
    }
}

$resdata = [];
$error_message = '';
$success_message = '';
$voterData = [];
$user = $udata['phone'];
$user_balance = (float)$udata['balance'];

// Low Balance Pre-check for current rendering
if ($user_balance < $fee) {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire(
                "Low Balance",
                "Minimum Wallet Balance Required: ₹' . number_format($fee, 2) . '",
                "error"
            ).then(()=>{
                window.location="wallet.php";
            });
        });
    </script>';
    exit;
}

// ================= SEARCH HANDLING =================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_btn'])) {
    $voterno = strtoupper(trim($_POST['voterno']));
    $debit = $fee;

    if ($user_balance >= $debit) {
        $apiKey = urlencode($flexsecure_key);
        $url = "https://" . $flexsecureapiurl . "/api/voter_link_status.php?token=$apiKey&voter_no=$voterno";

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($response === false || $httpcode != 200) {
            $error_message = "Server Not Responding. Please try later.";
        } else {
            $resdata = json_decode($response, true);

            // ================= SUCCESS API RESPONSE (FIXED CONDITION) =================
            // JSON status boolean (true) ko direct check kiya gaya hai
            if (
                isset($resdata['status']) &&
                $resdata['status'] === true &&
                !empty($resdata['data']['epicNumber'])
            ) {
                $payload = $resdata['data'];
                $voterData = $payload;

                $newbalance = $user_balance - $debit;
                $remark = "EPIC: ".$payload['epicNumber']." | Name: ".$payload['applicantFullName'];

                // 1. WALLET HISTORY LOG
                mysqli_query($ak47_conn, "INSERT INTO `wallethistory` (`userid`,`amount`,`balance`,`purpose`,`status`,`type`) VALUES ('$user','$debit','$newbalance','$remark','1','Debit')");

                // 2. DEDUCT BALANCE FROM USER
                mysqli_query($ak47_conn, "UPDATE users SET balance = balance - $debit WHERE phone='$user'");
                
                // Refresh local balance for layout reflection
                $user_balance = $newbalance; 

                $success_message = $resdata['message'] ?? 'Data Retrieved Successfully';
            } else {
                $error_message = $resdata['message'] ?? "No Information Found for this EPIC Number.";
            }
        }
    } else {
        $error_message = "Insufficient balance in your wallet account.";
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-primary-subtle shadow-none me-3">
                        <span class="fas fa-search-plus text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Election Verification</h6>
                        <h4 class="text-dark fw-bold mb-0">Voter Mobile Link <span class="text-primary fw-medium">Status Check</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-dark fw-bold text-center"><i class="fas fa-id-card me-2 text-primary"></i>Check Dynamic Link Status</h5>
            </div>
            <div class="card-body p-4">
                
                <div class="alert alert-info border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-wallet fs-3 me-3 text-info"></i>
                    <p class="mb-0 fs-11">Verification Charge: <strong>₹<?php echo number_format($fee, 2); ?></strong></p>
                </div>
                
                <form method="POST" autocomplete="off" onsubmit="showLoader('Fetching Status...')">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Enter EPIC / Voter ID Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control shadow-none text-uppercase" name="voterno" placeholder="e.g., WBG1234567" required>
                    </div>

                    <button type="submit" name="search_btn" class="btn btn-primary w-100 fw-bold shadow-none py-2">
                        <i class="fas fa-search me-2"></i> Fetch Linking Details
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<?php if (!empty($voterData)): ?>
<!-- html2canvas Library for Screenshot/PDF Generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<!-- Dynamic Details Response Container -->
<div class="row justify-content-center animate__animated animate__fadeIn">
    <div class="col-lg-8">
        <!-- added id="voterResultCard" to capture this specific area -->
        <div class="card border-0 shadow-sm mb-4" id="voterResultCard">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-white"><i class="fas fa-user-check me-2"></i>Voter Link Status Results</h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-white text-success fw-bold px-3 py-2 fs-11">Record Found</span>
                    <!-- Screenshot Button Inside Header -->
                    <button type="button" id="downloadScreenshotBtn" class="btn btn-sm btn-light text-success fw-bold shadow-none border-0 px-2 py-1 fs-11" onclick="captureCard()">
                        <i class="fas fa-camera me-1"></i> Screenshot
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered mb-0 align-middle">
                        <tbody>
                            <tr>
                                <th class="bg-light w-35 p-3 fw-bold text-dark">EPIC / Voter ID No.</th>
                                <td class="p-3 text-primary fw-bold fs-10"><?php echo htmlspecialchars($voterData['epicNumber'] ?? 'N/A'); ?></td>
                            </tr>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">Applicant Name (English)</th>
                                <td class="p-3 fw-semibold text-dark"><?php echo htmlspecialchars($voterData['applicantFullName'] ?? 'N/A'); ?></td>
                            </tr>
                            <?php if (!empty($voterData['applicantFullNameL1'])): ?>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">आवेदक का नाम (Hindi/Regional)</th>
                                <td class="p-3 fw-semibold text-success fs-10"><?php echo htmlspecialchars($voterData['applicantFullNameL1'] ?? 'N/A'); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">Relative Name</th>
                                <td class="p-3 text-secondary"><?php echo htmlspecialchars($voterData['relativeFullName'] ?? 'N/A'); ?></td>
                            </tr>
                            <?php if (!empty($voterData['relativeFullNameL1'])): ?>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">सम्बन्धी का नाम (Hindi/Regional)</th>
                                <td class="p-3 text-secondary fs-10"><?php echo htmlspecialchars($voterData['relativeFullNameL1'] ?? 'N/A'); ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">State & Assembly (AC)</th>
                                <td class="p-3 fw-medium">
                                    <span class="text-dark"><?php echo htmlspecialchars($voterData['stateName'] ?? 'N/A'); ?></span> 
                                    <span class="text-muted">/</span> 
                                    <span class="text-primary fw-bold"><?php echo htmlspecialchars($voterData['acName'] ?? 'N/A'); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">Linked Mobile No.</th>
                                <td class="p-3 text-success fw-bold fs-10">
                                    <i class="fas fa-phone-alt me-2"></i> 
                                    <?php 
                                        $mob = $voterData['mobileNumber'] ?? '';
                                        echo (!empty($mob)) ? htmlspecialchars($mob) : '<span class="text-danger fw-normal">Not Linked</span>'; 
                                    ?>
                                </td>
                            </tr>
                            <?php if (!empty($voterData['referenceNumber'])): ?>
                            <tr>
                                <th class="bg-light p-3 fw-bold text-dark">Reference Number</th>
                                <td class="p-3"><code class="text-dark fs-11"><?php echo htmlspecialchars($voterData['referenceNumber']); ?></code></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function captureCard() {
    const element = document.getElementById("voterResultCard");
    const btn = document.getElementById("downloadScreenshotBtn");
    const epicNumber = "<?php echo $voterData['epicNumber'] ?? 'voter_status'; ?>";

    // Screenshot me download button na dikhe isliye thodi der ke liye hide kar rahe hain
    btn.style.visibility = "hidden";

    Swal.fire({
        title: 'Generating Image...',
        text: 'Please wait a moment.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    html2canvas(element, {
        scale: 2, // Double resolution for crystal clear image quality
        useCORS: true,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        // Button wapas visible karein
        btn.style.visibility = "visible";
        Swal.close();

        // Image data create karke link ke jariye click download method trigger karna
        const image = canvas.toDataURL("image/png");
        const link = document.createElement("a");
        link.download = epicNumber + "_status.png";
        link.href = image;
        link.click();
    }).catch(err => {
        btn.style.visibility = "visible";
        Swal.fire('Error', 'Failed to generate screenshot.', 'error');
    });
}
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showLoader(txt) {
    Swal.fire({
        title: txt,
        html: 'Accessing Election API database...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    <?php if(!empty($success_message)): ?>
        Swal.fire('Success', '<?php echo addslashes($success_message); ?>', 'success');
    <?php endif; ?>

    <?php if(!empty($error_message)): ?>
        Swal.fire('Failed', '<?php echo addslashes($error_message); ?>', 'error');
    <?php endif; ?>
});
</script>

<?php include('footer.php'); ?>