<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php'); ?>

    <?php include('includes/sidebar.php'); ?>

<?php
if($_REQUEST['type']==true){
$_SESSION['type'] = $_REQUEST['type'];
$_SESSION['usrid'] = $_REQUEST['usrid'];
}else{
 $_SESSION['type'];
$_SESSION['usrid'];   
}
$type = filter_var($_SESSION['type'], FILTER_SANITIZE_STRING);
$usrid = filter_var($_SESSION['usrid'], FILTER_SANITIZE_STRING);
$usrid = preg_replace('/[^0-9]mi/','',$usrid);
if($usrid==true && $type=="update"){

if($userdata['usertype']=="mainadmin"){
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
<?php
if (isset($type) && !empty($usrid)) {
        $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
        $stmt->execute(['id' => $usrid]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $usrrow = $row;

        // State mapping
        $stateMap = [
            "2" => "Andhra Pradesh",
            "3" => "Arunachal Pradesh",
            "4" => "Assam",
            "5" => "Bihar",
            "33" => "Chhattisgarh",
            "10" => "Goa",
            "11" => "Gujarat",
            "12" => "Haryana",
            "13" => "Himachal",
            "14" => "Jammu",
            "35" => "Jharkhand",
            "15" => "Karnataka",
            "16" => "Kerala",
            "18" => "Madhya Pradesh",
            "19" => "Maharashtra",
            "20" => "Manipur",
            "21" => "Meghalaya",
            "22" => "Mizoram",
            "24" => "Orissa",
            "26" => "Punjab",
            "27" => "Rajasthan",
            "28" => "Sikkim",
            "29" => "Tamil Nadu",
            "30" => "Tripura",
            "31" => "Uttar Pradesh",
            "34" => "Uttarakhand",
            "32" => "West Bengal",
            "9" => "Delhi",
            "6" => "Chandigarh",
            "36" => "Telangana",
        ];

        $StateName = $stateMap[$usrrow['state']] ?? "";
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> User Not Found!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <script>
                  setTimeout(function(){
                      window.location = "list_of_users";
                  }, 1000);
              </script>';
    }
}

// Check if the form is submitted and validate all required fields
if (isset($_POST['editusers'])) {
    // Sanitize and validate inputs
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $owner_name = filter_var($_POST['owner_name'], FILTER_SANITIZE_STRING);
    $shop_name = filter_var($_POST['shop_name'], FILTER_SANITIZE_STRING);
    $mobile_no = filter_var($_POST['mobile_no'], FILTER_SANITIZE_NUMBER_INT);
    $email_id = filter_var($_POST['email_id'], FILTER_SANITIZE_EMAIL);
    $pan_no = filter_var($_POST['pan_no'], FILTER_SANITIZE_STRING);
    $uid_no = filter_var($_POST['uid_no'], FILTER_SANITIZE_STRING);
    $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
    $state = filter_var($_POST['state'], FILTER_SANITIZE_NUMBER_INT);
    $pin_code = filter_var($_POST['pin_code'], FILTER_SANITIZE_NUMBER_INT);
    $usertype = filter_var($_POST['usertype'], FILTER_SANITIZE_STRING);
    $p_nsdl = filter_var($_POST['p_nsdl'], FILTER_SANITIZE_STRING);
    $e_nsdl = filter_var($_POST['e_nsdl'], FILTER_SANITIZE_STRING);
    $pnsdlekyc = filter_var($_POST['pnsdlekyc'], FILTER_SANITIZE_STRING);
    $ensdlekyc = filter_var($_POST['ensdlekyc'], FILTER_SANITIZE_STRING);
    $gender = filter_var($_POST['gender'], FILTER_SANITIZE_STRING);
    $dob = filter_var($_POST['dob'], FILTER_SANITIZE_STRING);
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING);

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
    // Initialize error message array
    $error_messages = [];

    // Validate required fields
    if (empty($owner_name) || empty($address) || empty($pin_code) || empty($mobile_no) || empty($email_id) || empty($state) || empty($shop_name) || empty($uid_no) || empty($pan_no) || empty($usertype) || empty($p_nsdl) || empty($e_nsdl)) {
        $error_messages[] = "All required fields must be filled.";
    } else {
        // Check for existing records
        $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id <> ? AND (mobile_no = ? OR email_id = ? OR pan_no = ? OR uid_no = ?)");
        $stmt->execute([$usrid, $mobile_no, $email_id, $pan_no, $uid_no]);
        $existing = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Initialize flags for existing records
        $usernameExists = false;
        $mobileExists = false;
        $emailExists = false;
        $panExists = false;
        $uidExists = false;

        foreach ($existing as $record) {
            if ($record['mobile_no'] == $mobile_no) $mobileExists = true;
            if ($record['email_id'] == $email_id) $emailExists = true;
            if ($record['pan_no'] == $pan_no) $panExists = true;
            if ($record['uid_no'] == $uid_no) $uidExists = true;
        }

        if ($p_nsdl > $userdata['p_nsdl'] && $e_nsdl > $userdata['e_nsdl']) {
            if (
                !$mobileExists &&
                !$emailExists &&
                !$panExists &&
                !$uidExists &&
                !empty($usertype)
            ) {
                
                if ($userdata['usertype'] == "distributor") {
                    $usertype = ($usertype == "retailer") ? $usertype : "";
                } elseif ($userdata['usertype'] == "supdistributor") {
                    $usertype = ($usertype == "retailer" || $usertype == "distributor") ? $usertype : "";
                } elseif ($userdata['usertype'] == "mainadmin") {
                    $usertype = ($usertype == "retailer" || $usertype == "distributor" || $usertype == "supdistributor") ? $usertype : "";
                }
                
                $sql = "UPDATE loginusers 
                        SET username=:username, owner_name=:owner_name, shop_name=:shop_name, mobile_no=:mobile_no, email_id=:email_id, 
                            pan_no=:pan_no, uid_no=:uid_no, address=:address, state=:state, pin_code=:pin_code, usertype=:usertype, 
                            p_nsdl=:p_nsdl, e_nsdl=:e_nsdl,pnsdlekyc=:pnsdlekyc, ensdlekyc=:ensdlekyc, gender=:gender, dob=:dob, status=:status 
                        WHERE id=:id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(":username", $username);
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
                $stmt->bindParam(":p_nsdl", $p_nsdl);
                $stmt->bindParam(":e_nsdl", $e_nsdl);
                $stmt->bindParam(":pnsdlekyc", $pnsdlekyc);
                $stmt->bindParam(":ensdlekyc", $ensdlekyc);
                $stmt->bindParam(":gender", $gender);
                $stmt->bindParam(":dob", $dob);
                $stmt->bindParam(":status", $status);
                $stmt->bindParam(":id", $row['id']);

                if ($stmt->execute()) {
                    $success = 1;
                } else {
                    $error_messages[] = "An error occurred while updating the record.";
                }
            } else {
                if ($mobileExists) $error_messages[] = "Mobile number already exists.";
                if ($emailExists) $error_messages[] = "Email ID already exists.";
                if ($panExists) $error_messages[] = "PAN number already exists.";
                if ($uidExists) $error_messages[] = "UID number already exists.";
            }
        } else {
            $error_messages[] = "NSDL values are not valid.";
        }
    }

    // Display error messages if any
    if (!empty($error_messages)) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> ' . implode(' ', $error_messages) . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    }

    // Display success message if operation was successful
    if (isset($success) && $success) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> User details updated successfully.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
         echo '<script>setTimeout(function(){ window.location.href=window.location.href;},2000)</script>';          
    }
}
?>


                        <div class="card card-primary">
                            <div class="card-header">
                                <h6 class="card-title"><i class="fa fa-edit"></i>  &nbsp;Update Users</h6>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="owner_name">Full Name</label>
                                            <input type="text" class="form-control" id="owner_name" value="<?php echo $usrrow['owner_name']; ?>" name="owner_name"
                                                   placeholder="Enter full name" required onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="dob">Date of Birth</label>
                                            <input type="date" class="form-control" id="dob" value="<?php echo $usrrow['dob']; ?>" name="dob" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" id="gender" name="gender" required>
                                                <option value="<?php echo $usrrow['gender'];?>"><?php echo $usrrow['gender'];?></option>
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
                                                   name="mobile_no" placeholder="Enter contact number" value="<?php echo $usrrow['mobile_no']; ?>" maxlength="10" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="email_id">Email Address</label>
                                            <input type="email" class="form-control" id="email_id" name="email_id"
                                                   placeholder="Enter Email Address" value="<?php echo $usrrow['email_id']; ?>" required>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="address">Address</label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                   placeholder="Enter address" value="<?php echo $usrrow['address']; ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="state">State</label>
