<?php
// Session check aur token verification
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Config file include karein (isme checkSession function hona chahiye)
require_once('../includes/config.php'); 

// 1. Pehle basic session check karein
if (!isset($_SESSION['id']) || !isset($_SESSION['token'])) {
    header("Location: ../index.php");
    exit();
}

// 2. Token mismatch check (Database se compare karke)
$uid = mysqli_real_escape_string($ak47_conn, $_SESSION['id']);
$sql = "SELECT reset_token FROM users WHERE id = '$uid'";
$res = mysqli_query($ak47_conn, $sql);
$row = mysqli_fetch_assoc($res);

// Agar user delete ho gaya ho ya token match na kare
if (!$row || $row['reset_token'] !== $_SESSION['token']) {
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=expired");
    exit();
}

// Agar sab sahi hai, to `checkSession()` call karein
checkSession();
?>



<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo web('webname'); ?> | Dashboard</title>

    <link rel="apple-touch-icon" sizes="180x180" href="../assets/img/Screensho.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/Screensho.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/img/Screensho.png">
    <link rel="shortcut icon" type="image/x-icon" href="../assets/img/Screensho.png">
    <link rel="manifest" href="../assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="../assets/img/Screensho.png">
    <meta name="theme-color" content="#ffffff">
    
    <script src="../assets/js/config.js"></script>
    <script src="../vendors/simplebar/simplebar.min.js"></script>
    <link href="../vendors/leaflet/leaflet.css" rel="stylesheet">
    <link href="../vendors/leaflet.markercluster/MarkerCluster.css" rel="stylesheet">
    <link href="../vendors/leaflet.markercluster/MarkerCluster.Default.css" rel="stylesheet">
    <link href="../vendors/flatpickr/flatpickr.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="../vendors/simplebar/simplebar.min.css" rel="stylesheet">
    <link href="../assets/css/theme-rtl.css" rel="stylesheet" id="style-rtl">
    <link href="../assets/css/theme.css" rel="stylesheet" id="style-default">
    <link href="../assets/css/user-rtl.css" rel="stylesheet" id="user-style-rtl">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script>
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            window.close();
        });

        document.addEventListener('keydown', function(e) {
            // Check for specific key combinations
            if (e.ctrlKey && e.key === 'u' || // Ctrl+U
                (e.ctrlKey && e.shiftKey && e.key === 'I') || // Ctrl+Shift+I
                e.key === 'F12') { // F12
                window.close();
            }
        });
    </script>
      <script>
	  
	  
// Disable right-click
document.addEventListener('contextmenu', (e) => e.preventDefault());

function ctrlShiftKey(e, keyCode) {
  return e.ctrlKey && e.shiftKey && e.keyCode === keyCode.charCodeAt(0);
}

document.onkeydown = (e) => {
  // Disable F12, Ctrl + Shift + I, Ctrl + Shift + J, Ctrl + U
  if (
    event.keyCode === 123 ||
    ctrlShiftKey(e, 'I') ||
    ctrlShiftKey(e, 'J') ||
    ctrlShiftKey(e, 'C') ||
    (e.ctrlKey && e.keyCode === 'U'.charCodeAt(0))
  )
    return false;
};

</script>
<script disable-devtool-auto src="https://cdn.jsdelivr.net/npm/disable-devtool@latest"></script>
    <script>
      var isRTL = JSON.parse(localStorage.getItem('isRTL'));
      if (isRTL) {
        var linkDefault = document.getElementById('style-default');
        var userLinkDefault = document.getElementById('user-style-default');
        linkDefault.setAttribute('disabled', true);
        userLinkDefault.setAttribute('disabled', true);
        document.querySelector('html').setAttribute('dir', 'rtl');
      } else {
        var linkRTL = document.getElementById('style-rtl');
        var userLinkRTL = document.getElementById('user-style-rtl');
        linkRTL.setAttribute('disabled', true);
        userLinkRTL.setAttribute('disabled', true);
      }
    </script>
  </head>

  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <script>
          var isFluid = JSON.parse(localStorage.getItem('isFluid'));
          if (isFluid) {
            var container = document.querySelector('[data-layout]');
            container.classList.remove('container');
            container.classList.add('container-fluid');
          }
        </script>
        
        <nav class="navbar navbar-light navbar-vertical navbar-expand-xl">
          <script>
            var navbarStyle = localStorage.getItem("navbarStyle");
            if (navbarStyle && navbarStyle !== 'transparent') {
              document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
            }
          </script>
