<?php
include('header.php'); 

// --- READ CURRENT RUNNING VERSION FROM version.json ---
$currentAppVersion = "2.0.0"; 
$versionFilePath = __DIR__ . '/../version.json';
if (file_exists($versionFilePath)) {
    $verData = json_decode(file_get_contents($versionFilePath), true);
    if (!empty($verData['version'])) {
        $currentAppVersion = $verData['version'];
    }
}

// --- WALLET HISTORY LOGIC ---
$today = date('Y-m-d');
$from_date = $_GET['from_date'] ?? '';
$to_date   = $_GET['to_date'] ?? '';

if (!empty($from_date) && !empty($to_date)) {
    $query = "SELECT * FROM wallethistory WHERE DATE(date) BETWEEN '" . mysqli_real_escape_string($ak47_conn, $from_date) . "' 
              AND '" . mysqli_real_escape_string($ak47_conn, $to_date) . "'";
} else {
    $query = "SELECT * FROM wallethistory WHERE DATE(date) = '$today'";
}

if ($udata['type'] != 'admin') {
    $query .= " AND userid='" . mysqli_real_escape_string($ak47_conn, $udata['phone']) . "'";
}

$query .= " ORDER BY id DESC";
$res = mysqli_query($ak47_conn, $query);

$has_data = mysqli_num_rows($res) > 0;
$rows = [];
if ($has_data) {
    while ($r = mysqli_fetch_assoc($res)) { $rows[] = $r; }
}

// --- ADMIN API BALANCE LOGIC ---
$buttonText = "Check API Balance";
if (isset($_POST['check_balance'])) {
    $apiUrl = "https://" . htmlspecialchars($flexsecureapiurl) . "/api/balance_info.php?token=" . urlencode($flexsecure_key);
    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_SSL_VERIFYPEER => true]);
    $responseApi = curl_exec($ch);
    if (!curl_errno($ch)) {
        $response = json_decode($responseApi, true);
        $buttonText = (isset($response['status']) && $response['status'] === "success") ? "✨ Engine: ₹" . $response['wallet'] : "API Connection Error";
    }
    curl_close($ch);
}

