<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL PAAM Services") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>

<?php
}else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}
?>
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>
<style>
.d-none {
    display: none !important;
}
</style>
    <div class="content-wrapper">
        
<style>
.cropper-container {
    background-color: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 4px;
}

.cropper-view-box {
    outline: 2px solid #0d6efd;
    outline-color: rgba(13, 110, 253, 0.75);
}

.cropper-modal {
    background-color: #000;
    opacity: 0.5;
}

/* Signature preview background */
#signature-preview {
    width: 100%;
    height: 100%;
    background: repeating-linear-gradient(
        45deg,
        #f8f9fa,
        #f8f9fa 10px,
        #e9ecef 10px,
        #e9ecef 20px
    );
}

/* Photo preview styling */
#photo-preview {
    width: 100%;
    height: 100%;
    background-color: #ffffff;
}

/* Form range customization */
.form-range::-webkit-slider-thumb {
    background-color: #0d6efd;
}

.form-range::-moz-range-thumb {
    background-color: #0d6efd;
}

/* Modal specific colors */
#photoCropModal .modal-header {
    background-color: #0d6efd !important;
}

#signatureCropModal .modal-header {
    background-color: #198754 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .cropper-container {
        height: 300px !important;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
  
  var input = document.getElementById('name_card');
  input.addEventListener('keydown', function(e){      
       var input = e.target;
       var val = input.value;
       var end = input.selectionEnd;
       if(e.keyCode == 32 && (val[end - 1] == " " || val[end] == " ")) {
         e.preventDefault();
         return false;
      }      
    });
});
</script>
 <style>
        .hidden {
            display: none;
        }
    </style>
