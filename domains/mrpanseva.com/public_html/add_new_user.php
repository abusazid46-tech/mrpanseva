<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php'); ?>

    <?php include('includes/sidebar.php'); ?>

<?php if($userdata['usertype']=="mainadmin" || $userdata['usertype']=="wluser"|| $userdata['usertype']=="supdistributor" || $userdata['usertype']=="distributor"){?> 
<?php
/*error_reporting(E_ALL);
ini_set('display_errors',1);*/
if (isset($_POST['register'])) {
    $invalid = 0;
    $success = 0;
    $coupon = 0;

    try {
        // Ensure required fields are present
        $requiredFields = [
            'username', 'owner_name', 'address', 'pin_code', 'mobile_no',
            'email_id', 'state', 'shop_name', 'uid_no', 'pan_no',
            'usertype', 'p_nsdl', 'e_nsdl', 'dob', 'gender'
        ];

        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                $invalid = 1;
                break;
            }
        }

        if ($invalid === 0) {
            // Sanitize input values
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $owner_name = filter_var($_POST['owner_name'], FILTER_SANITIZE_STRING);
            $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
            $pin_code = filter_var($_POST['pin_code'], FILTER_SANITIZE_NUMBER_INT);
            $mobile_no = filter_var($_POST['mobile_no'], FILTER_SANITIZE_NUMBER_INT);
            $email_id = filter_var($_POST['email_id'], FILTER_SANITIZE_EMAIL);
            $state = filter_var($_POST['state'], FILTER_SANITIZE_NUMBER_INT);
            $shop_name = filter_var($_POST['shop_name'], FILTER_SANITIZE_STRING);
            $uid_no = filter_var($_POST['uid_no'], FILTER_SANITIZE_STRING);
            $pan_no = filter_var($_POST['pan_no'], FILTER_SANITIZE_STRING);
            $usertype = filter_var($_POST['usertype'], FILTER_SANITIZE_STRING);
            $p_nsdl = filter_var($_POST['p_nsdl'], FILTER_SANITIZE_STRING);
            $e_nsdl = filter_var($_POST['e_nsdl'], FILTER_SANITIZE_STRING);
            $pnsdlekyc = filter_var($_POST['pnsdlekyc'], FILTER_SANITIZE_STRING);
            $ensdlekyc = filter_var($_POST['ensdlekyc'], FILTER_SANITIZE_STRING);
            $dob = filter_var($_POST['dob'], FILTER_SANITIZE_STRING);
            $gender = filter_var($_POST['gender'], FILTER_SANITIZE_STRING);

            // Check for existing records
            $stmt = $conn->prepare("SELECT COUNT(*) FROM loginusers WHERE username = ?");
            $stmt->execute([$username]);
            $usernameCount = $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM loginusers WHERE mobile_no = ?");
            $stmt->execute([$mobile_no]);
            $mobileCount = $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM loginusers WHERE email_id = ?");
            $stmt->execute([$email_id]);
            $emailCount = $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM loginusers WHERE pan_no = ?");
            $stmt->execute([$pan_no]);
            $panCount = $stmt->fetchColumn();

            $stmt = $conn->prepare("SELECT COUNT(*) FROM loginusers WHERE uid_no = ?");
            $stmt->execute([$uid_no]);
            $uidCount = $stmt->fetchColumn();

            if ($p_nsdl > $userdata['p_nsdl'] && $e_nsdl > $userdata['e_nsdl']) {
                if ($usernameCount == 0 && $mobileCount == 0 && $emailCount == 0 && $panCount == 0 && $uidCount == 0 && !empty($usertype)) {
                    $hash = password_hash($username, PASSWORD_DEFAULT);

                    if ($userdata['usertype'] == "distributor") {
                    $usertype = ($usertype == "retailer") ? $usertype : "";
                } elseif ($userdata['usertype'] == "supdistributor") {
                    $usertype = ($usertype == "retailer" || $usertype == "distributor") ? $usertype : "";
                } elseif ($userdata['usertype'] == "mainadmin") {
                    $usertype = ($usertype == "retailer" || $usertype == "distributor" || $usertype == "supdistributor") ? $usertype : "";
                }elseif ($userdata['usertype'] == "wluser") {
                    $usertype = ($usertype == "retailer" || $usertype == "distributor" || $usertype == "supdistributor") ? $usertype : "";
                }
                    
                   // Check if any of the variables are empty or not set
if (empty($p_nsdl) || empty($e_nsdl) || empty($pnsdlekyc) || empty($ensdlekyc)) {
    // Set default values based on usertype
    switch ($usertype) {
        case "retailer":
            $p_nsdl = !empty($p_nsdl) ? $p_nsdl : $mw_data['r_pnsdl'];
            $e_nsdl = !empty($e_nsdl) ? $e_nsdl : $mw_data['r_ensdl'];
            $pnsdlekyc = !empty($pnsdlekyc) ? $pnsdlekyc : $mw_data['r_pnsdlekyc'];
            $ensdlekyc = !empty($ensdlekyc) ? $ensdlekyc : $mw_data['r_ensdlekyc'];
            break;
        case "distributor":
            $p_nsdl = !empty($p_nsdl) ? $p_nsdl : $mw_data['d_pnsdl'];
            $e_nsdl = !empty($e_nsdl) ? $e_nsdl : $mw_data['d_ensdl'];
            $pnsdlekyc = !empty($pnsdlekyc) ? $pnsdlekyc : $mw_data['d_pnsdlekyc'];
            $ensdlekyc = !empty($ensdlekyc) ? $ensdlekyc : $mw_data['d_ensdlekyc'];
            break;
        case "supdistributor":
            $p_nsdl = !empty($p_nsdl) ? $p_nsdl : $mw_data['sd_pnsdl'];
            $e_nsdl = !empty($e_nsdl) ? $e_nsdl : $mw_data['sd_ensdl'];
            $pnsdlekyc = !empty($pnsdlekyc) ? $pnsdlekyc : $mw_data['sd_pnsdlekyc'];
            $ensdlekyc = !empty($ensdlekyc) ? $ensdlekyc : $mw_data['sd_ensdlekyc'];
            break;
        default:
            $p_nsdl = !empty($p_nsdl) ? $p_nsdl : '107';
            $e_nsdl = !empty($e_nsdl) ? $e_nsdl : '72';
            $pnsdlekyc = !empty($pnsdlekyc) ? $pnsdlekyc : '107';
            $ensdlekyc = !empty($ensdlekyc) ? $ensdlekyc : '72';
            break;
    }
}

                    $status = "approved";
                    $datetime = date("Y-m-d H:i:s");
                    $web_url = $_SERVER['HTTP_HOST'];

                    $sql = "INSERT INTO `loginusers`(`web_url`,`balance`,`username`, `password`, `owner_name`, `shop_name`, `mobile_no`, `email_id`, `pan_no`, `uid_no`, `address`, `state`, `pin_code`, `usertype`, `createby`, `p_nsdl`, `e_nsdl`, `pnsdlekyc`, `ensdlekyc`, `dob`, `gender`, `date_time`, `status`)
                            VALUES (:web_url, :balance,:username, :password, :owner_name, :shop_name, :mobile_no, :email_id, :pan_no, :uid_no, :address, :state, :pin_code, :usertype, :createby, :p_nsdl, :e_nsdl, :pnsdlekyc, :ensdlekyc, :dob, :gender, :date_time, :status)";
                    $stmt = $conn->prepare($sql);
                    $balance = '0';
                    $stmt->bindParam(":web_url", $web_url);
                    $stmt->bindParam(":balance", $balance);
                    $stmt->bindParam(":username", $username);
                    $stmt->bindParam(":password", $hash);
                    $stmt->bindParam(":owner_name", $owner_name);
                    $stmt->bindParam(":shop_name", $shop_name);
                    $stmt->bindParam(":mobile_no", $mobile_no);
                    $stmt->bindParam(":email_id", $email_id);
                    $stmt->bindParam(":pan_no", $pan_no);
                    $stmt->bindParam(":uid_no", $uid_no);
                    $stmt->bindParam(":address", $address);
                    $stmt->bindParam(":state", $state);
                    $stmt->bindParam(":pin_code", $pin_code);
                    $stmt->bindParam(":usertype", $usertype);
                    $stmt->bindParam(":createby", $userdata['username']);
                    $stmt->bindParam(":p_nsdl", $p_nsdl);
                    $stmt->bindParam(":e_nsdl", $e_nsdl);
                    $stmt->bindParam(":pnsdlekyc", $pnsdlekyc);
                    $stmt->bindParam(":ensdlekyc", $ensdlekyc);
                    $stmt->bindParam(":dob", $dob);
                    $stmt->bindParam(":gender", $gender);
                    $stmt->bindParam(":date_time", $datetime);
                    $stmt->bindParam(":status", $status);

                    if ($stmt->execute()) {
                        $id = $conn->lastInsertId();
                        // UTI coupon prices for the new user (blank = default); a non-admin can't price below their own.
                        require_once('./includes/apikeys.php');
                        require_once('./includes/uti.php');
                        $utiVals = [];
                        foreach ([1, 2] as $ut) {
                            $uv = trim($_POST['uti_rate_' . $ut] ?? '');
                            $okv = $uv !== '' && is_numeric($uv) && $uv >= 0
                                && (strtolower($userdata['usertype']) === 'mainadmin' || $uv >= uti_rate($ut, $userdata));
                            $utiVals[$ut] = $okv ? $uv : null;
                        }
                        try {
                            $conn->prepare("UPDATE loginusers SET uti_rate_1 = ?, uti_rate_2 = ? WHERE id = ?")->execute([$utiVals[1], $utiVals[2], $id]);
                        } catch (Exception $e) {
                            // uti_rate columns are added by the Database Migration page
                        }
                        // Send email notification
                        // Send SMS notification
                        // Update status if necessary
                        $success = 1;
						 $usernames = $username;
                       include('mailer.php');
                         $api_url = "https://sms.2cfast.in/send-message";
$api_key = "JimjlJAFI8G5iwfQ004fL1uSASL4hZ";
$sender = "919851219292"; // Your WhatsApp-enabled number
$number = "91".$mobile_no; // Recipient's number
$message = "*[PAN SERVICE ]*.\n\nDear User,\nYour Account Created Successfully.\n\nUser ID : ".$usernames."\nPassword : ".$usernames."\n\nLogin Url - https://" . $_SERVER['SERVER_NAME'] . "/login \n\nNote : Do not share your credentials with anyone.";

$query = http_build_query(array(
    "api_key" => $api_key,
    "sender" => $sender,
    "number" => $number,
    "message" => $message
));

$url = $api_url . "?" . $query;

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "GET",
));

$response = curl_exec($curl);
curl_close($curl);
                    }
                } else {
                    // Display which fields already exist
                    if ($usernameCount > 0) $inalready = "Username already exists.";
                    if ($mobileCount > 0) $inalready = "Mobile Number already exists.";
                    if ($emailCount > 0) $inalready = "Email ID already exists.";
                    if ($panCount > 0) $inalready = "PAN Number already exists.";
                    if ($uidCount > 0) $inalready = "UID Number already exists.";
                }
            } else {
                $coupon = 1;
            }
        } else {
            $invalid = 1;
        }
    } catch (PDOException $e) {
        // Log the error instead of echoing
        error_log("Connection failed: " . $e->getMessage());
    }
}
?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <?php include('includes/pagetitle.php'); ?>

        <!-- Main content -->
        <main class="app-content">
            <div class="container-fluid">
                <!-- Info boxes -->
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">

                <?php if($success==1){ echo '<div class="alert alert-success" role="alert"><strong>'.strtoupper($usertype).'!</strong> Successfully Create!, Your User is '.$username.'</div>';} ?>
				<?php if($invalid==1){ echo '<div class="alert alert-danger" role="alert">Invalid Or Data Already Exist!</div>';} ?>
				<?php if($inalready==true){ echo '<div class="alert alert-danger" role="alert">'.$inalready.'</div>';} ?>
				<?php if($coupon==1){ echo '<div class="alert alert-danger" role="alert">Invalid NSDL Rate!</div>';} ?>
			
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-user"></i>  &nbsp;Add New User</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="owner_name">Full Name</label>
                                            <input type="text" class="form-control" id="owner_name" value="<?php echo $_POST['owner_name']; ?>" name="owner_name"
                                                   placeholder="Enter full name" required onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="dob">Date of Birth</label>
                                            <input type="date" class="form-control" id="dob" value="<?php echo $_POST['dob']; ?>" name="dob" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" id="gender" name="gender" required>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="mobile_no">Contact Number</label>
                                            <input type="tel" class="form-control" id="mobile_no"
                                                   name="mobile_no" onkeyup="myUSER(this.value)" placeholder="Enter contact number" value="<?php echo $_POST['mobile_no']; ?>" maxlength="10" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="email_id">Email Address</label>
                                            <input type="email" class="form-control" id="email_id" name="email_id"
                                                   placeholder="Enter Email Address" value="<?php echo $_POST['email_id']; ?>" required>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="address">Address</label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                   placeholder="Enter address" value="<?php echo $_POST['address']; ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="state">State</label>
