
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        

        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-edit"></i> Web Settings</h3>
                            </div>
<?php
if($userdata['usertype']=="mainadmin"){

$stmt = $conn->prepare("SELECT * FROM settings LIMIT 1");
$stmt->execute();
$row = $stmt->fetch();

$usrrow = $row;

if (
    isset($_POST['update']) &&
    !empty($_POST['webname']) &&
    !empty($_POST['copyright']) &&
    !empty($_POST['webtag']) &&
    !empty($_POST['webnote']) &&
    !empty($_POST['webemail']) &&
    !empty($_POST['webmob1']) &&
    !empty($_POST['address1']) &&
    !empty($_POST['timings']) &&
    !empty($_POST['r_pnsdl']) &&
    !empty($_POST['r_ensdl']) &&
    !empty($_POST['d_pnsdl']) &&
    !empty($_POST['d_ensdl']) &&
    !empty($_POST['sd_pnsdl']) &&
    !empty($_POST['sd_ensdl']) &&
    !empty($_POST['weburl'])
) {
    // Sanitize input data
    $pantype = filter_input(INPUT_POST, 'pantype', FILTER_SANITIZE_STRING);
    $webname = filter_input(INPUT_POST, 'webname', FILTER_SANITIZE_STRING);
    $copyright = filter_input(INPUT_POST, 'copyright', FILTER_SANITIZE_STRING);
    $webtag = filter_input(INPUT_POST, 'webtag', FILTER_SANITIZE_STRING);
    $webnote = filter_input(INPUT_POST, 'webnote', FILTER_SANITIZE_STRING);
    $webemail = filter_input(INPUT_POST, 'webemail', FILTER_VALIDATE_EMAIL);
    $webmob1 = filter_input(INPUT_POST, 'webmob1', FILTER_SANITIZE_STRING);
    $address1 = filter_input(INPUT_POST, 'address1', FILTER_SANITIZE_STRING);
    $timings = filter_input(INPUT_POST, 'timings', FILTER_SANITIZE_STRING);
    $retailer = filter_input(INPUT_POST, 'retailer', FILTER_SANITIZE_STRING);
    $distributor = filter_input(INPUT_POST, 'distributor', FILTER_SANITIZE_STRING);
    $supperdistributor = filter_input(INPUT_POST, 'supperdistributor', FILTER_SANITIZE_STRING);
    $r_pnsdl = filter_input(INPUT_POST, 'r_pnsdl', FILTER_SANITIZE_STRING);
    $r_ensdl = filter_input(INPUT_POST, 'r_ensdl', FILTER_SANITIZE_STRING);
    $r_pnsdlekyc = filter_input(INPUT_POST, 'r_pnsdlekyc', FILTER_SANITIZE_STRING);
    $r_ensdlekyc = filter_input(INPUT_POST, 'r_ensdlekyc', FILTER_SANITIZE_STRING);
    $d_pnsdl = filter_input(INPUT_POST, 'd_pnsdl', FILTER_SANITIZE_STRING);
    $d_ensdl = filter_input(INPUT_POST, 'd_ensdl', FILTER_SANITIZE_STRING);
    $d_pnsdlekyc = filter_input(INPUT_POST, 'd_pnsdlekyc', FILTER_SANITIZE_STRING);
    $d_ensdlekyc = filter_input(INPUT_POST, 'd_ensdlekyc', FILTER_SANITIZE_STRING);
    $sd_pnsdl = filter_input(INPUT_POST, 'sd_pnsdl', FILTER_SANITIZE_STRING);
    $sd_ensdl = filter_input(INPUT_POST, 'sd_ensdl', FILTER_SANITIZE_STRING);
    $sd_pnsdlekyc = filter_input(INPUT_POST, 'sd_pnsdlekyc', FILTER_SANITIZE_STRING);
    $sd_ensdlekyc = filter_input(INPUT_POST, 'sd_ensdlekyc', FILTER_SANITIZE_STRING);
    $weburl = filter_input(INPUT_POST, 'weburl', FILTER_SANITIZE_STRING);
$root_directory_path = filter_input(INPUT_POST, 'root_directory_path', FILTER_SANITIZE_STRING);
    $root_directory_url = filter_input(INPUT_POST, 'root_directory_url', FILTER_SANITIZE_STRING);
    $oauthclient = json_encode([
        'clientid' => filter_input(INPUT_POST, 'clientid', FILTER_SANITIZE_STRING),
        'clientsecret' => filter_input(INPUT_POST, 'clientsecret', FILTER_SANITIZE_STRING),
        'authorised_redirect' => filter_input(INPUT_POST, 'authorised_redirect', FILTER_SANITIZE_STRING)
    ]);
    
    $mailjson = json_encode([
        'emailid' => filter_input(INPUT_POST, 'emailid', FILTER_SANITIZE_STRING),
        'apppassword' => filter_input(INPUT_POST, 'apppassword', FILTER_SANITIZE_STRING),
        'host' => filter_input(INPUT_POST, 'host', FILTER_SANITIZE_STRING),
        'port' => filter_input(INPUT_POST, 'port', FILTER_SANITIZE_STRING)
    ]);
    
    $ekycnsdljson = json_encode([
        'ekycclientid' => filter_input(INPUT_POST, 'ekycclientid', FILTER_SANITIZE_STRING),
        'ekycclientsecret' => filter_input(INPUT_POST, 'ekycclientsecret', FILTER_SANITIZE_STRING),
        'apicallurl' => filter_input(INPUT_POST, 'apicallurl', FILTER_SANITIZE_STRING)
    ]);
    
    
    $color_JSON = json_encode([
        'main_color' => filter_input(INPUT_POST, 'main_color', FILTER_SANITIZE_STRING),
        'supportive_color' => filter_input(INPUT_POST, 'supportive_color', FILTER_SANITIZE_STRING),
        'bg_color' => filter_input(INPUT_POST, 'bg_color', FILTER_SANITIZE_STRING),
        'textcolor2' => filter_input(INPUT_POST, 'textcolor2', FILTER_SANITIZE_STRING),
        'navlinkcolor' => filter_input(INPUT_POST, 'navlinkcolor', FILTER_SANITIZE_STRING)
    ]);
    
    $allowed_extensions = array("jpg","jpeg","png","gif");    
    $logo_ext = strtolower(pathinfo($_FILES['weblogo']['name'], PATHINFO_EXTENSION));
    $piclogo_encode = '';

    if ($_FILES['weblogo']['name'] && in_array($logo_ext, $allowed_extensions)) {
        $piclogo_encode = 'data:image/' . $logo_ext . ';base64,' . base64_encode(file_get_contents($_FILES['weblogo']['tmp_name']));
    }

    if (empty($_FILES['weblogo']['name'])) {
        $weblogo = $usrrow['weblogo'];   
    } else {
        $weblogo = $piclogo_encode;       
    }

    $sql = "UPDATE `settings` SET 
                ekycnsdljson = :ekycnsdljson, 
                mailjson = :mailjson, 
                oauthclient = :oauthclient, 
                pantype = :pantype, 
                weburl = :weburl, 
                sd_ensdl = :sd_ensdl, 
                sd_pnsdl = :sd_pnsdl, 
                supperdistributor = :supperdistributor, 
                d_ensdl = :d_ensdl, 
                d_pnsdl = :d_pnsdl, 
                distributor = :distributor, 
                r_ensdl = :r_ensdl, 
                r_pnsdl = :r_pnsdl, 
                retailer = :retailer, 
                timings = :timings, 
                address3 = :address3, 
                address2 = :address2, 
                address1 = :address1, 
                webmob2 = :webmob2, 
                webmob1 = :webmob1, 
                webemail = :webemail, 
                webnote = :webnote, 
                webtag = :webtag, 
                copyright = :copyright, 
                webname = :webname, 
                color_json = :color_json,
                weblogo = :weblogo,
                r_pnsdlekyc = :r_pnsdlekyc,
                r_ensdlekyc = :r_ensdlekyc,
                d_pnsdlekyc = :d_pnsdlekyc,
                d_ensdlekyc = :d_ensdlekyc,
                sd_pnsdlekyc = :sd_pnsdlekyc,
                root_directory_path = :root_directory_path,
                root_directory_url = :root_directory_url,
                sd_ensdlekyc = :sd_ensdlekyc
            WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":ekycnsdljson", $ekycnsdljson);
    $stmt->bindParam(":mailjson", $mailjson);
    $stmt->bindParam(":oauthclient", $oauthclient);
    $stmt->bindParam(":pantype", $pantype);
    $stmt->bindParam(":weburl", $weburl);
    $stmt->bindParam(":sd_ensdl", $sd_ensdl);
    $stmt->bindParam(":sd_pnsdl", $sd_pnsdl);
    $stmt->bindParam(":supperdistributor", $supperdistributor);
    $stmt->bindParam(":d_ensdl", $d_ensdl);
    $stmt->bindParam(":d_pnsdl", $d_pnsdl);
    $stmt->bindParam(":distributor", $distributor);
    $stmt->bindParam(":r_ensdl", $r_ensdl);
    $stmt->bindParam(":r_pnsdl", $r_pnsdl);
    $stmt->bindParam(":retailer", $retailer);
    $stmt->bindParam(":timings", $timings);
    $stmt->bindParam(":address3", $_POST['address3']);
    $stmt->bindParam(":address2", $_POST['address2']);
    $stmt->bindParam(":address1", $address1);
    $stmt->bindParam(":webmob2", $_POST['webmob2']);
    $stmt->bindParam(":webmob1", $webmob1);
    $stmt->bindParam(":webemail", $webemail);
    $stmt->bindParam(":webnote", $webnote);
    $stmt->bindParam(":webtag", $webtag);
    $stmt->bindParam(":copyright", $copyright);
    $stmt->bindParam(":webname", $webname);
    $stmt->bindParam(":color_json", $color_JSON);
    $stmt->bindParam(":weblogo", $weblogo);
    $stmt->bindParam(":r_pnsdlekyc", $r_pnsdlekyc);
    $stmt->bindParam(":r_ensdlekyc", $r_ensdlekyc);
    $stmt->bindParam(":d_pnsdlekyc", $d_pnsdlekyc);
    $stmt->bindParam(":d_ensdlekyc", $d_ensdlekyc);
    $stmt->bindParam(":sd_pnsdlekyc", $sd_pnsdlekyc);
    $stmt->bindParam(":root_directory_path", $root_directory_path);
    $stmt->bindParam(":root_directory_url", $root_directory_url);
    $stmt->bindParam(":sd_ensdlekyc", $sd_ensdlekyc);
    $stmt->bindParam(":id", $usrrow['id']);

    if ($stmt->execute()) {
        $success = 1;
    } else {
        $invalid = 1;
    }
} else {
    $invalid = 0;
    $success = 0;
}