<script>
document.addEventListener('DOMContentLoaded', function() {
  
  var input = document.getElementById('name_aadhaar');
  input.addEventListener('keydown', function(e){      
       var input = e.target;
       var val = input.value;
       var end = input.selectionEnd;
       if(e.keyCode == 32 && (val[end - 1] == " " || val[end] == " ")) {
         e.preventDefault();
         return false;
      }      
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  
  var input = document.getElementById('name_aadhaar');
  input.addEventListener('keydown', function(e){      
       var input = e.target;
       var val = input.value;
       var end = input.selectionEnd;
       if(e.keyCode == 32 && (val[end - 1] == " " || val[end] == " ")) {
         e.preventDefault();
         return false;
      }      
    });
});
</script>
        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-file-invoice"></i> &nbsp;CSF/Correction PAN Card</h3>
                            </div>
		   
<?php
function sanitizeInput($data, $type) {
    switch ($type) {
        case 'string':
            return filter_var($data, FILTER_SANITIZE_STRING);
        case 'url':
            return filter_var($data, FILTER_SANITIZE_URL);
        default:
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input data
    $amount = isset($userdata['p_nsdl']) && is_numeric($userdata['p_nsdl']) ? floatval($userdata['p_nsdl']) : '';
    $photo_link = '';
    $sign_link = '';
    $aadhaar = '';
    $email = '';
    $epan_flag = "Y";

    // Check if form has been submitted and necessary fields are set
    if (!empty($amount) && isset($_FILES['form_pdf']) && isset($_POST['name_card'])) {

        // Validate file types and sizes
        $allowed_form_exts = ['pdf'];
        $form_ext = strtolower(pathinfo($_FILES['form_pdf']['name'], PATHINFO_EXTENSION));

        if ($_FILES['form_pdf']['type'] === 'application/pdf' && $_FILES['form_pdf']['size'] < 3000000 && in_array($form_ext, $allowed_form_exts)) {
            $form_pdf = str_replace(' ', '_', sanitizeInput($_POST['name_card'], 'string')) . "-" . rand(100000, 999999) . "_Form.pdf";
            $form_link = $mw_data['root_directory_url'].$form_pdf;

            if (move_uploaded_file($_FILES['form_pdf']['tmp_name'], $mw_data['root_directory_path'] . $form_pdf)) {
                // Additional validation for other inputs
                $aadhaar = sanitizeInput($_POST['aadhaar_num'], 'string');
                $email = filter_var($_POST['email_id'], FILTER_VALIDATE_EMAIL) ? sanitizeInput($_POST['email_id'], 'string') : '';
                $nsdl_remark = 'Application Under Processing';
                if ($amount > $userdata['balance']) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Wallet!</strong> Low Balance!!
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
                } else {
                    
                    $photo_link = "";
                $sign_link = "";
                $allowed_extensions = ["jpg", "jpeg", "png", "gif"];            
         if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){  
    
    // Photo Processing
    if (!empty($_POST['cropped_photo'])) {
        // Base64 image data from cropper
        $photoData = $_POST['cropped_photo'];
        
        // Remove data:image/jpeg;base64, prefix if present
        if (strpos($photoData, 'data:image/jpeg;base64,') === 0) {
            $photoData = str_replace('data:image/jpeg;base64,', '', $photoData);
        } elseif (strpos($photoData, 'data:image/png;base64,') === 0) {
            $photoData = str_replace('data:image/png;base64,', '', $photoData);
        }
        
        // Clean the base64 data
        $photoData = str_replace(' ', '+', $photoData);
        
        // Decode base64 data
        $photoBinary = base64_decode($photoData);
        
        // Check if decode was successful
        if ($photoBinary !== false) {
            // Generate unique filename
            $photo_pdf = str_replace(' ', '_', sanitizeInput($_POST['name_card'], 'string')) . "-" . rand(100000, 999999) . "_Photo.jpg";
            
            // Save the file
            $savePath = $mw_data['root_directory_path'] . $photo_pdf;
            $fileSaved = file_put_contents($savePath, $photoBinary);
            
            if ($fileSaved !== false) {
                $photo_link = $mw_data['root_directory_url'] . $photo_pdf;
                // Optionally, you can also save this in session or database
            } else {
                // Handle file save error
                error_log("Failed to save photo: " . $savePath);
            }
        }
    } elseif (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
        // Fallback: handle direct file upload (if cropper not used)
        $photoexn = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($photoexn), $allowed_extensions)) {
            $photo_pdf = str_replace(' ', '_', sanitizeInput($_POST['name_card'], 'string')) . "-" . rand(100000, 999999) . "_Photo.jpg";
            $photo_link = $mw_data['root_directory_url'].$photo_pdf;
            move_uploaded_file($_FILES["photo"]["tmp_name"], $mw_data['root_directory_path'] . $photo_pdf);
        }
    }

    // Signature Processing
    if (!empty($_POST['cropped_signature'])) {
        // Base64 image data from cropper
        $signData = $_POST['cropped_signature'];
        
        // Determine file extension based on data URI
        $extension = 'jpg'; // default
        
        if (strpos($signData, 'data:image/jpeg;base64,') === 0) {
            $signData = str_replace('data:image/jpeg;base64,', '', $signData);
            $extension = 'jpg';
        } elseif (strpos($signData, 'data:image/png;base64,') === 0) {
            $signData = str_replace('data:image/png;base64,', '', $signData);
            $extension = 'png';
        }
        
        // Clean the base64 data
        $signData = str_replace(' ', '+', $signData);
        
        // Decode base64 data
        $signBinary = base64_decode($signData);
        
        // Check if decode was successful
        if ($signBinary !== false) {
            // Generate unique filename
            $sign_pdf = str_replace(' ', '_', sanitizeInput($_POST['name_card'], 'string')) . "-" . rand(100000, 999999) . "_Sign." . $extension;
            
            // Save the file
            $savePath = $mw_data['root_directory_path'] . $sign_pdf;
            $fileSaved = file_put_contents($savePath, $signBinary);
            
            if ($fileSaved !== false) {
                $sign_link = $mw_data['root_directory_url'] . $sign_pdf;
                // Optionally, you can also save this in session or database
            } else {
                // Handle file save error
                error_log("Failed to save signature: " . $savePath);
            }
        }
    } elseif (isset($_FILES["sign"]) && $_FILES["sign"]["error"] === UPLOAD_ERR_OK) {
        // Fallback: handle direct file upload (if cropper not used)
        $signexn = pathinfo($_FILES["sign"]["name"], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($signexn), $allowed_extensions)) {
            $sign_pdf = str_replace(' ', '_', sanitizeInput($_POST['name_card'], 'string')) . "-" . rand(100000, 999999) . "_Sign.jpg";
            $sign_link = $mw_data['root_directory_url'].$sign_pdf;
            move_uploaded_file($_FILES["sign"]["tmp_name"], $mw_data['root_directory_path'] . $sign_pdf);
        }
    }
    
}
         
                   $response = new stdClass();
                    $response->full_name = sanitizeInput($_POST['full_name'], 'string');
                    $response->father_name = sanitizeInput($_POST['father_name'], 'string');
                    $response->date_brith = sanitizeInput($_POST['date_brith'], 'string');
                    $response->gender = sanitizeInput($_POST['gender_c'], 'string');
                    $response->address = sanitizeInput($_POST['address'], 'string');
                    $response->phone_email = sanitizeInput($_POST['phone_email'], 'string');
                    $response->mothermismatch = sanitizeInput($_POST['mothermismatch'], 'string');
                    $response->proofofidentity = isset($_POST['proofofidentity']) ? 'Y' : 'N';
$response->proofofaddress = isset($_POST['proofofaddress']) ? 'Y' : 'N';
$response->proofofdob = isset($_POST['proofofdob']) ? 'Y' : 'N';
$response->Documentaryproofinsupport = isset($_POST['Documentaryproofinsupport']) ? 'Y' : 'N';
$response->copyofpan = isset($_POST['copyofpan']) ? 'Y' : 'N';
                    $changes = json_encode($response, true); 

                    // Update balance
                    $new_bal = $userdata['balance'] - $amount;
                    $sqlu = $conn->prepare("UPDATE loginusers SET balance=? WHERE id=?");
                    $sqlu->execute([$new_bal, $userdata['id']]);

// Assign values to variables first
$reference = 'TXN' . $order_id;
$remark = sanitizeInput($_POST['name_aadhaar'], 'string') . "-" . sanitizeInput($_POST['aadhaar_num'], 'string');
$mode = 'NSDLPANCSF';
$type = 'debit';
$status = 'success';

// Insert transaction record
$txnsql = "INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
    VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
$txn = $conn->prepare($txnsql);

$txn->bindParam(':date_time', $date_time);
$txn->bindParam(':user', $userdata['username']);
$txn->bindParam(':bank', $userdata['username']);
$txn->bindParam(':mode', $mode); // Use variables instead of literals
$txn->bindParam(':type', $type);
$txn->bindParam(':amount', $amount);
$txn->bindParam(':balance', $new_bal);
$txn->bindParam(':reference', $reference);
$txn->bindParam(':remark', $remark);
$txn->bindParam(':status', $status);

$txn->execute();


// Assign values to variables first
$web_url = $_SERVER['SERVER_NAME'];
$order_id_sanitized = sanitizeInput($order_id, 'string');
$type = 'csfpan';
$cat_applicant = sanitizeInput($_POST['cat_applicant'], 'string');
$pan_number = sanitizeInput($_POST['pan_number'], 'string');
$l_name = sanitizeInput(strtoupper($_POST['l_name']), 'string');
$f_name = sanitizeInput(strtoupper($_POST['f_name']), 'string');
$m_name = sanitizeInput(strtoupper($_POST['m_name']), 'string');
$name_card = sanitizeInput(strtoupper($_POST['name_card']), 'string');
$dob = sanitizeInput($_POST['dob'], 'string');
$gender = sanitizeInput(strtoupper($_POST['gender']), 'string');
$fal_name = sanitizeInput(strtoupper($_POST['fal_name']), 'string');
$faf_name = sanitizeInput(strtoupper($_POST['faf_name']), 'string');
$fam_name = sanitizeInput(strtoupper($_POST['fam_name']), 'string');
$aadhaar_num = $aadhaar;
$name_aadhaar = sanitizeInput(strtoupper($_POST['name_aadhaar']), 'string');
$mob_num = sanitizeInput($_POST['mob_num'], 'string');
$email_id = sanitizeInput($email, 'string');
$add_communication = sanitizeInput(strtoupper($_POST['add_communication']), 'string');
$address1 = sanitizeInput(strtoupper($_POST['address1']), 'string');
$address2 = sanitizeInput(strtoupper($_POST['address2']), 'string');
$address3 = sanitizeInput(strtoupper($_POST['address3']), 'string');
$address4 = sanitizeInput(strtoupper($_POST['address4']), 'string');
$address5 = sanitizeInput(strtoupper($_POST['address5']), 'string');
$user_state = sanitizeInput(strtoupper($_POST['user_state']), 'string');
$pincode = sanitizeInput($_POST['pincode'], 'string');
$proof_id = sanitizeInput($_POST['proof_id'], 'string');
$proof_add = sanitizeInput($_POST['proof_add'], 'string');
$proof_dob = sanitizeInput($_POST['proof_dob'], 'string');
$proof_father = sanitizeInput($_POST['proof_father'], 'string');
$registrationno = sanitizeInput($_POST['registrationno'], 'string');
$form_pdf = $form_link;
$epan_flag = $epan_flag;
$changes = $changes;
$amount = $amount;
$balance = $new_bal;
$user_id = $userdata['id'];
$date_time = $date_time;
$remark = $nsdl_remark;
$status = 'pending';

// Insert NSDL PAN details
$nsdlsql = "INSERT INTO nsdlpancard (web_url, order_id, type, cat_applicant, pan_number, l_name, f_name, m_name, name_card, dob, gender, fal_name, faf_name, fam_name, aadhaar_num, name_aadhaar, mob_num, email_id, add_communication, address1, address2, address3, address4, address5, user_state, pincode, proof_id, proof_add, proof_dob, proof_father, registrationno, form_pdf, photo, sign, epan_flag, changes, amount, balance, user_id, date_time, remark, status)
VALUES (:web_url, :order_id, :type, :cat_applicant, :pan_number, :l_name, :f_name, :m_name, :name_card, :dob, :gender, :fal_name, :faf_name, :fam_name, :aadhaar_num, :name_aadhaar, :mob_num, :email_id, :add_communication, :address1, :address2, :address3, :address4, :address5, :user_state, :pincode, :proof_id, :proof_add, :proof_dob, :proof_father, :registrationno, :form_pdf, :photo, :sign, :epan_flag, :changes, :amount, :balance, :user_id, :date_time, :remark, :status)";
$nsdl = $conn->prepare($nsdlsql);

// Bind parameters for NSDL PAN details
$nsdl->bindParam(':web_url', $web_url);
$nsdl->bindParam(':order_id', $order_id_sanitized);
$nsdl->bindParam(':type', $type);
$nsdl->bindParam(':cat_applicant', $cat_applicant);
$nsdl->bindParam(':pan_number', $pan_number);
$nsdl->bindParam(':l_name', $l_name);
$nsdl->bindParam(':f_name', $f_name);
$nsdl->bindParam(':m_name', $m_name);
$nsdl->bindParam(':name_card', $name_card);
$nsdl->bindParam(':dob', $dob);
$nsdl->bindParam(':gender', $gender);
$nsdl->bindParam(':fal_name', $fal_name);
$nsdl->bindParam(':faf_name', $faf_name);
$nsdl->bindParam(':fam_name', $fam_name);
$nsdl->bindParam(':aadhaar_num', $aadhaar_num);
$nsdl->bindParam(':name_aadhaar', $name_aadhaar);
$nsdl->bindParam(':mob_num', $mob_num);
$nsdl->bindParam(':email_id', $email_id);
$nsdl->bindParam(':add_communication', $add_communication);
$nsdl->bindParam(':address1', $address1);
$nsdl->bindParam(':address2', $address2);
$nsdl->bindParam(':address3', $address3);
$nsdl->bindParam(':address4', $address4);
$nsdl->bindParam(':address5', $address5);
$nsdl->bindParam(':user_state', $user_state);
$nsdl->bindParam(':pincode', $pincode);
$nsdl->bindParam(':proof_id', $proof_id);
$nsdl->bindParam(':proof_add', $proof_add);
$nsdl->bindParam(':proof_dob', $proof_dob);
$nsdl->bindParam(':proof_father', $proof_father);
$nsdl->bindParam(':registrationno', $registrationno);
$nsdl->bindParam(':form_pdf', $form_pdf);
$nsdl->bindParam(':photo', $photo_link);
$nsdl->bindParam(':sign', $sign_link);
$nsdl->bindParam(':epan_flag', $epan_flag);
$nsdl->bindParam(':changes', $changes);
$nsdl->bindParam(':amount', $amount);
$nsdl->bindParam(':balance', $balance);
$nsdl->bindParam(':user_id', $user_id);
$nsdl->bindParam(':date_time', $date_time);
$nsdl->bindParam(':remark', $remark);
$nsdl->bindParam(':status', $status);

// Execute the statement
$nsdl->execute();

                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> Your request has been processed successfully.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
                    echo '<script>
    setTimeout(function(){
        window.open("nsdlreceipt?order_id='.$order_id_sanitized.'", "_blank");
    }, 1000);
</script>';
echo '<script>setTimeout(function(){window.location.href="list_of_pan_card";},5000)</script>';
                }
            }else{
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Failed to upload form PDF.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>';
            }
        }else{
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Invalid file type or size for form PDF.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
        }
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Please fill in all required fields.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
    }
}

?>
        
                                <div class="card-body">
                                    
                  <form class="user" action="" method="POST" enctype="multipart/form-data">

               
                <div class="form-group row">
                   <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>PAN Number <span class="text-danger">*<span></label>