<select class="form-control select" placeholder="State" name="state" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required >
    <option value="">--Select State--</option>
    <option value="1">ANDAMAN AND NICOBAR ISLANDS</option>
    <option value="2">ANDHRA PRADESH</option>
    <option value="3">ARUNACHAL PRADESH</option>
    <option value="4">ASSAM</option>
    <option value="5">BIHAR</option>
    <option value="6">CHANDIGARH</option>
    <option value="33">CHHATTISGARH</option>
    <option value="7">DADRA AND NAGAR HAVELI</option>
    <option value="8">DAMAN AND DIU</option>
    <option value="9">DELHI</option>
    <option value="10">GOA</option>
    <option value="11">GUJARAT</option>
    <option value="12">HARYANA</option>
    <option value="13">HIMACHAL PRADESH</option>
    <option value="14">JAMMU AND KASHMIR</option>
    <option value="35">JHARKHAND</option>
    <option value="15">KARNATAKA</option>
    <option value="16">KERALA</option>
    <option value="17">LAKSHADWEEP</option>
    <option value="18">MADHYA PRADESH</option>
    <option value="19">MAHARASHTRA</option>
    <option value="20">MANIPUR</option>
    <option value="21">MEGHALAYA</option>
    <option value="22">MIZORAM</option>
    <option value="23">NAGALAND</option>
    <option value="24">ODISHA</option>
    <option value="99">OTHER</option>
    <option value="25">PONDICHERRY</option>
    <option value="26">PUNJAB</option>
    <option value="27">RAJASTHAN</option>
    <option value="28">SIKKIM</option>
    <option value="29">TAMILNADU</option>
    <option value="36">TELANGANA</option>
    <option value="30">TRIPURA</option>
    <option value="31">UTTAR PRADESH</option>
    <option value="34">UTTARAKHAND</option>
    <option value="32">WEST BENGAL</option>
