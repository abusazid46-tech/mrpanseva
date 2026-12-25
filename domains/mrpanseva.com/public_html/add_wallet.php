<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
<?php include('includes/pagetitle.php'); ?>

<?php
if (!in_array($userdata['usertype'], ["retailer","distributor","supdistributor","mainadmin"])) {
    header("Location:../");
    exit;
}
?>

<main class="app-content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">
<div class="card card-primary">

<div class="card-header">
<h3 class="card-title"><i class="fas fa-wallet"></i> Add Wallet</h3>
</div>

<?php
if (isset($_POST['submit'])) {
try {

$date = date('Y-m-d H:i:s');

$customer_name   = $userdata['username'];
$email_id        = $userdata['email_id'];
$customer_mobile = $userdata['mobile_no'];

$amount = filter_var($_POST['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

if ($amount < 1 || $amount > 5000) {
echo '<div class="alert alert-danger">Min ₹1 - Max ₹5000 Allowed!</div>';
exit;
}

$order_id = "ORD" . time() . rand(100,999);
$status   = "pending";
$remark   = "Wallet Add by $customer_name";

$redirect_url = "https://" . $_SERVER['HTTP_HOST'] . "/payresponse.php?order_id=" . $order_id;


$apiUrl = "https://console.webtechly.co.in/api/create_order";

$post_data = json_encode([
    "customer_mobile" => $customer_mobile,
    "user_token"       => "f30b6bad37a35161f35b2e7d3b68e675",  // this is your apikey
    "amount"           => $amount,
    "order_id"         => $order_id,
    "redirect_url"     => $redirect_url,
    "remark1"          => $remark,
    "remark2"          => "Wallet Recharge"
]);

$ch = curl_init($apiUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => $post_data,
    CURLOPT_TIMEOUT => 30
]);

$responseapi = curl_exec($ch);
curl_close($ch);

$res = json_decode($responseapi, true);

if ($res['status'] === "success") {

    $payment_link = $res['data']['payment_url'];

$querydb="INSERT INTO online_pay 
(customer_name,mobile,email,amt,orderid,reference,redirect_url,remark,status,qrtoken,date)
VALUES
(:customer_name,:mobile,:email,:amount,:orderid,:reference,:redirect_url,:remark,:status,:qrtoken,:date)";

$stmt=$conn->prepare($querydb);

$stmt->execute([
':customer_name'=>$customer_name,
':mobile'=>$customer_mobile,
':email'=>$email_id,
':amount'=>$amount,
':orderid'=>$order_id,
':reference'=>$order_id,
':redirect_url'=>$redirect_url,
':remark'=>$remark,
':status'=>$status,
':qrtoken'=>'',
':date'=>$date
]);

echo '<div class="alert alert-success">Redirecting to Payment...</div>';

echo '<script>window.location.href="'.$payment_link.'";</script>';

}else{

echo '<div class="alert alert-danger">'.($res['message'] ?? 'Gateway Error').'</div>';

}

}catch(Exception $e){

echo '<div class="alert alert-danger">Error: '.$e->getMessage().'</div>';

}
}
?>

<div class="card-body">

<form method="POST">

<div class="form-group">

<label>Select Amount</label>

<div class="row mb-3">

<div class="col">
<button type="button" class="btn btn-outline-primary btn-block" onclick="setAmount(500)">₹500</button>
</div>

<div class="col">
<button type="button" class="btn btn-outline-primary btn-block" onclick="setAmount(1000)">₹1000</button>
</div>

<div class="col">
<button type="button" class="btn btn-outline-primary btn-block" onclick="setAmount(2000)">₹2000</button>
</div>

<div class="col">
<button type="button" class="btn btn-outline-primary btn-block" onclick="setAmount(3000)">₹3000</button>
</div>

<div class="col">
<button type="button" class="btn btn-outline-primary btn-block" onclick="setAmount(5000)">₹5000</button>
</div>

</div>

</div>

<div class="form-group row">

<div class="col-sm-6">

<label>Enter Amount</label>

<input type="number" id="amount" name="amount" class="form-control" placeholder="Enter Amount" required>

</div>

<div class="col-sm-6">

<label>Action</label>

<input type="submit" name="submit" class="btn btn-primary btn-block" value="Proceed Now">

</div>

</div>

</form>

</div>
</div>
</div>
</div>

<!-- HISTORY -->

<div class="row">

<div class="col-md-12">

<div class="card card-primary">

<div class="card-header">
<h3 class="card-title"><i class="fas fa-list"></i> Pay History</h3>
</div>

<div class="card-body table-responsive">

<table class="table table-bordered table-striped">

<thead>

<tr>
<th>User</th>
<th>Date</th>
<th>Amount</th>
<th>Order ID</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<?php

$stmt=$conn->prepare("SELECT * FROM online_pay WHERE customer_name=:username ORDER BY date DESC LIMIT 20");

$stmt->bindParam(':username',$userdata['username']);

$stmt->execute();

$data=$stmt->fetchAll();

foreach($data as $row){

echo "<tr>
<td>{$row['customer_name']}</td>
<td>{$row['date']}</td>
<td>₹{$row['amt']}</td>
<td>{$row['orderid']}</td>
<td><b>{$row['status']}</b></td>
</tr>";

}

?>

</tbody>

</table>

</div>
</div>
</div>
</div>

</div>
</main>

<?php include('includes/footer.php'); ?>

</div>

<script>

function setAmount(value){

document.getElementById("amount").value=value;

}

</script>

</body>
</html>