

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php if($userdata['usertype']=="mainadmin"){?>    
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  

    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">List Of Wallet</h3>
    </div>

    <div class="card-body">
        <?php

if (isset($_POST['action'])) {
    $remark = filter_var($_POST['remark'], FILTER_SANITIZE_STRING);
    $action = filter_var($_POST['action'], FILTER_SANITIZE_STRING);
    $usrid = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);

    if ($action === "Approved") {
        // Prepare and execute the statement to fetch payment request details
        $psql = $conn->prepare("SELECT * FROM paymentreq WHERE id = :id");
        $psql->execute(['id' => $usrid]);
        $pay_data = $psql->fetch(PDO::FETCH_ASSOC);


        if ($pay_data) {
            if ($pay_data['amount'] > $userdata['balance'] && $userdata['usertype'] !== "mainadmin") {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Your Wallet!</strong> Insufficient Balance!!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>';
            } else {
                // Prepare and execute the statement to fetch user details
                $usql = $conn->prepare("SELECT * FROM loginusers WHERE username = :username");
                $usql->execute(['username' => $pay_data['user']]);
                $usr_d = $usql->fetch(PDO::FETCH_ASSOC);

                if ($usr_d) {
                    // Update the user balance
                    $total_credit = $usr_d['balance'] + $pay_data['amount'];
                    $sqlu = $conn->prepare("UPDATE loginusers SET balance = :balance WHERE id = :id");
                    $sqlu->execute(['balance' => $total_credit, 'id' => $usr_d['id']]);

                    // Update payment request
                    $status = "approved";
                    $balance = $total_credit;
                    $data = [
                        'status' => $status,
                        'balance' => $balance,
                        'remark' => $remark,
                        'id' => $usrid
                    ];
                    $sql = $conn->prepare("UPDATE paymentreq SET status = :status, balance = :balance, remark = :remark WHERE id = :id");
                    if ($sql->execute($data)) {
                        // Debit user's balance
                        $debit = $userdata['balance'] - $pay_data['amount'];
                        $sqlu = $conn->prepare("UPDATE loginusers SET balance = :balance WHERE id = :id");
                        $sqlu->execute(['balance' => $debit, 'id' => $userdata['id']]);

                        // Insert transaction record
                        $txnsql = "INSERT INTO `paymentreq`(`web_url`, `date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                        VALUES (:web_url, :date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                        $mode = 'PORTAL';	
                        $type = 'debit';
                        $remark = 'Payment Approved to '.$usr_d['username'].' - '.$usr_d['owner_name'];
                        $status = 'success';
                        $reference = 'TXN'.$order_id;
                        $txn = $conn->prepare($txnsql);
                        $txn->execute([
                            'web_url' => $_SERVER['SERVER_NAME'],
                            'date_time' => $date_time,
                            'user' => $userdata['username'],
                            'bank' => $usr_d['username'],
                            'mode' => $mode,
                            'type' => $type,
                            'amount' => $pay_data['amount'],
                            'balance' => $debit,
                            'reference' => $reference,
                            'remark' => $remark,
                            'status' => $status
                        ]);

// Step 12: Send WhatsApp notification
$wa_api = "https://sms.2cfast.in/send-message";
$message = "*[ ADD MONEY REQUEST ]*\n\nDear User, $usernames \n\nYour Add Money Transaction is Successful.\nAdd Balance Rs. $total_txn_amount Credited in your wallet.\nNow Current Wallet Balance is Rs. $newbalance\n\nThanks for Using PAN SERVICE";
$query = http_build_query([
    "api_key" => "Ty2O87J1MDoF999P6n6zSNV0Vl7F2X",
    "sender" => "919242819292",
    "number" => "91" . $mobile_no,
    "message" => $message,
]);
@file_get_contents($wa_api . "?" . $query);


                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Approved!</strong> Payment Successfully!
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>';
                        echo '<script>setTimeout(function(){window.location.href="list_of_wallet";},3000)</script>';  
                    } else {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> Data Not Inserted!
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>';		
                    }
                }
            }
        }
    } elseif ($action === "Rejected") {
        $status = "rejected";
        $balance = 0;
        $data = [
            'status' => $status,
            'balance' => $balance,
            'remark' => $remark,
            'id' => $usrid
        ];
        $sql = $conn->prepare("UPDATE paymentreq SET status = :status, balance = :balance, remark = :remark WHERE id = :id");
        if ($sql->execute($data)) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Rejected!</strong> Payment Successfully!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
          echo '<script>setTimeout(function(){window.location.href="pending_payment";},3000)</script>';      
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Data Not Inserted!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';		
        }
    }
}
?>

              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                     <th style='display:none;'>SL No.</th>
                      <th>USER DETAILS</th>
                      <th>BANK DETAILS</th>
                      <th>REFERENCE</th>
                      <th>AMOUNT</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
// Prepare and execute the statement to fetch payment requests
$stmt = $conn->prepare("SELECT * FROM paymentreq WHERE status = :status AND type = :type ORDER BY id DESC");
$stmt->execute([
    'status' => 'pending',
    'type' => 'payment'
]);

$sl = 1;

// Fetch and process each row
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Sanitize and format data for output
        $user = htmlspecialchars(strtoupper($row['user']));
        $datetime = htmlspecialchars(strtoupper($row['datetime']));
        $bank = htmlspecialchars(strtoupper($row['bank']));
        $mode = htmlspecialchars(strtoupper($row['mode']));
        $type = htmlspecialchars(strtoupper($row['type']));
        $reference = htmlspecialchars(strtoupper($row['reference']));
        $remark = htmlspecialchars(strtoupper($row['remark']));
        $amount = htmlspecialchars(strtoupper($row['amount']));
        $rowId = htmlspecialchars($row['id']);

        // Output table row
        echo "<tr>
            <td style='display:none;'>$sl</td>
            <td>$user<br>$datetime</td>
            <td>$bank<br>$mode - $type</td>
            <td>$reference<br>$remark</td>
            <td><b>Rs.$amount</b></td>
            <td >
                <form action='' method='post'>
                    <input type='hidden' name='usrid' value='$rowId'>
                    <input type='text' autocomplete='off' class='form-control' name='remark' placeholder='Remark'><br>
                    <input type='submit' name='action' class='btn btn-success btn-sm mb-2' value='Approved' onclick=\"return confirm('Are you sure you want to approve?')\"><br>
                    <input type='submit' name='action' class='btn btn-danger btn-sm' value='Rejected' onclick=\"return confirm('Are you sure you want to reject?')\">
                </form>
            </td>
        </tr>";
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