?>  

<?php if (isset($success) && $success == 1) { ?>
    <div class="alert alert-success" role="alert">
        <strong><?php echo strtoupper($webname); ?>!</strong> Successfully Updated!
    </div>
    <script> setTimeout( function(){ window.location = "" },1000); </script>
<?php } ?>

<?php if (isset($invalid) && $invalid == 1) { ?>
    <div class="alert alert-danger" role="alert">Data Not Inserted!</div>
<?php } ?>

<div class="card-body">
                            <form class="user" action="" method="POST" enctype="multipart/form-data">

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                   <label>Website Name</label> 
                    <input required="required" type="text" class="form-control"  placeholder="Website Name" name="webname" value="<?php echo $usrrow['webname'];?>" >
                  </div>
                  <div class="col-sm-6">
                    <label>Copyright</label> 
                      <input required="required" type="text" class="form-control" name="copyright" value="<?php echo $usrrow['copyright'];?>" placeholder="Copyright Name" >
                  </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <label>Website Tags</label> 
                    <textarea required="required" type="text" name="webtag" class="form-control"  placeholder="Website Tags - To improve Google search"><?php echo $usrrow['webtag'];?></textarea>
                    </div>
                  <div class="col-sm-6">
                    <label>Website About</label> 
                    <textarea required="required" type="text" class="form-control" placeholder="Website About" name="webnote"><?php echo $usrrow['webnote'];?></textarea>
                  </div>
                
                </div>
                

                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Email ID</label> 
                      <input required="required" type="text" class="form-control" value="<?php echo $usrrow['webemail'];?>" placeholder="Email ID" name="webemail">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Mobile Number 1</label> 
                      <input required="required" type="text" class="form-control" placeholder="Mobile Number 1" name="webmob1" value="<?php echo $usrrow['webmob1'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3  mb-3 mb-sm-0">
                    <label>Mobile Number 2</label> 
                      <input type="text" class="form-control" placeholder="Mobile Number 1" name="webmob2" value="<?php echo $usrrow['webmob2'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3  mb-3 mb-sm-0">
                    <label>Timings</label> 
                      <input required type="text" class="form-control" placeholder="Timings" name="timings" value="<?php echo $usrrow['timings'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                </div>
                           
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Address Line 1</label> 
                      <textarea required="required" type="text" class="form-control" placeholder="Address 1" name="address1" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"><?php echo $usrrow['address1'];?></textarea>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Address Line 2</label> 
                      <textarea type="text" class="form-control" placeholder="Address 2" name="address2" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"><?php echo $usrrow['address2'];?></textarea>
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Address Line 3</label> 
                      <textarea type="text" class="form-control" placeholder="Address 3" name="address3" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"><?php echo $usrrow['address3'];?></textarea>
                  </div>
			
            
      <div class="col-12 mb-3 mb-sm-0 mt-3">
      <label>Select Provide PAN Service Type</label> 
      <select name="pantype" id="pantype" class="form-control" required>
        <option value="">Select Service</option>   
        <option value="NSDL e-KYC Service" <?php if ($usrrow['pantype'] == 'NSDL e-KYC Service') echo 'selected'; ?>>NSDL e-KYC Service</option>
        <option value="NSDL PAAM Services" <?php if ($usrrow['pantype'] == 'NSDL PAAM Services') echo 'selected'; ?>>NSDL PAAM Services</option>
        <option value="Both Service Active" <?php if ($usrrow['pantype'] == 'Both Service Active') echo 'selected'; ?>>Both Service Active</option>
       </select>
       </div>
       </div>
           <br>
			  <label>Retailer Registration Rate:</label> 
               <hr>
                <div class="form-group row">
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Retailer ID Rate</label> 
                      <input required="required" type="text" class="form-control" placeholder="Retailer ID Rate" name="retailer" value="<?php echo $usrrow['retailer'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Retailer P-PAAM Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Retailer P-NSDL Rate" name="r_pnsdl" value="<?php echo $usrrow['r_pnsdl'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Retailer E-PAAM Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Retailer E-NSDL Rate" name="r_ensdl" value="<?php echo $usrrow['r_ensdl'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Retailer P-NSDL eKYC Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Retailer P-NSDL eKYC Rate" name="r_pnsdlekyc" value="<?php echo $usrrow['r_pnsdlekyc'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Retailer E-NSDL eKYC Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Retailer E-NSDL eKYC Rate" name="r_ensdlekyc" value="<?php echo $usrrow['r_ensdlekyc'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
				</div>	
               <hr>
			  <label>Distributor Registration Rate:</label> 
			  <hr>
                <div class="form-group row">
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Distributor ID Rate</label> 
                      <input required="required" type="number" class="form-control" placeholder="Distributor ID Rate" name="distributor" value="<?php echo $usrrow['distributor'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Distributor P-PAAM Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Distributor P-NSDL Rate" name="d_pnsdl" value="<?php echo $usrrow['d_pnsdl'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Distributor E-PAAM Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Distributor E-NSDL Rate" name="d_ensdl" value="<?php echo $usrrow['d_ensdl'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Distributor P-NSDL eKYC Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Distributor P-NSDL eKYC Rate" name="d_pnsdlekyc" value="<?php echo $usrrow['d_pnsdlekyc'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Distributor E-NSDL eKYC Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Distributor E-NSDL eKYC Rate" name="d_ensdlekyc" value="<?php echo $usrrow['d_ensdlekyc'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
				</div>		
               <hr>
			  <label>Super Distributor Registration Rate:</label> 
			  <hr>
                <div class="form-group row">
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Super Distributor ID Rate</label> 
                      <input required="required" type="number" class="form-control" placeholder="Super Distributor ID Rate" name="supperdistributor" value="<?php echo $usrrow['supperdistributor'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Super Distributor P-PAAM </label> 
                      <input type="number" required="required"  class="form-control" placeholder="Super Distributor P-NSDL Rate" name="sd_pnsdl" value="<?php echo $usrrow['sd_pnsdl'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-2 mb-3 mb-sm-0">
                    <label>Super Distributor E-PAAM </label> 
                      <input type="number" required="required"  class="form-control" placeholder="Super Distributor E-NSDL Rate" name="sd_ensdl" value="<?php echo $usrrow['sd_ensdl'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Super Distributor P-NSDL eKYC Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Super Distributor P-NSDL eKYC Rate" name="sd_pnsdlekyc" value="<?php echo $usrrow['sd_pnsdlekyc'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Super Distributor E-NSDL eKYC Rate</label> 
                      <input type="number" required="required"  class="form-control" placeholder="Super Distributor E-NSDL eKYC Rate" name="sd_ensdlekyc" value="<?php echo $usrrow['sd_ensdlekyc'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
				</div>	
               <hr>
              <?php