</select>
                                        </div>
                                    </div>
                                    <!-- Visit codeastro.com for more projects -->

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="postcode">PIN Code</label>
                                            <input type="text" class="form-control" id="pin_code" name="pin_code"
                                                   placeholder="Enter PIN Code" value="<?php echo $_POST['pin_code']; ?>" maxlength="6" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="shop_name">Centre Name</label>
                                            <input type="text" class="form-control" id="shop_name" name="shop_name"
                                                   placeholder="Enter Centre Name" value="<?php echo $_POST['shop_name']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="uid_no">Aadhar</label>
                                            <input type="text" class="form-control" id="uid_no" name="uid_no"
                                                   placeholder="Enter Aadhar Number" maxlength="12" value="<?php echo $_POST['uid_no']; ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="pan_no">PAN</label>
                                            <input type="text" class="form-control" id="pan_no" name="pan_no"
                                                   placeholder="Enter PAN Number" value="<?php echo $_POST['pan_no']; ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                    
        <div class="col-sm-2">
        <label for="username">Username</label>
        <input required="required" type="text" class="form-control" autocomplete="off" value="<?php echo $_POST['username']; ?>" placeholder="Auto Generate"  name="username" id="username" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
        </div>    
                                    <div class="col-sm-2">
                                        <label for="usertype">Account Type</label>
        <select class="form-control" id="usertype" name="usertype" required>
                                           <option value="">Select</option>