<div class="d-flex align-items-center">
        <div class="toggle-icon-wrapper">
            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Toggle Navigation">
                <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
            </button>
        </div>
        <a class="navbar-brand" href="index.php">
            <div class="d-flex align-items-center py-3">
                <span class="font-sans-serif text-primary"><?php echo web('webname'); ?></span>
            </div>
        </a>
    </div>

    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <div class="navbar-vertical-content scrollbar">
            <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">

                <li class="nav-item">
                    <a class="nav-link" href="index.php" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-home text-primary"></span></span>
                            <span class="nav-link-text ps-1">Dashboard</span>
                            
                        </div>
                    </a>
                </li>
                  
                  <?php
                    if (checkAdmin($udata['type']) == true) {
                        ?>
                  
<li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">🛡️ Admin Management</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#User" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="User">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-users text-primary"></span></span>
                <span class="nav-link-text ps-1">User Management</span>
            </div>
        </a>
        <ul class="nav collapse" id="User">
            <li class="nav-item"><a class="nav-link" href="adduser.php">➕ User Entry</a></li>
            <li class="nav-item"><a class="nav-link" href="users.php">📋 User List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#Transfer" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="Transfer">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-exchange-alt text-success"></span></span>
                <span class="nav-link-text ps-1">Balance Transfer</span>
            </div>
        </a>
        <ul class="nav collapse" id="Transfer">
            <li class="nav-item"><a class="nav-link" href="wallet_transfer.php">Wallet Transfer</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#WEB" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="WEB">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-cogs text-warning"></span></span>
                <span class="nav-link-text ps-1">Website Settings</span>
            </div>
        </a>
        <ul class="nav collapse" id="WEB">
            <li class="nav-item"><a class="nav-link" href="notification.php">💬 Popup SMS</a></li>
            <li class="nav-item"><a class="nav-link" href="complaint_request.php">⚠️ Complaints</a></li>
            <li class="nav-item"><a class="nav-link" href="pricing.php">💲 Set Pricing</a></li>
            <li class="nav-item"><a class="nav-link" href="settings.php">🔧 Website Details</a></li>
        </ul>
    </li>
           
                <?php
                    }
                    ?>
                  
 <li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">🆔 AADHAAR SERVICES</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>
     
     <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#aadharotp" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="aadharotp">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-folder-open text-primary"></span></span>
                <span class="nav-link-text ps-1">Aadhaar PDF</span>
            </div>
        </a>
        <ul class="nav collapse" id="aadharotp">
            <li class="nav-item"><a class="nav-link" href="aadhaar_pdf.php">➕ Apply Entry</a></li>
            <li class="nav-item"><a class="nav-link" href="aadhaar_pdf_list.php">📋 PDF List</a></li>
        </ul>
    </li>
      <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#panaadhaarFull" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="panaadhaarFull">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-info-circle text-success"></span></span>
                <span class="nav-link-text ps-1">Aadhaar Details</span>
            </div>
        </a>
        <ul class="nav collapse" id="panaadhaarFull">
            <li class="nav-item"><a class="nav-link" href="aadhaar_details.php">👁️ Get Details</a></li>
            <li class="nav-item"><a class="nav-link" href="aadhaar_details_list.php">📊 Details List</a></li>
        </ul>
    </li>
    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#aadharMan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="aadharMan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-folder-open text-primary"></span></span>
                <span class="nav-link-text ps-1">Aadhaar Manual</span>
            </div>
        </a>
        <ul class="nav collapse" id="aadharMan">
            <li class="nav-item"><a class="nav-link" href="aadhaar_manual.php">➕ Manual Entry</a></li>
            <li class="nav-item"><a class="nav-link" href="aadharmanual_list.php">📋 Manual List</a></li>
        </ul>
    </li>
        <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#npci" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="npci">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-university text-info"></span></span>
                <span class="nav-link-text ps-1">Aadhaar NPCI Status</span>
            </div>
        </a>
        <ul class="nav collapse" id="npci">
            <li class="nav-item"><a class="nav-link" href="npci_status.php">🔍 Check NPCI</a></li>
            <li class="nav-item"><a class="nav-link" href="npci_status_list.php">📊 NPCI List</a></li>
        </ul>
    </li>
    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#aadharVer" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="aadharVer">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-check-circle text-success"></span></span>
                <span class="nav-link-text ps-1">Aadhaar Verify</span>
            </div>
        </a>
        <ul class="nav collapse" id="aadharVer">
            <li class="nav-item"><a class="nav-link" href="aadhaar_verify.php">🔍 Verify Aadhaar</a></li>
            <li class="nav-item"><a class="nav-link" href="aadhaar_verify_list.php">📊 Verify List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#eidStatusMenu" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="eidStatusMenu">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-thumbtack text-warning"></span></span>
                <span class="nav-link-text ps-1">Enrollment Status</span>
            </div>
        </a>
        <ul class="nav collapse" id="eidStatusMenu">
            <li class="nav-item">
                <a class="nav-link" href="aadhaar_eid_status.php">🔎 Check EID Status</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="aadhaar_eid_status_list.php">📑 EID Status List</a>
            </li>
        </ul>
    </li>


    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#eiduid" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="eiduid">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-thumbtack text-warning"></span></span>
                <span class="nav-link-text ps-1">Eid To Aadhar</span>
            </div>
        </a>
        <ul class="nav collapse" id="eiduid">
            <li class="nav-item">
                <a class="nav-link" href="eid_aadhaar.php">🔎 EID Aadhar Find</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="eid_aadhaar_list.php">📑 EID Aadhar List</a>
            </li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#aadharPanLink" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="aadharPanLink">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-link text-info"></span></span>
                <span class="nav-link-text ps-1">Aadhaar-PAN Link</span>
            </div>
        </a>
        <ul class="nav collapse" id="aadharPanLink">
            <li class="nav-item"><a class="nav-link" href="aadhaar_pan_link_status.php">🔍 Check Link Status</a></li>
            <li class="nav-item"><a class="nav-link" href="aadhaar_pan_link_list.php">📑 Link Status List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#aadharMsk" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="aadharMsk">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-user-secret text-danger"></span></span>
                <span class="nav-link-text ps-1">Aadhaar Mask PAN</span>
            </div>
        </a>
        <ul class="nav collapse" id="aadharMsk">
            <li class="nav-item"><a class="nav-link" href="aadhaar_mask.php">🔒 PAN Mask</a></li>
            <li class="nav-item"><a class="nav-link" href="aadhaar_mask_list.php">📂 Mask List</a></li>
        </ul>
    </li>  
    
        <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#Panaadhaar" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="Panaadhaar">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-id-badge text-warning"></span></span>
                <span class="nav-link-text ps-1">Aadhaar to PAN</span>
            </div>
        </a>
        <ul class="nav collapse" id="Panaadhaar">
            <li class="nav-item"><a class="nav-link" href="aadhar_to_pan.php">🔎 Find PAN</a></li>
            <li class="nav-item"><a class="nav-link" href="aadhar_to_pan_list.php">📑 PAN List</a></li>
        </ul>
    </li>
     <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#Pensan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="Pensan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-thumbtack text-warning"></span></span>
                <span class="nav-link-text ps-1">Pensan Status</span>
            </div>
        </a>
        <ul class="nav collapse" id="Pensan">
            <li class="nav-item">
                <a class="nav-link" href="aadhaar_pensan_status.php">🔎 Check Status</a>
            </li>
          
        </ul>
    </li>
             
