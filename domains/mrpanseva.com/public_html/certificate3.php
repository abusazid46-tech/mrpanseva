<?php
session_start();
require_once('includes/config.php');
$usql = $conn->prepare("select * from loginusers WHERE username = ?");
$usql->execute([$_SESSION['username']]);
$userdata = $usql->fetch();
?>
<html data-arp=""><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">   
    <title>Download Certificate</title> 
    <link href="<?php echo $mw_data['weblogo']; ?>" rel="icon">
</head><body><center>
<style>
.signature, .title { 
float:left;
  border-top: 1px solid #000;
  width: 200px; 
  text-align: center;
}

body{
  font-family: sans-serif;
  background: aliceblue;
}
</style>

<style type="text/css" media="print">
@page {
    size: auto;   /* auto is the initial value */
    margin: 0;  /* this affects the margin in the printer settings */
}
</style>




<div style="width:780px; height:600px; padding:20px; text-align:center;border: 8px solid #1e40af;border-radius: 15px;background: aliceblue;">
<div style="width:730px; height:550px; padding:20px; text-align:center;border: 5px solid #1e40af;background: #fff;border-radius: 10px;">
    <div style="width:100%">
       <img src="<?php echo $mw_data['weblogo'];?>" style="width: 150px;max-height: 200px;display:block;margin:auto;margin-top:0px;">      
    </div>
    
       <span style="font-size:50px; font-weight:bold">Certificate of Authorization</span>
       <br><br>
       <br><br>
       <span style="font-size:16px"><i><b>User ID  : <?php echo $userdata['username']; ?></b> </i></span> <br><br>
       <span style="font-size:16px"><i>This is to certify that <b><?php echo strtoupper($userdata['owner_name']); ?></b> [ <?php echo strtoupper($userdata['shop_name']); ?> ],<?php echo strtoupper($userdata['address']); ?> has been onboarded as a <?php echo strtoupper($userdata['usertype']); ?> of <?php echo $mw_data['webname'];?> with effect from date of ID creation, for providing/distributing various pan and malti recharge services, insurance services, e-commerce services etc, as available on the portal of the company namely <b><?php echo $mw_data['weburl'];?> and <?php echo $mw_data['webname'];?></b> mobile application, subject to terms and conditions as mentioned and accepted by said <?php echo strtoupper($userdata['usertype']); ?> on the aforesaid portal.</i></span> <br><br><br>
       <span style="font-size:16px"><i>Issued Date</i></span><br>
       <span style="font-size:16px"><i><?php echo date("d-M-Y h:i:s A",strtotime($userdata['date_time'])); ?></i></span><br>
       
           
<img src="dist/img/certificate-thumb.png" alt="verify" width="60" height="70">
  
<table style="margin-top:-40px;float:left">
<tbody><tr>
<td style="text-align:center"><span><b><?php echo $mw_data['webname'];?></b></span></td>
</tr>
<tr>
<td style="width:200px;float:left;border:0;border-bottom:1px solid #000;"></td>
</tr>
<tr>
<td style="text-align:center"><span><b>Certificate Issuesed By</b></span></td>
</tr>
</tbody></table>
<table style="margin-top:-40px;float:right">
<tbody><tr>
<td style="text-align:center"><span><b><?php echo $mw_data['webname'];?></b></span></td>
</tr>
<tr>
<td style="width:200px;float:right;border:0;border-bottom:1px solid #000;"></td>
</tr>
<tr>
<td style="text-align:center"><span><b>Compliance Department</b></span></td>
</tr>
</tbody></table>
<br><br>
<span style="font-size:12px"><p>This is an auto generated certificate and does not required signature.</p></span>
</div>
</div>
</center>
<script>
window.print();
</script></body></html>