$oauth_objc = json_decode($usrrow['oauthclient']);
?> 
			  <label>OAuth Client ID Credentials: <a href='https://codinghelp.in/portal-login-with-google-account-using-php/' target="_blank">https://console.cloud.google.com/projectcreate</a></label> 
			  <p>If you want to log in with Gmail ID then you will have to fill these details.</p>
               <hr>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Client ID</label> 
                      <input required="required" type="text" class="form-control" placeholder="Client ID" name="clientid" value="<?php echo $oauth_objc->{'clientid'};?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Client secret</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Client secret" name="clientsecret" value="<?php echo $oauth_objc->{'clientsecret'};?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Authorised redirect URIs</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Authorised redirect URIs" name="authorised_redirect" value="<?php echo $oauth_objc->{'authorised_redirect'};?>">
                  </div>
				</div>
				
<?php
$mailjson_objc = json_decode($usrrow['mailjson']);
?> 
			  <label>Email Send with Gmail Account: <a href='https://codinghelp.in/how-to-send-email-using-php-with-php-mailer-php-send-email-full-step-by-step/' target="_blank">https://myaccount.google.com/apppasswords</a></label> 
			  <p>If you want to send registration, login and other email notification, then enter the details in the given field.</p>
               <hr>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Gmail Address</label> 
                      <input required="required" type="text" class="form-control" placeholder="Enter Email Address ex. xyz@gmail.com" name="emailid" value="<?php echo $mailjson_objc->{'emailid'};?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Gmail Password(App Password)</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Enter Email Access Password" name="apppassword" value="<?php echo $mailjson_objc->{'apppassword'};?>">
                  </div>
                  <div class="col-sm-2 mb-2 mb-sm-0">
                    <label>Host</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Enter Host Name" name="host" value="<?php if($mailjson_objc->{'host'}){ echo $mailjson_objc->{'host'}; }else{ echo "smtp.gmail.com";}?>">
                  </div>
                  <div class="col-sm-2 mb-2 mb-sm-0">
                    <label>Port</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Enter Port Code" name="port" value="<?php if($mailjson_objc->{'port'}){ echo $mailjson_objc->{'port'}; }else{ echo "465";}?>">
                  </div>
                  <span>You can also try through hosting mail(Optional)</span>
				</div>	