<li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">💳 PAN SERVICES</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#panAdv" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="panAdv">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-bolt text-primary"></span></span>
                <span class="nav-link-text ps-1">PAN Advance</span>
            </div>
        </a>
        <ul class="nav collapse" id="panAdv">
            <li class="nav-item"><a class="nav-link" href="pan_advance_print.php">🖨️ Advance PDF s1</a></li>
            <li class="nav-item"><a class="nav-link" href="pan_advance_print2.php">🖨️ Advance PDF s2</a></li>
            <li class="nav-item"><a class="nav-link" href="pan_manual_list.php">📋 PDF List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#panMan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="panMan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-keyboard text-success"></span></span>
                <span class="nav-link-text ps-1">PAN Manual</span>
            </div>
        </a>
        <ul class="nav collapse" id="panMan">
            <li class="nav-item"><a class="nav-link" href="pan_manual.php">✍️ Manual Apply</a></li>
            <li class="nav-item"><a class="nav-link" href="pan_manual_list.php">📂 Manual List</a></li>
        </ul>
    </li>


    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#aadhaarPan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="aadhaarPan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-search text-danger"></span></span>
                <span class="nav-link-text ps-1">PAN to Aadhaar</span>
            </div>
        </a>
        <ul class="nav collapse" id="aadhaarPan">
            <li class="nav-item"><a class="nav-link" href="pan_to_aadhar.php">🔎 Find ID</a></li>
            <li class="nav-item"><a class="nav-link" href="pan_to_aadhar_list.php">📑 ID List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#moPan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="moPan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-mobile-alt text-info"></span></span>
                <span class="nav-link-text ps-1">Mobile to PAN</span>
            </div>
        </a>
        <ul class="nav collapse" id="moPan">
            <li class="nav-item"><a class="nav-link" href="mobile_to_pan.php">🔎 Find PAN</a></li>
            <li class="nav-item"><a class="nav-link" href="mobile_to_pan_list.php">📑 PAN List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#oPan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="oPan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-sms text-primary"></span></span>
                <span class="nav-link-text ps-1">Mobile OTP PAN</span>
            </div>
        </a>
        <ul class="nav collapse" id="oPan">
            <li class="nav-item"><a class="nav-link" href="mobile_otp_pan.php">🔎 Find PAN</a></li>
            <li class="nav-item"><a class="nav-link" href="mobile_otp_pan_list.php">📑 PAN List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#panFull" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="panFull">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-info-circle text-success"></span></span>
                <span class="nav-link-text ps-1">PAN Full Details</span>
            </div>
        </a>
        <ul class="nav collapse" id="panFull">
            <li class="nav-item"><a class="nav-link" href="pan_full_details.php">👁️ Get Details s1</a></li>
            <li class="nav-item"><a class="nav-link" href="pan_full_details2.php">👁️ Get Details s2</a></li>
            <li class="nav-item"><a class="nav-link" href="pan_full_details_list.php">📊 Details List</a></li>
        </ul>
    </li>
    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#gstInfo" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="gstInfo">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-university text-primary"></span></span>
                <span class="nav-link-text ps-1">GST Info</span>
            </div>
        </a>
        <ul class="nav collapse" id="gstInfo">
            <li class="nav-item"><a class="nav-link" href="gst_info.php">🔎 Find GST</a></li>
        </ul>
    </li>


