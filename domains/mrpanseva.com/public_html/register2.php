<?php
session_start();
require_once('includes/config.php');
?>
<!doctype html>
<html lang="en">
  <head>
      <link href="<?php echo $webdata['weblogo']; ?>" rel="icon">
  	<title><?php echo $webdata['webname'];?> - Register</title>
  	 <meta name="title" content="<?php echo $webdata['webname'];?> - Register">
      <meta name="description" content="<?php echo $webdata['webnote'];?>">
 <meta name="keywords" content="<?php echo $webdata['webtag'];?>">
 <link rel="canonical" href="https://<?php echo $_SERVER['HTTP_HOST'];?>/register">
 <meta property="og:locale" content="en_in">
 <meta property="og:title" content="<?php echo $webdata['webname'];?> - Register">
 <meta property="og:site_name" content="Go24 - <?php echo $_SERVER['HTTP_HOST'];?>">
 <meta property="og:url" content="https://<?php echo $_SERVER['HTTP_HOST'];?>/register">
 <meta property="og:image:type" content="image/jpeg">
 <meta property="website:published_time" content="<?php echo date("Y-m-d",time());?> 00:47:10 IST +05:30">
 <meta property="website:modified_time" content="<?php echo date("Y-m-d",time());?> 00:47:10 IST +05:30">
 <meta property="og:image:width" content="630">
 <meta property="og:image:height" content="330">
 <meta property="og:type" content="website">

 <meta name="robots" content="index,follow">
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
 <meta http-equiv="Content-Language" content="en">
 <meta name="author" content="https://<?php echo $_SERVER['HTTP_HOST'];?>/register">

<meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST'];?>/dist/img/pancardcenterbanner.jpg">



<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "website",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://<?php echo $_SERVER['HTTP_HOST'];?>/register"
  },
  "headline": "<?php echo $webdata['webname'];?> - Register",
  "description": "<?php echo $webdata['webnote'];?>",
  "image": { 
    "@type": "ImageObject",
    "url": "https://<?php echo $_SERVER['HTTP_HOST'];?>/dist/img/pancardcenterbanner.jpg"
  },
  "author": {
    "@type": "Organization",
    "name": "Go24 - <?php echo $_SERVER['HTTP_HOST'];?>"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Go24 - <?php echo $_SERVER['HTTP_HOST'];?>",
    "logo": {
      "@type": "ImageObject",
      "url": "https://<?php echo $_SERVER['HTTP_HOST'];?>/dist/img/pancardcenterbanner.jpg"
    }
  },
  "datePublished": "<?php echo date("Y-m-d",time());?>",
  "dateModified": "<?php echo date("Y-m-d",time());?>"
}
</script>


  
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	
	<link rel="stylesheet" href="dist/loginsource/css/style.css">
