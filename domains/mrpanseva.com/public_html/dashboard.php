<?php
// Your PHP functions remain unchanged
// counter parts
function getTotalMembersCount()
{
    global $conn;
    $totalMembersQuery = "SELECT COUNT(*) AS totalMembers FROM members";
    $totalMembersResult = $conn->query($totalMembersQuery);
    if ($totalMembersResult->num_rows > 0) {
        $totalMembersRow = $totalMembersResult->fetch_assoc();
        return $totalMembersRow['totalMembers'];
    } else {
        return 0;
    }
}
function todayWalletLoad()
{
    global $conn;
    global $userdata;
    $todayDate = date('Y-m-d');
    if ($userdata['usertype'] == "mainadmin") {
        $countpaymentreqQuery = "SELECT SUM(amount) AS total_amount FROM paymentreq WHERE status = 'success' AND bank = 'QR' AND DATE(date_time) = '$todayDate';";
    } else {
        $user = $userdata['username'];
        $countpaymentreqQuery = "SELECT SUM(amount) AS total_amount FROM paymentreq WHERE status = 'success' AND bank = 'QR' AND DATE(date_time) = '$todayDate' AND user = '$user';";
    }
    $stmt = $conn->prepare($countpaymentreqQuery);
    if (!$stmt || !$stmt->execute()) {
        return 0;
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total_amount'] ?? 0;
}
function todayRegisteredUsers()
{
    global $conn;
    $todayDate = date('Y-m-d');
    $query = "SELECT COUNT(*) AS total_users FROM loginusers WHERE DATE(date_time) = :todayDate ORDER BY `id` DESC LIMIT 100;";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':todayDate', $todayDate, PDO::PARAM_STR);
    if (!$stmt || !$stmt->execute()) {
        return 0;
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total_users'] ?? 0;
}
function todayPanNoSearchCount()
{
    global $conn;
    global $userdata;
    $todayDate = date('Y-m-d');
    if ($userdata['usertype'] == "mainadmin") {
        $query = "SELECT COUNT(*) AS total_searches FROM paymentreq WHERE mode LIKE 'PANNOSEARCH' AND DATE(date_time) = '$todayDate'";
    } else {
        $user = $userdata['username'];
        $query = "SELECT COUNT(*) AS total_searches FROM paymentreq WHERE mode LIKE 'PANNOSEARCH' AND DATE(date_time) = '$todayDate' AND user = '$user';";
    }
    $stmt = $conn->prepare($query);
    if (!$stmt || !$stmt->execute()) {
        return 0;
    }
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total_searches'] ?? 0;
}
function todayProfitCSFPan($conn, $userdata)
{
    $adminp_pnsdlekyc = $userdata['pnsdlekyc'];
    $adminp_ensdlekyc = $userdata['ensdlekyc'];
    $adminp_nsdlcost = $userdata['p_nsdl'];
    $todayDate = date('Y-m-d');
    $sql_ekyc = "SELECT txn_amount, epan_flag FROM ekycpandata WHERE Ack_Status = 'done' AND DATE(datetime) = :todayDate";
    $sql_nsdl = "SELECT amount FROM nsdlpancard WHERE status = 'success' AND DATE(date_time) = :todayDate";
    try {
        $stmt_ekyc = $conn->prepare($sql_ekyc);
        $stmt_ekyc->bindParam(':todayDate', $todayDate, PDO::PARAM_STR);
        $stmt_ekyc->execute();
        $mw_data_profit_csfekyc = $stmt_ekyc->fetchAll(PDO::FETCH_ASSOC);
        $stmt_nsdl = $conn->prepare($sql_nsdl);
        $stmt_nsdl->bindParam(':todayDate', $todayDate, PDO::PARAM_STR);
        $stmt_nsdl->execute();
        $mw_data_profit_csf = $stmt_nsdl->fetchAll(PDO::FETCH_ASSOC);
        $total_profit_today = 0;
        foreach ($mw_data_profit_csfekyc as $record) {
            if (strtoupper($record['epan_flag']) == "Y") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_pnsdlekyc;
                $total_profit_today += $profit;
            } else if (strtoupper($record['epan_flag']) == "N") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_ensdlekyc;
                $total_profit_today += $profit;
            }
        }
        foreach ($mw_data_profit_csf as $record) {
            $csf_apply_cost = $record['amount'] ?? 0;
            $profit = $csf_apply_cost - $adminp_nsdlcost;
            $total_profit_today += $profit;
        }
        return $total_profit_today;
    } catch (PDOException $e) {
        return 0;
    }
}
function rejectednsdlpancardcount(){
    global $conn;

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM nsdlpancard WHERE status = 'REJECTED'");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row['total'] ?? 0;
}
function monthlyProfitCSFPan($conn, $userdata)
{
    $adminp_pnsdlekyc = $userdata['pnsdlekyc'];
    $adminp_ensdlekyc = $userdata['ensdlekyc'];
    $adminp_nsdlcost = $userdata['p_nsdl'];
    $currentMonthStart = date('Y-m-01');
    $currentMonthEnd = date('Y-m-t');
    $sql_ekyc = "SELECT txn_amount, epan_flag FROM ekycpandata WHERE Ack_Status = 'done' AND DATE(datetime) BETWEEN :currentMonthStart AND :currentMonthEnd";
    $sql_nsdl = "SELECT amount FROM nsdlpancard WHERE status = 'success' AND DATE(date_time) BETWEEN :currentMonthStart AND :currentMonthEnd";
    try {
        $stmt_ekyc = $conn->prepare($sql_ekyc);
        $stmt_ekyc->bindParam(':currentMonthStart', $currentMonthStart, PDO::PARAM_STR);
        $stmt_ekyc->execute();
        $mw_data_profit_csfekyc = $stmt_ekyc->fetchAll(PDO::FETCH_ASSOC);
        $stmt_nsdl = $conn->prepare($sql_nsdl);
        $stmt_nsdl->bindParam(':currentMonthStart', $currentMonthStart, PDO::PARAM_STR);
        $stmt_nsdl->execute();
        $mw_data_profit_csf = $stmt_nsdl->fetchAll(PDO::FETCH_ASSOC);
        $total_profit_monthly = 0;
        foreach ($mw_data_profit_csfekyc as $record) {
            if (strtoupper($record['epan_flag']) == "Y") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_pnsdlekyc;
                $total_profit_monthly += $profit;
            } else if (strtoupper($record['epan_flag']) == "N") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_ensdlekyc;
                $total_profit_monthly += $profit;
            }
        }
        foreach ($mw_data_profit_csf as $record) {
            $csf_apply_cost = $record['amount'] ?? 0;
            $profit = $csf_apply_cost - $adminp_nsdlcost;
            $total_profit_monthly += $profit;
        }
        return $total_profit_monthly;
    } catch (PDOException $e) {
        return 0;
    }
}
?>
 <script>
        // Disable right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Disable Ctrl+U
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'u') {
                e.preventDefault();
            }
        });
    </script>
