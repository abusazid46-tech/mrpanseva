<?php
require_once('includes/config.php');
session_start();
$usql = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
$usql->execute([$_SESSION['username']]);
$userdata = $usql->fetch();
$webretailer = $mw_data['retailer'];
$webdistributor = $mw_data['distributor'];
$websupperdistributor = $mw_data['supperdistributor'];
if(strtolower($userdata['usertype']) == "mainadmin"){
    $adminp_nsdlcost = $userdata['p_nsdl'];
    $adminp_pnsdlekyc = $userdata['pnsdlekyc'];
    $adminp_ensdlekyc = $userdata['ensdlekyc'];
    function safeQuery($conn, $query) {
        try {
            $msql = $conn->prepare($query);
            $msql->execute();
            return $msql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null; // Return null if table or query fails
        }
    }

    $fromdate = isset($_REQUEST['fromdate']) ? preg_replace('/[^0-9 -]+/', '', $_REQUEST['fromdate']) : date('Y-m-d', strtotime('-1 months'));
    $todate = isset($_REQUEST['todate']) ? preg_replace('/[^0-9 -]+/', '', $_REQUEST['todate']) : date('Y-m-d', time());

    // Fetch all required data
    $mw_data = safeQuery($conn, "SELECT COUNT(`id`) AS nsdl_total_success_newpan FROM nsdlpancard WHERE status = 'success' AND type = 'newpan' AND date_time BETWEEN '$fromdate' AND '$todate'");

    // Fetch all amounts for profit calculation for newpan
    $mw_data_profit = safeQuery($conn, "SELECT amount FROM nsdlpancard WHERE status = 'success' AND type = 'newpan' AND date_time BETWEEN '$fromdate' AND '$todate'");

    // Calculate total profit for all new PAN applications
    $total_profit = 0;
    foreach ($mw_data_profit as $record) {
        $newpanapplycost = $record['amount'] ?? 0;
        $profit = $newpanapplycost - $adminp_nsdlcost; // Profit for each record
        $total_profit += $profit; // Accumulate the total profit
    }

    // Fetch all amounts for profit calculation for csfpan
    $mw_data_profit_csf = safeQuery($conn, "SELECT amount FROM nsdlpancard WHERE status = 'success' AND type = 'csfpan' AND date_time BETWEEN '$fromdate' AND '$todate'");
    
    // Calculate total profit for all CSF PAN applications
    $total_profitcsf = 0;
    foreach ($mw_data_profit_csf as $record) {
        $csf_apply_cost = $record['amount'] ?? 0;
        $profit = $csf_apply_cost - $adminp_nsdlcost; // Profit for each record
        $total_profitcsf += $profit; // Accumulate the total profit
    }

    // Fetch all amounts for ekyc profit calculation for newpan
    $mw_data_profitekyc = safeQuery($conn, "SELECT txn_amount,epan_flag FROM ekycpandata WHERE Ack_Status = 'done' AND pantype = '49A' AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59'");
    
    // Calculate total profit for all new PAN eKYC applications
    $total_profitekyc = 0;
    foreach ($mw_data_profitekyc as $record) {
        if(strtoupper($record['epan_flag'])=="Y"){
        $ekyc_apply_cost = $record['txn_amount'] ?? 0;
        $profit = $ekyc_apply_cost - $adminp_pnsdlekyc; // Profit for each record
        $total_profitekyc += $profit; // Accumulate the total profit   
        }else if(strtoupper($record['epan_flag'])=="N"){
        $ekyc_apply_cost = $record['txn_amount'] ?? 0;
        $profit = $ekyc_apply_cost - $adminp_ensdlekyc; // Profit for each record
        $total_profitekyc += $profit; // Accumulate the total profit 
        }
    }

    // Fetch all amounts for ekyc profit calculation for csfpan
    $mw_data_profit_csfekyc = safeQuery($conn, "SELECT txn_amount,epan_flag FROM ekycpandata WHERE Ack_Status = 'done' AND pantype = 'CR' AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59'");
    
    // Calculate total profit for all CSF PAN eKYC applications
    $total_profitcsfekyc = 0;
    foreach ($mw_data_profit_csfekyc as $record) {
        if(strtoupper($record['epan_flag'])=="Y"){
        $ekyc_apply_cost = $record['txn_amount'] ?? 0;
        $profit = $ekyc_apply_cost - $adminp_pnsdlekyc; // Profit for each record
        $total_profitcsfekyc += $profit; // Accumulate the total profit   
        }else if(strtoupper($record['epan_flag'])=="N"){
        $ekyc_apply_cost = $record['txn_amount'] ?? 0;
        $profit = $ekyc_apply_cost - $adminp_ensdlekyc; // Profit for each record
        $total_profitcsfekyc += $profit; // Accumulate the total profit 
        }
    }

    // Fetch remaining data
    $mw_data2 = safeQuery($conn, "SELECT COUNT(`id`) AS nsdl_total_rejected_newpan FROM nsdlpancard WHERE status = 'rejected' AND type = 'newpan' AND date_time BETWEEN '$fromdate' AND '$todate'");
    $mw_data3 = safeQuery($conn, "SELECT COUNT(`id`) AS nsdl_total_success_csfpan FROM nsdlpancard WHERE status = 'success' AND type = 'csfpan' AND date_time BETWEEN '$fromdate' AND '$todate'");
    $mw_data4 = safeQuery($conn, "SELECT COUNT(`id`) AS nsdl_total_rejected_csfpan FROM nsdlpancard WHERE status = 'rejected' AND type = 'csfpan' AND date_time BETWEEN '$fromdate' AND '$todate'");
    $mw_data5 = safeQuery($conn, "SELECT COUNT(`id`) AS ekyc_total_csf_success FROM ekycpandata WHERE Ack_Status = 'done' AND pantype = 'CR' AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59'");
    $mw_data6 = safeQuery($conn, "SELECT COUNT(`id`) AS ekyc_total_csf_refund FROM ekycpandata WHERE Ack_Status = 'refund' AND pantype = 'CR' AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59'");
    $mw_data7 = safeQuery($conn, "SELECT COUNT(`id`) AS ekyc_total_new_success FROM ekycpandata WHERE Ack_Status = 'done' AND pantype = '49A' AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59'");
    $mw_data8 = safeQuery($conn, "SELECT COUNT(`id`) AS ekyc_total_new_refund FROM ekycpandata WHERE Ack_Status = 'refund' AND pantype = '49A' AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59'");
    $mw_data9 = safeQuery($conn, "SELECT SUM(`amount`) AS total_amount FROM paymentreq WHERE LENGTH(reference) = 12 AND date_time BETWEEN '$fromdate' AND '$todate'");
    
    // Fetch login users
    $mw_data10 = safeQuery($conn, "SELECT usertype FROM loginusers WHERE status = 'approved' AND date_time BETWEEN '$fromdate' AND '$todate'");
    $total_loginusers_profit = 0;
    $total_loginusers = 0;

    // Calculate total login users and their profit
    foreach ($mw_data10 as $record) {
        switch($record['usertype']) {
            case "retailer":
                $total_loginusers_profit += $webretailer;
                break;
            case "distributor":
                $total_loginusers_profit += $webdistributor;   
                break;
            case "supdistributor":
                $total_loginusers_profit += $websupperdistributor; // Assuming the profit per super distributor
                break;
        }
        $total_loginusers++;
    }

    // Fetch data for duplicate checks
    $mw_data11 = safeQuery($conn, "SELECT UTR_Number, username, COUNT(*) as duplicate_count FROM qr_collection_data WHERE UTR_Number IS NOT NULL AND UTR_Number <> '' GROUP BY UTR_Number HAVING COUNT(*) > 1;");
    $mw_data12 = safeQuery($conn, "SELECT reference, user, COUNT(*) as duplicate_count FROM paymentreq WHERE reference IS NOT NULL AND reference <> '' AND LENGTH(reference) = 12 OR status = 'reversal' GROUP BY reference HAVING COUNT(*) > 1;");
    $mw_data13 = safeQuery($conn, "SELECT SUM(`qty`) AS couponqty FROM couponreq WHERE status = 'approved' AND date_time BETWEEN '$fromdate' AND '$todate'");
    
    // Function to find the top 20 users with most PAN applications
$mw_data20_repeaters = safeQuery($conn, "
    SELECT user_id, COUNT(*) as pan_count 
    FROM nsdlpancard 
    WHERE status = 'success' 
    AND date_time BETWEEN '$fromdate' AND '$todate' 
    GROUP BY user_id 
    ORDER BY pan_count DESC 
    LIMIT 20
");

// Prepare an array to store the result
$top_users = array();

// Loop through each record (user_id and pan_count), fetch username from loginusers
foreach ($mw_data20_repeaters as $record) {
    $user_id = $record['user_id'];
    $pan_count = $record['pan_count'];
    
    // Fetch the username based on user_id
    $usql = $conn->prepare("SELECT username FROM loginusers WHERE id = ?");
    $usql->execute([$user_id]);
    $user_data = $usql->fetch();
    
    // Append the username and pan_count to the top_users array
    $top_users[] = array(
        'username' => $user_data['username'] ?? 'Unknown', // Default to 'Unknown' if username is not found
        'pan_count' => $pan_count
    );
}

    // Function to find the top 20 users with most ekyc PAN applications
$mw_data20_repeaters = safeQuery($conn, "
    SELECT vleuserid, COUNT(*) as pan_count 
    FROM ekycpandata 
    WHERE Ack_Status = 'done' 
    AND datetime BETWEEN '$fromdate 00:00:00' AND '$todate 23:59:59' 
    GROUP BY vleuserid 
    ORDER BY pan_count DESC 
    LIMIT 20
");
// Prepare an array to store the result
$ekyctop_users = array();

// Loop through each record (vleuserid and pan_count), fetch username from loginusers
foreach ($mw_data20_repeaters as $record) {
    $user_id = $record['vleuserid'];
    $pan_count = $record['pan_count'];
    
    // Append the username and pan_count to the top_users array
    $ekyctop_users[] = array(
        'username' => $user_id ?? 'Unknown',
        'pan_count' => $pan_count
    );
}

// Prepare the response JSON including the top 20 repeaters
$resjson = json_encode(array(
    "nsdl_total_success_newpan" => $mw_data[0]['nsdl_total_success_newpan'] ?? null,
    "nsdl_total_20_repeaters" => $top_users, // Array of top 20 users and their PAN count
    "ekyc_total_20_repeaters" => $ekyctop_users, // Array of top 20 users and their PAN count
    "nsdl_total_rejected_newpan" => $mw_data2[0]['nsdl_total_rejected_newpan'] ?? null,
    "nsdl_total_newpan_profit" => $total_profit, // Total profit for new PAN records
    "nsdl_total_csfpan_profit" => $total_profitcsf, // Total profit for CSF PAN records
    "nsdl_total_success_csfpan" => $mw_data3[0]['nsdl_total_success_csfpan'] ?? null,
    "nsdl_total_rejected_csfpan" => $mw_data4[0]['nsdl_total_rejected_csfpan'] ?? null,
    "ekyc_total_csf_success" => $mw_data5[0]['ekyc_total_csf_success'] ?? null,
    "ekyc_total_csf_refund" => $mw_data6[0]['ekyc_total_csf_refund'] ?? null,
    "ekyc_total_new_success" => $mw_data7[0]['ekyc_total_new_success'] ?? null,
    "ekyc_total_new_refund" => $mw_data8[0]['ekyc_total_new_refund'] ?? null,
    "ekyc_total_newpan_profit" => $total_profitekyc, // Total profit for eKYC new PAN
    "ekyc_total_csfpan_profit" => $total_profitcsfekyc, // Total profit for eKYC CSF PAN
    "couponqty" => $mw_data13[0]['couponqty'] ?? null,
    "total_amount" => $mw_data9[0]['total_amount'] ?? null,
    "total_loginusers_profit" => $total_loginusers_profit,
    "total_loginusers" => $total_loginusers,
    "duplicate" => array(
        "duplicate_qr_collection_data" => $mw_data11 ?: [],
        "duplicate_paymentreq" => $mw_data12 ?: []
    )
));

print_r($resjson);
}
?>
