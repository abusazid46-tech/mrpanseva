<?php
session_start();
require_once('includes/config.php');
$usql = $conn->prepare("select * from loginusers WHERE username = ?");
$usql->execute([$_SESSION['username']]);
$userdata = $usql->fetch();
?><html data-arp=""><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">   
    <title>Download Certificate</title> 
    <link href="<?php echo $mw_data['weblogo']; ?>" rel="icon">
      <meta content="<?php echo $mw_data['webname'];?>" name="descriptison">
      <meta content="<?php echo $mw_data['webname'];?>" name="keywords">
      <!-- Favicons -->
      <link href="https://pan2.cwpsolution.com/portallogin/certificate.php?key=1" rel="icon">
      <link href="https://pan2.cwpsolution.com/portallogin/certificate.php?key=1" rel="apple-touch-icon">
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
      <link href="../home/newhome/certificate.css" rel="stylesheet">
      <!-- Google Fonts -->
   </head>
   <body oncontextmenu="return false;" onload="window.print()">
      <page size="A4">
         <img src="../home/newhome/certificate1.jpg" width="100%" height="100%">
         <div style="position:relative; left:80px; top:-1050px;" align="left">
            <table>
               <tbody>
                  <tr>
                     <td>
                        <span style="font-size: 18px;" class="text-white" id="date"><b>Date of Registration</b></span>
                     </td>
                     <td>
                        <span style="font-size: 18px;" class="text-white" id="date"><b>:</b></span>
                     </td>
                     <td>
                        <span style="font-size: 18px;" class="text-white" id="date"><b><?php echo date("d-M-Y h:i:s A",strtotime($userdata['date_time'])); ?></b></span>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <span style="font-size: 18px;" class="text-white" id="date"><b>Registration No</b></span>
                     </td>
                     <td>
                        <span style="font-size: 18px;" class="text-white" id="date"><b>:</b></span>
                     </td>
                     <td>
                        <span style="font-size: 18px;" class="text-white" id="date"><b><?php echo $userdata['username']; ?></b></span>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>
         <div style="position:relative; top:-1095px; right:80px;" align="right">
            <img src="<?php echo $userdata['pic'];?>" height="125px" width="100px" >
         </div>
         <div style="position:relative; top:-1045px;" align="center">
            <span style="font-size: 22px; color: red" class="text-white" id="date"><i><b>Issued By : <?php echo $mw_data['webname'];?></b></i></span><br>
            <br>
            <span style="font-size: 20px; color: black" class="text-white" id="date"><i><b>This is to certify that</b></i></span><br>
         </div>
         <div style="position:relative; top:-1025px;" align="center">
            <span style="font-size: 22px; color: red" class="text-white" id="date"><u><?php echo $userdata['owner_name'];?> </u></span><br>
            <span style="font-size: 22px; color: red" class="text-white" id="date"><u>( <?php echo $userdata['shop_name'];?> )</u></span><br><br>
            <span style="font-size: 20px; color: black" class="text-white" id="date"><b>is registered as a <?php echo strtoupper($userdata['usertype']); ?> at</b></span><br><br>
            <span style="font-size: 20px; color: black" class="text-white" id="date"><b><i>"<?php echo $mw_data['webname'];?>"</i></b></span><br><br>
            <span style="font-size: 20px; color: black" class="text-white" id="date"><b>and is authorised to provide PAN Card Services to Indian Citizens</b></span><br><br>
            <span style="font-size: 20px; color: black" class="text-white" id="date"><b>subject to terms and conditions as may be promulgated by</b></span><br><br>
            <span style="font-size: 20px; color: black" class="text-white" id="date"><b><u>Income Tax Dept, Govt Of India.</u></b></span><br><br>
         </div>
         <div style="position:relative; top:-1045px;" align="center">
            <br><br><br>
            <span style="font-size: 18px; color: black" class="text-white" id="date">Contact Us : <?php echo $mw_data['webmob1'];?>, <?php echo $mw_data['webmob2'];?></span><br><br>
            <span style="font-size: 18px; color: black" class="text-white" id="date">e Mail : <?php echo $mw_data['webemail'];?></span><br><br>
         </div>
         <div style="position:relative; left:130px; top:-1025px;" align="left">
            <img style="border: 1px solid white;" src="../home/newhome/qrcode.png" width="90" height="90">
            <img style="position:relative; left:260px;" src="<?php echo $mw_data['weblogo'];?>" width="200" height="100" alt="sign_not_uploaded">
         </div>
      </page><script>
window.print();
</script>
   </body>
</html>