<?php
/*error_reporting(E_ALL);
ini_set('display_errors',1);*/
session_start();
require_once ('includes/config.php');
$current_page = basename($_SERVER['PHP_SELF']);
$usql = $conn->prepare("select * from loginusers WHERE username = ?");
$usql->execute([$_SESSION['username']]);
$userdata = $usql->fetch();
$dsql = $conn->prepare("select * from loginusers WHERE username = ?");
$dsql->execute([$userdata['createby']]);
$disdata = $dsql->fetch();
$ssql = $conn->prepare("select * from loginusers WHERE username = ?");
$ssql->execute([$disdata['createby']]);
$supdata = $ssql->fetch();

if ($userdata['balance'] == "") {
    $balance = 0;
} else {
    $balance = $userdata['balance'];
}
if ($userdata['usertype'] != "wluser" && $userdata['usertype'] != "retailer" && $userdata['usertype'] != "distributor" && $userdata['usertype'] != "supdistributor" && $userdata['usertype'] != "mainadmin") {
    header("Location:../");
    echo '<script>window.location = "../"</script>';
    exit(); // Make sure to exit after the redirect
}

if($userdata['usertype']=="wluser"){
if($userdata['id']==$webdata['users']){
}else{
echo '<script>
window.location = "logout"
</script>';    
}
}

if (!isset($_SESSION['login_key']) || !isset($_SESSION['username'])) {
    header("Location:../");
    echo '<script>
window.location = "../"
</script>';
}

if ($_SESSION['login_key'] != $userdata['login_key']) {
    session_destroy();
    header('Location: index.php');
}

if ($userdata['status']=='paywait' || $userdata['status']=='approved') {
}else{
        session_destroy();
    header('Location: index.php');
}

if($userdata['status']=='paywait'&& $current_page != 'paywait.php' && $current_page != 'add_wallet.php' && $current_page != 'list_of_wallet.php'){
echo '<script>
window.location = "paywait"
</script>
';	
}

function getTotalUserCount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        // Exclude the current user's ID from the count
        $countuserQuery = "SELECT COUNT(`id`) AS totaluser FROM loginusers WHERE `id` != :userid";
        $stmt = $conn->prepare($countuserQuery);
        $stmt->bindParam(':userid', $userdata['id'], PDO::PARAM_INT);
    } else {
        // Only count the current user's ID
        $countuserQuery = "SELECT COUNT(`id`) AS totaluser FROM loginusers WHERE `createby` = :userid";
        $stmt = $conn->prepare($countuserQuery);
        $stmt->bindParam(':userid', $userdata['username'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countuserRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total user count
    return $countuserRow['totaluser'] ?? 0;
}



function retailercount()
{
    global $conn;

    try {
        // Prepare the SQL statement
        $countretailerQuery = "SELECT COUNT(`id`) AS retailercount FROM loginusers WHERE usertype = 'retailer'";
        $stmt = $conn->query($countretailerQuery);

        // Fetch the result
        $countretailerRow = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the total count
        return $countretailerRow['retailercount'] ?? 0;
    } catch (PDOException $e) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $e->getMessage());
        return 0;
    }
}

function distributorcount()
{
    global $conn;

    try {
        // Prepare the SQL statement
        $countdistributorQuery = "SELECT COUNT(`id`) AS distributorcount FROM loginusers WHERE usertype = 'distributor'";
        $stmt = $conn->query($countdistributorQuery);

        // Fetch the result
        $countdistributorRow = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the total count
        return $countdistributorRow['distributorcount'] ?? 0;
    } catch (PDOException $e) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $e->getMessage());
        return 0;
    }
}

function supdistributorcount()
{
    global $conn;

    try {
        // Prepare the SQL statement
        $countsupdistributorQuery = "SELECT COUNT(`id`) AS supdistributorcount FROM loginusers WHERE usertype = 'supdistributor'";
        $stmt = $conn->query($countsupdistributorQuery);

        // Fetch the result
        $countsupdistributorRow = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the total count
        return $countsupdistributorRow['supdistributorcount'] ?? 0;
    } catch (PDOException $e) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $e->getMessage());
        return 0;
    }
}

