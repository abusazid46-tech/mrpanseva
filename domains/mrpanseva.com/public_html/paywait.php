

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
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

   <div style="padding:20px;">
      <h2 class="top_heading_leftnav"><span id="ContentPlaceHolder1_topHead"></span></h2>
      <main class="app-content">
<?php
// Determine the idprice based on usertype
$usertype = $userdata['usertype'];
if ($usertype == "retailer") {
    $idprice = $webdata['retailer'];
} elseif ($usertype == "distributor") {
    $idprice = $webdata['distributor'];
} elseif ($usertype == "supdistributor") {
    $idprice = $webdata['supperdistributor'];
} else {
    $idprice = "4999";
}

// Check if the wallet form is submitted and balance is insufficient
if (isset($_POST['wallet']) && $balance < $idprice) {
    echo '<script> alert("Wallet Insufficient Balance!"); </script>';
    $sms = '
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Wallet!</strong> Low Balance!!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <a href="add_wallet">Add Balance in Wallet Click On Wallet Manager<img src="dist/img/nicole_miller_giphy_arrow_3.gif" style="width:10%;margin-top: -17px;"></a>';
} elseif (isset($_POST['wallet'])) {
    $user = $userdata['username'];
    
                    $stmt = $conn->prepare("SELECT `username`,`usertype` FROM loginusers WHERE id = :id");
        $stmt->execute(['id' => $webdata['users']]);
        $usrloginusers = $stmt->fetch(PDO::FETCH_ASSOC);
         $usertypewl = $usrloginusers['usertype'];
         if($usertypewl=="wluser"){
         $vle_id = $usrloginusers['username'];
                    $charge = 25; ///// 25% charge
                    $percentToGet = 100 - $charge;
                    $percentInDecimal = $percentToGet / 100;
                    $total_txn_amount = $percentInDecimal * $idprice;
                    
                     $stmt = $conn->prepare("UPDATE loginusers SET balance = balance + :total_txn_amount WHERE username = :vle_id");
                    $stmt->execute([
                        'total_txn_amount' => $total_txn_amount,
                        'vle_id' => $vle_id
                    ]);

                    // Fetch new balance
                    $stmt = $conn->prepare("SELECT balance FROM loginusers WHERE username = :vle_id");
                    $stmt->execute(['vle_id' => $vle_id]);
                    $row = $stmt->fetch();
                    $newbalance = $row['balance'];

                    // Insert payment history
                    // Prepare the SQL statement with placeholders
$query = "INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status) 
          VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";

// Prepare the statement
$stmt = $conn->prepare($query);
// Define the variables
$bank = 'QR';  // Assuming this is a fixed value
$mode = 'ONLINE'; // Assuming this is a fixed value
$type = 'CREDIT'; // Assuming this is a fixed value
$remark = "New User Activation Fee $total_txn_amount";
$TXN_SUCCESS = "success";
$utrno = (rand()).(rand());
// Bind parameters
$stmt->bindParam(':date_time', $datetime);
$stmt->bindParam(':user', $vle_id);
$stmt->bindParam(':bank', $bank);
$stmt->bindParam(':mode', $mode);
$stmt->bindParam(':type', $type);
$stmt->bindParam(':amount', $total_txn_amount);
$stmt->bindParam(':balance', $newbalance);
$stmt->bindParam(':reference', $utrno);
$stmt->bindParam(':remark', $remark);
$stmt->bindParam(':status', $TXN_SUCCESS);
$stmt->execute();

}
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("UPDATE loginusers SET balance = balance - :idprice, status = 'approved' WHERE username = :username");
    $stmt->bindValue(':idprice', $idprice, PDO::PARAM_STR);
    $stmt->bindValue(':username', $user, PDO::PARAM_STR);

    if ($stmt->execute()) {
        echo '<script>
            alert("Congratulations! Your ID Successfully activated");
            location.replace("/dashboard");
        </script>';
    } else {
        echo '<div class="alert alert-danger" role="alert">Error updating balance. Please try again later.</div>';
    }
    $stmt->close();
}
?>

<style>
input[type=submit] {
  width: 50%;
  background-color: red;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}
</style>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
         <div class="page-header" style="border-style: dotted;
  border-color: blue;">
                        <div class="page-title">
                            <h1 style="text-align: center;font-weight:600;"><?php echo $webdata['webname']; ?></h1>
                <section id="main-content">
                    <div class="row dgnform">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="text-center">
                                <h4 class="">Your registration is complete, now you can activate the ID instantly by making payment.</h4>
                                <h4 class="">आपका रजिस्ट्रेशन पूरा हो गया है, अब आप भुगतान करके तुरंत आईडी एक्टिवेट कर सकते हैं।</h4>
                                <h4 style="background:#F44336;color: #fff;padding: 10px;margin: 3px auto;font-size: 18px;font-weight: 900;" onmouseover="this.stop();" onmouseout="this.start();" scrollamount="3">अगर आप इस आईडी को चालू करना चाहते है तो Pay बटन पर क्लिक करके ID Fee Pay करे, पेमेंट Successfully होते ही ID automatic active हो जाएगी होगी, Wallet Management Option से Payment Add करे फिर Active करे |गी होगी <br><br>If you want to activate this ID, then pay the ID fee by clicking on the Pay button, the ID will be automatically activated as soon as the payment is successful, add payment from Wallet Management Option and then activate it.</h4>
                                <form action="" method="post">
    <input type="submit" name="wallet" style="background: #4CAF50;" value="Pay <?php echo $idprice; ?> With Wallet (<?php echo $balance; ?>)">
</form> 
<?php echo $sms; ?>
                            </div>
                        </div>
                    </div>
                </main>
    </div><br>
</div> 
      </main>
   </div>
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


</body>
</html>