<?php include('includes/header.php');
include('lowbalnotificationbackend.php');
?>
<body class="app sidebar-mini rtl">
    <div class="wrapper">
        <?php include('includes/nav.php'); ?>
        <?php include('includes/sidebar.php'); ?>
        <div class="content-wrapper">
            <main class="app-content">
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Noto+Serif+Devanagari&display=swap');
                    body {
                        font-family: 'Noto Serif Devanagari', serif;
                    }
                    /* Custom styles for the new dashboard look */
                    .app-content {
                        padding: 30px;
                        background-color: #f4f6f9;
                    }
                    .dashboard-header {
                        display: flex;
                        justify-content: center; /* सेंटर किया गया है */
                        align-items: center;
                        margin-bottom: 20px;
                        text-align: center; /* टेक्स्ट को सेंटर किया गया है */
                    }
                    .dashboard-header h1 {
                        font-size: 2rem;
                        color: #343a40;
                        margin: 0;
                    }
                    .section-header {
                        font-size: 18px;
                        font-weight: bold;
                        margin-top: 2rem;
                        margin-bottom: 1rem;
                    }
                    /* सर्विस कार्ड के लिए डिज़ाइन */
                    .service-links-container {
                        display: grid;
                        grid-template-columns: repeat(5, 1fr);
                        gap: 20px;
                        background: #fff;
                        border: 1px solid #e0e0e0;
                        border-radius: 12px;
                        padding: 20px;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                    }
                    @media (max-width: 992px) {
                        .service-links-container {
                            grid-template-columns: repeat(3, 1fr);
                        }
                    }
                    @media (max-width: 768px) {
                        .service-links-container {
                            grid-template-columns: repeat(2, 1fr);
                        }
                    }
                    @media (max-width: 576px) {
                        .service-links-container {
                            grid-template-columns: 1fr;
                        }
                    }
                    .service-link-card {
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        background: #fff;
                        border: 1px solid #e0e0e0;
                        border-radius: 12px;
                        padding: 15px 10px;
                        text-align: center;
                        font-weight: bold;
                        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                        transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out;
                        position: relative; /* Badge के लिए */
                        text-decoration: none !important; /* Underline को पूरी तरह से हटा दिया गया है */
                    }
                    /* माउस ले जाने पर ज़ूम इफ़ेक्ट और कलर बदलाव */
                    .service-link-card:hover {
                        transform: scale(1.01);
                        background-color: #E7E9EB;
                        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
                    }
                    .service-link-card img {
                        margin-bottom: 8px;
                        width: 50px;
                    }
                    .service-link-card .info {
                        font-size: 14px;
                    }
                    /* नए कार्डबॉक्स के लिए ग्रिड डिज़ाइन */
                    .info-section-wrapper {
                        background: #fff;
                        border-radius: 12px;
                        padding: 20px;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                        margin-top: 20px;
                    }
                    .info-cards-container {
                        display: grid;
                        grid-template-columns: repeat(4, 1fr);
                        gap: 20px;
                    }
                    
                    
                    @media (max-width: 992px) {
                        .info-cards-container {
                            grid-template-columns: repeat(2, 1fr);
                        }
                    }
                    @media (max-width: 768px) {
                        .info-cards-container {
                            grid-template-columns: 1fr;
                        }
                    }
                    .info-card {
                        background: #fff;
                        border: 2px solid #0239ff;
                        border-radius: 12px;
                        padding: 15px;
                        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                        display: flex;
                        align-items: center;
                        transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
                        text-decoration: none !important; /* Underline को पूरी तरह से हटा दिया गया है */
                        color: #333;
                    }
                    .info-card:hover {
                        transform: scale(1.02);
                        background-color: #E7E9EB;
                        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
                    }
                    .info-card .icon {
                        font-size: 24px;
                        margin-right: 15px;
                    }
                    .info-card .info {
                        flex-grow: 1;
                    }
                    
                    .info-card .info h6 {
                        margin: 0;
                        font-size: 16px;
                         color: #ff0000;
                        font-weight: 500;
                    }
                    /* नए कार्डबॉक्स के लिए ग्रिड डिज़ाइन */
                    .two-column-grid-wrapper {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 20px;
                        background: #fff;
                        border-radius: 12px;
                        padding: 20px;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                        margin-top: 20px;
                    }
                    @media (max-width: 768px) {
                        .two-column-grid-wrapper {
                            grid-template-columns: 1fr;
                        }
                    }
                    .two-column-grid {
                        display: grid;
                        grid-template-columns: repeat(2, 1fr);
                        gap: 20px;
                    }
                    .custom-card {
                        display: flex;
                        align-items: center;
                        background: #fff;
                        border: 1px solid #e0e0e0;
                        border-radius: 12px;
                        padding: 15px;
                        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                        transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
                        text-decoration: none !important; /* Underline को पूरी तरह से हटा दिया गया है */
                        color: #333;
                    }
                    .custom-card:hover {
                        transform: scale(1.02);
                        background-color: #E7E9EB;
                        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
                    }
                    .custom-card .icon-left {
                        width: 40px;
                        height: 40px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 24px;
                        margin-right: 15px;
                    }
                    .custom-card .icon-left img {
                        width: 100%;
                        height: auto;
                    }
                    .custom-card .icon-left.bg-light-blue {
                        background-color: #e0f7fa;
                        border-radius: 50%;
                    }
                    .custom-card .icon-left.bg-light-green {
                        background-color: #e8f5e9;
                        border-radius: 50%;
                    }
                    .custom-card .card-info {
                        flex-grow: 1;
                    }
                    .custom-card .card-info h6 {
                        margin: 0;
                        font-size: 16px;
                        font-weight: 500;
                    }
                    /* NEW badge */
                    .new-badge {
                        position: absolute;
                        top: 8px;
                        right: 8px;
                        background: red;
                        color: #fff;
                        font-size: 11px;
                        font-weight: normal;
                        padding: 4px 9px;
                        border-radius: 50px;
                        box-shadow: 0 0 6px rgba(0, 0, 0, 0.3);
                        animation: textColorChange 1s infinite alternate;
                    }
                    @keyframes textColorChange {
                        0% {
                            color: #fff;
                        }
                        25% {
                            color: yellow;
                        }
                        50% {
                            color: cyan;
                        }
                        75% {
                            color: lime;
                        }
                        100% {
                            color: #fff;
                        }
                        125% {
                            color: orange;
                        }
                    }
                    /* Main Page Border */
                    .main-page-border {
                        border: 2px solid white;
                        border-radius: 15px;
                        padding: 20px;
                        margin: 20px;
                        background-color: white; /* BG white किया गया है */
                        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                    }

                    .main-white-border {
                        border: 2px solid #ffffff;
                        border-radius: 15px;
                        padding: 20px;
                        margin-top: 20px;
                        background-color: #ffffff; /* BG white किया गया है */
                        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                    }
                    /* हेडिंग के लिए नया CSS */
                    .section-header-left-aligned {
                        font-size: 20px;
                        font-weight: bold;
                        color: #333;
                        padding-bottom: 10px; /* नीचे की लाइन हटा दी गई है, लेकिन पैडिंग रखी है */
                        margin-bottom: 20px; /* बॉक्स से दूरी बढ़ाने के लिए */
                        text-align: left; /* बाईं ओर संरेखित (left-aligned) किया गया है */
                        border-bottom: none; /* नीचे की लाइन हटा दी गई है */
                    }
                    .dashboard-section {
                        border: 2px solid #f60000;
                        border-radius: 8px;
                        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                        padding: 20px;
                        margin-bottom: 20px;
                        background: #fff;
                    }
                    .dashboard-section h3 {
                        margin-top: 0;
                        margin-bottom: 15px;
                        border-bottom: 2px solid #e9ecef;
                        padding-bottom: 10px;
                    }
                    .dashboard-section ul {
                        list-style: none;
                        padding: 0;
                        margin: 0;
                    }
                    .dashboard-section li {
                        padding: 8px 0;
                        border-bottom: 1px solid #e9ecef;
                    }
                    .dashboard-section li:last-child {
                        border-bottom: none;
                    }
                </style>
                <?php
                if ($userdata['usertype'] == "mainadmin") {
                ?>
                    <div class="main-white-border">
                        <h2 class="section-header-left-aligned">Admin Dashboard</h2>
                        <div class="info-section-wrapper">
                            <div class="info-cards-container">
                                <?php
                                $ekycnsdljson_objc = json_decode($mw_data['ekycnsdljson']);
                                $ekycclientid = filter_var($ekycnsdljson_objc->{'ekycclientid'}, FILTER_SANITIZE_STRING);
                                $ekycclientsecret = filter_var($ekycnsdljson_objc->{'ekycclientsecret'}, FILTER_SANITIZE_STRING);
                                $apicallurl = filter_var($ekycnsdljson_objc->{'apicallurl'}, FILTER_SANITIZE_STRING);
                                if ($ekycclientid == true) {
                                    $basic = base64_encode($ekycclientid . ':' . $ekycclientsecret);
                                    $url = $apicallurl . "/api/nsdl/nsdl_api_balance";
                                    $curl = curl_init($url);
                                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                                    curl_setopt($curl, CURLOPT_HTTPHEADER, [
                                        "Authorization: Basic $basic",
                                        "Content-Type: application/json"
                                    ]);
                                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
                                    $apibalance = curl_exec($curl);
                                    curl_close($curl);
                                    $deapibalance = json_decode($apibalance, true);
                                ?>
                                    <a href="<?php echo $apicallurl; ?>" target="_blank" class="info-card">
                                        <i class="icon fa fa-rupee" style="color:#007bff;"></i>
                                        <div class="info">
                                            <h6>NSDL API Balance</h6>
                                            <p><b><?php echo $deapibalance['balance']; ?></b></p>
                                        </div>
                                    </a>
                                <?php } ?>
                                
    <?php
    $gstStmt = $conn->prepare("SELECT COUNT(*) as total_pending FROM gst_applications WHERE status = 'Pending'");
    $gstStmt->execute();
    $gstData = $gstStmt->fetch(PDO::FETCH_ASSOC);
    $pendingGstCount = $gstData['total_pending'] ?? 0;
    ?>
    <div class="info-card info" onclick="window.location.href='admin_gst_list.php';" style="cursor: pointer;">
        <i class="icon fa fa-file-text-o" style="color: #0239ff;"></i>
        <div class="info">
            <h6>GST Pending</h6>
            <p><b><?php echo $pendingGstCount; ?></b></p>
        </div>
    </div>
                                <a href="pending_payment" class="info-card primary">
                            <i class="icon fa fa-rupee"></i>
                            <div class="info">
                                <h6>Payment Request</h6>
                                <p><b><?php echo paymentreqcount(); ?></b></p>
                            </div>
                        </a>

                        <a href="new_pan_request" class="info-card info">
                            <i class="icon fa fa-id-card-o"></i>
                            <div class="info">
                                <h6>New Pan Pending</h6>
                                <p><b><?php echo pennewnsdlpancardcount(); ?></b></p>
                            </div>
                        </a>
                        <a href="pan_card_history" class="info-card info" style="background:#ffffff; border:2px solid red;">
    <i class="icon fa fa-times-circle" style="color:red;"></i>
    <div class="info">
        <h6 style="color:red;">Rejected PAN</h6>
        <p><b><?php echo rejectednsdlpancardcount(); ?></b></p>
    </div>
</a>
                        <a href="new_objection_request" class="info-card danger">
                            <i class="icon fa fa-id-card-o" style="color:red;"></i></i>
                            <div class="info">
                                <h6>New Hold Pending</h6>
                                <p><b> <?php echo objnewnsdlpancardcount(); ?></b></p>
                            </div>
                        </a>

                        <a href="csf_pan_request" class="info-card warning">
                            <i class="icon fa fa-id-card-o" style="color:blue;"></i>
                            <div class="info">
                                <h6>CSF Pan Pending</h6>
                                <p><b><?php echo pencsfnsdlpancardcount(); ?></b></p>
                            </div>
                        </a>
                        
                        <a href="csf_objection_request" class="info-card primary">
                            <i class="icon fa fa-id-card-o" style="color:blue;"></i>
                            <div class="info">
                                <h6>CSF Hold Pending</h6>
                                <p><b><?php echo objcsfnsdlpancardcount(); ?></b></p>
                            </div>
                        </a>

                        <div class="info-card info">
                            <i class="icon fa fa-user"></i>
                            <div class="info">
                                <h6>Retailer</h6>
                                <p><b><?php echo retailercount(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card warning">
                            <i class="icon fa fa-users" style="color:#f7c40e;"></i>
                            <div class="info">
                                <h6>Distributor</h6>
                                <p><b><?php echo distributorcount(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card danger">
                            <i class="icon fa fa-users " style="color:#f7c40e;"></i>
                            <div class="info">
                                <h6>Super Distributor</h6>
                                <p><b><?php echo supdistributorcount(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card primary">
                            <i class="icon fa fa-check-circle-o"></i>
                            <div class="info">
                                <h6>e-KYC Success</h6>
                                <p><b><?php echo newekycsuccesspan(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card info">
                            <i class="icon fa fa-refresh" style="color:blue;"></i>
                            <div class="info">
                                <h6>e-KYC Process</h6>
                                <p><b><?php echo newekycprocesspan(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card info">
                            <i class="icon fa fa-rupee"></i>
                            <div class="info">
                                <h6>Today Wallet Load</h6>
                                <p><b>₹ <?php echo todayWalletLoad(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card info">
                            <i class="icon fa fa-user"o" style="color:green;"></i></i>
                            <div class="info">
                                <h6>New User (Today)</h6>
                                <p><b><?php echo todayRegisteredUsers(); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card primary">
                            <i class="icon fa fa-id-card"></i>
                            <div class="info">
                                <h6>Pan Find (Today)</h6>
                                <p><b><?php echo todayPanNoSearchCount(); ?></b></p>
                            </div>
                        </div>
                             <div class="info-card danger">
                            <i class="icon fa fa-bar-chart" style="color:#fa00ff;"></i></i>
                            <div class="info">
                                <h6>Today Commission</h6>
                                <p><b>₹ <?php echo todayProfitCSFPan($conn, $userdata); ?></b></p>
                            </div>
                        </div>

                        <div class="info-card danger">
                            <i class="icon fa fa-bar-chart" style="color:#fa00ff;"></i></i>
                            <div class="info">
                                <h6>Monthly Commission</h6>
                                <p><b>₹ <?php echo monthlyProfitCSFPan($conn, $userdata); ?></b></p>
                            </div>
                        </div>
                    </div>
                <?php
                } else {
                ?>
                    <div class="">
                       
                        </div>
                        <!DOCTYPE html>
<style>
.info-section-wrapper {
    padding: 20px;
    background: #f4f6f9;
}

.info-cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 18px;
}

/* Card Base */
.info-card {
    background: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 18px;
    border-radius: 6px;
    text-decoration: none;
    color: #333;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: 0.3s;
    position: relative;
    overflow: hidden;
    border-left: 5px solid #ddd;
}

.info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}

.info-card h6 {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    color: #666;
}

.info-card p {
    margin: 6px 0 0;
    font-size: 18px;
    font-weight: 700;
    color: #111;
}

/* Icon Box */
.info-card .icon {
    width: 42px;
    height: 42px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #fff;
}

/* Colors same like dashboard */
.info-card.info {
    border-left-color: #17a2b8;
}
.info-card.info .icon {
    background: #17a2b8;
}

.info-card.warning {
    border-left-color: #ffc107;
}
.info-card.warning .icon {
    background: #ffc107;
    color: #000;
}

.info-card.primary {
    border-left-color: #6f42c1;
}
.info-card.primary .icon {
    background: #6f42c1;
}

/* Extra Wide Cards on Mobile */
@media (max-width: 576px) {

  .info-section-wrapper {
    padding: 10px;   /* Outer gap kam */
  }

  .info-cards-container {
    grid-template-columns: 1fr;  /* Full width */
    gap: 12px;
  }

  .info-card {
    width: 100%;
    padding: 18px 22px;          /* Left-right space zyada */
    min-height: 80px;
    border-radius: 10px;
  }

  .info-card h6 {
    font-size: 16px;
    font-weight: 700;
  }

  .info-card p {
    font-size: 24px;
    font-weight: 900;
  }

  .info-card .icon {
    width: 48px;
    height: 48px;
    font-size: 22px;
  }
}

</style>


</head>

<body>
<div class="info-section-wrapper">
<div class="info-cards-container">

<a href="add_wallet" class="info-card info">
    <div>
        <h6>Your Balance</h6>
        <p>₹ <?php echo walletbalancecount(); ?></p>
    </div>
    <i class="icon fa fa-rupee"></i>
</a>

<a href="list_of_complaint" class="info-card warning">
    <div>
        <h6>Complaint Pending</h6>
        <p><?php echo complaintscount(); ?></p>
    </div>
    <i class="icon fa fa-commenting-o"></i>
</a>

<a href="list_of_ekyc_pan_card" class="info-card primary">
    <div>
        <h6>e-KYC Success</h6>
        <p><?php echo newekycsuccesspan(); ?></p>
    </div>
    <i class="icon fa fa-check-circle-o"></i>
</a>

<div class="info-card info">
    <div>
        <h6>e-KYC Process</h6>
        <p><?php echo newekycprocesspan(); ?></p>
    </div>
    <i class="icon fa fa-refresh"></i>
</div>

<div class="info-card primary">
    <div>
        <h6>New PAN Process</h6>
        <p><?php echo pennewnsdlpancardcount(); ?></p>
    </div>
    <i class="icon fa fa-refresh"></i>
</div>

<div class="info-card warning">
    <div>
        <h6>New PAN Objection</h6>
        <p><?php echo objnewnsdlpancardcount(); ?></p>
    </div>
    <i class="icon fa fa-times-circle"></i>
</div>

<div class="info-card info">
    <div>
        <h6>CSF PAN Process</h6>
        <p><?php echo pencsfnsdlpancardcount(); ?></p>
    </div>
    <i class="icon fa fa-refresh"></i>
</div>

<div class="info-card warning">
    <div>
        <h6>CSF PAN Objection</h6>
        <p><?php echo objcsfnsdlpancardcount(); ?></p>
    </div>
    <i class="icon fa fa-times-circle"></i>
</div>

<div class="info-card info">
    <div>
        <h6>Today Wallet</h6>
        <p>₹ <?php echo todayWalletLoad(); ?></p>
    </div>
    <i class="icon fa fa-rupee"></i>
</div>

<div class="info-card primary">
    <div>
        <h6>Pan Find (Today)</h6>
        <p><?php echo todayPanNoSearchCount(); ?></p>
    </div>
    <i class="icon fa fa-id-card"></i>
</div>

   <?php if ($userdata['usertype'] == "supdistributor" || $userdata['usertype'] == "distributor") { ?>
                                    <div class="info-card">
                                        <i class="icon fa fa-bar-chart" style="color:#dc3545;"></i>
                                        <div class="info">
                                            <h6>Today Commission</h6>
                                            <p><b>₹ <?php echo todayProfitCSFPan($conn, $userdata); ?></b></p>
                                        </div>
                                    </div>
                                    <div class="info-card">
                                        <i class="icon fa fa-bar-chart" style="color:#dc3545;"></i>
                                        <div class="info">
                                            <h6>Monthly Commission</h6>
                                            <p><b>₹ <?php echo monthlyProfitCSFPan($conn, $userdata); ?></b></p>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        
                        </div>
                        <div class="dashboard-header">
                         
                      
                        </div>
                        <div class="info-section-wrapper">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="dashboard-section">
                                        <h3 class="tile-title">Notification</h3>
                                         <?php include("notificationslider.php");?> 
            </div>
        </div>
        
     <div class="col-md-6">
  <div class="tile support-tile">
    <h3 class="tile-title">
      <i class="fa fa-headphones"></i> Support Panel
    </h3>

    <p class="support-text">
      <b>Hello Sir,</b><br>
      If you face any kind of issue, feel free to message us.  
      We are always ready to assist you!
    </p>

    <p class="support-text">
      <b>नमस्कार सर,</b><br>
      अगर आपको किसी भी तरह की समस्या होती है तो बेझिझक हमें संदेश भेजें।  
      हम आपकी सहायता के लिए हमेशा तैयार हैं!
    </p>

    <a href="https://wa.me/918877332212" target="_blank" class="whatsapp-btn">
      <i class="fa fa-whatsapp"></i> WhatsApp Support: <?php echo $webdata['webmob1'];?>
    </a>

            <?php
 $msql = $conn->prepare("SELECT * FROM sliderimg WHERE webnote != '' AND web_url = '".$_SERVER['HTTP_HOST']."' ");
    $msql->execute();
    $not_data = $msql->fetch();
?>
<?php echo $not_data['webnote']; ?>

          </div>
        </div>
      </div>
      
      
      
      
     <div class="row">

  <!-- FEATURES -->
  <div class="col-md-6">
    <div class="tile feature-tile">
      <h3 class="tile-title">
        <i class="fa fa-star"></i> Features
      </h3>

      <ul class="feature-list">
        <li><i class="fa fa-check-circle"></i> Instant Biometric PAN Apply</li>
        <li><i class="fa fa-check-circle"></i> Instant E-Sign PAN Apply</li>
        <li><i class="fa fa-check-circle"></i> PAN PDF within 30 Minutes</li>
        <li><i class="fa fa-check-circle"></i> Instant Wallet Balance Add</li>
        <li><i class="fa fa-check-circle"></i> Real Time Report Update</li>
        <li><i class="fa fa-check-circle"></i> PAN Status Check in Real Time</li>
      </ul>
    </div>
  </div>

  <!-- E-KYC INFO -->
  <div class="col-md-6">
    <div class="tile ekyc-tile">
      <h3 class="tile-title">
        <i class="fa fa-id-card"></i> E-KYC OTP / Biometric  
        <span class="subtitle">Paperless PAN Apply</span>
      </h3>

      <p class="ekyc-text">
        Now NSDL PAN through <b>OTP & Biometric Authentication</b>.  
        E-PAN will be delivered to your registered email within  
        <b>30 minutes</b>.
      </p>

      <p class="ekyc-text">
        Aadhaar based instant PAN is a paperless facility using  
        <b>Aadhaar e-KYC OTP</b> or <b>Biometric verification</b>.
      </p>
    </div>
  </div>

</div>

      
</body>

</html>

<style>
/* Text select disable */
body {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
</style>

<script>
// Right click disable
document.addEventListener('contextmenu', event => event.preventDefault());

// Keyboard shortcuts disable
document.onkeydown = function(e) {
    if (
        e.ctrlKey && (e.key === 'c' || e.key === 'u' || e.key === 's' || e.key === 'a') ||
        e.key === 'F12'
    ) {
        return false;
    }
};
</script>
</head>
    </main>  
             <?php
              }
                ?>    
  </div>
  
  
  <!-- /.content-wrapper -->


<?php include('includes/footer.php');?>
</body>
</html>