<input name="cat_applicant" class="form-control" autocomplete="off" type="hidden" value="Individual"  required>		
<input name="pan_number" value="<?= htmlspecialchars($_POST['pan_number'] ?? '') ?>" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Please enter correct Pan number DEMO ABCDE1234F" class="form-control" autocomplete="off" placeholder="Enter Pan Number" maxlength="10" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" id="pan_number"   required>	
                    </div>
                    
                  <div class="col-sm-6 mb-3">
                    <label>Full Name (As per Aadhaar) <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" id="name_card" placeholder="Name (As per Aadhaar)" name="name_card" value="<?= htmlspecialchars($_POST['name_card'] ?? '') ?>" onblur="removeWhitespace(this)" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
                  
                  <div class="col-sm-3 mb-3">
                    <label>Last Name/ Surname <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Last Name/ Surname" name="l_name" value="<?= htmlspecialchars($_POST['l_name'] ?? '') ?>" oninput="normalizeInput(this)" onblur="removeWhitespace(this)" onchange="this.value = this.value.toUpperCase();" id="l_name" onkeyup="GetName(this.value)" onblur="this.value = this.value.toUpperCase();" required pattern=".{2,}" title="One digit name not valid plz update aadhar">
                  </div>
                  
                  <div class="col-sm-3 mb-3">
                    <label>First Name</label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="First Name" name="f_name" value="<?= htmlspecialchars($_POST['f_name'] ?? '') ?>" oninput="normalizeInput(this)" onblur="removeWhitespace(this)" onchange="this.value = this.value.toUpperCase();" id="f_name" onkeyup="GetName(this.value)" onblur="this.value = this.value.toUpperCase();"pattern=".{2,}" title="One digit name not valid plz update aadhar">
                  </div>
                  
                  <div class="col-sm-3 mb-3">
                    <label>Middle Name</label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Middle Name" name="m_name" value="<?= htmlspecialchars($_POST['m_name'] ?? '') ?>" oninput="normalizeInput(this)" onblur="removeWhitespace(this)" onchange="this.value = this.value.toUpperCase();" id="m_name" onkeyup="GetName(this.value)" onblur="this.value = this.value.toUpperCase();"pattern=".{2,}" title="One digit name not valid plz update aadhar">
                  </div>
				  
				   
				  <div class="col-sm-3 mb-3">
                    <label>Date of Birth / Incorporation <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="dd/MM/yyyy" name="dob" id="dob" value="<?= htmlspecialchars($_POST['dob'] ?? '') ?>" onclick=" var v = this.value; if (v.match(/^\d{2}$/) !== null) { this.value = v + '/'; } else if (v.match(/^\d{2}\/\d{2}$/) !== null) { this.value = v + '/'; }" onkeyup=" var v = this.value; if (v.match(/^\d{2}$/) !== null) { this.value = v + '/'; } else if (v.match(/^\d{2}\/\d{2}$/) !== null) { this.value = v + '/'; }" maxlength="10" required>
                  </div>
                 
                  
				   <div class="col-sm-3 mb-3 individual-fields">
                    <label>Gender <span class="text-danger">*<span></label> 
                    <?php
$selected_gender = htmlspecialchars($_POST['gender'] ?? '');
?>
					<select name="gender" id="gender" data-required="true" class="form-control" required>
        <option value="">Please Select</option>
        <option value="Male" <?= $selected_gender === 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $selected_gender === 'Female' ? 'selected' : '' ?>>Female</option>
        <option value="TransGender" <?= $selected_gender === 'TransGender' ? 'selected' : '' ?>>Transgender</option>
    </select>
                  </div>
				  
				  <div class="col-sm-4 mb-4 individual-fields">
                    <label>Father's Last Name <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" data-required="true" placeholder="Father's Last Name" name="fal_name" value="<?= htmlspecialchars($_POST['fal_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" id="fal_name" onkeyup="GetFatherName(this.value)" onchange="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" requiredpattern=".{2,}" title="One digit name not valid plz update aadhar" required>
                    <span id="completefathername" style="font-size: 12px;font-style: oblique;color:green;"></span>
                  </div>
                  <div class="col-sm-4 mb-4 individual-fields">
                    <label>Father's First Name</label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Father's First Name" name="faf_name" value="<?= htmlspecialchars($_POST['faf_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" id="faf_name" onkeyup="GetFatherName(this.value)" onchange="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"pattern=".{2,}" title="One digit name not valid plz update aadhar">
                  </div>
                  <div class="col-sm-4 mb-4 individual-fields">
                    <label>Father's Middle Name</label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Father's Middle Name" name="fam_name" value="<?= htmlspecialchars($_POST['fam_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" id="fam_name" onkeyup="GetFatherName(this.value)" onchange="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
                  </div>
				   <div class="col-sm-4 mb-4 individual-fields">
                    <label>Aadhaar Number</label> 
                    <input type="text" class="form-control" data-required="true" id="aadhaarNo" autocomplete="off" placeholder="Aadhaar Number" name="aadhaar_num" value="<?= htmlspecialchars($_POST['aadhaar_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="12" pattern="[2-9]{1}[0-9]{11}" title="Correct enter Addhar number">
                    <span id="error_app_aadhaar" style="font-size: 11px;color: red;"></span>
                  </div>
				  
                    <input type="hidden" data-required="true" class="form-control individual-fields" autocomplete="off" id="name_aadhaar" placeholder="Name As Per Aadhaar" name="name_aadhaar" value="<?= htmlspecialchars($_POST['name_aadhaar'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                  
				  
                    <div class="col-sm-3 mb-3 mb-sm-0" id="regWrapper">
                    <label>Registration Number</label> 
                    <input type="text" class="form-control" data-required="true" value="" autocomplete="off" placeholder="Enter Registration No
(for Company, Firm, Limited Liability
Partnership, Association of Persons
Body of Individuals, Artifical Juridicial
Person and Trust)" name="registrationno" id="registrationno" maxlength="13" value="<?= htmlspecialchars($_POST['registrationno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                  </div>
                  
				  
				  <div class="col-sm-3 mb-3">
                    <label>Mobile Number <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Mobile Number" name="mob_num" value="<?= htmlspecialchars($_POST['mob_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required pattern="[6-9]{1}[0-9]{9}" title="Please enter correct mobile no">
                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Email Address <span class="text-danger">*<span></label> 
                    <input type="email" class="form-control" autocomplete="off" placeholder="Email Address" name="email_id" value="<?= htmlspecialchars($_POST['email_id'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$" title="Please enter correct Email ID" required>
                  </div>
<div class="col-sm-3 mb-3">
    <label>Address for Communication <span class="text-danger">*</span></label> 
    <select name="add_communication" id="add_communication" class="form-control" required >
        <?php
        $add_communicationsel = htmlspecialchars($_POST['add_communication'] ?? '');
        ?>
        <option value="">Please Select</option>
        <option value="Residence" <?= $add_communicationsel === 'Residence' ? 'selected' : '' ?>>Residence</option>
        <option value="Office" <?= $add_communicationsel === 'Office' ? 'selected' : '' ?>>Office</option>
    </select>
</div>

 
		<div class="col-sm-3 mb-3">
    <label>Flat/Room/Door/Block No. <span class="text-danger">*</span></label>
    <input type="text" class="form-control" autocomplete="off" placeholder="Flat/Room/Door/Block No." name="address1" id="address1" value="<?= htmlspecialchars($_POST['address1'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="validateAddress(this);" required>
    <span id="address1-error" class="text-danger" style="display: none;">Value cannot be zero.</span>
</div>


<div class="col-sm-3 mb-3">
    <label>Building/Village Name <span class="text-danger">*</span></label>
    <input type="text" class="form-control" autocomplete="off" placeholder="Building/Village" name="address2" id="address2" value="<?= htmlspecialchars($_POST['address2'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" required>
</div>
<div class="col-sm-3 mb-3">
    <label>Road/Street/Lane/Post Office <span class="text-danger">*</span></label>
    <input type="text" class="form-control" autocomplete="off" placeholder="Road/Street/Lane/Post Office" name="address3" id="address3" value="<?= htmlspecialchars($_POST['address3'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" required>
</div>
<div class="col-sm-3 mb-3">
    <label>Area/Locality/Sub-Division <span class="text-danger">*</span></label>
    <input type="text" class="form-control" autocomplete="off" placeholder="Area/Locality/Sub-Division" name="address4" id="address4" value="<?= htmlspecialchars($_POST['address4'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" required>
</div>
<div class="col-sm-3 mb-3">
    <label>Town/City/District <span class="text-danger">*</span></label>
    <input type="text" class="form-control" autocomplete="off" placeholder="Town/City/District" name="address5" id="address5" value="<?= htmlspecialchars($_POST['address5'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" required>
    <span class="text-danger" id="distterror"></span>    
</div>
<div class="col-sm-3 mb-3">
    <label>State/Union Territory <span class="text-danger">*</span></label>
    <select id="user_state" name="user_state" class="form-control" required>
    <option value="">Please Select</option>
    <option value="1" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '1') ? 'selected' : '' ?>>ANDAMAN AND NICOBAR ISLANDS</option>
    <option value="2" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '2') ? 'selected' : '' ?>>ANDHRA PRADESH</option>
    <option value="3" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '3') ? 'selected' : '' ?>>ARUNACHAL PRADESH</option>
    <option value="4" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '4') ? 'selected' : '' ?>>ASSAM</option>
    <option value="5" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '5') ? 'selected' : '' ?>>BIHAR</option>
    <option value="6" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '6') ? 'selected' : '' ?>>CHANDIGARH</option>
    <option value="33" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '33') ? 'selected' : '' ?>>CHHATISHGARH</option>
    <option value="7" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '7') ? 'selected' : '' ?>>DADRA & NAGAR HAVELI</option>
    <option value="8" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '8') ? 'selected' : '' ?>>DAMAN & DIU</option>
    <option value="9" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '9') ? 'selected' : '' ?>>DELHI</option>
    <option value="10" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '10') ? 'selected' : '' ?>>GOA</option>
    <option value="11" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '11') ? 'selected' : '' ?>>GUJARAT</option>
    <option value="12" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '12') ? 'selected' : '' ?>>HARYANA</option>
    <option value="13" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '13') ? 'selected' : '' ?>>HIMACHAL PRADESH</option>
    <option value="14" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '14') ? 'selected' : '' ?>>JAMMU & KASHMIR</option>
    <option value="35" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '35') ? 'selected' : '' ?>>JHARKHAND</option>
    <option value="15" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '15') ? 'selected' : '' ?>>KARNATAKA</option>
    <option value="16" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '16') ? 'selected' : '' ?>>KERALA</option>
    <option value="37" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '37') ? 'selected' : '' ?>>LADAKH</option>
    <option value="17" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '17') ? 'selected' : '' ?>>LAKHSWADEEP</option>
    <option value="18" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '18') ? 'selected' : '' ?>>MADHYA PRADESH</option>
    <option value="19" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '19') ? 'selected' : '' ?>>MAHARASHTRA</option>
    <option value="20" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '20') ? 'selected' : '' ?>>MANIPUR</option>
    <option value="21" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '21') ? 'selected' : '' ?>>MEGHALAYA</option>
    <option value="22" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '22') ? 'selected' : '' ?>>MIZORAM</option>
    <option value="23" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '23') ? 'selected' : '' ?>>NAGALAND</option>
    <option value="24" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '24') ? 'selected' : '' ?>>ODISHA</option>
    <option value="88" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '88') ? 'selected' : '' ?>>OUTSIDE INDIA</option>
    <option value="25" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '25') ? 'selected' : '' ?>>PONDICHERRY</option>
    <option value="26" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '26') ? 'selected' : '' ?>>PUNJAB</option>
    <option value="27" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '27') ? 'selected' : '' ?>>RAJASTHAN</option>
    <option value="28" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '28') ? 'selected' : '' ?>>SIKKIM</option>
    <option value="29" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '29') ? 'selected' : '' ?>>TAMILNADU</option>
    <option value="36" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '36') ? 'selected' : '' ?>>TELANGANA</option>
    <option value="30" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '30') ? 'selected' : '' ?>>TRIPURA</option>
    <option value="31" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '31') ? 'selected' : '' ?>>UTTAR PRADESH</option>
    <option value="34" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '34') ? 'selected' : '' ?>>UTTARAKHAND</option>
    <option value="32" <?= (htmlspecialchars($_POST['user_state'] ?? '') == '32') ? 'selected' : '' ?>>WEST BENGAL</option>