<?php
$ekycnsdljson_objc = json_decode($usrrow['ekycnsdljson']);
?> 
			  <label>eKYC NSDL Api: <a href='https://apnapancenter.com/' target="_blank">assisted-service.egov-nsdl.com</a></label> 
			  <p>If you want to apply for a new PAN card through OTP or biometric or apply for PAN card correction form.</p>
               <hr>
                <div class="form-group row">
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Client ID</label> 
                      <input required="required" type="text" class="form-control" placeholder="Client ID" name="ekycclientid" value="<?php echo $ekycnsdljson_objc->{'ekycclientid'};?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Client secret</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Client secret" name="ekycclientsecret" value="<?php echo $ekycnsdljson_objc->{'ekycclientsecret'};?>">
                  </div>
                  <div class="col-sm-4 mb-3 mb-sm-0">
                    <label>Api Call URL</label> 
                      <input type="text" required="required"  class="form-control" placeholder="Api Call URL" name="apicallurl" value="<?php echo $ekycnsdljson_objc->{'apicallurl'};?>">
                  </div>
				</div>				
<?php
$color_obj = json_decode($usrrow['color_json']);
?>	
<style>
.form-control {
    padding: 4px;
}    
</style>
	<div class="form-group row">
 <div class="col-sm-3 mb-2 mb-sm-0">
                    <label>Main Color</label> 
                      <input required="required" type="color" class="form-control"  placeholder="Main Color"  name="main_color" value="<?php echo $color_obj->{'main_color'};?>">
