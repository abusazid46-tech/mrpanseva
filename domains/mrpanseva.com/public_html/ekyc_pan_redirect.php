<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<?php
/*error_reporting(E_ALL);
ini_set('display_errors', 1); */

session_start();
date_default_timezone_set('Asia/Kolkata');

// Database connection
require_once 'includes/config.php';


// CSRF Protection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token'])) {
    exit('<h2>Invalid CSRF Token</h2>');
}

// Validate session
$userid = isset($_SESSION['username']) ? filter_var($_SESSION['username'], FILTER_SANITIZE_STRING) : null;
$datetime = date('Y-m-d H:i:s');

if ($userid) {
    try {
        // SQL query to check for pending orders
        $sql = "SELECT `order_id`, `p_order_id` FROM `ekycpandata` WHERE `vleuserid` = :userid AND `payrefund` != 'done'";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':userid', $userid, PDO::PARAM_STR);
        $stmt->execute();
        $ekycredirectstatus = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$ekycredirectstatus || !$ekycredirectstatus['order_id']) {
            // SQL query to select balance
            $sql = "SELECT `createby`,`balance`, `pnsdlekyc`,`ensdlekyc` FROM `loginusers` WHERE `username` = :userid";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':userid', $userid, PDO::PARAM_STR);
            $stmt->execute();
            $balance = $stmt->fetch(PDO::FETCH_ASSOC);
            $createby = $balance['createby'];