<li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">🗳️ VOTER SERVICES</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#voterAdv" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="voterAdv">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-bolt text-primary"></span></span>
                <span class="nav-link-text ps-1">Voter Advance</span>
            </div>
        </a>
        <ul class="nav collapse" id="voterAdv">
            <li class="nav-item"><a class="nav-link" href="voter_capc-advance.php">🤖 Advance PDF s1</a></li>
             <li class="nav-item"><a class="nav-link" href="voter_byp-advance.php">🤖 Advance PDF s2</a></li>
            <li class="nav-item"><a class="nav-link" href="voter_advance.php">🖨️ Advance PDF s3</a></li>
            <li class="nav-item"><a class="nav-link" href="voter_advance_list.php">📋 Advance List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#voterMan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="voterMan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-edit text-success"></span></span>
                <span class="nav-link-text ps-1">Voter Manual</span>
            </div>
        </a>
        <ul class="nav collapse" id="voterMan">
            <li class="nav-item"><a class="nav-link" href="voter_manual.php">📝 Apply Manual</a></li>
            <li class="nav-item"><a class="nav-link" href="voter_manual_list.php">📂 Manual List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#voterPdf" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="voterPdf">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-file-pdf text-danger"></span></span>
                <span class="nav-link-text ps-1">Voter PDF</span>
            </div>
        </a>
        <ul class="nav collapse" id="voterPdf">
            <li class="nav-item"><a class="nav-link" href="voter_pdf.php">📥 Fetch PDF</a></li>
            <li class="nav-item"><a class="nav-link" href="voter_pdf_list.php">📑 PDF List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#voterLink" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="voterLink">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-link text-warning"></span></span>
                <span class="nav-link-text ps-1">Voter Mobile Link</span>
            </div>
        </a>
        <ul class="nav collapse" id="voterLink">
            <li class="nav-item"><a class="nav-link" href="voter_mobile_link.php">📱 Link Mobile Number</a></li>
            <li class="nav-item"><a class="nav-link" href="voter_mobile_link_list.php">📊 Link List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#Link" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="Link">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-search text-info"></span></span>
                <span class="nav-link-text ps-1">Voter Link Status</span>
            </div>
        </a>
        <ul class="nav collapse" id="Link">
            <li class="nav-item"><a class="nav-link" href="voter_mobile_link_status.php">🔎 Check Link Status</a></li>
        </ul>
    </li>
                