</select>

    <span class="text-danger" id="stateerror"></span>                
</div>
<div class="col-sm-3 mb-3">
    <label>Pincode <span class="text-danger">*</span>
        <a href="https://pin.go24.info/" target="_blank"><b>Verify Online</b></b></a></label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Pincode" name="pincode" id="pincode" value="<?= htmlspecialchars($_POST['pincode'] ?? '') ?>" maxlength="6" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
    <span class="text-danger" id="pinerror"></span>
</div>


                
				<div class="col-sm-12 mb-3">
<h6><b>Changes Or Correction ?</b></h6>
     <input type="checkbox" name="full_name" value="Y" id="full_name" <?= isset($_POST['full_name']) ? 'checked' : '' ?>>
    <label for="full_name">Full Name</label>

	<input type="checkbox" name="father_name" value="Y" id="father_name">
    <label for="father_name">Father's Name</label>
    
    <input type="checkbox" name="mothermismatch" value="Y" id="mothermismatch" <?= isset($_POST['mothermismatch']) ? 'checked' : '' ?>>
    <label for="mothermismatch">Mother's Name</label>
	
	<input type="checkbox" name="date_brith" value="Y" id="date_brith" <?= isset($_POST['date_brith']) ? 'checked' : '' ?>>
    <label for="date_brith">Date of Birth</label>

    <input type="checkbox" name="gender_c" value="Y" id="gender_c" <?= isset($_POST['gender_c']) ? 'checked' : '' ?>>
    <label for="gender_c">Gender</label>

    <input type="checkbox" name="address" value="Y" id="address" <?= isset($_POST['address']) ? 'checked' : '' ?>>
    <label for="address">Address</label>

    <input type="checkbox" name="phone_email" value="Y" id="phone_email" <?= isset($_POST['phone_email']) ? 'checked' : '' ?>>
    <label for="phone_email">Mobile Number & Email ID</label>
	
</div><div class="col-sm-12 mb-3">
<h6><b>Declaration by Applicant or by Representative Assessee on behalf of the Applicant</b></h6>
     <input type="checkbox" name="proofofidentity" value="Y" id="proofofidentity" <?= isset($_POST['proofofidentity']) ? 'checked' : 'checked' ?>>
    <label style="font-weight: 100;" for="proofofidentity">Proof of Identity</label>

	<input type="checkbox" name="proofofaddress" value="Y" id="proofofaddress" <?= isset($_POST['proofofaddress']) ? 'checked' : 'checked' ?>>
    <label style="font-weight: 100;" for="proofofaddress">Proof of Address</label>
    
    <input type="checkbox" name="proofofdob" value="Y" id="proofofdob" <?= isset($_POST['proofofdob']) ? 'checked' : 'checked' ?>>
    <label style="font-weight: 100;" for="proofofdob">Proof of Date of Birth</label>
	
	<input type="checkbox" name="Documentaryproofinsupport" value="Y" id="Documentaryproofinsupport" <?= isset($_POST['Documentaryproofinsupport']) ? 'checked' : 'checked' ?>>
    <label style="font-weight: 100;" for="Documentaryproofinsupport">Documentary proof in support of other changes</label>

    <input type="checkbox" name="copyofpan" value="Y" id="copyofpan" <?= isset($_POST['copyofpan']) ? 'checked' : 'checked' ?>>
    <label style="font-weight: 100;" for="copyofpan">Copy of PAN</label>

	
</div></div>
				<hr>
                  <div class="form-group row">
				  <div class="col-sm-3 mb-3">
                    <label>Proof of Identity <span class="text-danger">*<span></label>
				   <select id="proof_id" name="proof_id" class="form-control" required>
					<option value="">Please Select</option>
					   <option>Certificate of Identity signed by a Gazetted Officer</option>
   <option>Certificate of Identity signed by a Member of Legislative Assembly</option>
   <option>Certificate of Identity signed by a Member of Parliament</option>
   <option>Certificate of Identity signed by a Municipal Councillor</option>
   <option>Driving License</option>
   <option>Passport</option>
   <option>Central Government Health Scheme Card</option>
   <option>Transgender Identity Card / Certificate issued under the Transgender Persons (Protection of Rights) Act 2019 having photograph of the applicant</option>
   <option>Ex-Servicemen Contributory Health Scheme photo card</option>
   <option>Bank certificate in Original on letter head from the branch (along with name and stamp of the issuing officer) containing duly attested photograph and bank account number of the applicant</option>
   <option>Photo identity card issued by the Central Government or State Government or Public Sector Undertaking.</option>
   <option>Pensioner Card having photograph of the applicant</option>
   <option>Elector's photo identity card</option>
   <option>Ration card having photograph of the applicant</option>
   <option selected>AADHAAR Card issued by the Unique Identification Authority of India</option>
   </select>
				 </div> 
				 
				 <div class="col-sm-3 mb-3">
                    <label>Proof of Address <span class="text-danger">*<span></label>
				   <select id="proof_add" name="proof_add" class="form-control" required>
					<option value="">Please Select</option>
					<option>Certificate of Address signed by a Member of Parliament</option>
   <option>Certificate of Address signed by a Municipal Councillor</option>
   <option>Driving License</option>
   <option>Certificate of Address signed by a Gazetted Officer</option>
   <option>Certificate of Address signed by a Member of Legislative Assembly</option>
   <option>Elector's photo identity card</option>
   <option>Allotment letter of accommodation issued by Central or State Government of not more than three years old</option>
   <option>Property Registration Document</option>
   <option>Consumer gas connection card or book or piped gas bill (Not more than 3 months old from date of application)</option>
   <option>Water Bill (Not more than 3 months old from the date of application)</option>
   <option>Broadband Connection Bill (Not more than 3 months old from the date of application)</option>
   <option>Latest property tax assessment order</option>
   <option>Depository account statement (Not more than 3 months old from the date of application)</option>
   <option>Electricity Bill (Not more than 3 months old from the date of application)</option>
   <option>Credit card statement (Not more than 3 months old from the date of application)</option>
   <option>Bank account statement/passbook (Not more than 3 months old from the date of application)</option>
   <option>Passport of the spouse</option>
   <option>Post office passbook having address of the applicant</option>
   <option>Domicile certificate issued by the Government</option>
   <option>Landline Telephone Bill (Not more than 3 months old from the date of application)</option>
   <option>NRE bank account statement (Not more than 3 months old from the date of application)</option>
   <option>Bank Account Statement in the country of residence (Not more than 3 months old from the date of application)</option>
   <option>Employer certificate in original</option>
   <option>Passport</option>
   <option selected>AADHAAR Card issued by the Unique Identification Authority of India</option>
					</select>
				 </div>
				 
				 <div class="col-sm-3 mb-3">
                    <label>Proof of DOB <span class="text-danger">*<span></label>
				  <select id="proof_dob" name="proof_dob" class="form-control" required>
					<option value="">Please Select</option>
					<option>Driving License</option>
   <option>Matriculation certificate</option>
   <option>Passport</option>
   <option>Birth Certificate issued by the Municipal Authority or any office authorized to issue Birth and Death Certificate by the Registrar of Birth and Death of the Indian Consulate</option>
   <option>Pension payment order</option>
   <option>Marriage certificate issued by Registrar of Marriages</option>
   <option>Affidavit sworn before a magistrate stating the date of birth</option>
   <option>Domicile certificate issued by the Government</option>
   <option>Matriculation Marksheet of recognised board</option>
   <option>Elector's photo identity card</option>
   <option>Photo identity card issued by the Central Government or State Government or Public Sector Undertaking.</option>
   <option>Central Government Health Scheme Card</option>
   <option>Ex-Servicemen Contributory Health Scheme photo card</option>
					</select>
				 </div>
				 
				  <div class="col-sm-3 mb-3 hidden" id="proof_father_container">
        <label>Proof of Father Name<span class="text-danger">*</span></label>
        <select id="proof_father" name="proof_father" class="form-control">
            <option value="">Please Select</option>
            <option>Driving Licence (In Copy)</option>
            <option>Passport</option>
            <option>Matriculation Marksheet of recognised board</option>
            <option>Elector photo identity card</option>
            <option>Ration Card</option>
            <option>No Document</option>
        </select>
    </div>
					  


				 
				  </div>
				  
				  
