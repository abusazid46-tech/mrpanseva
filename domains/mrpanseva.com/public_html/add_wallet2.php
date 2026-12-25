
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">

<div class="wrapper">

<?php include('includes/nav.php');?>
<?php include('includes/sidebar.php');?>

<div class="content-wrapper">

<?php include('includes/pagetitle.php');?>

<?php 
if ($userdata['usertype'] != "retailer" && $userdata['usertype'] != "distributor" && $userdata['usertype'] != "supdistributor" && $userdata['usertype'] != "mainadmin") {
header("Location:../");
echo '<script>window.location="../"</script>';
}else{
?>

<?php
$upi_id="8011500920-1@nyes";
$upi_name="Wallet Payment";
?>

<main class="app-content">

<div class="container-fluid">

<?php

if(isset($_POST['submit'])){

$amount = $_POST['amount'];
$reference = $_POST['reference'];
$remark = $_POST['remark'];

$status="pending";
$type="payment";
$mode="UPI";
$balance="0";

$sql="INSERT INTO paymentreq
(web_url,date_time,user,bank,mode,type,amount,balance,reference,remark,status)
VALUES
(:web_url,:date_time,:user,:bank,:mode,:type,:amount,:balance,:reference,:remark,:status)";

$stmt=$conn->prepare($sql);

$stmt->execute([
':web_url'=>$_SERVER['SERVER_NAME'],
':date_time'=>$date_time,
':user'=>$userdata['username'],
':bank'=>"UPI",
':mode'=>$mode,
':type'=>$type,
':amount'=>$amount,
':balance'=>$balance,
':reference'=>$reference,
':remark'=>$remark,
':status'=>$status
]);

echo '<div class="alert alert-success">Payment Request Submitted Successfully</div>';

}

?>

<div class="row">

<!-- ADD WALLET FORM -->

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4><i class="fas fa-wallet"></i> Add Wallet Balance</h4>
</div>

<div class="card-body">

<form method="POST">

<div class="form-group">
<label>Enter Amount</label>
<input type="number" id="amount" name="amount" class="form-control form-control-lg" placeholder="Enter Amount" required>
</div>

<button type="button" onclick="generateQR()" class="btn btn-success btn-block">
Generate UPI QR
</button>

<hr>

<div id="utrSection" style="display:none">

<div class="form-group">
<label>UTR Number</label>
<input type="text" name="reference" class="form-control"
maxlength="16"
pattern="[0-9]{12,16}"
inputmode="numeric"
oninput="this.value=this.value.replace(/[^0-9]/g,'')"
placeholder="Enter UTR Number"
required>
</div>

<div class="form-group">

<label>Select Payment App</label>

<select name="remark" class="form-control" required>
<option value="">Select App</option>
<option value="PhonePe">PhonePe</option>
<option value="Paytm">Paytm</option>
<option value="Google Pay">Google Pay</option>
<option value="BHIM">BHIM</option>
<option value="Amazon Pay">Amazon Pay</option>
<option value="Other">Other</option>
</select>

</div>

<button type="submit" name="submit" class="btn btn-primary btn-block">
Submit Payment Request
</button>

</div>

</form>

</div>

</div>

</div>


<!-- QR SECTION -->

<div class="col-md-6">

<div class="card shadow-lg text-center">

<div class="card-header bg-success text-white">
<h4><i class="fa fa-qrcode"></i> Scan & Pay Using UPI</h4>
</div>

<div class="card-body">

<div style="background:#fff;padding:20px;border-radius:10px;display:inline-block;border:3px solid #eee">

<img id="qrimage" style="display:none;width:200px">

</div>

<p id="scantext" style="display:none;font-size:16px;margin-top:15px">
Scan using <b>PhonePe / Google Pay / Paytm / BHIM</b>
</p>

<hr>

<div style="font-size:15px">

<b>UPI ID :</b>  
<span id="upiid"><?php echo $upi_id;?></span>

<button onclick="copyUPI()" class="btn btn-sm btn-outline-primary ml-2">
Copy
</button>

</div>

</div>

</div>

</div>

</div>

</div>

</main>


<script>

function generateQR(){

var amount=document.getElementById("amount").value;

if(amount=="" || amount<=0){

alert("Enter Amount First");
return;

}

var upi_id="<?php echo $upi_id;?>";
var name="<?php echo $upi_name;?>";

var upi_link="upi://pay?pa="+upi_id+"&pn="+name+"&am="+amount+"&cu=INR";

var qr="https://api.qrserver.com/v1/create-qr-code/?size=350x350&data="+encodeURIComponent(upi_link);

document.getElementById("qrimage").src=qr;
document.getElementById("qrimage").style.display="block";
document.getElementById("scantext").style.display="block";
document.getElementById("utrSection").style.display="block";

}

function copyUPI(){

var text=document.getElementById("upiid").innerText;

navigator.clipboard.writeText(text);

alert("UPI ID Copied");

}

</script>
<script>
// Disable Right Click
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

// Disable Copy, Cut, Paste
document.addEventListener('copy', function(e) {
    e.preventDefault();
});
document.addEventListener('cut', function(e) {
    e.preventDefault();
});
document.addEventListener('paste', function(e) {
    e.preventDefault();
});

// Disable Ctrl+U, Ctrl+S, Ctrl+C, Ctrl+Shift+I
document.onkeydown = function(e) {
    if (e.ctrlKey && 
       (e.keyCode === 67 || // C
        e.keyCode === 85 || // U
        e.keyCode === 83 || // S
        e.keyCode === 73)) { // I
        return false;
    }
};
</script>

<?php } ?>

</div>

<?php include('includes/footer.php');?>

</body>
</html>
```