function getTotalpaywait()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countpaywaitQuery = "SELECT COUNT(`id`) AS totalpaywait FROM loginusers WHERE status = 'paywait'";
        $stmt = $conn->query($countpaywaitQuery);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countpaywaitRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total loginusers count
    return $countpaywaitRow['totalpaywait'] ?? 0;
}

function complaintscount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countcomplaintsQuery = "SELECT COUNT(`id`) AS complaintscount FROM complaints WHERE status = 'In-Progress'";
        $stmt = $conn->query($countcomplaintsQuery);
    } else {
        $countcomplaintsQuery = "SELECT COUNT(`id`) AS complaintscount FROM complaints WHERE status = 'In-Progress' AND `userid` = :userid";
        $stmt = $conn->prepare($countcomplaintsQuery);
        $stmt->bindParam(':userid', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countcomplaintsRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total complaints count
    return $countcomplaintsRow['complaintscount'] ?? 0;
}


function paymentreqcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countpaymentreqQuery = "SELECT COUNT(`id`) AS paymentreqcount FROM paymentreq WHERE type = 'payment' && status = 'pending'";
        $stmt = $conn->query($countpaymentreqQuery);
    } else {
        $countpaymentreqQuery = "SELECT COUNT(`id`) AS paymentreqcount FROM paymentreq WHERE type = 'payment' && status = 'pending' AND `user` = :user";
        $stmt = $conn->prepare($countpaymentreqQuery);
        $stmt->bindParam(':user', $userdata['username'], PDO::PARAM_STR);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countpaymentreqRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total paymentreq count
    return $countpaymentreqRow['paymentreqcount'] ?? 0;
}

