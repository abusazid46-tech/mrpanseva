<?php
ob_start();
/*error_reporting(E_ALL);
ini_set('display_errors',1);*/
//counter parts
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

    // Define today's date
    $todayDate = date('Y-m-d'); // YYYY-MM-DD format
    if ($userdata['usertype'] == "mainadmin") {
    // SQL query to calculate today's wallet load and exclude 'mainadmin'
    $countpaymentreqQuery = "SELECT SUM(amount) AS total_amount FROM paymentreq WHERE status = 'success' AND bank = 'QR' AND DATE(date_time) = '$todayDate';";
    } else {
        $user = $userdata['username'];
    $countpaymentreqQuery = "SELECT SUM(amount) AS total_amount FROM paymentreq WHERE status = 'success' AND bank = 'QR' AND DATE(date_time) = '$todayDate' AND user = '$user';";    
    }    
    $stmt = $conn->prepare($countpaymentreqQuery);

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle query failure
        // error_log("Database query failed: " . implode(", ", $conn->errorInfo()));
        return 0;
    }

    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total amount or 0 if no result
    return $result['total_amount'] ?? 0;
}


function todayRegisteredUsers()
{
    global $conn;

    // Define today's date
    $todayDate = date('Y-m-d'); // YYYY-MM-DD format

    // SQL query to count today's registered users with status 'approved'
    $query = "
        SELECT COUNT(*) AS total_users 
        FROM loginusers 
        WHERE DATE(date_time) = :todayDate ORDER BY `id` DESC LIMIT 100;";

    $stmt = $conn->prepare($query);

    // Bind the parameter for today's date
    $stmt->bindParam(':todayDate', $todayDate, PDO::PARAM_STR);

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle query failure
        // error_log("Database query failed: " . implode(", ", $conn->errorInfo()));
        return 0;
    }

    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total user count or 0 if no result
    return $result['total_users'] ?? 0;
}

function todayPanNoSearchCount()
{
    global $conn;
     global $userdata;

    // Define today's date
    $todayDate = date('Y-m-d'); // YYYY-MM-DD format
   if ($userdata['usertype'] == "mainadmin") {
    // SQL query to count today's PANNOSEARCH entries
    $query = "
        SELECT COUNT(*) AS total_searches 
        FROM paymentreq 
        WHERE mode LIKE 'PANNOSEARCH' 
          AND DATE(date_time) = '$todayDate'";
   }else{
     $user = $userdata['username'];
     $query = "
        SELECT COUNT(*) AS total_searches 
        FROM paymentreq 
        WHERE mode LIKE 'PANNOSEARCH' 
          AND DATE(date_time) = '$todayDate' AND user = '$user';";
   }

    $stmt = $conn->prepare($query);


    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle query failure
        // error_log("Database query failed: " . implode(", ", $conn->errorInfo()));
        return 0;
    }

    // Fetch the result
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total count or 0 if no result
    return $result['total_searches'] ?? 0;
}