<?php if($userdata['usertype']=="mainadmin"){ ?>		
		<option value="retailer">Retailer</option>
		<option value="distributor">Distributor</option>
		<option value="supdistributor">Supper Distributor</option>
<?php }?>
<?php if($userdata['usertype']=="wluser"){ ?>		
		<option value="retailer">Retailer</option>
		<option value="distributor">Distributor</option>
		<option value="supdistributor">Supper Distributor</option>
<?php }?>
<?php if($userdata['usertype']=="supdistributor"){ ?>		
		<option value="retailer">Retailer</option>
		<option value="distributor">Distributor</option>
<?php }?>
<?php if($userdata['usertype']=="distributor"){ ?>		
		<option value="retailer">Retailer</option>
<?php }?>		
		
		</select>
                                    </div>
        <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL PAAM Services") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
        <div class="col-sm-2">
        <label for="p_nsdl">P-NSDL  ( <?php echo $userdata['p_nsdl'];?> +)</label>
        <input required="required" type="text" class="form-control" value="107" placeholder="P-NSDL Rate"  name="p_nsdl" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
         <div class="col-sm-2">
        <label for="e_nsdl">E-NSDL  ( <?php echo $userdata['e_nsdl'];?> +)</label>
        <input required="required" type="text" class="form-control" value="72" placeholder="E-NSDL Rate"  name="e_nsdl" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
        <?php
    }
    ?>
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
        <div class="col-sm-2">
        <label for="pnsdlekyc">P-eKYC  ( <?php echo $userdata['pnsdlekyc'];?> +)</label>
        <input required="required" type="text" class="form-control" value="107" placeholder="P-eKYC Rate"  name="pnsdlekyc" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
         <div class="col-sm-2">
        <label for="ensdlekyc">E-eKYC  ( <?php echo $userdata['ensdlekyc'];?> +)</label>
        <input required="required" type="text" class="form-control" value="72" placeholder="E-eKYC Rate"  name="ensdlekyc" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
        <?php
    }
    ?>
        <?php require_once('./includes/apikeys.php'); require_once('./includes/uti.php'); ?>
        <div class="col-sm-2">
        <label for="uti_rate_1">UTI Physical Coupon  ( <?php echo uti_rate(1, $userdata);?> +)</label>
        <input type="number" step="0.01" min="0" class="form-control" placeholder="<?php echo uti_default_rate(1);?>" name="uti_rate_1">
        </div>
        <div class="col-sm-2">
        <label for="uti_rate_2">UTI E-Coupon  ( <?php echo uti_rate(2, $userdata);?> +)</label>
        <input type="number" step="0.01" min="0" class="form-control" placeholder="<?php echo uti_default_rate(2);?>" name="uti_rate_2">
        </div>
                                </div>

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                   <div class="col-sm-4" style="float:right"><button type="submit" name="register" class="btn btn-primary" style="width: 100%;">Submit</button><br></div>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->

            </div><!--/. container-fluid -->
        </main>
<script>
function myUSER(value) {
  document.getElementById("username").value = "<?php echo $site_short;?>" + value;
}			  
</script>        
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}

?>   
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

<?php include('includes/footer.php'); ?>
</body>
</html>