function walletbalancecount()
{
    global $conn;
    global $userdata;

    // Check user type and prepare the SQL statement accordingly
    if ($userdata['usertype'] == strtoupper("mainadmin")) {
        // Prepare the SQL statement to calculate the total balance for all users, excluding the main admin user
        $countwalletbalanceQuery = "SELECT sum(`balance`) AS walletbalancecount FROM loginusers WHERE `id` != :adminid";
        $stmt = $conn->prepare($countwalletbalanceQuery);
        $stmt->bindParam(':adminid', $userdata['id'], PDO::PARAM_INT);
    } else {
        // Prepare the SQL statement to calculate the balance for the current user
        $countwalletbalanceQuery = "SELECT sum(`balance`) AS walletbalancecount FROM loginusers WHERE `id` = :userid";
        $stmt = $conn->prepare($countwalletbalanceQuery);
        $stmt->bindParam(':userid', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countwalletbalanceRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total wallet balance count
    return $countwalletbalanceRow['walletbalancecount'] ?? 0;
}

function calculateNonAdminBalance()
{
    global $conn;

    try {
        // Prepare the SQL query to sum up all balances excluding users with usertype 'mainadmin'
        $query = "SELECT SUM(balance) AS total_balance FROM loginusers WHERE UPPER(usertype) != 'MAINADMIN';";
        $stmt = $conn->prepare($query);

        // Execute the query
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Return the total balance (default to 0 if null)
        return $result['total_balance'] ?? 0;

    } catch (PDOException $e) {
        // Log error (optional) and return 0
        // error_log("Error calculating balance: " . $e->getMessage());
        return 0;
    }
}


function newnsdlpancardcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countnewnsdlpancardQuery = "SELECT COUNT(`id`) AS newnsdlpancardcount FROM nsdlpancard WHERE type = 'newpan' AND status = 'success' AND `date_time` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($countnewnsdlpancardQuery);
    } else {
        $countnewnsdlpancardQuery = "SELECT COUNT(`id`) AS newnsdlpancardcount FROM nsdlpancard WHERE type = 'newpan' AND status = 'success' AND `user_id` = :user_id AND `date_time` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($countnewnsdlpancardQuery);
        $stmt->bindParam(':user_id', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countnewnsdlpancardRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total newnsdlpancard count
    return $countnewnsdlpancardRow['newnsdlpancardcount'] ?? 0;
}


function csfnsdlpancardcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countcsfnsdlpancardQuery = "SELECT COUNT(`id`) AS csfnsdlpancardcount FROM nsdlpancard WHERE type = 'csfpan' AND status = 'success' AND `date_time` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($countcsfnsdlpancardQuery);
    } else {
        $countcsfnsdlpancardQuery = "SELECT COUNT(`id`) AS csfnsdlpancardcount FROM nsdlpancard WHERE type = 'csfpan' AND status = 'success' AND `user_id` = :user_id AND `date_time` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($countcsfnsdlpancardQuery);
        $stmt->bindParam(':user_id', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countcsfnsdlpancardRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total csfnsdlpancard count
    return $countcsfnsdlpancardRow['csfnsdlpancardcount'] ?? 0;
}

function pencsfnsdlpancardcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countpencsfnsdlpancardQuery = "SELECT COUNT(`id`) AS pencsfnsdlpancardcount FROM nsdlpancard WHERE type = 'csfpan' AND status = 'pending'";
        $stmt = $conn->prepare($countpencsfnsdlpancardQuery);
    } else {
        $countpencsfnsdlpancardQuery = "SELECT COUNT(`id`) AS pencsfnsdlpancardcount FROM nsdlpancard WHERE type = 'csfpan' AND status = 'pending' AND `user_id` = :user_id";
        $stmt = $conn->prepare($countpencsfnsdlpancardQuery);
        $stmt->bindParam(':user_id', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countpencsfnsdlpancardRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total pencsfnsdlpancard count
    return $countpencsfnsdlpancardRow['pencsfnsdlpancardcount'] ?? 0;
}

function pennewnsdlpancardcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countpennewnsdlpancardQuery = "SELECT COUNT(`id`) AS pennewnsdlpancardcount FROM nsdlpancard WHERE type = 'newpan' AND status = 'pending'";
        $stmt = $conn->prepare($countpennewnsdlpancardQuery);
    } else {
        $countpennewnsdlpancardQuery = "SELECT COUNT(`id`) AS pennewnsdlpancardcount FROM nsdlpancard WHERE type = 'newpan' AND status = 'pending' AND `user_id` = :user_id";
        $stmt = $conn->prepare($countpennewnsdlpancardQuery);
        $stmt->bindParam(':user_id', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countpennewnsdlpancardRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total pennewnsdlpancard count
    return $countpennewnsdlpancardRow['pennewnsdlpancardcount'] ?? 0;
}

function objnewnsdlpancardcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countobjnewnsdlpancardQuery = "SELECT COUNT(`id`) AS objnewnsdlpancardcount FROM nsdlpancard WHERE type = 'newpan' AND status = 'objectionprocess'";
        $stmt = $conn->prepare($countobjnewnsdlpancardQuery);
    } else {
        $countobjnewnsdlpancardQuery = "SELECT COUNT(`id`) AS objnewnsdlpancardcount FROM nsdlpancard WHERE type = 'newpan' AND status = 'objection' AND `user_id` = :user_id";
        $stmt = $conn->prepare($countobjnewnsdlpancardQuery);
        $stmt->bindParam(':user_id', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countobjnewnsdlpancardRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total objnewnsdlpancard count
    return $countobjnewnsdlpancardRow['objnewnsdlpancardcount'] ?? 0;
}

function objcsfnsdlpancardcount()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $countobjcsfnsdlpancardQuery = "SELECT COUNT(`id`) AS objcsfnsdlpancardcount FROM nsdlpancard WHERE type = 'csfpan' AND status = 'objectionprocess'";
        $stmt = $conn->prepare($countobjcsfnsdlpancardQuery);
    } else {
        $countobjcsfnsdlpancardQuery = "SELECT COUNT(`id`) AS objcsfnsdlpancardcount FROM nsdlpancard WHERE type = 'csfpan' AND status = 'objection' AND `user_id` = :user_id";
        $stmt = $conn->prepare($countobjcsfnsdlpancardQuery);
        $stmt->bindParam(':user_id', $userdata['id'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $countobjcsfnsdlpancardRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total objcsfnsdlpancard count
    return $countobjcsfnsdlpancardRow['objcsfnsdlpancardcount'] ?? 0;
}


function newekycprocesspan()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $newekycprocesspanQuery = "SELECT COUNT(`id`) AS newekycprocesspan FROM ekycpandata WHERE Ack_Status = 'pending' AND `datetime` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($newekycprocesspanQuery);
    } else {
        $newekycprocesspanQuery = "SELECT COUNT(`id`) AS newekycprocesspan FROM ekycpandata WHERE Ack_Status = 'pending' AND `vleuserid` = :vleuserid AND `datetime` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($newekycprocesspanQuery);
        $stmt->bindParam(':vleuserid', $userdata['username'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $newekycprocesspanRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total newnsdlpancard count
    return $newekycprocesspanRow['newekycprocesspan'] ?? 0;
}

function newekycsuccesspan()
{
    global $conn;
    global $userdata;

    // Prepare the SQL statement based on user type
    if ($userdata['usertype'] == "mainadmin") {
        $newekycsuccesspanQuery = "SELECT COUNT(`id`) AS newekycsuccesspan FROM ekycpandata WHERE Ack_Status = 'done' AND `datetime` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($newekycsuccesspanQuery);
    } else {
        $newekycsuccesspanQuery = "SELECT COUNT(`id`) AS newekycsuccesspan FROM ekycpandata WHERE Ack_Status = 'done' AND `vleuserid` = :vleuserid AND `datetime` >= NOW() - INTERVAL 2 DAY";
        $stmt = $conn->prepare($newekycsuccesspanQuery);
        $stmt->bindParam(':vleuserid', $userdata['username'], PDO::PARAM_INT);
    }

    // Execute the query
    if (!$stmt || !$stmt->execute()) {
        // Handle error - return 0 or log the error message
        // error_log("Database query failed: " . $conn->errorInfo()[2]);
        return 0;
    }

    // Fetch the result
    $newekycsuccesspanRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return the total newnsdlpancard count
    return $newekycsuccesspanRow['newekycsuccesspan'] ?? 0;
}

$pageTitle = preg_replace('/[^a-zA-Z0-9]/mi',' ',$_SERVER['REQUEST_URI']);
$pageTitle = ucwords(strtolower($pageTitle));

if(walletbalancecount() < 0){
    if( $current_page == 'add_wallet.php' ){
        
    }else{
  header('location: add_wallet');  
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $pageTitle; ?> - <?php echo $webdata['webname']; ?></title>
 <link href="<?php echo $webdata['weblogo']; ?>" rel="icon">
    <!-- Main CSS-->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>/includes/dashboard/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<?php
$color_obj = json_decode($mw_data['color_json']);
?>
     <style>
    /* Define the glow animation */
    @keyframes glowing {
      0% { text-shadow: 0 0 5px #fff; }
      50% { text-shadow: 0 0 20px #ff0, 0 0 30px #ff0, 0 0 40px #ff0; }
      100% { text-shadow: 0 0 5px #fff; }
    }

    /* Apply the animation to the <h6> element */
    h7 {
        color: white;
      animation: glowing 5s infinite;
    }
    .layout-footer-fixed .wrapper .main-footer {
    bottom: 0;
    left: 0;
    position: fixed;
    right: 0;
}
.main-footer {
    background: #fff;
    border-top: 1px solid #dee2e6;
    color: #869099;
    padding: 1rem;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    border: 1px solid #ffad00 !important;
    background-color: #ffad00 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover{
    border: 1px solid #ffad00 !important;
    background-color: #ffad00 !important;
    background: #ffad00 !important;
}
.app-header, .app-header__logo{
    background-color: <?php echo $color_obj->{'bg_color'};?>;
}
.card-footer {
    padding: 7px 17px 46px 29px;
    background-color: rgba(136, 23, 34, 0.97);
    border-top: 1px solid rgba(0, 0, 0, 0.125);
}
  </style>
  </head>