// --- COMPACT VIP SERVICE CARD FUNCTION ---
function renderService($title, $icon, $img, $badge, $applyLink, $listLink = '', $color = 'primary') {
    ?>
    <div class="col-6 col-sm-4 col-md-3 col-xl-2 mb-2 px-1 px-sm-2">
        <div class="card h-100 border-0 shadow-xs mini-service-card">
            <div class="card-body p-2 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge rounded-pill bg-soft-<?= $color; ?> text-<?= $color; ?> mini-badge"><?= $badge; ?></span>
                        <i class="fas <?= $icon; ?> text-<?= $color; ?> fs-11"></i>
                    </div>
                    
                    <div class="text-center py-1">
                        <img src="../assets/img/<?= $img; ?>" alt="<?= $title; ?>" onerror="this.src='../assets/img/Screensho.png'" class="mini-img">
                    </div>
                    
                    <div class="mini-title text-center text-dark dark__text-light fw-bold" title="<?= $title; ?>">
                        <?= $title; ?>
                    </div>
                </div>

                <div class="d-flex gap-1 mt-2">
                    <a href="<?= $applyLink; ?>" class="btn btn-<?= $color; ?> btn-xs flex-grow-1 fw-bold rounded-2">
                        Apply
                    </a>
                    <?php if (!empty($listLink) && $listLink !== '#') { ?>
                        <a href="<?= $listLink; ?>" class="btn btn-outline-<?= $color; ?> btn-xs px-2 rounded-2" title="History">
                            <i class="fas fa-list-ul"></i>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>

<!-- COMPACT STYLES -->
<style>
    .mini-service-card {
        background: #ffffff;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        transition: all 0.22s ease;
    }
    [data-bs-theme="dark"] .mini-service-card {
        background: #0f172a;
        border-color: #1e293b !important;
    }
    .mini-service-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(79, 70, 229, 0.12) !important;
        border-color: #6366f1 !important;
    }
    .mini-img {
        height: 38px;
        max-width: 100%;
        object-fit: contain;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.06));
    }
    .mini-title {
        font-size: 0.72rem;
        line-height: 1.25;
        height: 28px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-top: 2px;
    }
    .mini-badge {
        font-size: 0.58rem !important;
        padding: 0.2rem 0.45rem !important;
        font-weight: 700;
    }
    .btn-xs {
        padding: 0.2rem 0.4rem !important;
        font-size: 0.72rem !important;
    }
    .fs-11 { font-size: 11px; }

    .section-header-compact {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        margin-top: 1.25rem;
        margin-bottom: 0.5rem;
    }
    .section-bar {
        width: 3px;
        height: 14px;
        border-radius: 3px;
        margin-right: 6px;
    }

    .bg-soft-primary { background: #eef2ff !important; color: #4f46e5 !important; }
    .bg-soft-success { background: #ecfdf5 !important; color: #10b981 !important; }
    .bg-soft-danger  { background: #fef2f2 !important; color: #ef4444 !important; }
    .bg-soft-info    { background: #f0f9ff !important; color: #0284c7 !important; }
    .bg-soft-warning { background: #fffbeb !important; color: #d97706 !important; }
    .bg-soft-dark    { background: #f1f5f9 !important; color: #334155 !important; }

    .pulse-dot { 
        width: 8px; height: 8px; background: #10b981; border-radius: 50%; 
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse-green 1.8s infinite; 
    }
    @keyframes pulse-green {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
</style>

<!-- ======================================================== -->
<!-- 🚀 AUTO-UPDATE BANNER & MODAL (ADMIN ONLY) -->
<!-- ======================================================== -->
<?php if (checkAdmin($udata['type']) == true): ?>
<div id="updateAlertContainer" style="display: none;" class="mb-3">
    <div class="card border-0 shadow-lg text-white" style="border-radius: 16px; background: linear-gradient(135deg, #4f46e5 0%, #3a0ca3 100%);">
        <div class="card-body p-3 p-md-4 position-relative">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 48px; height: 48px; min-width: 48px;">
                        <i class="fas fa-rocket fs-5"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <h6 class="fw-bolder mb-0 text-white">🚀 New System Update Available!</h6>
                            <span class="badge bg-dark text-white fw-bold px-2 py-1 rounded-pill fs-11">Current: v<?= $currentAppVersion; ?></span>
                            <i class="fas fa-arrow-right text-warning small"></i>
                            <span class="badge bg-warning text-dark fw-extrabold px-2 py-1 rounded-pill fs-11" id="newVersionBadge">v...</span>
                        </div>
                        <p class="text-white-50 fs-11 mb-0">Enhancements, security patches & database upgrades are ready.</p>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-warning text-dark fw-bold px-3 py-1 rounded-pill shadow fs-11" onclick="openUpdateModal()">
                        <i class="fas fa-cloud-download-alt me-1"></i> Update Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AUTO-UPDATE MODAL -->
<div class="modal fade" id="systemUpdateModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark"><i class="fas fa-sync-alt text-primary me-2"></i>System Upgrade Center</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="modalCloseBtn"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light mb-3 border">
                    <div>
                        <span class="text-muted small fw-bold">Running Version:</span>
                        <div class="fw-bold text-dark fs-6" id="currentVerText">v<?= $currentAppVersion; ?></div>
                    </div>
                    <i class="fas fa-arrow-right text-primary fa-lg"></i>
                    <div>
                        <span class="text-muted small fw-bold">Target Version:</span>
                        <div class="fw-bold text-success fs-6" id="targetVerText">v...</div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark small text-uppercase mb-2"><i class="fas fa-list-ul me-1 text-primary"></i> Changelog & Highlights</h6>
                <div class="p-3 bg-soft-primary rounded-3 text-dark small mb-3 border border-primary-subtle" id="changelogText" style="max-height: 140px; overflow-y: auto; white-space: pre-line; line-height: 1.5;">
                    Fetching changelog details...
                </div>

                <div id="updateProgressArea" style="display: none;">
                    <div class="d-flex justify-content-between small fw-bold mb-2 text-primary">
                        <span><i class="fas fa-cog fa-spin me-1"></i> Downloading files & executing DB migrations...</span>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width: 100%;"></div>
                    </div>
                    <p class="text-danger small mt-2 mb-0">
                        <i class="fas fa-exclamation-triangle me-1"></i> Please <strong>do not refresh</strong> or close this page.
                    </p>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 pb-4 px-4">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal" id="cancelUpdateBtn">Cancel</button>
                <button type="button" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm" id="startUpdateBtn" onclick="runAutoUpdate()">
                    <i class="fas fa-bolt me-1"></i> Start Upgrade Now
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let updateInfo = {};
document.addEventListener("DOMContentLoaded", function() {
    fetch('../version_check.php?action=check')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'update_available') {
                updateInfo = data;
                document.getElementById('newVersionBadge').innerText = 'v' + data.latest_version;
                document.getElementById('currentVerText').innerText = 'v' + data.current_version;
                document.getElementById('targetVerText').innerText = 'v' + data.latest_version;
                document.getElementById('changelogText').innerText = data.changelog;
                document.getElementById('updateAlertContainer').style.display = 'block';
            }
        })
        .catch(err => console.log("Update check error:", err));
});

function openUpdateModal() {
    var myModal = new bootstrap.Modal(document.getElementById('systemUpdateModal'));
    myModal.show();
}

function runAutoUpdate() {
    const startBtn = document.getElementById('startUpdateBtn');
    const cancelBtn = document.getElementById('cancelUpdateBtn');
    const closeBtn = document.getElementById('modalCloseBtn');
    const progressArea = document.getElementById('updateProgressArea');

    startBtn.disabled = true;
    cancelBtn.disabled = true;
    closeBtn.style.display = 'none';
    progressArea.style.display = 'block';

    const formData = new FormData();
    formData.append('action', 'apply_update');
    formData.append('download_url', updateInfo.download_url);
    formData.append('target_version', updateInfo.latest_version);

    fetch('../version_check.php', { method: 'POST', body: formData })
    .then(async response => {
        const text = await response.text();
        try {
            return JSON.parse(text);
        } catch (e) {
            throw new Error("Server response error: " + text.substring(0, 100));
        }
    })
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Upgrade Completed!',
                text: data.message,
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Reload Panel'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Update Failed',
                text: data.message || 'Error occurred while updating.',
                confirmButtonColor: '#ef4444'
            });
            startBtn.disabled = false;
            cancelBtn.disabled = false;
            closeBtn.style.display = 'block';
            progressArea.style.display = 'none';
        }
    })
    .catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Execution Error',
            text: err.message || 'Connection lost or server timed out.',
            confirmButtonColor: '#ef4444'
        });
        startBtn.disabled = false;
        cancelBtn.disabled = false;
        closeBtn.style.display = 'block';
        progressArea.style.display = 'none';
    });
}
</script>
<?php endif; ?>