<div class="form-group row">	
<div class="col-sm-3 mb-3">
<label><b>Form + Documents PDF :</b><span class="text-danger">*<span></label>
<input type="file" name="form_pdf" accept="application/pdf" class="form-control" required>
<span style="font-size: 14px;font-style: italic;">Scan size less than 2 MB at 200 dpi containing both PAN form and document Photo and signature will be cropped from the PAN form</span>
</div>	
<?php if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){ ?>
        <div class="col-sm-3 mb-3 individual-fields">
            <label>Upload Photo<span class="text-danger">*</span></label>
            <input type="file" data-required="true" name="photo" id="photo-input" accept="image/gif,image/jpeg,image/jpg,image/png" class="form-control" required>
            <input type="hidden" id="cropped-photo" name="cropped_photo">
        </div>
        
        <div class="col-sm-3 mb-3">
            <label>Upload Signature<span class="text-danger">*</span></label>
            <input type="file" name="sign" id="sign-input" accept="image/gif,image/jpeg,image/jpg,image/png" class="form-control" required>
            <input type="hidden" id="cropped-signature" name="cropped_signature">
            <input type="hidden" id="adminsignature" name="adminsignature">
        </div>
<?php } ?>
				  
<div class="col-sm-2 mb-2">
<label>Charges</label>
<input id="amount" value="Fee <?php echo $userdata['p_nsdl']; ?>" class="form-control" readonly>
</div>	  
       <div class="col-sm-3">
	   <label>Apply</label>
        <button class="btn btn-primary bg-primary text-white btn-block" name="action" type="submit">Submit</button>
       </div>
       
       <div class="col-sm-2">
        <label>Fillable PDF Form</label>   
        <button class="btn btn-primary bg-primary text-white btn-block" id="printbtn" type="button">PDF Auto Fill</button>
       </div>
       
	   </div>
  
<input type="hidden" id="apptype" name="apptype" value="">
            
     </form>
     <script>

function validateAddress(input) {
    const value = input.value.trim();

    // Check if the value is only zeros
    if (/^0+$/.test(value)) {
        input.value = ''; // Clear the input
        document.getElementById('address1-error').style.display = 'block'; // Show error message
        return false;
    } else {
        document.getElementById('address1-error').style.display = 'none'; // Hide error message
        return true;
    }
}

// Optionally, validate on form submission
document.querySelector('form').addEventListener('submit', function(e) {
    const addressInput = document.getElementById('address1');
    if (/^0+$/.test(addressInput.value.trim())) {
        e.preventDefault(); // Prevent form submission
        addressInput.focus(); // Focus on the input
        document.getElementById('address1-error').style.display = 'block'; // Show error message
    }
});
</script>
<script>
function validateAddress(input) {
    const value = input.value.trim();

    // Check if the value is only zeros
    if (/^0+$/.test(value)) {
        input.value = ''; // Clear the input
        document.getElementById('address1-error').style.display = 'block'; // Show error message
        return false;
    } else {
        document.getElementById('address1-error').style.display = 'none'; // Hide error message
        return true;
    }
}

// Optionally, validate on form submission
document.querySelector('form').addEventListener('submit', function(e) {
    const addressInput = document.getElementById('address1');
    if (/^0+$/.test(addressInput.value.trim())) {
        e.preventDefault(); // Prevent form submission
        addressInput.focus(); // Focus on the input
        document.getElementById('address1-error').style.display = 'block'; // Show error message
    }
});
</script>
<script>

function normalizeInput(input) {
  // Remove extra spaces inside the input and keep single spaces
  input.value = input.value.replace(/\s+/g, ' ');
}
function removeWhitespace(input) {
            input.value = input.value.trim();
        }