function todayProfitCSFPan($conn, $userdata)
{
    // Fetch the required variables from $userdata
    $adminp_pnsdlekyc = $userdata['pnsdlekyc'];
    $adminp_ensdlekyc = $userdata['ensdlekyc'];
    $adminp_nsdlcost = $userdata['p_nsdl'];

    // Define today's date
    $todayDate = date('Y-m-d');

    // SQL query to fetch eKYC data for today
    $sql_ekyc = "SELECT txn_amount, epan_flag FROM ekycpandata 
                 WHERE Ack_Status = 'done' AND DATE(datetime) = :todayDate";
    
    // SQL query to fetch NSDL data for today (csfpan type and success status)
    $sql_nsdl = "SELECT amount FROM nsdlpancard 
                 WHERE status = 'success' AND DATE(date_time) = :todayDate";

    try {
        // Prepare and execute the eKYC query
        $stmt_ekyc = $conn->prepare($sql_ekyc);
        $stmt_ekyc->bindParam(':todayDate', $todayDate, PDO::PARAM_STR); // Bind the parameter for date
        $stmt_ekyc->execute();
        $mw_data_profit_csfekyc = $stmt_ekyc->fetchAll(PDO::FETCH_ASSOC);

        // Prepare and execute the NSDL query
        $stmt_nsdl = $conn->prepare($sql_nsdl);
        $stmt_nsdl->bindParam(':todayDate', $todayDate, PDO::PARAM_STR); // Bind the parameter for date
        $stmt_nsdl->execute();
        $mw_data_profit_csf = $stmt_nsdl->fetchAll(PDO::FETCH_ASSOC);

        // Initialize total profit
        $total_profit_today = 0;

        // Calculate profit for eKYC CSF PAN applications
        foreach ($mw_data_profit_csfekyc as $record) {
            if (strtoupper($record['epan_flag']) == "Y") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_pnsdlekyc; // Profit for each record
                $total_profit_today += $profit; // Accumulate the total profit   
            } else if (strtoupper($record['epan_flag']) == "N") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_ensdlekyc; // Profit for each record
                $total_profit_today += $profit; // Accumulate the total profit 
            }
        }

        // Calculate profit for NSDL CSF PAN applications
        foreach ($mw_data_profit_csf as $record) {
            $csf_apply_cost = $record['amount'] ?? 0;
            $profit = $csf_apply_cost - $adminp_nsdlcost; // Profit for each record
            $total_profit_today += $profit; // Accumulate the total profit
        }

        // Return the total profit from both tables
        return $total_profit_today;

    } catch (PDOException $e) {
        // Handle any errors here
        echo "Error: " . $e->getMessage();
        return 0; // Return 0 if the query fails
    }
}


function monthlyProfitCSFPan($conn, $userdata)
{
    // Fetch the required variables from $userdata
    $adminp_pnsdlekyc = $userdata['pnsdlekyc'];
    $adminp_ensdlekyc = $userdata['ensdlekyc'];
    $adminp_nsdlcost = $userdata['p_nsdl'];

    // Define the current month start and end dates
    $currentMonthStart = date('Y-m-01'); // First day of the current month
    $currentMonthEnd = date('Y-m-t'); // Last day of the current month

    // SQL query to fetch eKYC data for the current month
    $sql_ekyc = "SELECT txn_amount, epan_flag FROM ekycpandata 
                 WHERE Ack_Status = 'done' AND DATE(datetime) BETWEEN :currentMonthStart AND :currentMonthEnd";
    
    // SQL query to fetch NSDL data for the current month (csfpan type and success status)
    $sql_nsdl = "SELECT amount FROM nsdlpancard 
                 WHERE status = 'success' AND DATE(date_time) BETWEEN :currentMonthStart AND :currentMonthEnd";

    try {
        // Prepare and execute the eKYC query
        $stmt_ekyc = $conn->prepare($sql_ekyc);
        $stmt_ekyc->bindParam(':currentMonthStart', $currentMonthStart, PDO::PARAM_STR); // Bind start date of the month
        $stmt_ekyc->bindParam(':currentMonthEnd', $currentMonthEnd, PDO::PARAM_STR); // Bind end date of the month
        $stmt_ekyc->execute();
        $mw_data_profit_csfekyc = $stmt_ekyc->fetchAll(PDO::FETCH_ASSOC);

        // Prepare and execute the NSDL query
        $stmt_nsdl = $conn->prepare($sql_nsdl);
        $stmt_nsdl->bindParam(':currentMonthStart', $currentMonthStart, PDO::PARAM_STR); // Bind start date of the month
        $stmt_nsdl->bindParam(':currentMonthEnd', $currentMonthEnd, PDO::PARAM_STR); // Bind end date of the month
        $stmt_nsdl->execute();
        $mw_data_profit_csf = $stmt_nsdl->fetchAll(PDO::FETCH_ASSOC);

        // Initialize total profit for the current month
        $total_profit_monthly = 0;

        // Calculate profit for eKYC CSF PAN applications
        foreach ($mw_data_profit_csfekyc as $record) {
            if (strtoupper($record['epan_flag']) == "Y") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_pnsdlekyc; // Profit for each record
                $total_profit_monthly += $profit; // Accumulate the total profit   
            } else if (strtoupper($record['epan_flag']) == "N") {
                $ekyc_apply_cost = $record['txn_amount'] ?? 0;
                $profit = $ekyc_apply_cost - $adminp_ensdlekyc; // Profit for each record
                $total_profit_monthly += $profit; // Accumulate the total profit 
            }
        }

        // Calculate profit for NSDL CSF PAN applications
        foreach ($mw_data_profit_csf as $record) {
            $csf_apply_cost = $record['amount'] ?? 0;
            $profit = $csf_apply_cost - $adminp_nsdlcost; // Profit for each record
            $total_profit_monthly += $profit; // Accumulate the total profit
        }

        // Return the total profit from both tables for the current month
        return $total_profit_monthly;

    } catch (PDOException $e) {
        // Handle any errors here
        echo "Error: " . $e->getMessage();
        return 0; // Return 0 if the query fails
    }
}