<li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">🚗 DL & RC SERVICES</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#dlPrint" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="dlPrint">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-id-card text-success"></span></span>
                <span class="nav-link-text ps-1">DL Advance</span>
            </div>
        </a>
        <ul class="nav collapse" id="dlPrint">
            <li class="nav-item"><a class="nav-link" href="dl_advance.php">🖨️ Apply</a></li>
            <li class="nav-item"><a class="nav-link" href="dl_advance_list.php">📑 List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#dlPDF" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="dlPDF">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-id-card text-success"></span></span>
                <span class="nav-link-text ps-1">DL Licence PDF</span>
            </div>
        </a>
        <ul class="nav collapse" id="dlPDF">
            <li class="nav-item"><a class="nav-link" href="dl_pdf.php">🖨 Apply PDF s1</a></li>
             <li class="nav-item"><a class="nav-link" href="dl_pdf2.php">🖨️ Apply PDF s2</a></li>
            <li class="nav-item"><a class="nav-link" href="dl_pdf_list.php">📑 PDF List</a></li>
        </ul>
    </li>


    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#rcPrint" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="rcPrint">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-car text-info"></span></span>
                <span class="nav-link-text ps-1">Vehicle RC PDF</span>
            </div>
        </a>
        <ul class="nav collapse" id="rcPrint">
            <li class="nav-item"><a class="nav-link" href="rc_pro.php">🖨️ Apply PDF s1</a></li>
           <li class="nav-item"><a class="nav-link" href="rc_pro2.php">🖨️ Apply PDF s2</a></li>

            <li class="nav-item"><a class="nav-link" href="rc_pro_list.php">📑 PDF List</a></li>
        </ul>
    </li>
  
        <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#Details" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="Details">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-car text-info"></span></span>
                <span class="nav-link-text ps-1">Vehicle Details</span>
            </div>
        </a>
        <ul class="nav collapse" id="Details">
            <li class="nav-item"><a class="nav-link" href="rc_details.php">️🔍 Check Details</a></li>
          

        </ul>
    </li>
  
  
      <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#challan" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="challan">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-balance-scale text-danger"></span></span>
                <span class="nav-link-text ps-1">Vehicle Challan </span>
            </div>
        </a>
        <ul class="nav collapse" id="challan">
            <li class="nav-item"><a class="nav-link" href="challan_check.php">🔍 Check Challan</a></li>
            <li class="nav-item"><a class="nav-link" href="vehicle_challan_list.php">📋 Challan List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#RTO" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="RTO">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-car text-success"></span></span>
                <span class="nav-link-text ps-1">Vehicle RTO </span>
            </div>
        </a>
        <ul class="nav collapse" id="RTO">
            <li class="nav-item"><a class="nav-link" href="rto_check.php">🔍 Check RTO</a></li>
            <li class="nav-item"><a class="nav-link" href="rto_list.php">📂 RTO List</a></li>
        </ul>
    </li>