</div>
<div class="col-sm-3 mb-2 mb-sm-0">
                    <label>Nav Header Bg</label> 
                      <input required="required" type="color" class="form-control"  placeholder="Background Color"  name="bg_color" value="<?php echo $color_obj->{'bg_color'};?>">
</div>
<div class="col-sm-3 mb-2 mb-sm-0">
                    <label>Text Color</label> 
                      <input required="required" type="color" class="form-control"  placeholder="Text Color"  name="supportive_color" value="<?php echo $color_obj->{'supportive_color'};?>">
</div>	
<div class="col-sm-3 mb-2 mb-sm-0">
                    <label>Text Color 2</label> 
                      <input required="required" type="color" class="form-control"  placeholder="Text Color 2"  name="textcolor2" value="<?php echo $color_obj->{'textcolor2'};?>">
</div>
<div class="col-sm-3 mb-2 mb-sm-0">
                    <label>Nav Link Active Color</label> 
                      <input required="required" type="color" class="form-control"  placeholder="Nav Link Active Color"  name="navlinkcolor" value="<?php echo $color_obj->{'navlinkcolor'};?>">
</div>
 <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Website Url  ( example.com ) </label> 
                      <input required="required" type="text" class="form-control"  placeholder="Website Url example.com"  name="weburl" value="<?php if($usrrow['weburl']==true){ echo $usrrow['weburl']; }else{ echo $_SERVER['HTTP_HOST']; }?>">
