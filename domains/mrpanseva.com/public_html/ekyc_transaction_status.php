<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){

}else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}
?>
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>
<style>
        .form-group {
            margin-bottom: 15px;
        }
        .form-control {
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%;
            box-sizing: border-box;
        }
        .btn {
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: #28a745;
            color: white;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
            width: 100%;
            box-sizing: border-box;
        }
        .btn:hover {
            background-color: #218838;
        }
        table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background-color: #007bff;
            color: white;
        }
        table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        table tbody tr:hover {
            background-color: #e9ecef;
        }
    </style>
    <div class="content-wrapper">
        
        <?php include('includes/pagetitle.php');?>
         <main class="app-content">
            
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="nav-icon fas fa-check"></i> &nbsp;PAN Transaction Check</h3>
                            </div>

             <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="orderid">Order Id</label> 
                        <input type="text" id="orderid" class="form-control" required="required" autocomplete="off" name="orderid" placeholder="Enter Order ID">
                    </div>
                    <div class="form-group">
                        <input type="submit" name="submit" class="btn" value="Check Transaction Status">
                    </div>
                </form>
            </div>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
                $txnorder_id = filter_var($_POST['orderid'], FILTER_SANITIZE_STRING);
             
                $data = array("token" => $apitoken,"txn_id" => $txnorder_id);
                $jsonData = json_encode($data);

                $url = "https://rechpay.com/api/status";
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json"
                ]);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);

                  $respre = curl_exec($curl);
                curl_close($curl);
                $respArray = json_decode($respre, true);
        if($respArray['results']['order_id']==true){
        $order_id2 = $respArray['results']['order_id'];   
        // SQL query to check for pending orders
        $userid = isset($_SESSION['username']) ? filter_var($_SESSION['username'], FILTER_SANITIZE_STRING) : null;
        $sql = "SELECT `txn_amount`,`Ack_Status`,`payrefund`,`vleuserid`,`pantype`,`panmode` FROM `ekycpandata` WHERE `vleuserid` = :userid AND `order_id` = :order_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':userid', $userid, PDO::PARAM_STR);
        $stmt->bindParam(':order_id', $order_id2, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
               $txn_amount = filter_var($row['txn_amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
             
                // Process the API response
                if (strtoupper($respArray['results']['status']) == "FAILED" &&
                    strtolower($row['Ack_Status']) == "pending" &&
                    strtolower($row['Ack_Status']) != "refund" &&
                    strtolower($row['payrefund']) != "done") {
       
                     $vleuserid = filter_var($row['vleuserid'], FILTER_SANITIZE_STRING);
                     $txt_msg = $respArray['results']['ref_id'];
                    // Update Ack_Status status
                     $sql = "UPDATE `ekycpandata` SET `Ack_Status` = 'refund', `payrefund` = 'done', `txt_msg` = :txt_msg WHERE `p_order_id` = :p_order_id";
                    $stmtUpdate = $conn->prepare($sql);
                    $stmtUpdate->bindParam(':p_order_id', $txnorder_id);
                    $stmtUpdate->bindParam(':txt_msg', $txt_msg);
                    if ($stmtUpdate->execute()) {
                     $newodrefenrece = "%".$txnorder_id."%";        
        $sql = "SELECT `reference` FROM `paymentreq` WHERE `reference` LIKE :reference AND `status` = 'reversal'";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':reference', $newodrefenrece, PDO::PARAM_STR);
        $stmt->execute();
        $paymentreqstatus = $stmt->fetch(PDO::FETCH_ASSOC);
        if($paymentreqstatus['reference']==false){    
                        // Update user balance
                        $sql = "UPDATE `loginusers` SET `balance` = `balance` + :amount WHERE `username` = :username";
                        $stmtUpdate = $conn->prepare($sql);
                        $stmtUpdate->bindParam(':amount', $txn_amount);
                        $stmtUpdate->bindParam(':username', $vleuserid);
                        if ($stmtUpdate->execute()) {
                            // Fetch the updated balance
                            $msql = $conn->prepare("SELECT `balance` FROM loginusers WHERE username = :username");
                            $msql->bindParam(':username', $vleuserid, PDO::PARAM_STR);
                            $msql->execute();
                            $balance = $msql->fetch();
                            $balancenew = $balance['balance'];

                            // Insert transaction into paymentreq
                            $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                                       VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                            $mode = filter_var($row['pantype'], FILTER_SANITIZE_STRING) . ' PAN - ' . filter_var($row['panmode'], FILTER_SANITIZE_STRING) . ' NSDL';
                            $type = 'credit';
                            $remark = "Payment Refund Done";
                            $status = "reversal";
                            $bank = "e-Wallet";
                            $reference = 'REV' . $txnorder_id;

                            $txn = $conn->prepare($txnsql);
                            $txn->bindParam(":date_time", date('Y-m-d H:i:s'));
                            $txn->bindParam(":user", $vleuserid);
                            $txn->bindParam(":bank", $bank);
                            $txn->bindParam(":mode", $mode);
                            $txn->bindParam(":type", $type);
                            $txn->bindParam(":amount", $txn_amount);
                            $txn->bindParam(":balance", $balancenew);
                            $txn->bindParam(":reference", $reference);
                            $txn->bindParam(":remark", $remark);
                            $txn->bindParam(":status", $status);
                            $txn->execute();
                        }
                    }
                }    
                } else if (isset($respArray['results']['ack']) && strtolower($row['Ack_Status']) === "pending" &&
                           strtolower($row['Ack_Status']) !== "refund" && $respArray['results']['ack']==true) {
                    // Update Ack_Status status
                    $ack_no = $respArray['results']['ack'];
                    $txt_msg = $respArray['results']['ref_id'];
                    $sql = "UPDATE `ekycpandata` SET `Ack_Status` = 'done', `Ack_Number` = :ack_no, `txt_msg` = :txt_msg WHERE `p_order_id` = :p_order_id";
                    $stmtUpdate = $conn->prepare($sql);
                    $stmtUpdate->bindParam(':p_order_id', $txnorder_id);
                    $stmtUpdate->bindParam(':ack_no', $ack_no);
                    $stmtUpdate->bindParam(':txt_msg',$txt_msg);
                    if($stmtUpdate->execute()){
                                $userId = filter_var($userdata['id'], FILTER_SANITIZE_NUMBER_INT);
                    $usql = $conn->prepare("SELECT `createby`,`pnsdlekyc`,`ensdlekyc`,`balance`,`id`,`username` FROM loginusers WHERE id = ?");
                    $usql->execute([$userId]);
                    $usr_d = $usql->fetch();

                    // Fetch data for commission
                    $disql = $conn->prepare("SELECT `createby`,`pnsdlekyc`,`ensdlekyc`,`balance`,`id`,`username` FROM loginusers WHERE username = ?");
                    $disql->execute([$usr_d['createby']]);
                    $dis_data = $disql->fetch();

                    $susql = $conn->prepare("SELECT `createby`,`pnsdlekyc`,`ensdlekyc`,`balance`,`id`,`username` FROM loginusers WHERE username = ?");
                    $susql->execute([$dis_data['createby']]);
                    $sup_data = $susql->fetch();

                    $csql = $conn->prepare("SELECT `epan_flag`,`p_order_id` FROM ekycpandata WHERE p_order_id = ? limit 1");
                    $csql->execute([$txnorder_id]);
                    $pan_data = $csql->fetch();
                    
                    $epan_flag = $pan_data['epan_flag'] == 'Y' ? 'pnsdlekyc' : ($pan_data['epan_flag'] == 'N' ? 'ensdlekyc' : 0);
                    $coupon_type = $pan_data['epan_flag'] == 'Y' ? 'P-PAN eKYC' : ($pan_data['epan_flag'] == 'N' ? 'E-PAN eKYC' : '');

                    // Update user balances and insert transactions
                    $users = [$usr_d, $dis_data, $sup_data];
                    $previous_user = $usr_d;

                    foreach ($users as $user) {
                        if (isset($user['id']) && $user['id'] !== $previous_user['id']) {
                            $tcom = $previous_user[$epan_flag] - $user[$epan_flag];
                             $total_credit = $user['balance'] + $tcom;

                            $sqlu = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
                            $sqlu->execute([$total_credit, $user['id']]);

                            $txnsql = "INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
                                        VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                            $txn = $conn->prepare($txnsql);
                            $txn->bindValue(":date_time", date('Y-m-d H:i:s'));
                            $txn->bindValue(":user", $user['username']);
                            $txn->bindValue(":bank", $previous_user['username']);
                            $txn->bindValue(":mode", 'COMMISSION');
                            $txn->bindValue(":type", 'credit');
                            $txn->bindValue(":amount", $tcom);
                            $txn->bindValue(":balance", $total_credit);
                            $txn->bindValue(":reference", 'TXN' . $order_id);
                            $txn->bindValue(":remark", 'OrderId:' . $pan_data['p_order_id'] . ' NSDL ' . $coupon_type . ' Commission Credit Rs.' . $tcom);
                            $txn->bindValue(":status", 'success');
                            $txn->execute();

                            $previous_user = $user;
                        }
                    }
                    
                            
                            }
                }
      
        if($respArray['results']['ack']==true){
            $payerror = "Check the email given while applying for PAN card. PAN slip has been sent.";
        }else{
            $payerror = "Your payment will automatically be refunded to your wallet after a few hours. Please wait.";
        }
            echo '<table>';
            echo '<thead><tr><th>Name</th><th>Value</th></tr></thead>';
            echo '<tbody>';
            echo "<tr><td>TXT Status</td><td>" . htmlspecialchars($respArray['results']['status']) . "</td></tr>";
            echo "<tr><td>TXT Description</td><td>" . htmlspecialchars($respArray['results']['ref_id']) . "</td></tr>";
            echo "<tr><td>Order ID</td><td>" . htmlspecialchars($respArray['results']['order_id']) . "</td></tr>";
            echo "<tr><td>Error Message</td><td>" . htmlspecialchars($respArray['results']['ref_id']) . "</td></tr>";
            echo "<tr><td>Acknowledgement No</td><td>" . htmlspecialchars($respArray['results']['ack']) . "</td></tr>";
            echo "<tr><td>Time Stamp</td><td>" . htmlspecialchars($respArray['results']['date_time']) . "</td></tr>";
            echo "<tr><td>Alert</td><td>" . htmlspecialchars($payerror) . "</td></tr>";
            echo '</tbody>';
            echo '</table>';
        }else{
            echo '<div class="alert alert-danger" role="alert">
  Invalid Order ID!
</div>';
        }    
        }
        ?>
    </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
 
<?php include('includes/footer.php');?>

</body>
</html>