<li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">🏛️ GOVT & BANK SERVICES</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#upRat" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="upRat">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-id-card text-primary"></span></span>
                <span class="nav-link-text ps-1">UP Ration to UID</span>
            </div>
        </a>
        <ul class="nav collapse" id="upRat">
            <li class="nav-item"><a class="nav-link" href="up_ration_to_uid.php">🔎 Find ID</a></li>
            <li class="nav-item"><a class="nav-link" href="up_ration_to_uid_list.php">📋 Find List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#farmeStatus" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="farmeStatus">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-tractor text-success"></span></span>
                <span class="nav-link-text ps-1">Farmer Status</span>
            </div>
        </a>
        <ul class="nav collapse" id="farmeStatus">
            <li class="nav-item"><a class="nav-link" href="FarmerStatus.php">📊 Status Check</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#farmerDetails" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="farmerDetails">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-seedling text-warning"></span></span>
                <span class="nav-link-text ps-1">Farmer Advance</span>
            </div>
        </a>
        <ul class="nav collapse" id="farmerDetails">
            <li class="nav-item"><a class="nav-link" href="FarmerDetails.php">⚡ Generate Details</a></li>
            <li class="nav-item"><a class="nav-link" href="FarmerDetails_List.php">📂 Details List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#farmerPdf" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="farmerPdf">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-file-pdf text-danger"></span></span>
                <span class="nav-link-text ps-1">Farmer PDF</span>
            </div>
        </a>
        <ul class="nav collapse" id="farmerPdf">
            <li class="nav-item"><a class="nav-link" href="FarmerPdf.php">📥 Generate PDF</a></li>
            <li class="nav-item"><a class="nav-link" href="FarmerPdf_List.php">📑 PDF List</a></li>
        </ul>
    </li>



    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#ratCard" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="ratCard">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-shopping-basket text-primary"></span></span>
                <span class="nav-link-text ps-1">Ration Card</span>
            </div>
        </a>
        <ul class="nav collapse" id="ratCard">
            <li class="nav-item"><a class="nav-link" href="ration_card.php">🖨️ Bihar Ration PDF </a></li>
           <li class="nav-item"><a class="nav-link" href="ration_trun_pdf.php">🖨️ Bihar Ration Tran PDF</a></li>
            <li class="nav-item"><a class="nav-link" href="ration_pdf_list.php">📑 Ration List</a></li>
        </ul>
    </li>


    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#bill" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="bill">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-bolt text-warning"></span></span>
                <span class="nav-link-text ps-1">Electricity Bill</span>
            </div>
        </a>
        <ul class="nav collapse" id="bill">
            <li class="nav-item"><a class="nav-link" href="Bill_To_find.php">🔍 Find Bill</a></li>
            <li class="nav-item"><a class="nav-link" href="Bill_To_find_List.php">📊 Bill List</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#RTPS" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="RTPS">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-flag text-primary"></span></span>
                <span class="nav-link-text ps-1">RTPS Bihar</span>
            </div>
        </a>
        <ul class="nav collapse" id="RTPS">
            <li class="nav-item"><a class="nav-link" href="RTPS_To_find.php">🔍 Find RTPS</a></li>
            <li class="nav-item"><a class="nav-link" href="RTPS_To_find_List.php">📂 RTPS List</a></li>
        </ul>
    </li>
    
     <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#Samagra" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="Samagra">
            <div class="d-flex align-items-center">
                 <span class="nav-link-icon"><span class="fas fa-id-card text-primary"></span></span>
                <span class="nav-link-text ps-1">Samagra ID MP</span>
            </div>
        </a>
        <ul class="nav collapse" id="Samagra">
            <li class="nav-item"><a class="nav-link" href="Samagra_num_find.php">📊 ID to Mobile Find</a></li>
            <li class="nav-item"><a class="nav-link" href="Samagra_id_find.php">📊 Mobile to ID Find</a></li>
        </ul>
    </li>
    