<?php
$color_obj = json_decode($webdata['color_json']);
?>
<style>
.btn.btn-primary {
    background: white !important;
    border: 1px solid white !important;
    color:black !important;
}
body{
background: #bffbf1;
}
.registration-card {
    background-color: #107c6b;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}
a {
    color: white;
}
.ftco-section {
    padding: 0em 0;
    transform: scale(0.90);
}
.registration-header {
    text-align: center;
    margin-bottom: 20px;
}
h1, h2, h3, h4, h5, .h1, .h2, .h3, .h4, .h5 {
    line-height: 1.5;
    font-weight: 400;
    font-family: "Lato", Arial, sans-serif;
    color: #ffffff;
}
body {
    font-family: "Lato", Arial, sans-serif;
    font-size: 16px;
    line-height: 1.8;
    font-weight: normal;
    background:#0b5cff; 
    color: #ffffff;
}
</style>
	</head>
	<body>
	<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12 col-lg-10">
					<div class="wrap">
						<div class="registration-card">
			      	<div class="registration-header">
                        <h3>Registration Form</h3>
                        <small><a href="login" class="back-to-login">Back to Login</a></small>
                    </div>
<?php
   $stmt = $conn->prepare("SELECT `username`,`usertype` FROM loginusers WHERE id = :id");
        $stmt->execute(['id' => $webdata['users']]);
        $usrloginusers = $stmt->fetch(PDO::FETCH_ASSOC);
         $createby = $usrloginusers['username'];
         
        
if (isset($_POST['register'])) {                        
/*error_reporting(E_ALL);
ini_set('display_errors',1);*/
// Function to sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

$mobile_no = sanitizeInput($_POST["mobile_no"]);
$email_id_no = sanitizeInput($_POST["email_id"]);

// Check if user is already registered
$query = $conn->prepare("SELECT * FROM loginusers WHERE mobile_no = ? OR email_id = ?");
$query->execute([$mobile_no, $email_id_no]);
$total = $query->rowCount();

if (isset($_POST['register']) && $total > 0) {
    echo '<script>alert("You are already registered ' . $site_short . $mobile_no . '")</script>';
} elseif (isset($_POST['register'])) {
        
    $owner_name = sanitizeInput($_POST["owner_name"]);
    $usernames = $site_short . $mobile_no;
    $email_id = sanitizeInput($_POST["email_id"]);
    $address = sanitizeInput($_POST["address"]);
    $pin_code = sanitizeInput($_POST["pin_code"]);
    $state = sanitizeInput($_POST["state"]);
    $shop_name = sanitizeInput($_POST["owner_name"]);
    $uid_no = sanitizeInput($_POST["uid_no"]);
    $pan_no = sanitizeInput($_POST["pan_no"]);
    $usertype = sanitizeInput($_POST["usertype"]);
    $hash_new_password = password_hash($usernames, PASSWORD_DEFAULT);
   
    // Set nsdls based on user type
    switch ($usertype) {
        case "retailer":
            $p_nsdl = $webdata['r_pnsdl'];
            $e_nsdl = $webdata['r_ensdl'];
            $pnsdlekyc = $webdata['r_pnsdlekyc'];
            $ensdlekyc = $webdata['r_ensdlekyc'];
            break;
        case "distributor":
            $p_nsdl = $webdata['d_pnsdl'];
            $e_nsdl = $webdata['d_ensdl'];
            $pnsdlekyc = $webdata['d_pnsdlekyc'];
            $ensdlekyc = $webdata['d_ensdlekyc'];
            break;
        case "supdistributor":
            $p_nsdl = $webdata['sd_pnsdl'];
            $e_nsdl = $webdata['sd_ensdl'];
            $pnsdlekyc = $webdata['sd_pnsdlekyc'];
            $ensdlekyc = $webdata['sd_ensdlekyc'];
            break;
        default:
            $p_nsdl = '107';
            $e_nsdl = '72';
            $pnsdlekyc = '107';
            $ensdlekyc = '72';
            break;
    }

    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d H:i:s');
            if($usertype=='retailer'){
            $amount = $webdata['retailer'];
            $pass = 1;
            }elseif($usertype=='distributor'){
            $amount = $webdata['distributor'];  
            $pass = 1;
            }elseif($usertype=='supdistributor'){
            $amount = $webdata['supperdistributor']; 
            $pass = 1;
            }
    
    function isZero($value) {
    return ((float)$value === 0.0);
}

if (isZero($amount)) {
    $status = "approved";
    $balance = "0";
} else {
    $status = "paywait";
    $balance = "0";
}
$web_url = $webdata['weburl'];    
    if($pass==true){
    $query = $conn->prepare("INSERT INTO loginusers (web_url,username, password, owner_name, shop_name, mobile_no, email_id, pan_no, uid_no, address, state, pin_code, usertype, createby, p_nsdl, e_nsdl,pnsdlekyc, ensdlekyc, date_time, status, balance) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($query->execute([$web_url,$usernames, $hash_new_password, $owner_name, $shop_name, $mobile_no, $email_id, $pan_no, $uid_no, $address, $state, $pin_code, $usertype, $createby, $p_nsdl, $e_nsdl, $pnsdlekyc, $ensdlekyc, $date, $status, $balance])) {
        echo '<script>alert("Congratulations, You have successfully registered")</script>';
        include('mailer.php');
         $msgno = 'You have successfully registered.<br> Your Userid : ' . $usernames . ' <br>password : ' . $usernames . '<br> Login Link :- <a href="https://' . $_SERVER['SERVER_NAME'] . '/login">Login</a> Click on Login Button';
        
        $api_url = "https://sms.2cfast.in/send-message";
$api_key = "Ty2O87J1MDoF999P6n6zSNV0Vl7F2X";
$sender = "919242819292"; // Your WhatsApp-enabled number
$number = "91".$mobile_no; // Recipient's number
$message = "*[PAN SERVICE ]* \n\nDear User, $usernames \nYour Account Created Successfully.\n\nUser ID : " . $usernames . "\nPassword : " . $usernames . "\n\nLogin Url - https://" . $_SERVER['SERVER_NAME'] . "/login \n\nNote : Do not share your credentials with anyone.";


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

    } else {
        echo '<script>alert("Registration failed. Please try again.")</script>';
    }
    }
}

// Close the connection
$conn = null;
?>
<?php
if($usernames==true){
echo '<div class="alert alert-success" role="alert">
  '.$msgno.'
</div>';
}
}
?>
<form action="" method="POST" class="signin-form">
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="label" for="owner_name">Full Name</label>
            <input type="text" class="form-control" name="owner_name" autocomplete="off" placeholder="Enter Your Name" value="<?php echo $_POST['username']; ?>" required>
        </div>
        <div class="col-md-6">
            <label class="label" for="mobile_no">Mobile Number</label>
            <input type="text" class="form-control" maxlength="10" required="required" pattern="[0-9]{10}" title="Please Enter Correct Mobile Number ex. 9999999999" name="mobile_no" autocomplete="off" onkeyup="myUSER(this.value)" placeholder="Enter your Mobile Number">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="label" for="email_id">Email Address</label>
            <input type="text" class="form-control" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$" name="email_id" required="required" placeholder="Enter Your Email ID" autocomplete="off" title="Please Enter Correct Email ID">
        </div>
        <div class="col-md-6">
            <label class="label" for="state">Select State</label>
            <select class="form-control" placeholder="State" name="state" required="required">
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

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="label" for="address">Full Address</label>
            <input type="text" class="form-control" name="address" autocomplete="off" required="required" placeholder="Enter Your Full Address">
        </div>
        <div class="col-md-6">
            <label class="label" for="pin_code">PIN Code</label>
            <input type="text" class="form-control" maxlength="6" pattern="[0-9]{6}" autocomplete="off" name="pin_code" required="required" placeholder="Enter Your PIN Code">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="label" for="shop_name">Shop Name</label>
            <input type="text" class="form-control" name="shop_name" autocomplete="off" required="required" placeholder="Enter Your shop name">
        </div>
        <div class="col-md-6">
            <label class="label" for="uid_no">Aadhar Number</label>
            <input type="text" required="required" id="aadhaarNo" pattern="[0-9]{12}" title="Please Enter Correct Aadhar Number ex. 111122223333" maxlength="12" autocomplete="off" name="uid_no" class="form-control" placeholder="Enter Aadhar Number">
            <span id="error_app_aadhaar" style="font-size: 11px;color: red;"></span>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="label" for="pan_no">PAN Number</label>
            <input type="text" required="required" id="pan1" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Please Enter Correct PAN Number ex. ABCDE1234F" autocomplete="off" maxlength="10" name="pan_no" class="form-control" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" placeholder="Enter your Pan Number">
            <span id="error_app_pan1" style="font-size: 11px;color: red;"></span>
        </div>
        <div class="col-md-6">
            <label class="label" for="usertype">User Type</label>
            <select class="form-control" onchange="myusertype(this.value)" name="usertype" required="required">
                <option value="">Select Account Type</option>
                <option value="retailer">Retailer</option>
                <option value="distributor">Distributor</option>
                <option value="supdistributor">Supper Distributor</option>
            </select>
        </div>
    </div>
    <!--<div class="row mb-3">
    <div class="col-md-4">
        <label class="label" for="charges">ID Charge/Cost</label>
        <input type="text" class="form-control" name="charges" id="charges" autocomplete="off" required="required" placeholder="View ID Charge">
    </div>
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL PAAM Services") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
    <div class="col-md-4">
        <label class="label" for="paamcharge">NSDL PAAM Cost Per PAN</label>
        <input type="text" class="form-control" name="paamcharge" id="paamcharge" autocomplete="off" required="required" placeholder="NSDL PAAM Cost Per PAN">
    </div>
    <?php
    }
    ?>
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
    <div class="col-md-4">
        <label class="label" for="ekyccharge">eKYC Cost Per PAN</label>
        <input type="text" class="form-control" name="ekyccharge" id="ekyccharge" autocomplete="off" required="required" placeholder="eKYC Cost Per PAN">
    </div>
    <?php
    }
    ?>
    </div>-->

    <div class="form-group">
        <button type="submit" name="register" class="form-control">Register Now</button>
    </div>