</script>


    
<script defer>
$(document).ready(function () {
  $('#printbtn').click(function () {
    const d = new Date($('input[name=dob]').val());
    const currentYear = new Date().getFullYear();
    const dobYear = d.getFullYear();
    const dobed = currentYear - dobYear;

    let title = "Ms";
    if ($('#gender').val() === "Male") {
      title = "Shri";
    } else if ($('#gender').val() === "Female" && dobed > 17) {
      title = "Smt";
    } else if ($('#gender').val() === "Female") {
      title = "Kumari";
    }

    // State map
    const stateMap = {
      "1": "Andaman And Nicobar Islands", "2": "Andhra Pradesh", "3": "Arunachal Pradesh", "4": "Assam", "5": "Bihar",
      "6": "Chandigarh", "7": "Dadra and Nagar Haveli", "8": "Daman and Diu", "9": "Delhi", "10": "Goa", "11": "Gujarat",
      "12": "Haryana", "13": "Himachal Pradesh", "14": "Jammu and Kashmir", "15": "Karnataka", "16": "Kerala",
      "17": "LAKHSWADEEP", "18": "Madhya Pradesh", "19": "Maharashtra", "20": "Manipur", "21": "Meghalaya",
      "22": "Mizoram", "23": "Nagaland", "24": "Orissa", "25": "Puducherry", "26": "Punjab", "27": "Rajasthan",
      "28": "Sikkim", "29": "Tamil Nadu", "30": "Tripura", "31": "Uttar Pradesh", "32": "West Bengal",
      "33": "Chhattisgarh", "34": "Uttarakhand", "35": "Jharkhand", "36": "Telangana"
    };

    let userState = stateMap[$("select[name=user_state]").val()] || "";

    const formData = new FormData();

    // Form fields
    formData.append("bold_font", "normal");
    formData.append("pan_no", $('#pan_number').val());
    formData.append("title", title);
    formData.append("fname", $('#f_name').val());
    formData.append("mname", $('#m_name').val());
    formData.append("lname", $('#l_name').val());
    formData.append("gender", $('#gender').val());
    formData.append("registrationno", $('#registrationno').val());
    formData.append("apptype", $('#apptype').val());
    formData.append("dob", $('#dob').val());
    formData.append("age", "");
    formData.append("printname", $('#name_card').val());

    formData.append("f_fname", $('input[name=faf_name]').val());
    formData.append("f_mname", $('input[name=fam_name]').val());
    formData.append("f_lname", $('input[name=fal_name]').val());

    formData.append("address_comm", $('#add_communication').val());

formData.append("fullname", $('#full_name').is(':checked') ? "Y" : "");
formData.append("father_name", $('#father_name').is(':checked') ? "Y" : "");
formData.append("date_brith", $('#date_brith').is(':checked') ? "Y" : "");
formData.append("gender_c", $('#gender_c').is(':checked') ? "Y" : "");
formData.append("address", $('#address').is(':checked') ? "Y" : "");
formData.append("mothermismatch", $('#mothermismatch').is(':checked') ? "Y" : "");
formData.append("phonemail", $('#phone_email').is(':checked') ? "Y" : "");
formData.append("Documentaryproofinsupport", $('#Documentaryproofinsupport').is(':checked') ? "Y" : "");
	formData.append("copyofpan", $('#copyofpan').is(':checked') ? "Y" : "");
	formData.append("proofofdob", $('#proofofdob').is(':checked') ? "Y" : "");
	formData.append("proofofaddress", $('#proofofaddress').is(':checked') ? "Y" : "");
	formData.append("proofofidentity", $('#proofofidentity').is(':checked') ? "Y" : "");
    formData.append("office_flat", $('input[name=address1]').val());
    formData.append("office_building", $('input[name=address2]').val());
    formData.append("office_street", $('input[name=address3]').val());
    formData.append("office_area", $('input[name=address4]').val());
    formData.append("office_town", $('input[name=address5]').val());
    formData.append("office_state", userState);
    formData.append("office_pincode", $('input[name=pincode]').val());

    formData.append("mobile", $('input[name=mob_num]').val());
    formData.append("email", $('input[name=email_id]').val());
    formData.append("printmf", "Father");
    formData.append("capacity", "HIMSELF/HERSELF");

    formData.append("aadhaarno", $('input[name=aadhaar_num]').val());
    formData.append("aadhaarname", $('#name_card').val());
let photoInput = $('input[name="photo"]')[0];
let signInput  = $('input[name="sign"]')[0];

let photoFile = photoInput && photoInput.files.length > 0 ? photoInput.files[0] : null;
let signFile  = signInput && signInput.files.length > 0 ? signInput.files[0] : null;
     // Handle Photo - ALWAYS send as "photo" field
        const croppedPhoto = $('#cropped-photo').val();
        
        if (croppedPhoto) {
            // Convert base64 to blob
            const photoBlob = base64ToBlob(croppedPhoto);
            if (photoBlob) {
                // Send as "photo" field (same as file upload)
                formData.append("photo", photoBlob, getFileName(croppedPhoto, "photo"));
            }
        } else if (photoFile) {
            // Use original file if no cropped version
            formData.append("photo", photoFile);
        } 
        
        // Handle Signature - ALWAYS send as "sign" field
        const croppedSignature = $('#cropped-signature').val();
        
        if (croppedSignature) {
            // Convert base64 to blob
            const signBlob = base64ToBlob(croppedSignature);
            if (signBlob) {
                // Send as "sign" field (same as file upload)
                formData.append("sign", signBlob, getFileName(croppedSignature, "signature"));
            }
        } else if (signFile) {
            // Use original file if no cropped version
            formData.append("sign", signFile);
        }

    // Submit form via fetch
    fetch("https://" + window.location.hostname + "/dist/paamform/csf_pdf_form_filling_naya.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.blob())
    .then(blob => {
      const url = window.URL.createObjectURL(blob);
      window.open(url, '_blank');
    })
    .catch(err => {
      console.error("Form submission failed", err);
    });
    
    // Helper function to convert base64 to blob
    function base64ToBlob(base64Data) {
        try {
            // Split the base64 string
            const parts = base64Data.split(';base64,');
            if (parts.length !== 2) {
                console.error('Invalid base64 data');
                return null;
            }
            
            const contentType = parts[0].split(':')[1];
            const raw = window.atob(parts[1]);
            const rawLength = raw.length;
            const uInt8Array = new Uint8Array(rawLength);
            
            for (let i = 0; i < rawLength; ++i) {
                uInt8Array[i] = raw.charCodeAt(i);
            }
            
            return new Blob([uInt8Array], { type: contentType });
        } catch (error) {
            console.error('Error converting base64 to blob:', error);
            return null;
        }
    }
    
    // Helper function to get filename from base64
    function getFileName(base64Data, type) {
        let extension = 'jpg';
        
        if (base64Data.includes('image/png')) {
            extension = 'png';
        } else if (base64Data.includes('image/gif')) {
            extension = 'gif';
        }
        
        return type + '.' + extension;
    }
  });
});
</script>
 
<script>
$(document).ready(function(){
    $('#pincode, input[name=address5]').change(function(){
        let StateName;  
        switch($("select[name=user_state]").val()) {
            case "1":
                StateName = "Andaman And Nicobar Islands";
                break; 
            case "2":
                StateName = "Andhra Pradesh";
                break;
            case "3":
                StateName = "Arunachal Pradesh";
                break;
            case "4":
                StateName = "Assam";
                break;
            case "5":
                StateName = "Bihar";
                break;
            case "6":
                StateName = "Chandigarh";
                break;
            case "33":
                StateName = "Chhattisgarh";
                break;
            case "7":
                StateName = "Dadra and Nagar Haveli";
                break;
            case "8":
                StateName = "Daman and Diu";
                break;
            case "9":
                StateName = "Delhi";
                break;
            case "10":
                StateName = "Goa";
                break;
            case "11":
                StateName = "Gujarat";
                break;
            case "12":
                StateName = "Haryana";
                break;
            case "13":
                StateName = "Himachal Pradesh";
                break;
            case "14":
                StateName = "Jammu and Kashmir";
                break;
            case "35":
                StateName = "Jharkhand";
                break;
            case "15":
                StateName = "Karnataka";
                break;
            case "16":
                StateName = "Kerala";
                break;
            case "17":
                StateName = "LAKHSWADEEP";
                break;
            case "18":
                StateName = "Madhya Pradesh";
                break;
            case "19":
                StateName = "Maharashtra";
                break;
            case "20":
                StateName = "Manipur";
                break;
            case "21":
                StateName = "Meghalaya";
                break;
            case "22":
                StateName = "Mizoram";
                break;
            case "23":
                StateName = "Nagaland";
                break;
            case "24":
                StateName = "Orissa";
                break;
            case "25":
                StateName = "Puducherry";
                break;
            case "26":
                StateName = "Punjab";
                break;
            case "27":
                StateName = "Rajasthan";
                break;
            case "28":
                StateName = "Sikkim";
                break;
            case "29":
                StateName = "Tamil Nadu";
                break;
            case "30":
                StateName = "Tripura";
                break;
            case "36":
                StateName = "Telangana";
                break;
            case "31":
                StateName = "Uttar Pradesh";
                break;
            case "34":
                StateName = "Uttarakhand";
                break;
            case "32":
                StateName = "West Bengal";
                break;
            default:
                StateName = "";
                break;
        }

        if ($('#pincode').val() !== "") {
            $.ajax({
                type: 'GET',
                url: '<?php echo $siteurl; ?>pinfind',
                dataType: "text",
                data: 'pincode=' + $('#pincode').val(),
                success: function(resp) {
                    obj = JSON.parse(resp); 
                    if (obj.Message == "No records found" && $('#pincode').val()) {
                        alert("Invalid PIN Code, Please Enter a Valid PIN Code");
                    }

                    if (obj.District.toUpperCase() !== $('input[name=address5]').val().toUpperCase() && $('#pincode').val()) {
                        $('#distterror').text(obj.District);
                        $('#distterror').removeAttr('class').addClass("text-danger");
                        alert("Enter Valid District Name, This District does not match the entered PIN code");
                    } else {
                        $('#distterror').text("Matched");  
                        $('#distterror').removeAttr('class').addClass("text-success");
                    }

                    if (obj.State.toUpperCase() !== StateName.toUpperCase() && $('#pincode').val()) {
                        $('#stateerror').text(obj.State);
                        $('#stateerror').removeAttr('class').addClass("text-danger");
                        alert("Enter Valid State Name, This State does not match the entered PIN code");
                    } else {
                        $('#stateerror').text("Matched");  
                        $('#stateerror').removeAttr('class').addClass("text-success");
                    }
                },
                error: function() {
                    console.log('Something went wrong! Please contact customer support');
                }
            });
        }
    });
});//document ready

</script> 
                                </div>
                          </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const currentUrl = window.location.href;
    const storedData = localStorage.getItem(currentUrl);

    if (storedData) {
        const parsedData = JSON.parse(storedData);
        const now = new Date().getTime();

        if (now - parsedData.timestamp < 1200000) {
            for (const [key, value] of Object.entries(parsedData.formData)) {
                const input = document.querySelector(`[name="${key}"]`);
                if (!input) continue;

                // 🚫 Skip file inputs
                if (input.type === "file") continue;

                input.value = value;

                // 🔥 agar DOB restore ho raha hai to function auto-call
                if (input.id === "dob") {
                    input.dispatchEvent(new Event('change'));
                }
            }
        } else {
            localStorage.removeItem(currentUrl);
        }
    }
});


document.querySelector('form').addEventListener('input', function(event) {
    const formData = new FormData(event.target.form);
    const formObject = {};
    formData.forEach((value, key) => {
        formObject[key] = value;
    });

    const currentUrl = window.location.href;
    const dataToStore = {
        formData: formObject,
        timestamp: new Date().getTime() // Store the current time
    };
    
    localStorage.setItem(currentUrl, JSON.stringify(dataToStore));
});

document.querySelector('form').addEventListener('submit', function(event) {
    const currentUrl = window.location.href;
    // Clear localStorage for the current URL on successful submission
    localStorage.removeItem(currentUrl);
});
</script>

<script>
        document.getElementById('father_name').addEventListener('change', function() {
            var proofFatherContainer = document.getElementById('proof_father_container');
            var proofFatherSelect = document.getElementById('proof_father');

            if (this.checked) {
                proofFatherContainer.classList.remove('hidden');
                proofFatherSelect.setAttribute('required', 'required');
            } else {
                proofFatherContainer.classList.add('hidden');
                proofFatherSelect.removeAttribute('required');
                proofFatherSelect.value = '';  // Reset the select value
            }
        });
    </script>
