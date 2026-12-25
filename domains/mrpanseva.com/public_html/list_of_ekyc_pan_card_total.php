

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php if($userdata['usertype']=="mainadmin"){?> 
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  <?php include('includes/pagetitle.php');?>

    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">List Of eKYC Pan Card Total</h3>
    </div>
<?php
if(isset($_REQUEST['refundbtn'])){
    $reusername = filter_input(INPUT_POST, 'reusername', FILTER_SANITIZE_STRING);
   if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){               
    // Prepare and execute the query
    $query = "SELECT `p_order_id`,`txn_amount`,`Ack_Status`,`payrefund`,`vleuserid`,`pantype`,`panmode` FROM ekycpandata WHERE vleuserid = :username AND Ack_Status = 'pending' ORDER BY `id` DESC limit 5";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $reusername);
    $stmt->execute();

    // Initialize serial number
    $sl = 1;
    

    // Fetch each row one by one
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (strtolower($row['Ack_Status']) == "pending") {
            $txnorder_id = filter_var($row['p_order_id'], FILTER_SANITIZE_STRING);
            $txn_amount = filter_var($row['txn_amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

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
                            echo '<div class="alert alert-success" role="alert"><strong>Refund!</strong> Done Successfully!</div>';
                            echo '<script>window.location = "list_of_ekyc_pan_card_total";</script>';
                            exit();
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
                    
                    echo '<div class="alert alert-success" role="alert"><strong>Congrats!</strong> PAN Complete Apply Successfully!</div>';
                            echo '<script>window.location = "list_of_ekyc_pan_card_total";</script>';
                            exit();
                            
                            }
                }
        }
    }
}       
}
?>    
    <div class="card-body">
              <div class="table-responsive">
                 <form class="row mb-3" method="post" action="">
	
	 <div class="col-md-3 mb-2">
		<input type="text" placeholder="From Date" id="typea" onclick="dateaFunction()" name="fromdate"  value="<?php echo $date; ?>" class="form-control" />			 
		
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="text" placeholder="To Date" id="typeb"  onclick="datebFunction()" name="todate" value="<?php echo $date; ?>" class="form-control"  />			
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="submit" name="search" class='btn btn-primary' value="Search" >			
	</div>
</form>
<script>
function dateaFunction() {
  document.getElementById("typea").type = 'date';
}
function datebFunction() {
  document.getElementById("typeb").type = 'date';
}
</script>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    					    <th style='display:none;'>SL No.</th>
                      <th>PAN Mode</th>
                      <th>PAN Details</th>
                      <th>Ref_ID</th>
                      <th>Refund Status</th>
                      <th>Ack_Status</th>
                      <th>Ack_Number</th>
                      <th>Message</th>
								</tr>
							</thead>
							<tbody>
<?php

date_default_timezone_set('Asia/Kolkata');
// Initialize default date values
$fromdate = date("Y-m-d 00:00:00");
$todate = date("Y-m-d 23:59:59");

// Validate and sanitize input from POST request
if (isset($_POST['search'])) {
    $fromdate = filter_input(INPUT_POST, 'fromdate', FILTER_SANITIZE_STRING);
    $todate = filter_input(INPUT_POST, 'todate', FILTER_SANITIZE_STRING);
    $fromdate = date("Y-m-d 00:00:00", strtotime($fromdate));
    $todate = date("Y-m-d 23:59:59", strtotime($todate));
}

// Prepare and execute the query
$query = "SELECT * FROM ekycpandata WHERE datetime BETWEEN :fromdate AND :todate ORDER BY `id` DESC";
$stmt = $conn->prepare($query);

// Bind the parameters
$stmt->bindParam(':fromdate', $fromdate);
$stmt->bindParam(':todate', $todate);
$stmt->execute();

// Initialize serial number
$sl = 1;

// Fetch each row one by one
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Display Ack_Number as a link if its length is 15
    if (strlen($row['Ack_Number']) == 15) {
        $acknostatus = '<a style="color:blue;" href="https://pan.errorsolution.net/pan-status-check?ST_ACK_NUM=' . htmlspecialchars($row['Ack_Number'], ENT_QUOTES, 'UTF-8') . '" target="_blank">' . htmlspecialchars($row['Ack_Number'], ENT_QUOTES, 'UTF-8') . '</a>';
    } else {
        $acknostatus = htmlspecialchars($row['Ack_Number'], ENT_QUOTES, 'UTF-8');
    }
    
    // Calculate the time difference
    $datetime = new DateTime($row['datetime']);
    $currentDateTime = new DateTime();
    $interval = $currentDateTime->diff($datetime);
    $hoursDiff = ($interval->days * 24) + $interval->h;

    // Determine the payrefund cell content
    $payrefundContent = htmlspecialchars($row['payrefund'], ENT_QUOTES, 'UTF-8');
    if ($hoursDiff > 4 && strtolower($row['Ack_Status']) == "pending" && strtolower($row['Ack_Status']) != "refund" && strtolower($row['payrefund']) != "done") {
        $payrefundContent = '<form action="" method="post"><input type="hidden" name="reusername" value="'.htmlspecialchars(strtoupper($row['vleuserid']), ENT_QUOTES, 'UTF-8').'">
        <input type="submit" name="refundbtn" class="btn btn-primary"  value="Refund Apply">
        </form>';
    }

    // Display table row
    echo "<tr>
        <td style='display:none;'>" . htmlspecialchars($sl, ENT_QUOTES, 'UTF-8') . "</td>
        <td>" . htmlspecialchars(strtoupper($row['vleuserid']), ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars(strtoupper($row['panmode']), ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars(strtoupper($row['pantype']), ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars(strtoupper($row['datetime']), ENT_QUOTES, 'UTF-8') . "</td>
        <td>" . htmlspecialchars(strtoupper($row['fullname']), ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars(strtoupper($row['gender']), ENT_QUOTES, 'UTF-8') . "<br>" . htmlspecialchars(strtoupper($row['dob']), ENT_QUOTES, 'UTF-8') . "</td>
        <td>" . htmlspecialchars(strtoupper($row['p_order_id']), ENT_QUOTES, 'UTF-8') . "</td>
        <td><br>" . $payrefundContent . "</b></td>
        <td><b>" . htmlspecialchars(strtoupper($row['Ack_Status']), ENT_QUOTES, 'UTF-8') . "</b></td>
        <td><b>" . $acknostatus . "</b></td>
        <td><br>" . htmlspecialchars($row['txt_msg'], ENT_QUOTES, 'UTF-8') . "</b></td>
    </tr>";

    // Increment serial number
    $sl++;
}
?>



                  </tbody>
                </table>
              </div>
</div>
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}

?> 
    <!-- /.card-body -->
</div>
            <!-- /.card -->
          </div>
          <!-- /.col -->

        </div>
        <!-- /.row -->

        
      </div><!--/. container-fluid -->
    </main>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php include('includes/footer.php');?>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>

</body>
</html>