</form>

		        </div>
		      </div>
				</div>
			</div>
		</div>
	</section>
	
	
<script>
function myusertype(value) {
    try {
        let chargesElement = document.getElementById("charges");
        let paamchargeElement = document.getElementById("paamcharge");
        let ekycchargeElement = document.getElementById("ekyccharge");
        
        if (value == "retailer") {
            if (chargesElement) chargesElement.value = "ID Charges Rs.<?php echo isset($mw_data['retailer']) ? $mw_data['retailer'] : 0; ?>";    
            if (paamchargeElement) paamchargeElement.value = "NSDL Paam Charge Rs.<?php echo isset($mw_data['r_pnsdl']) ? $mw_data['r_pnsdl'] : 0; ?>";    
            if (ekycchargeElement) ekycchargeElement.value = "eKYC Charge Rs.<?php echo isset($mw_data['r_pnsdlekyc']) ? $mw_data['r_pnsdlekyc'] : 0; ?>";    
        } else if (value == "distributor") {
            if (chargesElement) chargesElement.value = "ID Charges Rs.<?php echo isset($mw_data['distributor']) ? $mw_data['distributor'] : 0; ?>";    
            if (paamchargeElement) paamchargeElement.value = "NSDL Paam Charge Rs.<?php echo isset($mw_data['d_pnsdl']) ? $mw_data['d_pnsdl'] : 0; ?>";    
            if (ekycchargeElement) ekycchargeElement.value = "eKYC Charge Rs.<?php echo isset($mw_data['d_pnsdlekyc']) ? $mw_data['d_pnsdlekyc'] : 0; ?>";    
        } else if (value == "supdistributor") {
            if (chargesElement) chargesElement.value = "ID Charges Rs.<?php echo isset($mw_data['supperdistributor']) ? $mw_data['supperdistributor'] : 0; ?>";    
            if (paamchargeElement) paamchargeElement.value = "NSDL Paam Charge Rs.<?php echo isset($mw_data['sd_pnsdl']) ? $mw_data['sd_pnsdl'] : 0; ?>";    
            if (ekycchargeElement) ekycchargeElement.value = "eKYC Charge Rs.<?php echo isset($mw_data['sd_pnsdlekyc']) ? $mw_data['sd_pnsdlekyc'] : 0; ?>";    
        } else {
            if (chargesElement) chargesElement.value = "ID Charges Rs.0";    
            if (paamchargeElement) paamchargeElement.value = "NSDL Paam Charge Rs.0";    
            if (ekycchargeElement) ekycchargeElement.value = "eKYC Charge Rs.0";
        }
    } catch (error) {
        console.error("An error occurred: ", error);
    }
}