<?php if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){

?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">


<!-- Photo Crop Modal -->
<div class="modal fade" id="photoCropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Crop Photo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="cropper-container" style="height: 400px;">
                            <img id="photo-cropper-image" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="controls">
                            <h6>Photo Adjustments</h6>
                            
                            <!-- Brightness Control -->
                            <div class="mb-3">
                                <label class="form-label">Brightness</label>
                                <input type="range" class="form-range" id="photo-brightness" min="0" max="200" value="100">
                                <div class="d-flex justify-content-between small">
                                    <span>Dark</span>
                                    <span id="photo-brightness-value">100%</span>
                                    <span>Bright</span>
                                </div>
                            </div>
                            
                            <!-- Contrast Control -->
                            <div class="mb-3">
                                <label class="form-label">Contrast</label>
                                <input type="range" class="form-range" id="photo-contrast" min="0" max="200" value="100">
                                <div class="d-flex justify-content-between small">
                                    <span>Low</span>
                                    <span id="photo-contrast-value">100%</span>
                                    <span>High</span>
                                </div>
                            </div>
                            
                            <!-- Aspect Ratio -->
                            <div class="mb-3" style="display:none">
                                <label class="form-label">Aspect Ratio</label>
                                <select class="form-select" id="photo-aspect-ratio">
                                    <option value="NaN">Free</option>
                                    <option value="1">Square (1:1)</option>
                                    <option value="3/4">Portrait (3:4)</option>
                                    <option value="4/3">Landscape (4:3)</option>
                                    <option value="2/3">2:3</option>
                                    <option value="3/2">3:2</option>
                                </select>
                            </div>
                            
                            <!-- Preview -->
                            <div class="mt-3">
                                <h6>Preview</h6>
                                <div class="preview-container" style="width: 150px; height: 150px; overflow: hidden; margin: 0 auto;">
                                    <div id="photo-preview"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="save-photo-crop">Save Photo</button>
            </div>
        </div>
    </div>
</div>

<!-- Signature Crop Modal -->
<div class="modal fade" id="signatureCropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Crop Signature</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="cropper-container" style="height: 400px;">
                            <img id="signature-cropper-image" class="img-fluid">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="controls">
                            <h6>Signature Adjustments</h6>
                            
                            <!-- Background Options -->
                            <div class="mb-3">
                                <label class="form-label">Background</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="signature-bg" id="bg-white" value="white" checked>
                                    <label class="form-check-label" for="bg-white">
                                        White Background
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="signature-bg" id="bg-transparent" value="transparent">
                                    <label class="form-check-label" for="bg-transparent">
                                        Transparent Background
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Enhance Signature -->
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="enhance-signature" checked>
                                    <label class="form-check-label" for="enhance-signature">Enhance Signature</label>
                                </div>
                                <small class="text-muted">Automatically remove background and enhance signature visibility</small>
                            </div>
                            
                            <!-- Brightness Control -->
                            <div class="mb-3">
                                <label class="form-label">Signature Darkness</label>
                                <input type="range" class="form-range" id="signature-darkness" min="0" max="200" value="50">
                                <div class="d-flex justify-content-between small">
                                    <span>Light</span>
                                    <span id="signature-darkness-value">50%</span>
                                    <span>Dark</span>
                                </div>
                            </div>
                            
                            <!-- Threshold Control -->
                            <div class="mb-3">
                                <label class="form-label">Threshold</label>
                                <input type="range" class="form-range" id="signature-threshold" min="0" max="255" value="150">
                                <div class="d-flex justify-content-between small">
                                    <span>Low</span>
                                    <span id="signature-threshold-value">150</span>
                                    <span>High</span>
                                </div>
                                <small class="text-muted">Adjust sensitivity for background removal</small>
                            </div>
                            
                            <!-- Preview -->
                            <div class="mt-3">
                                <h6>Preview</h6>
                                <div class="preview-container bg-light p-2" style="width: 200px; height: 100px; margin: 0 auto; border: 1px solid #dee2e6;">
                                    <div id="signature-preview"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="save-signature-crop">Save Signature</button>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    // Global variables for both croppers
    let photoCropper = null;
    let signatureCropper = null;
    let currentPhotoFile = null;
    let currentSignatureFile = null;
    
    // Photo Crop Functionality
    $('#photo-input').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            currentPhotoFile = file;
            const reader = new FileReader();
            
            reader.onload = function(event) {
                $('#photoCropModal').modal('show');
                const image = document.getElementById('photo-cropper-image');
                image.src = event.target.result;
                
                // Destroy previous cropper if exists
                if (photoCropper) {
                    photoCropper.destroy();
                }
                
                // Initialize photo cropper with white background
                setTimeout(() => {
                    photoCropper = new Cropper(image, {
    viewMode: 1,
    autoCropArea: 0.9,
    aspectRatio: 3.5 / 4.5, // ✅ PAN Photo Ratio
    background: false,
    ready() {
        $('.cropper-container').css('background-color', '#ffffff');
        updatePhotoPreview();
    },
    crop() {
        updatePhotoPreview();
    }
});
                }, 200);
            };
            
            reader.readAsDataURL(file);
        }
    });
    
    // Photo brightness control
    $('#photo-brightness').on('input', function() {
        const value = $(this).val();
        $('#photo-brightness-value').text(value + '%');
        
        if (photoCropper) {
            const image = photoCropper.getCroppedCanvas();
            applyPhotoFilter(image);
        }
    });
    
    // Photo contrast control
    $('#photo-contrast').on('input', function() {
        const value = $(this).val();
        $('#photo-contrast-value').text(value + '%');
        
        if (photoCropper) {
            const image = photoCropper.getCroppedCanvas();
            applyPhotoFilter(image);
        }
    });
    
    // Photo aspect ratio change
    $('#photo-aspect-ratio').on('change', function() {
        if (photoCropper) {
            const ratio = $(this).val();
            if (ratio === 'NaN') {
                photoCropper.setAspectRatio(NaN);
            } else {
                photoCropper.setAspectRatio(eval(ratio));
            }
        }
    });
    
    // Apply filters to photo
    function applyPhotoFilter(canvas) {
        if (!canvas) return;
        
        const brightness = $('#photo-brightness').val() / 100;
        const contrast = $('#photo-contrast').val() / 100;
        
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;
        const ctx = tempCanvas.getContext('2d');
        
        // Apply brightness and contrast
        ctx.filter = `brightness(${brightness}) contrast(${contrast})`;
        ctx.drawImage(canvas, 0, 0);
        
        // Show in preview
        const previewContainer = document.getElementById('photo-preview');
        previewContainer.innerHTML = '';
        const previewImg = document.createElement('img');
        previewImg.src = tempCanvas.toDataURL('image/jpeg', 0.9);
        previewImg.style.width = '100%';
        previewImg.style.height = '100%';
        previewContainer.appendChild(previewImg);
        
        return tempCanvas;
    }
    
    // Update photo preview
    function updatePhotoPreview() {
        if (!photoCropper) return;
        
        const canvas = photoCropper.getCroppedCanvas({
            imageSmoothingQuality: 'high',
            fillColor: '#ffffff'
        });
        
        applyPhotoFilter(canvas);
    }
    
    // Save photo crop
    $('#save-photo-crop').on('click', function() {
        if (!photoCropper) return;
        
        const canvas = photoCropper.getCroppedCanvas({
            imageSmoothingQuality: 'high',
            fillColor: '#ffffff'
        });
        
        // Apply final filters
        const finalCanvas = applyPhotoFilter(canvas);
        
        // Convert to base64
        const croppedDataUrl = finalCanvas.toDataURL('image/jpeg', 0.9);
        
        // Save to hidden input
        $('#cropped-photo').val(croppedDataUrl);
        
        // Show preview
        $('#photo-input')
    .siblings('.mt-2')
    .remove();
        $('#photo-input').siblings('label').after(
            '<div class="mt-2"><img src="' + croppedDataUrl + '" style="max-width: 100px; max-height: 100px;" class="img-thumbnail"></div>'
        );
        
        $('#photoCropModal').modal('hide');
    });
    
    // Signature Crop Functionality
    $('#sign-input').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            currentSignatureFile = file;
            const reader = new FileReader();
            
            reader.onload = function(event) {
                $('#signatureCropModal').modal('show');
                const image = document.getElementById('signature-cropper-image');
                image.src = event.target.result;
                
                // Destroy previous cropper if exists
                if (signatureCropper) {
                    signatureCropper.destroy();
                }
                
                // Initialize signature cropper
                setTimeout(() => {
                    signatureCropper = new Cropper(image, {
    viewMode: 1,
    autoCropArea: 0.9,
    background: false,
    ready() {
        $('.cropper-container').css('background-color', '#ffffff');
        updateSignaturePreview();
    },
    crop() {
        updateSignaturePreview();
    }
});
                }, 200);
            };
            
            reader.readAsDataURL(file);
        }
    });
    
    // Signature controls
    $('#signature-darkness').on('input', function() {
        const value = $(this).val();
        $('#signature-darkness-value').text(value + '%');
        updateSignaturePreview();
    });
    
    $('#signature-threshold').on('input', function() {
        const value = $(this).val();
        $('#signature-threshold-value').text(value);
        updateSignaturePreview();
    });
    
    $('input[name="signature-bg"]').on('change', updateSignaturePreview);
    $('#enhance-signature').on('change', updateSignaturePreview);
    
    // Process signature with background removal
    function processSignature(canvas) {
        if (!canvas) return null;
        
        const threshold = parseInt($('#signature-threshold').val());
        const enhance = $('#enhance-signature').is(':checked');
        const bgType = $('input[name="signature-bg"]:checked').val();
        const darkness = $('#signature-darkness').val() / 100;
        
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;
        const ctx = tempCanvas.getContext('2d');
        
        // Draw original image
        ctx.drawImage(canvas, 0, 0);
        
        if (enhance) {
            // Get image data for processing
            const imageData = ctx.getImageData(0, 0, tempCanvas.width, tempCanvas.height);
            const data = imageData.data;
            
            for (let i = 0; i < data.length; i += 4) {
                const r = data[i];
                const g = data[i + 1];
                const b = data[i + 2];
                
                // Calculate grayscale value
                const gray = 0.299 * r + 0.587 * g + 0.114 * b;
                
                if (bgType === 'white') {
                    // White background: convert light pixels to white, dark pixels to black
                    if (gray > threshold) {
                        // Background - make white
                        data[i] = 255;
                        data[i + 1] = 255;
                        data[i + 2] = 255;
                    } else {
                        // Signature - adjust darkness
                        data[i] = Math.max(0, r * darkness);
                        data[i + 1] = Math.max(0, g * darkness);
                        data[i + 2] = Math.max(0, b * darkness);
                    }
                    data[i + 3] = 255; // Full opacity
                } else {
                    // Transparent background
                    if (gray > threshold) {
                        // Make background transparent
                        data[i + 3] = 0;
                    } else {
                        // Signature - adjust darkness and keep opaque
                        data[i] = Math.max(0, r * darkness);
                        data[i + 1] = Math.max(0, g * darkness);
                        data[i + 2] = Math.max(0, b * darkness);
                        data[i + 3] = 255;
                    }
                }
            }
            
            ctx.putImageData(imageData, 0, 0);
        } else {
            // No enhancement, just adjust brightness/contrast
            ctx.filter = `brightness(${darkness})`;
            ctx.drawImage(canvas, 0, 0);
        }
        
        return tempCanvas;
    }
    
    // Update signature preview
    function updateSignaturePreview() {
        if (!signatureCropper) return;
        
        const canvas = signatureCropper.getCroppedCanvas({
            imageSmoothingQuality: 'high',
            fillColor: 'transparent'
        });
        
        const processedCanvas = processSignature(canvas);
        if (!processedCanvas) return;
        
        const previewContainer = document.getElementById('signature-preview');
        previewContainer.innerHTML = '';
        const previewImg = document.createElement('img');
        
        const bgType = $('input[name="signature-bg"]:checked').val();
        if (bgType === 'white') {
            previewImg.src = processedCanvas.toDataURL('image/jpeg', 0.9);
        } else {
            previewImg.src = processedCanvas.toDataURL('image/png');
        }
        
        previewImg.style.width = '100%';
        previewImg.style.height = '100%';
        previewImg.style.objectFit = 'contain';
        previewContainer.appendChild(previewImg);
    }
    
    // Save signature crop
    $('#save-signature-crop').on('click', function() {
        if (!signatureCropper) return;
        
        const canvas = signatureCropper.getCroppedCanvas({
            imageSmoothingQuality: 'high',
            fillColor: 'transparent'
        });
        
        const processedCanvas = processSignature(canvas);
        if (!processedCanvas) return;
        
        const bgType = $('input[name="signature-bg"]:checked').val();
        let croppedDataUrl;
        
        if (bgType === 'white') {
            // JPEG with white background
            croppedDataUrl = processedCanvas.toDataURL('image/jpeg', 0.9);
            
            // For admin signature, create with white background
            const adminCanvas = document.createElement('canvas');
            adminCanvas.width = processedCanvas.width;
            adminCanvas.height = processedCanvas.height;
            const adminCtx = adminCanvas.getContext('2d');
            adminCtx.fillStyle = '#ffffff';
            adminCtx.fillRect(0, 0, adminCanvas.width, adminCanvas.height);
            adminCtx.drawImage(processedCanvas, 0, 0);
            
            const adminSignatureUrl = adminCanvas.toDataURL('image/jpeg', 0.9);
            $('#adminsignature').val(adminSignatureUrl);
        } else {
            // PNG with transparent background
            croppedDataUrl = processedCanvas.toDataURL('image/png');
            
            // For admin signature, create white background version
            const adminCanvas = document.createElement('canvas');
            adminCanvas.width = processedCanvas.width;
            adminCanvas.height = processedCanvas.height;
            const adminCtx = adminCanvas.getContext('2d');
            adminCtx.fillStyle = '#ffffff';
            adminCtx.fillRect(0, 0, adminCanvas.width, adminCanvas.height);
            adminCtx.drawImage(processedCanvas, 0, 0);
            
            const adminSignatureUrl = adminCanvas.toDataURL('image/jpeg', 0.9);
            $('#adminsignature').val(adminSignatureUrl);
        }
        
        // Save to hidden input
        $('#cropped-signature').val(croppedDataUrl);
        $('#sign-input')
    .siblings('.mt-2')
    .remove();
        // Show preview
        $('#sign-input').siblings('label').after(
            '<div class="mt-2"><img src="' + croppedDataUrl + '" style="max-width: 150px; max-height: 50px;" class="img-thumbnail"></div>'
        );
        
        $('#signatureCropModal').modal('hide');
    });
    
    // Modal cleanup
    $('.modal').on('hidden.bs.modal', function() {
        const modalId = $(this).attr('id');
        
        if (modalId === 'photoCropModal' && photoCropper) {
            photoCropper.destroy();
            photoCropper = null;
        }
        
        if (modalId === 'signatureCropModal' && signatureCropper) {
            signatureCropper.destroy();
            signatureCropper = null;
        }
    });
});
</script>
<?php
}
?>    
<script>
$(document).ready(function() {
    // Add event listener for input changes
    $('#name_card').on('input', function() {
        // Get the entered full name
        var fullName = $(this).val().trim();
        $('#name_aadhaar').val(fullName);
// Split the full name into parts based on spaces
        var nameParts = fullName.split(' ');

        // If only one part (single name) is entered, consider it as the last name
        var firstName = '';
        var middleName = '';
        var lastName = '';
        if (nameParts.length === 1) {
            lastName = nameParts[0];
        } else if (nameParts.length >= 2) {
            firstName = nameParts[0];
            lastName = nameParts[nameParts.length - 1];
            middleName = nameParts.slice(1, -1).join(' ');
        }
        // Set the values of first, middle, and last name fields
        $('#f_name').val(firstName);
        $('#m_name').val(middleName);
        $('#l_name').val(lastName);
    });
    
    $('#fullfathername').on('input', function() {
        // Get the entered full name
        var fafullName = $(this).val().trim();
        
// Split the full name into parts based on spaces
        var fanameParts = fafullName.split(' ');

        // If only one part (single name) is entered, consider it as the last name
        var fafirstName = '';
        var famiddleName = '';
        var falastName = '';
        if (fanameParts.length === 1) {
            falastName = fanameParts[0];
        } else if (fanameParts.length >= 2) {
            fafirstName = fanameParts[0];
            falastName = fanameParts[fanameParts.length - 1];
            famiddleName = fanameParts.slice(1, -1).join(' ');
        }
        // Set the values of first, middle, and last name fields
        $('#faf_name').val(fafirstName);
        $('#fam_name').val(famiddleName);
        $('#fal_name').val(falastName);
    });
});


function toggleFields() {

    // Handle individual fields (your existing logic)
    var individualFields = document.querySelectorAll('.individual-fields');
    let apptype = document.getElementById("apptype");
    let reg = document.getElementById("regWrapper");
    individualFields.forEach(function(field) {
        var allInputs = field.querySelectorAll('input, select, textarea');

        let pan = document.getElementById("pan_number").value.toUpperCase();

    if (pan.length >= 4) {

        let fourthChar = pan.charAt(3);
        if (fourthChar === 'P') {
            field.style.display = 'block';
            apptype.value="individual";
            reg.classList.add("d-none");
            allInputs.forEach(function(input) {
                if (input.dataset.required === "true") {
                    input.setAttribute('required', '');
                }
            });

        } else {
            field.style.display = 'none';
            apptype.value="nonindividual";
            reg.classList.remove("d-none");
            allInputs.forEach(function(input) {
                if (input.dataset.required === "true") {
                    input.removeAttribute('required');
                }
            });
        }
    }
    });
}
setTimeout(() => {
   toggleFields();
}, 500);
</script>    
<?php include('includes/footer.php');?>


</body>
</html>