?>


<script> setTimeout( function(){ window.location = "" },20000); </script>


<?php include('includes/header.php');
include('lowbalnotificationbackend.php');
?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    

 <?php if ($userdata['usertype'] == "mainadmin") { ?>
 
             
<?php

// API endpoint
$url = "https://rechpay.com/api/balance";

// Data to be sent in the request
$data = [
    "token" => $apitoken
];

// Initialize cURL session
$ch = curl_init($url);

// Configure cURL options
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

echo $response = curl_exec($ch);
curl_close($ch);
$nsdlapijson = json_decode($response,true);
?>


<style>
body {
    background: #eef1f5;
    font-family: Arial, Helvetica, sans-serif;
}

.dashboard-wrap {
    padding: 10px 5px;
}

.stat-box {
    background: #ffffff;
    border-radius: 10px;
    padding: 15px 18px;
    border: 5px solid #dcdfe6;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.2s;
    height: 100%;
}

.stat-box:hover {
    background: #f8f9fb;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 8px;
    background: #dfe3eb;
    color: #5c677d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.stat-title {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 3px;
}

.stat-value {
    font-size: 18px;
    font-weight: bold;
    color: #2d3436;
}

a { text-decoration: none; color: inherit; }
</style>

    <main class="app-content">
      <div class="app-title">
        <div>
          <h1 class="tile-title text-danger"><marquee>Welcome to <?php echo $webdata['webname']; ?></marquee></h1>
        </div>
      </div>

     <div class="row">
         
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">NSDL API Balance</div>
          <div class="stat-value">₹ <?php echo $nsdlapijson['results']['balance']; ?></div>
        </div>
      </div>
    </div>
   
   <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">EKYC API Balance</div>
          <div class="stat-value">₹ <?php echo $nsdlapijson['results']['balance']; ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Recharge API Balance</div>
          <div class="stat-value">₹ <?php echo $nsdlapijson['results']['balance']; ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">FIND API Balance</div>
          <div class="stat-value">₹ <?php echo $nsdlapijson['results']['balance']; ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">New Pan Pending</div>
          <div class="stat-value"><?php echo pennewnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">CSF Pan Pending</div>
          <div class="stat-value"><?php echo pencsfnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">New Hold Pending</div>
          <div class="stat-value"><?php echo objnewnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">CSF Hold Pending</div>
          <div class="stat-value"><?php echo objcsfnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">e-KYC Success</div>
          <div class="stat-value"><?php echo newekycsuccesspan(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">e-KYC Proccess</div>
          <div class="stat-value"><?php echo newekycsuccesspan(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-bank"></i></div>
        <div>
          <div class="stat-title">Payment Request</div>
          <div class="stat-value"><?php echo paymentreqcount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-commenting-o"></i></div>
        <div>
          <div class="stat-title">Complaint Request</div>
          <div class="stat-value"><?php echo complaintscount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-user"></i></div>
        <div>
          <div class="stat-title">Retailer</div>
          <div class="stat-value"><?php echo retailercount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-user"></i></div>
        <div>
          <div class="stat-title">Distributor</div>
          <div class="stat-value"><?php echo distributorcount(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-user"></i></div>
        <div>
          <div class="stat-title">Super Distributor</div>
          <div class="stat-value"><?php echo supdistributorcount(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-user"></i></div>
        <div>
          <div class="stat-title">Super Apiuser</div>
          <div class="stat-value"><?php echo supdistributorcount(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-user"></i></div>
        <div>
          <div class="stat-title">Super Whitelebal</div>
          <div class="stat-value"><?php echo supdistributorcount(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Today Wallet Load</div>
          <div class="stat-value">₹ <?php echo todayWalletLoad(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-user"></i></div>
        <div>
          <div class="stat-title">Today New User</div>
          <div class="stat-value"><?php echo todayRegisteredUsers(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Today New User</div>
          <div class="stat-value"><?php echo todayRegisteredUsers(); ?></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Today Pan Find</div>
          <div class="stat-value"><?php echo todayPanNoSearchCount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">Pan Find Success</div>
          <div class="stat-value"><?php echo  todayPanNoSearchCount(); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-bar-chart"></i></div>
        <div>
          <div class="stat-title">Today Commission</div>
          <div class="stat-value">₹ <?php echo todayProfitCSFPan($conn, $userdata); ?></div>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon" href=""><i class="fa fa-bar-chart"></i></div>
        <div>
          <div class="stat-title">Monthly Commission</div>
          <div class="stat-value">₹ <?php echo monthlyProfitCSFPan($conn, $userdata); ?></div>
        </div>
      </div>
    </div>
    
   <!--- Users Panel -->
   <audio id="CouponReq">
      <source src="../bootstrap/img/couponreq.mp3" type="audio/mpeg">
   </audio>
   <audio id="topupreq">
      <source src="../bootstrap/img/topupreq.mp3" type="audio/mpeg">
   </audio>
</main>
 <?php
}else{
?>




      <!--div class="app-title">
        <div>
          <h1 class="tile-title text-danger"><marquee>Welcome to <?php echo $webdata['webname']; ?></marquee></h1>
        </div>
      </div-->
      <!--div class="app-title bg-danger rounded-3"-->
        <!--h3 class="card-title mb-0"-->
        
        
   <main class="app-content">
   <div class="app-title bg-info">
		<div class="p-12 d-lg-flex justify-content-between align-items-center">
            <i class=""></i><img src="https://upi.2cfast.in/assets/images/avatar/unnamed.jpg"  width="60" height="60" alt="Image" class="rounded-circle">
                <p class="text-white mb-0">Welcome To, <?php echo $webdata['webname']; ?> &nbsp; &nbsp; &nbsp;<?php echo $userdata['owner_name']; ?></p>
                </div>
                <marquee>Welcome to <?php echo $webdata['webname']; ?></marquee>
				</div>
				
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


<style>
body {
    background: #eef1f5;
    font-family: Arial, Helvetica, sans-serif;
}

.dashboard-wrap {
    padding: 10px 5px;
}

.stat-box {
    background: #ffffff;
    border-radius: 10px;
    padding: 15px 18px;
    border: 5px solid #dcdfe6;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: 0.2s;
    height: 100%;
}

.stat-box:hover {
    background: #f8f9fb;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 8px;
    background: #dfe3eb;
    color: #5c677d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.stat-title {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 3px;
}

.stat-value {
    font-size: 18px;
    font-weight: bold;
    color: #2d3436;
}

a { text-decoration: none; color: inherit; }
</style>

<div class="container-fluid dashboard-wrap">
  <div class="row g-3">

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-bank"></i></div>
        <div>
          <div class="stat-title">Your Balance</div>
          <div class="stat-value">₹ <?php echo walletbalancecount(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-commenting-o"></i></div>
        <div>
          <div class="stat-title">Complaint Pending</div>
          <div class="stat-value"><a href="list_of_complaint"><?php echo complaintscount(); ?></a></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-check-circle"></i></div>
        <div>
          <div class="stat-title">e-KYC Success</div>
          <div class="stat-value"><?php echo newekycsuccesspan(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">e-KYC Process</div>
          <div class="stat-value"><?php echo newekycprocesspan(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-id-card"></i></div>
        <div>
          <div class="stat-title">New PAN Process</div>
          <div class="stat-value"><?php echo pennewnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">CSF PAN Process</div>
          <div class="stat-value"><?php echo pencsfnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-times-circle fa-spin"></i></div>
        <div>
          <div class="stat-title">New PAN Objection</div>
          <div class="stat-value"><?php echo objnewnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-times-circle fa-spin"></i></div>
        <div>
          <div class="stat-title">CSF PAN Objection</div>
          <div class="stat-value"><?php echo objcsfnsdlpancardcount(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-inr"></i></div>
        <div>
          <div class="stat-title">Today Wallet</div>
          <div class="stat-value">₹ <?php echo todayWalletLoad(); ?></div>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-search"></i></div>
        <div>
          <div class="stat-title">Today PAN Find</div>
          <div class="stat-value"><?php echo todayPanNoSearchCount(); ?></div>
        </div>
      </div>
    </div>
 
   
   <?php if($userdata['usertype']=="retailer"){?>  
    
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Total PAN Recod</div>
          <div class="stat-value"><?php echo todayPanNoSearchCount(); ?></div>
        </div>
      </div>
    </div>

     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Total Kyc Recod</div>
          <div class="stat-value"><?php echo todayPanNoSearchCount(); ?></div>
        </div>
      </div>
    </div>

 <?php } ?>
 
    <?php if($userdata['usertype']=="supdistributor" || $userdata['usertype']=="distributor"){?>   
   
    <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Today Commission</div>
          <div class="stat-value"><b>₹ <?php echo todayProfitCSFPan($conn, $userdata); ?> </b></div>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-refresh fa-spin"></i></div>
        <div>
          <div class="stat-title">Monthly Commission</div>
          <div class="stat-value"><b>₹ <?php echo monthlyProfitCSFPan($conn, $userdata); ?> </b></div>
        </div>
      </div>
    </div>
    
 <?php } ?>
 
    
      <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-download"></i></div>
        <div>
          <div class="stat-title">New Pan Form</div>
          <a class="treeview-item" target="_blank" href="uploads/PAN CARD NEW FORM.pdf">Download</a>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-download"></i></div>
        <div>
          <div class="stat-title">Correction Form</div>
           <a class="treeview-item" target="_blank" href="uploads/PAN CARD NEW FORM.pdf">Download</a>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-download"></i></div>
        <div>
          <div class="stat-title">Sample New Form</div>
          <a class="treeview-item" target="_blank" href="uploads/PAN CARD NEW FORM.pdf">Download</a>
        </div>
      </div>
    </div>
    
     <div class="col-md-6 col-lg-3">
      <div class="stat-box">
        <div class="stat-icon"><i class="fa fa-download"></i></div>
        <div>
          <div class="stat-title">Sample CSF Form</div>
          <a class="treeview-item" target="_blank" href="uploads/PAN CARD NEW FORM.pdf">Download</a>
        </div>
      </div>
    </div>
   
 
                          
  <div class="col-12 col-lg-3">
      <div class="stat-box">
        <div>
          <div class="stat-value"><?php include("notificationslider.php");?> </div>
        </div>
      </div>
    </div>  
    
     <div class="col-12 col-lg-3">
      <div class="stat-box">
        <div>
           <h6 class="tile-title">Support Panel</h6> Hello Sir,
If you face any kind of issue, feel free to message us. We are always ready to assist you!
<br>
नमस्कार सर,
अगर आपको किसी भी तरह की समस्या होती है तो बेझिझक हमें संदेश भेजें। हम आपकी सहायता के लिए हमेशा तैयार हैं! 
<br>
👉 Support WhatsApp No.- 9242819292 // 9851219292 </p></p> 

</div>
        </div>
      </div>
  
    <div class="col-12 col-lg-3">
      <div class="stat-box">
        <div>
          <h6 class="tile-title">Features</h6>
           <br> Instant Biometricpancard Apply Instant E-Sing Pancard Apply Get Pancard PDF Only 30 minute Add Wallet Balance Instant In Your Account Real Time Report Update Pan Card Status Check in Real Time </br>
        </div>
      </div>
    </div>  
    
    
    <div class="col-12 col-lg-3">
      <div class="stat-box">
        <div>
          <h6 class="tile-title">E-KYC OTP/Biometric Through Paperless PAN Apply</h6>
           <p>Now NSDL Pan OTP &amp; Biometric Through, E-PAN Coming to Email within 30 minutes. Aadhaar based instant PAN is a new facility. Aadhaar e-KYC OTP or Biometric Authentication Any Time cont To Admin.</p>
        </div>
      </div>
    </div>  
</main>  

<?php  } ?>  

  </div>
  <!-- /.content-wrapper -->


<?php include('includes/footer.php');?>
</body>
</html>