</script>
	<script src="dist/loginsource/js/jquery.min.js"></script>
  <script src="dist/loginsource/js/popper.js"></script>
  <script src="dist/loginsource/js/bootstrap.min.js"></script>
  <script src="dist/loginsource/js/main.js"></script>
<script>
        // Validation data
        const d = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
            [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
            [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
            [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
            [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
            [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
            [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
            [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
            [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]
        ];
        const p = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
            [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
            [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
            [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
            [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
            [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
            [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]
        ];
        const inv = [0, 4, 3, 2, 1, 5, 6, 7, 8, 9];

        // Convert the input string to a reversed integer array
        function stringToReversedIntArray(inputtxt) {
            return inputtxt.split('').reverse().map(Number);
        }

        // Validate Aadhaar number using checksum algorithm
        function isValidAadhaar(inputtxt) {
            let c = 0;
            const myArray = stringToReversedIntArray(inputtxt);
            for (let i = 0; i < myArray.length; i++) {
                c = d[c][p[i % 8][myArray[i]]];
            }
            return c === 0;
        }

        function validateAadhaar() {
            // Get Aadhaar number from the input field
            const inputtxt = document.getElementById('aadhaarNo').value.trim();

            // Basic validation
            if (!inputtxt) {
                document.getElementById('error_app_aadhaar').textContent = "Aadhaar number is mandatory.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }

            // Validate length and format
            const numbers = /^[2-9]\d{11}$/; // Must be 12 digits, not starting with 0 or 1
            if (inputtxt.length !== 12) {
                document.getElementById('error_app_aadhaar').textContent = "Aadhaar number length should be 12 digits.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }
            if (!inputtxt.match(numbers)) {
                document.getElementById('error_app_aadhaar').textContent = "Invalid Aadhaar number format.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }

            // Check for valid Aadhaar
            if (!isValidAadhaar(inputtxt)) {
                document.getElementById('error_app_aadhaar').textContent = "Provided Aadhaar is invalid. Kindly enter a correct Aadhaar.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }

            // Hide error message if valid
            document.getElementById('error_app_aadhaar').style.display = 'none';
            enableButtons(); // Enable both buttons

            return true;
        }

        // Disable both buttons
        function disableButtons() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => button.disabled = true);
        }

        // Enable both buttons
        function enableButtons() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => button.disabled = false);
        }

        // Attach input event listener to validate Aadhaar number
        document.getElementById('aadhaarNo').addEventListener('input', validateAadhaar);

        // Initial state of the buttons
        disableButtons();
    </script>
     <script>
        function validatePAN1() {
            console.log("=============>validatePAN1() " + document.getElementById('pan1').value);

            const pan1 = document.getElementById('pan1').value.trim();
            const pan2 = document.getElementById('pan') ? document.getElementById('pan').value.trim() : "";
            const errorElement = document.getElementById('error_app_pan1');

            if (pan1 !== "") {
                if (pan1.length < 10 || (pan1.charAt(3) !== 'P' && pan1.charAt(3) !== 'p') || !allowAlphanumeric(pan1)) {
                    errorElement.textContent = "Please Enter valid PAN";
                    errorElement.style.display = 'block';
                    return false;
                }
            }

            if (pan1 === pan2) {
                errorElement.textContent = "PAN must be different from the previous PAN.";
                errorElement.style.display = 'block';
                return false;
            }

            errorElement.style.display = 'none';
            return true;
        }

        // Helper function to check if a string is alphanumeric
        function allowAlphanumeric(input) {
            const alphanumericPattern = /^[A-Za-z0-9]+$/;
            return alphanumericPattern.test(input);
        }

        // Attach input event listener to validate PAN number
        document.getElementById('pan1').addEventListener('input', validatePAN1);

        // Optional: Add event listeners for buttons, etc.
    </script>
	</body>
</html>