<!-- WELCOME BAR -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-l me-2 d-none d-sm-block">
                        <img class="rounded-circle border border-2 border-primary" src="../assets/img/3-thumb.png" width="44" alt="User">
                    </div>
                    <div>
                        <h6 class="text-primary fw-bold mb-0 fs-11">NAMASTE, <?php echo strtoupper($udata['name']); ?> 👋</h6>
                        <h5 class="fw-bolder text-dark mb-0 fs-6"><?php echo web('webname'); ?> <span class="text-muted fw-normal fs-11 d-none d-md-inline">| 🏬 <?= htmlspecialchars($udata['shop'] ?? 'Branch') ?></span></h5>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-soft-primary px-2 py-1 rounded-pill d-flex align-items-center fs-11">
                        <i class="fas fa-shield-alt text-primary me-1"></i>
                        <span class="fw-bold text-primary">v<?= $currentAppVersion; ?></span>
                    </div>
                    <div class="bg-light px-2 py-1 rounded-pill d-flex align-items-center border fs-11">
                        <div class="pulse-dot me-2"></div>
                        <span class="fw-bold text-dark"><?= date("d M | h:i A") ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NOTICE BAR -->
<div class="alert bg-white border-0 shadow-sm mb-3 d-flex align-items-center py-2 px-3" style="border-radius: 10px; border-left: 4px solid #ef4444 !important;">
    <span class="badge bg-danger me-2 mini-badge">NOTICE</span>
    <marquee behavior="scroll" direction="left" class="text-dark fw-bold mb-0 fs-11">
        📢 <?php echo web('popap'); ?>
    </marquee>