<select class="form-control select" placeholder="State" name="state" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required >
<option value="<?php echo $usrrow['state'];?>"><?php echo $StateName;?></option>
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
                                    

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="postcode">Postcode</label>
                                            <input type="text" class="form-control" id="pin_code" name="pin_code"
                                                   placeholder="Enter postcode" value="<?php echo $usrrow['pin_code']; ?>" maxlength="6" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="shop_name">Centre Name</label>
                                            <input type="text" class="form-control" id="shop_name" name="shop_name"
                                                   placeholder="Enter Centre Name" value="<?php echo $usrrow['shop_name']; ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="uid_no">Aadhar</label>
                                            <input type="text" class="form-control" id="uid_no" name="uid_no"
                                                   placeholder="Enter Aadhar Number" maxlength="12" value="<?php echo $usrrow['uid_no']; ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="pan_no">PAN</label>
                                            <input type="text" class="form-control" id="pan_no" name="pan_no"
                                                   placeholder="Enter PAN Number" value="<?php echo $usrrow['pan_no']; ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                    <div class="col-sm-3">
                                        <label for="status">Account Status</label>
        <select class="form-control" id="status" name="status" required>
<option value="<?php echo $usrrow['status'];?>"><?php echo strtoupper($usrrow['status']);?></option>	
		<option value="approved">APPROVED</option>
		<option value="pending">PENDING</option>
		<option value="paywaite">INACTIVE</option>
		<option value="blocked">BLOCKED</option>
		</select>
                                    </div>
                           
        <div class="col-sm-3">
        <label for="username">Username</label>
        <input required="required" type="text" class="form-control" autocomplete="off" value="<?php echo $usrrow['username']; ?>" placeholder="Auto Generate"  name="username" id="username" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
        </div>         
                                    <div class="col-sm-2">
                                        <label for="usertype">Account Type</label>
        <select class="form-control" id="usertype" name="usertype" required>