$stmt = $conn->prepare("SELECT `pnsdlekyc`, `ensdlekyc` FROM `loginusers` WHERE `username` = :username");
$stmt->execute(['username' => $createby]);
$adminrate = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check if the `pnsdlekyc` rate required by the API user is not less than the admin rate
if ($balance['pnsdlekyc'] < $adminrate['pnsdlekyc'] && $balance['ensdlekyc'] < $adminrate['ensdlekyc']) {
    echo json_encode([
        'code' => '052',
        'message' => 'The required rate is less than the admin rate',
        'status' => 'failure'
    ]);
    exit;
}

        if(strtoupper($_REQUEST['cardtype'])=="Y"){
           $idcardtype = "Physical";  
           $cardtype = "Y";
           $pan_type = "P";
           $txn_amount = $balance['pnsdlekyc'];
         }else if(strtoupper($_REQUEST['cardtype'])=="N"){
             $idcardtype = "Electronic";  
             $cardtype = "N";
             $pan_type = "E";
             $txn_amount = $balance['ensdlekyc'];
         }else{
           $idcardtype = "Physical";  
           $cardtype = "Y";
           $pan_type = "P";
           $txn_amount = $balance['pnsdlekyc'];
         }
         
            if ($balance && $balance['balance'] >= $txn_amount) {
                // Sanitize and validate user input
                $panmode = filter_var($_REQUEST['panmode'], FILTER_SANITIZE_STRING);
                $pantype = filter_var($_REQUEST['pantype'], FILTER_SANITIZE_STRING);
                $fullname = filter_var($_REQUEST['fullname'], FILTER_SANITIZE_STRING);
                $mobileno = filter_var($_REQUEST['mobileno'], FILTER_SANITIZE_STRING);
                $emailid = filter_var($_REQUEST['emailid'], FILTER_VALIDATE_EMAIL);
                $gender = isset($_REQUEST['gender']) ? filter_var($_REQUEST['gender'], FILTER_SANITIZE_STRING) : '';
                $agree = strtoupper(filter_var($_REQUEST['agree'], FILTER_SANITIZE_STRING)) === 'Y' ? 'Y' : 'N';
               
                   // Convert short form to full form
    switch ($gender) {
        case 'M':
            $gender = 'Male';
            break;
        case 'F':
            $gender = 'Female';
            break;
        case 'T':
            $gender = 'Transgender';
            break;
        default:
            $gender = ''; 
    }
    
    // Split the full name into parts
$name_array = explode(" ", trim($fullname));

// Assign values to the array based on the number of parts
if (count($name_array) === 1) {
    $name_parts["last_name"] = $name_array[0];
} elseif (count($name_array) === 2) {
    $name_parts["first_name"] = $name_array[0];
    $name_parts["last_name"] = $name_array[1];
} elseif (count($name_array) >= 3) {
    $name_parts["first_name"] = $name_array[0];
    $name_parts["middle_name"] = implode(" ", array_slice($name_array, 1, -1));
    $name_parts["last_name"] = $name_array[count($name_array) - 1];
}
    
                $orderId = 'EKYC' . uniqid(); // Generating a unique order ID
                $redirecturl = "https://".$_SERVER['HTTP_HOST']."/ekyc_response_status";
                // API request body
                $body = [
                    "token" => $apitoken,
                    "app_mode" => $panmode,
                    "app_type" => $pantype,
                    "pan_number" => "",
                    "branch_id" => $userid,
                    "first_name" => $name_parts['first_name'],
                    "middle_name" => $name_parts['middle_name'],
                    "last_name" => $name_parts['last_name'],
                    "gender" => $gender,
                    "mobile" => $mobileno,
                    "email" => $emailid,
                    "pan_type" => $pan_type,
                    "dob" => $_REQUEST['dob'],
                    "redirect_url" => $redirecturl,
                    "txn_id" => $orderId
                ];

                // Send HTTP request to external API
                $payload = json_encode($body, JSON_UNESCAPED_SLASHES);
                
                

                $url = "https://rechpay.com/api/nsdl_authorization";
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json"
                ]);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);

                 $resprefer = curl_exec($curl);
                curl_close($curl);
                
                $respreferjs = json_decode($resprefer, true);

                if (isset($respreferjs['results']['authorization']) && isset($respreferjs['results']['order_id'])) {
                    // Transaction was successful, process further

                    // Start transaction
                    $conn->beginTransaction();

                    // Update balance
                    $sql = "UPDATE `loginusers` SET `balance` = `balance` - :amount WHERE `username` = :userid";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':amount', $txn_amount, PDO::PARAM_INT);
                    $stmt->bindParam(':userid', $userid, PDO::PARAM_STR);
                    if($stmt->execute()){

                    // Define a variable for the calculated balance
$new_balance = $balance['balance'] - $txn_amount;

// Prepare the SQL query
$sql = "INSERT INTO `paymentreq` (`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
        VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
        
$mode = $panmode.' - '.$idcardtype.' PAN';
$type = 'debit';
$remark = $panmode." - ".$pantype." PAN Card Apply";
$status = "success";
$bank = "e-Wallet";
$reference = 'TXN' . $order_id;

$stmt = $conn->prepare($sql);

// Bind parameters
$stmt->bindParam(':date_time', $datetime, PDO::PARAM_STR);
$stmt->bindParam(':user', $userid, PDO::PARAM_STR);
$stmt->bindParam(':bank', $bank, PDO::PARAM_STR);
$stmt->bindParam(':mode', $mode, PDO::PARAM_STR);
$stmt->bindParam(':type', $type, PDO::PARAM_STR);
$stmt->bindParam(':amount', $txn_amount, PDO::PARAM_STR);
$stmt->bindParam(':balance', $new_balance, PDO::PARAM_STR);  // Use the new variable
$stmt->bindParam(':reference', $reference, PDO::PARAM_STR);
$stmt->bindParam(':remark', $remark, PDO::PARAM_STR);
$stmt->bindParam(':status', $status, PDO::PARAM_STR);

// Execute the statement
$stmt->execute();

                    // Insert eKYC PAN data
                    $sql = "INSERT INTO `ekycpandata` (`id`, `epan_flag`, `panmode`, `pantype`, `fullname`, `gender`, `dob`, `mobileno`, `emailid`, `uidno`, `fathername`, `areacode`, `aotype`, `rangecode`, `aono`, `p_order_id`, `order_id`, `vleuserid`, `datetime`, `panno`, `Ack_Status`, `txn_amount`, `txt_msg`, `authorization_code`)
                            VALUES (NULL, :epan_flag, :panmode, :pantype, :fullname, :gender, :dob, :mobileno, :emailid, :uidno, :fathername, :areacode, :aotype, :rangecode, :aono, :p_order_id, :order_id, :vleuserid, :datetime, :panno, :Ack_Status, :txn_amount, :txt_msg, :authorization_code)";
                    $Ack_Status = "pending";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':epan_flag', $cardtype, PDO::PARAM_STR);
                    $stmt->bindParam(':panmode', $_REQUEST['panmode'], PDO::PARAM_STR);
                    $stmt->bindParam(':pantype', $_REQUEST['pantype'], PDO::PARAM_STR);
                    $stmt->bindParam(':fullname', $fullname, PDO::PARAM_STR);
                    $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
                    $stmt->bindParam(':dob', $_REQUEST['dob'], PDO::PARAM_STR);
                    $stmt->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
                    $stmt->bindParam(':emailid', $emailid, PDO::PARAM_STR);
                    $stmt->bindParam(':uidno', $_REQUEST['uidno'], PDO::PARAM_STR);
                    $stmt->bindParam(':fathername', $_REQUEST['fathername'], PDO::PARAM_STR);
                    $stmt->bindParam(':p_order_id', $orderId, PDO::PARAM_STR);
                    $stmt->bindParam(':order_id', $respreferjs['results']['order_id'], PDO::PARAM_STR);
                    $stmt->bindParam(':areacode', $_REQUEST['areacode'], PDO::PARAM_STR);
                    $stmt->bindParam(':aotype', $_REQUEST['aotype'], PDO::PARAM_STR);
                    $stmt->bindParam(':rangecode', $_REQUEST['rangecode'], PDO::PARAM_STR);
                    $stmt->bindParam(':aono', $_REQUEST['aono'], PDO::PARAM_STR);
                    $stmt->bindParam(':vleuserid', $userid, PDO::PARAM_STR);
                    $stmt->bindParam(':datetime', $datetime, PDO::PARAM_STR);
                    $stmt->bindParam(':panno', $_REQUEST['panno'], PDO::PARAM_STR);
                    $stmt->bindParam(':Ack_Status', $Ack_Status, PDO::PARAM_STR);
                    $stmt->bindParam(':txn_amount', $txn_amount, PDO::PARAM_STR);
                    $stmt->bindParam(':txt_msg', $txt_msg, PDO::PARAM_STR);
                    $stmt->bindParam(':authorization_code', $respreferjs['results']['authorization'], PDO::PARAM_STR);
                    $stmt->execute();

                    // Commit transaction
                    $conn->commit();

                    // Redirect user to authorization page
                    header('Location: '.$respreferjs['results']['protean_redirect']);
                    exit;
                    }        
                } else {
                    throw new Exception($resprefer);
                }
            } else {
                throw new Exception('Insufficient Balance.');
            }
        } else {
            throw new Exception('You have a pending order. Please complete it before proceeding.');
        }
    } catch (Exception $e) {
        // Rollback transaction in case of an error
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        // Log the error for further investigation
        echo '<div style="padding:20px;"><div class="alert alert-warning" role="alert">
  <strong>Error</strong> '.$e->getMessage().'!
</div></div>';
        exit('<div style="padding:20px;"><p>Something went wrong, please try again later.</p></div>');
    }
} else {
    exit('<h2>Please log in to proceed.</h2>');
}
?>