<li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">🎁 FREE SERVICES</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#ifscInfo" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="ifscInfo">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-university text-primary"></span></span>
                <span class="nav-link-text ps-1">IFSC Info</span>
            </div>
        </a>
        <ul class="nav collapse" id="ifscInfo">
            <li class="nav-item"><a class="nav-link" href="ifsc-info.php">🔎 Find IFSC</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#numberInfo" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="numberInfo">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-phone-alt text-success"></span></span>
                <span class="nav-link-text ps-1">Number Info</span>
            </div>
        </a>
        <ul class="nav collapse" id="numberInfo">
            <li class="nav-item"><a class="nav-link" href="number-info.php">📋 Number Detail</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#simInfo" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="simInfo">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-sim-card text-info"></span></span>
                <span class="nav-link-text ps-1">SIM Info</span>
            </div>
        </a>
        <ul class="nav collapse" id="simInfo">
            <li class="nav-item"><a class="nav-link" href="sim-info.php">⚡ SIM Offers</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#pincodeInfo" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="pincodeInfo">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-map-pin text-danger"></span></span>
                <span class="nav-link-text ps-1">Pincode Info</span>
            </div>
        </a>
        <ul class="nav collapse" id="pincodeInfo">
            <li class="nav-item"><a class="nav-link" href="pinecode-info.php">🗺️ Pincode Detail</a></li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link dropdown-indicator" href="#postofficeInfo" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="postofficeInfo">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-mail-bulk text-warning"></span></span>
                <span class="nav-link-text ps-1">Post Office Info</span>
            </div>
        </a>
        <ul class="nav collapse" id="postofficeInfo">
            <li class="nav-item"><a class="nav-link" href="PostOffis-info.php">📂 Post Office Detail</a></li>
        </ul>
    </li>
    
                
           <li class="nav-item">
        <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
            <div class="col-auto navbar-vertical-label">HELP & SUPPORT</div>
            <div class="col ps-0"><hr class="mb-0 navbar-vertical-divider" /></div>
        </div>
        <a class="nav-link" href="helpdesk.php" role="button">
            <div class="d-flex align-items-center">
                <span class="nav-link-icon"><span class="fas fa-headset text-danger"></span></span>
                <span class="nav-link-text ps-1">Customer Support</span>
            </div>
        </a>
    </li>
</ul>