</div>

<!-- TOP STATS -->
<div class="row g-2 mb-3">
    <!-- Wallet -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden text-white" style="border-radius: 14px; background: linear-gradient(135deg, #4f46e5, #3b82f6);">
            <div class="card-body position-relative p-3">
                <p class="fs-11 fw-bold opacity-75 mb-0 text-uppercase">Wallet Balance</p>
                <h3 class="fw-bolder mb-1">₹<?= number_format((float)($udata['balance'] ?? 0), 2) ?></h3>
                <a href="addwallet.php" class="btn btn-xs btn-light fw-bold text-primary px-3 rounded-pill mt-1">Add Balance +</a>
                <i class="fas fa-wallet position-absolute end-0 bottom-0 mb-n2 me-2 opacity-10" style="font-size: 70px;"></i>
            </div>
        </div>
    </div>

    <?php if (checkAdmin($udata['type']) == true): ?>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 text-white" style="border-radius: 14px; background: linear-gradient(135deg, #10b981, #059669);">
                <div class="card-body p-3">
                    <p class="fs-11 fw-bold opacity-75 mb-0 text-uppercase">Active Users</p>
                    <h3 class="fw-bolder mb-1"><?php echo $allusersforadmin ?? 0; ?></h3>
                    <a href="users.php" class="btn btn-xs btn-light fw-bold text-success px-3 rounded-pill mt-1">Manage Users</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 14px;">
                <div class="card-body d-flex flex-column justify-content-center p-3 text-center">
                    <p class="fs-11 fw-bold text-muted mb-1 text-uppercase">Engine Status</p>
                    <form method="POST">
                        <button type="submit" name="check_balance" class="btn btn-outline-primary btn-xs fw-bold w-100 py-1 rounded-pill">
                            <i class="fas fa-sync-alt me-1"></i> <?php echo $buttonText; ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-12 col-md-8">
            <div class="card border-0 shadow-sm h-100 bg-white" style="border-radius: 14px;">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="bg-soft-danger p-2 rounded-circle me-3"><i class="fas fa-headset text-danger fs-6"></i></div>
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-0 fs-11">Technical Support Desk</h6>
                        <p class="text-muted fs-11 mb-0">Facing any issue with services? Submit a ticket.</p>
                    </div>
                    <a href="helpdesk.php" class="btn btn-danger btn-xs fw-bold rounded-pill px-3">Helpdesk</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ======================================================== -->
<!-- 1. AADHAAR SERVICES -->
<!-- ======================================================== -->
<div class="section-header-compact text-primary">
    <div class="section-bar bg-primary"></div>
    🆔 Aadhaar Smart Services
</div>

<div class="row g-1 g-sm-2">
    <?php
    renderService("Aadhaar PDF", "fa-folder-open", "aadhaar-card.png", "PDF", "aadhaar_pdf.php", "aadhaar_pdf_list.php", "primary");
    renderService("Aadhaar Details", "fa-info-circle", "aadhaar-card.png", "DETAILS", "aadhaar_details.php", "aadhaar_details_list.php", "success");
    renderService("Aadhaar Manual", "fa-id-card", "aadhaar-card.png", "MANUAL", "aadhaar_manual.php", "aadharmanual_list.php", "info");
    renderService("Aadhaar to PAN", "fa-search", "02-07-WedSub-Images-2-1024x577-removebg-preview.png", "FIND", "aadhar_to_pan.php", "aadhar_to_pan_list.php", "warning");
    renderService("Aadhaar Verify", "fa-check-circle", "aadhaar-card.png", "FAST", "aadhaar_verify.php", "aadhaar_verify_list.php", "success");
    renderService("EID Track Status", "fa-clock", "aadhaar-card.png", "STATUS", "aadhaar_eid_status.php", "aadhaar_eid_status_list.php", "warning");
    renderService("Aadhaar-PAN Link", "fa-link", "pan-card (1).png", "LINK", "aadhaar_pan_link_status.php", "aadhaar_pan_link_list.php", "info");
    renderService("Aadhaar Mask PAN", "fa-user-secret", "pan-card (1).png", "MASK", "aadhaar_mask.php", "aadhaar_mask_list.php", "danger");
    renderService("NPCI Bank Status", "fa-university", "NPCI-Logo-removebg-preview.png", "BANK", "npci_status.php", "npci_status_list.php", "success");
    ?>
</div>


<!-- ======================================================== -->
<!-- 2. PAN SERVICES -->
<!-- ======================================================== -->
<div class="section-header-compact text-danger">
    <div class="section-bar bg-danger"></div>
    💳 PAN Card Services
</div>

<div class="row g-1 g-sm-2">
    <?php
    renderService("PAN Advance 1", "fa-bolt", "pan-card (1).png", "ADV 1", "pan_advance_print.php", "pan_manual_list.php", "danger");
    renderService("PAN Advance 2", "fa-bolt", "pan-card (1).png", "ADV 2", "pan_advance_print2.php", "pan_manual_list.php", "danger");
    renderService("PAN Manual Apply", "fa-keyboard", "pan-card (1).png", "MANUAL", "pan_manual.php", "pan_manual_list.php", "success");
    renderService("PAN to Aadhaar", "fa-search", "aadhaar-card.png", "FIND ID", "pan_to_aadhar.php", "pan_to_aadhar_list.php", "primary");
    renderService("Mobile to PAN", "fa-mobile-alt", "pan-card (1).png", "MOBILE", "mobile_to_pan.php", "mobile_to_pan_list.php", "info");
    renderService("Mobile OTP PAN", "fa-sms", "pan-card (1).png", "OTP", "mobile_otp_pan.php", "mobile_otp_pan_list.php", "primary");
    renderService("PAN Full Detail 1", "fa-info-circle", "pan-card (1).png", "FULL 1", "pan_full_details.php", "pan_full_details_list.php", "success");
    renderService("PAN Full Detail 2", "fa-id-badge", "pan-card (1).png", "FULL 2", "pan_full_details2.php", "pan_full_details_list.php", "warning");
    renderService("PAN to GST", "fa-university", "pan-card (1).png", "PAN GST", "gst_info.php", "gst_history_list.php", "primary");
    renderService("GST Details", "fa-file-invoice", "pan-card (1).png", "GSTIN", "gst_details.php", "gst_history_list.php", "info");
    ?>
</div>


<!-- ======================================================== -->
<!-- 3. VOTER SERVICES -->
<!-- ======================================================== -->
<div class="section-header-compact text-primary">
    <div class="section-bar bg-primary"></div>
    🗳️ Voter Card Services
</div>

<div class="row g-1 g-sm-2">
    <?php
    renderService("Voter Advance S1", "fa-robot", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "AUTO S1", "voter_capc-advance.php", "voter_advance_list.php", "warning");
    renderService("Voter Advance S2", "fa-robot", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "AUTO S2", "voter_byp-advance.php", "voter_advance_list.php", "info");
    renderService("Voter Advance S3", "fa-bolt", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "PRINT", "voter_advance.php", "voter_advance_list.php", "primary");
    renderService("Voter Manual", "fa-edit", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "MANUAL", "voter_manual.php", "voter_manual_list.php", "success");
    renderService("Voter PDF Fetch", "fa-file-pdf", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "PDF", "voter_pdf.php", "voter_pdf_list.php", "danger");
    renderService("Voter Mobile Link", "fa-link", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "LINK", "voter_mobile_link.php", "voter_mobile_link_list.php", "warning");
    renderService("Voter Link Status", "fa-search", "What-is-Voter-ID-Card_Inside-removebg-preview.png", "STATUS", "voter_mobile_link_status.php", "", "info");
    ?>
</div>


<!-- ======================================================== -->
<!-- 4. DL & RC SERVICES -->
<!-- ======================================================== -->
<div class="section-header-compact text-success">
    <div class="section-bar bg-success"></div>
    🚗 DL & Vehicle RC Services
</div>

<div class="row g-1 g-sm-2">
    <?php
    renderService("DL Advance", "fa-id-card", "WhatsApp-Image-2022-11-12-at-5.02.59-PM-3-removebg-preview.png", "DL APPLY", "dl_advance.php", "dl_advance_list.php", "primary");

    renderService("DL PDF S1", "fa-id-card", "WhatsApp-Image-2022-11-12-at-5.02.59-PM-3-removebg-preview.png", "DL PDF 1", "dl_pdf.php", "dl_pdf_list.php", "warning");

    renderService("DL PDF S2", "fa-id-card", "WhatsApp-Image-2022-11-12-at-5.02.59-PM-3-removebg-preview.png", "DL PDF 2", "dl_pdf2.php", "dl_pdf_list.php", "success");

    renderService("Vehicle RC PDF S1", "fa-car", "61ZpM4H0C8L._AC_UF1000_1000_QL80_-removebg-preview.png", "RC PDF 1", "rc_pro.php", "rc_pro_list.php", "primary");

    renderService("Vehicle RC PDF S2", "fa-car", "61ZpM4H0C8L._AC_UF1000_1000_QL80_-removebg-preview.png", "RC PDF 2", "rc_pro2.php", "rc_pro_list.php", "info");

    renderService("Vehicle Challan", "fa-gavel", "E_Challan.png", "FINE", "challan_check.php", "vehicle_challan_list.php", "danger");

    renderService("LL Exam", "fa-id-card", "WhatsApp-Image-2022-11-12-at-5.02.59-PM-3-removebg-preview.png", "LL EXAM", "ll_exam.php", "", "warning");

    renderService("Vehicle RTO Search", "fa-car-side", "61ZpM4H0C8L._AC_UF1000_1000_QL80_-removebg-preview.png", "RTO", "rto_check.php", "rto_list.php", "success");
    ?>
</div>


<!-- ======================================================== -->
<!-- 5. GOVT & BANK SERVICES -->
<!-- ======================================================== -->
<div class="section-header-compact text-warning">
    <div class="section-bar bg-warning"></div>
    🏛️ Government Schemes & Bills
</div>

<div class="row g-1 g-sm-2">
    <?php
    renderService("UP Ration to UID", "fa-map-marker-alt", "100.0.z5d9f6duly--removebg-preview.png", "UP SPEC", "up_ration_to_uid.php", "up_ration_to_uid_list.php", "danger");

    renderService("Farmer Status", "fa-chart-line", "images__1_-removebg-preview.png", "STATUS", "FarmerStatus.php", "", "success");

    renderService("Farmer Advance", "fa-seedling", "images__1_-removebg-preview.png", "ADVANCE", "FarmerDetails.php", "FarmerDetails_List.php", "warning");

    renderService("Farmer Card PDF", "fa-tractor", "images__1_-removebg-preview.png", "FARMER", "FarmerPdf.php", "FarmerPdf_List.php", "danger");

    renderService("Ration Card PDF", "fa-shopping-basket", "100.0.z5d9f6duly--removebg-preview.png", "RATION", "ration_card.php", "ration_pdf_list.php", "primary");

    renderService("Ration Transaction PDF", "fa-file-pdf", "100.0.z5d9f6duly--removebg-preview.png", "TRANS", "ration_trun_pdf.php", "ration_pdf_list.php", "info");

    renderService("Electricity Bill", "fa-bolt", "unnamed-removebg-preview.png", "BIJLI", "Bill_To_find.php", "Bill_To_find_List.php", "warning");

    renderService("RTPS Bihar Certs", "fa-flag", "unnamed-removebg-preview.png", "RTPS", "RTPS_To_find.php", "RTPS_To_find_List.php", "primary");

    renderService("PMJAY Ayushman", "fa-heartbeat", "images__2_-removebg-preview.png", "HEALTH", "ayushman_card.php", "ayushman_card_list.php", "danger");

    renderService("Samagra MP ID", "fa-file-alt", "unnamed-removebg-preview.png", "MP SCHEME", "Samagra_Print.php", "samagra_list.php", "primary");
    ?>
</div>


<!-- ======================================================== -->
<!-- 6. FREE SEARCH TOOLS -->
<!-- ======================================================== -->
<div class="section-header-compact text-info">
    <div class="section-bar bg-info"></div>
    🎁 Free Search Tools
</div>

<div class="row g-1 g-sm-2 mb-4">
    <?php
    renderService("Bank IFSC Info", "fa-university", "NPCI-Logo-removebg-preview.png", "FREE", "ifsc-info.php", "", "primary");

    renderService("Number Details", "fa-phone-alt", "unnamed-removebg-preview.png", "FREE", "number-info.php", "", "success");

    renderService("SIM Info & Offers", "fa-sim-card", "unnamed-removebg-preview.png", "FREE", "sim-info.php", "", "info");

    renderService("Pincode Finder", "fa-map-pin", "unnamed-removebg-preview.png", "FREE", "pinecode-info.php", "", "danger");

    renderService("Post Office Info", "fa-mail-bulk", "unnamed-removebg-preview.png", "FREE", "PostOffis-info.php", "", "warning");
    ?>
</div>

<!-- ======================================================== -->
<!-- 7. RECENT TRANSACTIONS TABLE -->
<!-- ======================================================== -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold fs-11"><i class="fas fa-history text-primary me-2"></i>Daily Transaction Log</h6>
                <a href="wallet_history.php" class="btn btn-xs btn-outline-primary fw-bold rounded-pill">View Full History</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 fs-11">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3 border-0">No.</th>
                                <th class="border-0">Service Purpose</th>
                                <th class="border-0">Amount</th>
                                <th class="border-0">Balance</th>
                                <th class="border-0">Status</th>
                                <th class="pe-3 text-end border-0">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($has_data): 
                                $x = 0;
                                foreach ($rows as $data) {
                                    $x++;
                                    $isDebit = strtoupper($data['type']) == 'DEBIT';
                                    ?>
                                    <tr>
                                        <td class="ps-3 text-muted fw-bold"><?= $x; ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($data['purpose']); ?></div>
                                            <div class="small text-muted" style="font-size: 10px;">ID: #WLT-<?= $data['id']; ?></div>
                                        </td>
                                        <td class="fw-bold <?= $isDebit ? 'text-danger' : 'text-success' ?>">
                                            <?= $isDebit ? '-' : '+' ?> ₹<?= number_format((float)$data['amount'], 2) ?>
                                        </td>
                                        <td class="text-muted">₹<?= number_format((float)$data['balance'], 2) ?></td>
                                        <td><span class="badge <?= $isDebit ? 'bg-soft-danger text-danger' : 'bg-soft-success text-success' ?> px-2 rounded-pill"><?= $data['type'] ?></span></td>
                                        <td class="pe-3 text-end">
                                            <div class="fw-bold"><?= date('h:i A', strtotime($data['date'])) ?></div>
                                            <div class="text-muted" style="font-size: 10px;"><?= date('d-m-Y', strtotime($data['date'])) ?></div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No transactions found for today.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- ULTRA-VIP 3D POPUP NOTICE -->
<!-- ======================================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        width: '400px',
        padding: '0',
        showConfirmButton: true,
        confirmButtonText: '<i class="fas fa-bolt me-2"></i> Proceed to Dashboard',
        background: 'transparent',
        buttonsStyling: false,
        customClass: {
            popup: 'vip-notice-modal',
            confirmButton: 'vip-proceed-btn'
        },
        html: `
            <div class="vip-popup-card">
                <div class="vip-floating-icon-wrap">
                    <div class="vip-floating-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>

                <div class="vip-popup-header">
                    <div class="vip-brand-badge">
                        <span class="live-dot"></span> 24x7 SYSTEM ACTIVE
                    </div>
                    <h5 class="vip-portal-title"><?php echo web('webname') ; ?></h5>
                    <p class="vip-portal-subtitle">Official Announcement</p>
                </div>

                <div class="vip-popup-body">
                    <div class="vip-message-box">
                        <div class="vip-message-text">
                            <?php echo web('popap'); ?>
                        </div>
                    </div>
                </div>

                <div class="vip-popup-footer">
                    <span><i class="fas fa-shield-alt text-primary me-1"></i> SSL Secure</span>
                    <span><i class="fas fa-calendar-check text-success me-1"></i> <?php echo date("d M, Y"); ?></span>
                </div>
            </div>

            <style>
              
                .vip-popup-card {
                    background: #ffffff;
                    border-radius: 24px;
                    padding: 36px 20px 20px 20px;
                    position: relative;
                    text-align: center;
                    border: 1px solid #e2e8f0;
                }
                .vip-floating-icon-wrap {
                    position: absolute;
                    top: -12px;
                    left: 50%;
                    transform: translateX(-50%);
                    z-index: 10;
                }
                .vip-floating-icon {
                    width: 50px;
                    height: 50px;
                    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 50%, #3b82f6 100%);
                    color: #fbbf24;
                    border-radius: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 28px;
                    box-shadow: 0 10px 22px rgba(79, 70, 229, 0.4);
                    border: 3px solid #ffffff;
                    animation: floatIcon 3s ease-in-out infinite;
                }
                @keyframes floatIcon {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-6px); }
                }
                .vip-brand-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    background: rgba(16, 185, 129, 0.1);
                    color: #059669;
                    font-size: 10px;
                    font-weight: 800;
                    padding: 3px 10px;
                    border-radius: 50rem;
                    margin-top: 8px;
                    margin-bottom: 6px;
                }
                .live-dot {
                    width: 6px; height: 6px; background: #10b981; border-radius: 50%;
                }
                .vip-portal-title {
                    font-size: 1.25rem; font-weight: 800; margin-bottom: 2px; color: #1e293b;
                }
                .vip-portal-subtitle {
                    font-size: 11px; color: #64748b; font-weight: 600; margin-bottom: 12px;
                }
                .vip-message-box {
                    background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;
                    padding: 12px 14px; text-align: left; margin-bottom: 14px;
                }
                .vip-message-text {
                    font-size: 12.5px; color: #334155; line-height: 1.55; max-height: 140px; overflow-y: auto;
                }
                .vip-popup-footer {
                    display: flex; justify-content: space-between; font-size: 10.5px; font-weight: 700; color: #64748b; margin-bottom: 14px;
                }
                .vip-proceed-btn {
                    width: 100% !important;
                    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
                    color: #ffffff !important;
                    padding: 11px 18px !important;
                    font-size: 13.5px !important;
                    font-weight: 800 !important;
                    border-radius: 50rem !important;
                    border: none !important;
                    box-shadow: 0 8px 18px rgba(79, 70, 229, 0.35) !important;
                    cursor: pointer;
                }
            </style>
        `
    });
});
</script>

<?php include('footer.php'); ?>