<option value="<?php echo $usrrow['usertype'];?>"><?php echo ucwords(strtolower($usrrow['usertype']));?></option>	
<?php if($userdata['usertype']=="mainadmin"){ ?>		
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
        <input required="required" type="text" class="form-control" value="<?php echo $usrrow['p_nsdl'];?>" placeholder="P-NSDL Rate"  name="p_nsdl" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
         <div class="col-sm-2">
        <label for="e_nsdl">E-NSDL  ( <?php echo $userdata['e_nsdl'];?> +)</label>
        <input required="required" type="text" class="form-control" value="<?php echo $usrrow['e_nsdl'];?>" placeholder="E-NSDL Rate"  name="e_nsdl" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
        <?php
    }
    ?>
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
    
        <div class="col-sm-6  mt-3">
        <label for="pnsdlekyc">P-eKYC  ( <?php echo $userdata['pnsdlekyc'];?> +)</label>
        <input required="required" type="text" class="form-control" value="<?php echo $usrrow['pnsdlekyc'];?>" placeholder="P-eKYC Rate"  name="pnsdlekyc" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
         <div class="col-sm-6  mt-3">
        <label for="ensdlekyc">E-eKYC  ( <?php echo $userdata['ensdlekyc'];?> +)</label>
        <input required="required" type="text" class="form-control" value="<?php echo $usrrow['ensdlekyc'];?>" placeholder="E-eKYC Rate"  name="ensdlekyc" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
        </div>
    <?php
    }
    ?>    
                                </div>

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                   <div class="col-sm-4" style="float:right"><button type="submit" name="editusers" class="btn btn-primary" style="width: 100%;">Update Now</button></div>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->
            
            </div><!--/. container-fluid -->
        <!--/main>
        
        <main class="app-content"-->
            <!--div class="container-fluid">
                <!-- Info boxes --
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
<?php
if (isset($_POST['balance']) && !empty($_POST['usrid']) && !empty($_POST['amount']) && !empty($_POST['bltype'])) {
    $amount = filter_var($_POST['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $type = filter_var($_POST['bltype'], FILTER_SANITIZE_STRING);
    $usrid = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);

    if ($type === "credit") {
        if ($amount > $userdata['balance'] && $userdata['usertype'] != "mainadmin") {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Wallet!</strong> Insufficient Balance!!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
        } else {
            $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
            $stmt->execute(['id' => $usrid]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> User not found!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>';
            } else {
                // Debit
                $debit = $userdata['balance'] - $amount;
                $sqlu = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
                $sqlu->execute([$debit, $userdata['id']]);

                $on_msg = "Dear {$userdata['owner_name']}, Debit Amount Rs." . number_format($amount) . " on $date_time - $reference, New Balance is Rs." . number_format($debit) . " Thank You - {$socket}{$_SERVER['SERVER_NAME']}";

                // SendSMS($userdata['mobile_no'], $on_msg);

                $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                    VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                $mode = 'PORTAL';    
                $remark = 'Transfer to ' . htmlspecialchars($row['username']) . ' - ' . htmlspecialchars($row['owner_name']);
                $status = 'success';
                $reference = 'TXN' . htmlspecialchars($order_id);

                $txn = $conn->prepare($txnsql);
                $txn->bindParam(":date_time", $date_time);
                $txn->bindParam(":user", $userdata['username']);
                $txn->bindParam(":bank", $row['username']);
                $txn->bindParam(":mode", $mode);
                $txn->bindParam(":type", $type);
                $txn->bindParam(":amount", $amount);
                $txn->bindParam(":balance", $debit);
                $txn->bindParam(":reference", $reference);
                $txn->bindParam(":remark", $remark);
                $txn->bindParam(":status", $status);
                $txn->execute();

                // Credit
                 if(empty($row['balance'])){
                   $credit = 0 + $amount; 
                }else{
                  $credit = $row['balance'] + $amount;  
                }

                $cu_msg = "Dear {$row['owner_name']}, Credit Amount Rs." . number_format($amount) . " on $date_time - $reference, New Balance is Rs." . number_format($credit) . " Thank You - {$socket}{$_SERVER['SERVER_NAME']}";

                // SendSMS($row['mobile_no'], $cu_msg);

                $data = [$credit, $usrid];
                $sql = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
                if ($sql->execute($data)) {
                    $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                        VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                    $mode = 'PORTAL';    
                    $remark = 'Received from ' . htmlspecialchars($userdata['username']) . ' - ' . htmlspecialchars($userdata['owner_name']);
                    $status = 'success';
                    $reference = 'TXN' . htmlspecialchars($order_id);

                    $txn = $conn->prepare($txnsql);
                    $txn->bindParam(":date_time", $date_time);
                    $txn->bindParam(":user", $row['username']);
                    $txn->bindParam(":bank", $userdata['username']);
                    $txn->bindParam(":mode", $mode);
                    $txn->bindParam(":type", $type);
                    $txn->bindParam(":amount", $amount);
                    $txn->bindParam(":balance", $credit);
                    $txn->bindParam(":reference", $reference);
                    $txn->bindParam(":remark", $remark);
                    $txn->bindParam(":status", $status);
                    $txn->execute();    

                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Rs.' . htmlspecialchars($amount) . '!</strong> Credit Successfully!
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
                    echo '<script>setTimeout(function(){ window.location.href=window.location.href; },5000)</script>'; 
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
    } elseif ($type === "debit") {
        $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
        $stmt->execute(['id' => $usrid]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> User not found!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
        } elseif ($amount > $row['balance']) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>User Wallet!</strong> Insufficient Balance!!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
            echo '<script>setTimeout(function(){ window.location.href=window.location.href; },5000)</script>'; 
        } else {
            // Credit
            $credit = $userdata['balance'] + $amount;
            $sqlu = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
            $sqlu->execute([$credit, $userdata['id']]);

            $on_msg = "Dear {$userdata['owner_name']}, Credit Amount Rs." . number_format($amount) . " on $date_time - $reference, New Balance is Rs." . number_format($credit) . " Thank You - {$socket}{$_SERVER['SERVER_NAME']}";

            //SendSMS($userdata['mobile_no'], $on_msg);

            $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
            $mode = 'PORTAL';    
            $remark = 'Credit from ' . htmlspecialchars($row['username']) . ' - ' . htmlspecialchars($row['owner_name']);
            $status = 'success';
            $reference = 'TXN' . htmlspecialchars($order_id);
            $type = 'credit';
            $txn = $conn->prepare($txnsql);
            $txn->bindParam(":date_time", $date_time);
            $txn->bindParam(":user", $userdata['username']);
            $txn->bindParam(":bank", $row['username']);
            $txn->bindParam(":mode", $mode);
            $txn->bindParam(":type", $type);
            $txn->bindParam(":amount", $amount);
            $txn->bindParam(":balance", $credit);
            $txn->bindParam(":reference", $reference);
            $txn->bindParam(":remark", $remark);
            $txn->bindParam(":status", $status);
            $txn->execute();

            // Debit
            $debit = $row['balance'] - $amount;

            $cu_msg = "Dear {$row['owner_name']}, Debit Amount Rs." . number_format($amount) . " on $date_time - $reference, New Balance is Rs." . number_format($debit) . " Thank You - {$socket}{$_SERVER['SERVER_NAME']}";

            // SendSMS($row['mobile_no'], $cu_msg);

            $data = [$debit, $usrid];
            $sql = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
            if ($sql->execute($data)) {
                $txnsql = "INSERT INTO `paymentreq`(`date_time`, `user`, `bank`, `mode`, `type`, `amount`, `balance`, `reference`, `remark`, `status`)
                    VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                $mode = 'PORTAL';    
                $remark = 'Debit from ' . htmlspecialchars($userdata['username']) . ' - ' . htmlspecialchars($userdata['owner_name']);
                $status = 'success';
                $reference = 'TXN' . htmlspecialchars($order_id);
                $type = 'debit';
                $txn = $conn->prepare($txnsql);
                $txn->bindParam(":date_time", $date_time);
                $txn->bindParam(":user", $row['username']);
                $txn->bindParam(":bank", $userdata['username']);
                $txn->bindParam(":mode", $mode);
                $txn->bindParam(":type", $type);
                $txn->bindParam(":amount", $amount);
                $txn->bindParam(":balance", $debit);
                $txn->bindParam(":reference", $reference);
                $txn->bindParam(":remark", $remark);
                $txn->bindParam(":status", $status);
                $txn->execute();

                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Rs.' . htmlspecialchars($amount) . '!</strong> Debit Successfully!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>';
                echo '<script>setTimeout(function(){ window.location.href=window.location.href; },5000)</script>'; 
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
?>


                        <div class="card card-primary">
                            <div class="card-header">
                                <h6 class="card-title"><i class="fa fa-wallet"></i>  &nbsp;Balance Transfer : <?php echo $usrrow['balance'];?></h6>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="amount">Amount</label>
                                            <input type="hidden" name="usrid" value="<?php echo $usrrow['id'];?>">
                                            <input type="text" class="form-control" id="amount" name="amount" placeholder="Enter Amount" maxlength="5"  required="">
                                        </div>
                                        <div class="col-sm-6">
                           <label for="pan_no">Transfer Type</label>
                    <select name="bltype" id="bltype" required class="form-control">
                    <option value=''>Transfer Type</option>
					 <option value='credit'>Credit</option>
					 <option value='debit'>Debit</option>
                                   </select>
                                        </div>
                                    </div>

                                    

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                   <div class="col-sm-4" style="float:right"><button type="submit" title="Transfer Balance with <?php echo $usrrow['username'];?>" name="balance" class="btn btn-primary" style="width: 100%;">Transfer Now</button></div>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->

            </div>
        </main>
       
    <?php
}else{
     echo '<script>window.location.href="../dashboard";</script>';
}
}else{
     echo '<script>window.location.href="../dashboard";</script>';
}
    ?>    
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

<?php include('includes/footer.php'); ?>
</body>
</html>