<div class="settings my-3">
    <div class="card shadow-none">
        <div class="card-body alert mb-0" role="alert">
            <div class="btn-close-falcon-container">
                <button class="btn btn-link btn-close-falcon p-0" aria-label="Close" data-bs-dismiss="alert"></button>
            </div>
            <div class="text-center">
               
                <p class="fs-11 mt-2">Welcome to <strong><?php echo web('webname'); ?></strong></p>
                <div class="d-grid"><a class="btn btn-sm btn-primary" href="helpdesk.php">🎫 Open Ticket</a></div>
            </div>
        </div>
    </div>
</div>
</div>
</nav>

     <div class="content">
          <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand">
            <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation">
              <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
            </button>
            <a class="navbar-brand me-1 me-sm-3" href="index.php">
              <div class="d-flex align-items-center">
                   <img class="me-2" src="../assets/img/724fl6724fl6724f.png" alt="" width="40" style="object-fit: contain;" />
                <span class="font-sans-serif text-primary"><?php echo web('webname'); ?></span>
              </div>
            </a>
            
            <ul class="navbar-nav align-items-center d-none d-lg-block">
              <li class="nav-item">
                <div class="search-box">
                  <form class="position-relative">
                    <input class="form-control search-input" type="search" placeholder="🔍 Search..." aria-label="Search">
                    
                  </form>
                </div>
              </li>
            </ul>

            <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
              
              
              <li class="nav-item px-2">
                <a class="btn btn-primary btn-sm fw-bold d-flex align-items-center shadow-sm" href="addwallet.php" style="background-color: #0d6efd; border: none; border-radius: 6px; padding: 0.35rem 0.6rem; font-size: 14px;">
                  <span class="fas fa-wallet" style="margin-top: 1px;"></span><span class="ms-1">: <?= round($udata['balance'], 2) ?></span>
                </a>
              </li>

              <li class="nav-item ps-2 pe-0">
                <div class="dropdown theme-control-dropdown">
                  <a class="nav-link d-flex align-items-center dropdown-toggle fs-9 pe-1 py-0" href="#" role="button" id="themeSwitchDropdown" data-bs-toggle="dropdown">
                    <span class="fas fa-sun fs-7" data-theme-dropdown-toggle-icon="light"></span>
                    <span class="fas fa-moon fs-7" data-theme-dropdown-toggle-icon="dark"></span>
                    <span class="fas fa-adjust fs-7" data-theme-dropdown-toggle-icon="auto"></span>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end border py-0 mt-3">
                    <div class="bg-white dark__bg-1000 rounded-2 py-2">
                      <button class="dropdown-item d-flex align-items-center gap-2" type="button" data-theme-control="theme" value="light"><span class="fas fa-sun"></span> Light</button>
                      <button class="dropdown-item d-flex align-items-center gap-2" type="button" data-theme-control="theme" value="dark"><span class="fas fa-moon"></span> Dark</button>
                      <button class="dropdown-item d-flex align-items-center gap-2" type="button" data-theme-control="theme" value="auto"><span class="fas fa-adjust"></span> Auto</button>
                    </div>
                  </div>
                </div>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <div class="avatar avatar-xl">
                    <img class="rounded-circle" src="../assets/img/3-thumb.png" alt="User" />
                  </div>
                </a>
               <div class="dropdown-menu dropdown-caret dropdown-menu-end py-0" aria-labelledby="navbarDropdownUser">
      <div class="bg-white dark__bg-1000 rounded-2 py-2">
    <a class="dropdown-item fw-bold text-warning" href="#!"><span class="fas fa-crown me-1"></span><span>Go Pro</span></a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item" href="profile.php">👤 Profile & Account</a>
    <a class="dropdown-item" href="helpdesk.php">🎫 HelpDesk</a>
    <!-- WhatsApp Channel Link -->
    <a class="dropdown-item text-success fw-medium" href="https://whatsapp.com/channel/<?php echo web('channel'); ?>" target="_blank">
      <span class="fab fa-whatsapp me-1"></span>Follow WhatsApp Channel
    </a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item text-danger" href="logout.php">🚪 Logout</a>
    </div>
  </div>
              </li>
            </ul>
          </nav>