</div>	
<div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Document Upload Directory</label> 
                      <input required="required" type="text" class="form-control"  placeholder="Document Upload Directory"  name="root_directory_path" value="<?php
$document_root = __DIR__."/../pan_docs_directory/";
$real_path = realpath($document_root);

if($usrrow['root_directory_path']==true){
    echo $usrrow['root_directory_path'];
}else{
    if($real_path !== false){
        echo $real_path . '/';
    }else{
        echo "Directory does not exist: " . $document_root;
    }
}
?>">

</div>
 <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Document Secure Access URL</label> 
                      <input required="required" type="text" class="form-control"  placeholder="Document Secure Access URL"  name="root_directory_url" value="<?php
if($usrrow['root_directory_url']==true){
    echo $usrrow['root_directory_url'];
}else{
    echo $socket. $_SERVER['SERVER_NAME'] . "/secure/";
}
?>">

</div>
<div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Website Logo</label> 
                      <input type="file" class="form-control" accept="image/*"  name="weblogo">
</div>	
       <div class="col-sm-3">
	   <label>Update</label> 
        <button class="btn btn-primary bg-primary text-white btn-block" name="update" type="submit">Submit</button>
       </div>
	   </div>
	  </form> 
	   </div>
            
 <script>
        // Wait for the DOM to load
        document.addEventListener('DOMContentLoaded', function () {
            // Select the input using its name attribute
            const colorInput = document.querySelector('input[name="main_color"]');
            const sidebar = document.querySelector('.app-sidebar');
            const navLinkColorInput = document.querySelector('input[name="navlinkcolor"]');
            const navLink = document.querySelector('.app-menu__item.active');

            // Update the sidebar's background color and brand link with the initial value
            sidebar.style.backgroundColor = colorInput.value;

            // Update the nav link's background color with the initial value
            navLink.style.backgroundColor = navLinkColorInput.value;

            // Event listener for the sidebar and brand link color input
            colorInput.addEventListener('input', function () {
                // Get the selected color
                const selectedColor = colorInput.value;

                // Update the sidebar's background color and brand link
                sidebar.style.backgroundColor = selectedColor;
            });

            // Event listener for the nav link color input
            navLinkColorInput.addEventListener('input', function () {
                // Get the selected nav link color
                const selectedNavLinkColor = navLinkColorInput.value;

                // Update the nav link's background color
                navLink.style.backgroundColor = selectedNavLinkColor;
            });
        });
    </script>    
<?php 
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
