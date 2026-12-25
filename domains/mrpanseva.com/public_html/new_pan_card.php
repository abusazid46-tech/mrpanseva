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

    <div class="content-wrapper">
 <style>
.d-none {
    display: none !important;
}
.error-input {
    border: 2px solid red;
    background-color: #ffe6e6;
}
</style>       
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
                                <h3 class="card-title"><i class="fa fa-file-invoice"></i> &nbsp;New PAN Card</h3>
                            </div>
                    <script type="text/javascript">
               function enableFields(value)
               {
               
               var i=value;
               
               var area_code_val = document.getElementById("Tinfc_areaCode"+i).value;
               var ao_type = document.getElementById("Tinfc_aoType"+i).value;
               var range_code_val = document.getElementById("Tinfc_rangeCode"+i).value;
               var ao_num_val = document.getElementById("Tinfc_aoNum"+i).value;
               
               
               
               document.getElementById("area_code").value=area_code_val;
               document.getElementById("ao_type").value=ao_type;
               document.getElementById("range_code").value=range_code_val;
               document.getElementById("ao_num").value=ao_num_val;
               
               
               		
               }
               
            </script>		   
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
                        <strong>Wallet!</strong> Insufficient Balance!!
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
    
    
                    // Update balance
                    $new_bal = $userdata['balance'] - $amount;
                    $sqlu = $conn->prepare("UPDATE loginusers SET balance=? WHERE id=?");
                    $sqlu->execute([$new_bal, $userdata['id']]);

// Assign values to variables first
$reference = 'TXN' . $order_id;
$remark = sanitizeInput($_POST['name_aadhaar'], 'string') . "-" . sanitizeInput($_POST['aadhaar_num'], 'string');
$mode = 'NSDLPANNEW';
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
$type = 'newpan';
$cat_applicant = sanitizeInput($_POST['cat_applicant'], 'string');
$sourceincome = sanitizeInput($_POST['sourceincome'], 'string');
$l_name = sanitizeInput(strtoupper($_POST['l_name']), 'string');
$f_name = sanitizeInput(strtoupper($_POST['f_name']), 'string');
$m_name = sanitizeInput(strtoupper($_POST['m_name']), 'string');
$name_card = sanitizeInput(strtoupper($_POST['name_card']), 'string');
$dob = sanitizeInput($_POST['dob'], 'string');
$gender = sanitizeInput(strtoupper($_POST['gender']), 'string');
$fal_name = sanitizeInput(strtoupper($_POST['fal_name']), 'string');
$faf_name = sanitizeInput(strtoupper($_POST['faf_name']), 'string');
$fam_name = sanitizeInput(strtoupper($_POST['fam_name']), 'string');
$mal_name = sanitizeInput(strtoupper($_POST['mal_name']), 'string');
$maf_name = sanitizeInput(strtoupper($_POST['maf_name']), 'string');
$mam_name = sanitizeInput(strtoupper($_POST['mam_name']), 'string');
$type_parent = sanitizeInput(strtoupper($_POST['type_parent']), 'string');
$single_parent = sanitizeInput(strtoupper($_POST['single_parent']), 'string');
$passportno = sanitizeInput($_POST['passportno'], 'string');
$residentialstatus = sanitizeInput($_POST['residentialstatus'], 'string');

$r_panno = sanitizeInput(strtoupper($_POST['r_panno']), 'string');
$r_uidno = sanitizeInput(strtoupper($_POST['r_uidno']), 'string');
$r_mob_num = sanitizeInput(strtoupper($_POST['r_mob_num']), 'string');
$r_email_id = sanitizeInput(strtoupper($_POST['r_email_id']), 'string');
$r_designation = sanitizeInput(strtoupper($_POST['r_designation']), 'string');
$registrationno = sanitizeInput(strtoupper($_POST['registrationno']), 'string');
$aadhaar_num = $aadhaar;
$name_aadhaar = sanitizeInput(strtoupper($_POST['name_aadhaar']), 'string');
$mob_num = sanitizeInput($_POST['mob_num'], 'string');
$email_id = sanitizeInput($email, 'string');
$add_communication = sanitizeInput(strtoupper($_POST['add_communication']), 'string');
$office_address1 = sanitizeInput(strtoupper($_POST['office_address1']), 'string');
$office_address2 = sanitizeInput(strtoupper($_POST['office_address2']), 'string');
$office_address3 = sanitizeInput(strtoupper($_POST['office_address3']), 'string');
$office_address4 = sanitizeInput(strtoupper($_POST['office_address4']), 'string');
$office_address5 = sanitizeInput(strtoupper($_POST['office_address5']), 'string');
$office__state = sanitizeInput(strtoupper($_POST['office__state']), 'string');
$office_pincode = sanitizeInput($_POST['office_pincode'], 'string');
$address1 = sanitizeInput(strtoupper($_POST['address1']), 'string');
$address2 = sanitizeInput(strtoupper($_POST['address2']), 'string');
$address3 = sanitizeInput(strtoupper($_POST['address3']), 'string');
$address4 = sanitizeInput(strtoupper($_POST['address4']), 'string');
$address5 = sanitizeInput(strtoupper($_POST['address5']), 'string');
$user_state = sanitizeInput(strtoupper($_POST['user_state']), 'string');
$pincode = sanitizeInput($_POST['pincode'], 'string');
$pan_type = sanitizeInput(strtoupper($_POST['pan_type']), 'string');
$r_title = sanitizeInput(strtoupper($_POST['r_title']), 'string');
$rl_name = sanitizeInput(strtoupper($_POST['rl_name']), 'string');
$rf_name = sanitizeInput(strtoupper($_POST['rf_name']), 'string');
$rm_name = sanitizeInput(strtoupper($_POST['rm_name']), 'string');
$r_address1 = sanitizeInput(strtoupper($_POST['r_address1']), 'string');
$r_address2 = sanitizeInput(strtoupper($_POST['r_address2']), 'string');
$r_address3 = sanitizeInput(strtoupper($_POST['r_address3']), 'string');
$r_address4 = sanitizeInput(strtoupper($_POST['r_address4']), 'string');
$r_address5 = sanitizeInput(strtoupper($_POST['r_address5']), 'string');
$r_state = sanitizeInput(strtoupper($_POST['r_state']), 'string');
$r_pincode = sanitizeInput($_POST['r_pincode'], 'string');
$city = sanitizeInput($_POST['city'], 'string');
$area_code = sanitizeInput($_POST['area_code'], 'string');
$ao_type = sanitizeInput($_POST['ao_type'], 'string');
$rangecode = sanitizeInput($_POST['rangecode'], 'string');
$aocode = sanitizeInput($_POST['aocode'], 'string');
$proof_id = sanitizeInput($_POST['proof_id'], 'string');
$proof_add = sanitizeInput($_POST['proof_add'], 'string');
$proof_dob = sanitizeInput($_POST['proof_dob'], 'string');
$form_pdf = $form_link;
$epan_flag = $epan_flag;
$amount = $amount;
$balance = $new_bal;
$user_id = $userdata['id'];
$date_time = $date_time;
$remark = $nsdl_remark;
$status = 'pending';

// Insert NSDL PAN details
$nsdlsql = "INSERT INTO nsdlpancard (
    residentialstatus, passportno, mal_name, maf_name, mam_name, type_parent, single_parent, r_panno, r_uidno, r_mob_num, r_email_id, r_designation, registrationno, web_url, order_id, type, cat_applicant, sourceincome, l_name, f_name, m_name, name_card, dob, gender, 
    fal_name, faf_name, fam_name, aadhaar_num, name_aadhaar, mob_num, email_id, add_communication, 
    office_address1, office_address2, office_address3, office_address4, office_address5, office__state, office_pincode, 
    address1, address2, address3, address4, address5, user_state, pincode, pan_type, rl_name, rf_name, 
    rm_name, r_address1, r_address2, r_address3, r_address4, r_address5, r_state, r_pincode, city, area_code, 
    ao_type, rangecode, aocode, proof_id, proof_add, proof_dob, form_pdf, photo, sign, epan_flag, amount, balance, user_id, 
    date_time, remark, status
) VALUES (
    :residentialstatus, :passportno, :mal_name, :maf_name, :mam_name, :type_parent, :single_parent, :r_panno, :r_uidno, :r_mob_num, :r_email_id, :r_designation, :registrationno, :web_url, :order_id, :type, :cat_applicant, :sourceincome, :l_name, :f_name, :m_name, :name_card, :dob, :gender, 
    :fal_name, :faf_name, :fam_name, :aadhaar_num, :name_aadhaar, :mob_num, :email_id, :add_communication, 
    :office_address1, :office_address2, :office_address3, :office_address4, :office_address5, :office__state, :office_pincode, 
    :address1, :address2, :address3, :address4, :address5, :user_state, :pincode, :pan_type, :rl_name, :rf_name, 
    :rm_name, :r_address1, :r_address2, :r_address3, :r_address4, :r_address5, :r_state, :r_pincode, :city, :area_code, 
    :ao_type, :rangecode, :aocode, :proof_id, :proof_add, :proof_dob, :form_pdf, :photo, :sign, :epan_flag, :amount, :balance, :user_id, 
    :date_time, :remark, :status
)";
$nsdl = $conn->prepare($nsdlsql);

$nsdl->bindParam(':residentialstatus', $residentialstatus);
$nsdl->bindParam(':passportno', $passportno);
$nsdl->bindParam(':mal_name', $mal_name);
$nsdl->bindParam(':maf_name', $maf_name);
$nsdl->bindParam(':mam_name', $mam_name);
$nsdl->bindParam(':type_parent', $type_parent);
$nsdl->bindParam(':single_parent', $single_parent);
$nsdl->bindParam(':r_panno', $r_panno);
$nsdl->bindParam(':r_uidno', $r_uidno);
$nsdl->bindParam(':r_mob_num', $r_mob_num);
$nsdl->bindParam(':r_email_id', $r_email_id);
$nsdl->bindParam(':r_designation', $r_designation);
$nsdl->bindParam(':registrationno', $registrationno);
$nsdl->bindParam(':web_url', $web_url);
$nsdl->bindParam(':order_id', $order_id_sanitized);
$nsdl->bindParam(':type', $type);
$nsdl->bindParam(':cat_applicant', $cat_applicant);
$nsdl->bindParam(':sourceincome', $sourceincome);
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
$nsdl->bindParam(':office_address1', $office_address1);
$nsdl->bindParam(':office_address2', $office_address2);
$nsdl->bindParam(':office_address3', $office_address3);
$nsdl->bindParam(':office_address4', $office_address4);
$nsdl->bindParam(':office_address5', $office_address5);
$nsdl->bindParam(':office__state', $office__state);
$nsdl->bindParam(':office_pincode', $office_pincode);
$nsdl->bindParam(':address1', $address1);
$nsdl->bindParam(':address2', $address2);
$nsdl->bindParam(':address3', $address3);
$nsdl->bindParam(':address4', $address4);
$nsdl->bindParam(':address5', $address5);
$nsdl->bindParam(':user_state', $user_state);
$nsdl->bindParam(':pincode', $pincode);
$nsdl->bindParam(':pan_type', $pan_type);
$nsdl->bindParam(':rl_name', $rl_name);
$nsdl->bindParam(':rf_name', $rf_name);
$nsdl->bindParam(':rm_name', $rm_name);
$nsdl->bindParam(':r_address1', $r_address1);
$nsdl->bindParam(':r_address2', $r_address2);
$nsdl->bindParam(':r_address3', $r_address3);
$nsdl->bindParam(':r_address4', $r_address4);
$nsdl->bindParam(':r_address5', $r_address5);
$nsdl->bindParam(':r_state', $r_state);
$nsdl->bindParam(':r_pincode', $r_pincode);
$nsdl->bindParam(':city', $city);
$nsdl->bindParam(':area_code', $area_code);
$nsdl->bindParam(':ao_type', $ao_type);
$nsdl->bindParam(':rangecode', $rangecode);
$nsdl->bindParam(':aocode', $aocode);
$nsdl->bindParam(':proof_id', $proof_id);
$nsdl->bindParam(':proof_add', $proof_add);
$nsdl->bindParam(':proof_dob', $proof_dob);
$nsdl->bindParam(':form_pdf', $form_pdf);
$nsdl->bindParam(':photo', $photo_link);
$nsdl->bindParam(':sign', $sign_link);
$nsdl->bindParam(':epan_flag', $epan_flag);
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
                                    
                  <form onsubmit="return validateForm()" class="user" action="" method="POST" enctype="multipart/form-data">

               
                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label>Category of Applicant <span class="text-danger">*<span></label>
<select name="cat_applicant" class="form-control cat_applicant" required onchange="toggleFields()">
    <?= $cat_applicantsel = htmlspecialchars($_POST['cat_applicant'] ?? ''); 
					 if($cat_applicantsel==true){
					   echo '<option value="'.$cat_applicantsel.'">'.$cat_applicantsel.'</option>';  
					 }
					 ?>  
										<option value="Individual">Individual</option>
										<option value="Firm">Partnership Firm</option>
										<option value="Body of Individuals">Body of Individuals</option>
										<option value="Hindu Undivided Family">Hindu Undivided Family</option>
										<option value="Association of Persons">Association of Persons</option>
										<option value="Local Authority">Local Authority</option>
										
										<option value="Trust">Trust</option>
										<option value="Artificial Juridical Person">Artificial Juridical Person</option>
										<option value="Government">Government</option>
										<option value="Limited Liability Partnership">Limited Liability Partnership</option>
									</select>		
                    </div>
                    
                  
				   <div class="col-sm-6 mb-3">
                    <label>Name (As Per Aadhaar) <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" id="name_card" placeholder="Name (As Per Aadhaar)" name="name_card" value="<?= htmlspecialchars($_POST['name_card'] ?? '') ?>" onblur="removeWhitespace(this)" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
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
					<select name="gender" class="form-control" data-required="true" required>
					 <?= $gendersel = htmlspecialchars($_POST['gender'] ?? ''); 
					 if($gendersel==true){
					   echo '<option value="'.$gendersel.'">'.$gendersel.'</option>';  
					 }
					 ?>   
					<option value="">Please Select</option>
					<option value="Male">Male</option>
					<option value="Female">Female</option>
					<option value="TransGender">Transgender</option> 
					</select>
                  </div>

				  <div class="col-sm-3 mb-3 individual-fields">
    <label>Whether mother/father is a single parent?
        <span class="text-danger">*</span>
    </label> 
    <select name="single_parent" id="single_parent" class="form-control" data-required="true" required>
        <option value="NO" <?= (($_POST['single_parent'] ?? '') == 'NO') ? 'selected' : '' ?>>NO</option>
        <option value="YES" <?= (($_POST['single_parent'] ?? '') == 'YES') ? 'selected' : '' ?>>YES</option>
    </select>
</div>

<div class="col-sm-3 mb-3 individual-fields">
    <label>Name to be Printed on Card (Mother/Father)
        <span class="text-danger">*</span>
    </label> 
    <select name="type_parent" id="type_parent" class="form-control" data-required="true" required>
        <option value="FATHER" <?= (($_POST['type_parent'] ?? '') == 'FATHER') ? 'selected' : '' ?>>FATHER</option>
        <option value="MOTHER" <?= (($_POST['type_parent'] ?? '') == 'MOTHER') ? 'selected' : '' ?>>MOTHER</option>
    </select>
</div>

<div class="col-sm-3 mb-3 individual-fields">
    <label>Father's Last Name <span class="text-danger">*<span></label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Father's Last Name" name="fal_name" id="fal_name" value="<?= htmlspecialchars($_POST['fal_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onkeyup="GetFatherName(this.value)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
    <span id="completefathername" style="font-size: 12px;font-style: oblique;color:green;"></span>
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Father's First Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Father's First Name" name="faf_name" id="faf_name" value="<?= htmlspecialchars($_POST['faf_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onkeyup="GetFatherName(this.value)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Father's Middle Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Father's Middle Name" name="fam_name" id="fam_name" value="<?= htmlspecialchars($_POST['fam_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onkeyup="GetFatherName(this.value)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>

<div class="col-sm-3 mb-3 individual-fields">
    <label>Mother's Last Name <span class="text-danger">*<span></label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Mother's Last Name" name="mal_name" id="mal_name" value="<?= htmlspecialchars($_POST['mal_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Mother's First Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Mother's First Name" name="maf_name" id="maf_name" value="<?= htmlspecialchars($_POST['maf_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Mother's Middle Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Mother's Middle Name" name="mam_name" id="mam_name" value="<?= htmlspecialchars($_POST['mam_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
				  
                  
				   <div class="col-sm-3 mb-3 individual-fields">
                    <label>Aadhaar Number</label> 
                    <input type="text" class="form-control" id="aadhaarNo" autocomplete="off" placeholder="Aadhaar Number" name="aadhaar_num" value="<?= htmlspecialchars($_POST['aadhaar_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="12" pattern="[2-9]{1}[0-9]{11}" title="Correct enter Addhar number">
                    <a href="pan_check_by_aadhar" target="_blank" style="font-size: 14px;font-style: italic;">Online Check PAN Already Made or not by Aadhar</a>
                    <span id="error_app_aadhaar" style="font-size: 11px;color: red;"></span>
                  </div>
				  
				  <div class="col-sm-3 mb-3 individual-fields">
                    <label>Name As Per Aadhaar	<span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" id="name_aadhaar" placeholder="Name As Per Aadhaar" name="name_aadhaar" value="<?= htmlspecialchars($_POST['name_aadhaar'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" data-required="true" required>
                  </div>
                  
                  
				  <div class="col-sm-3 mb-3">
                    <label>Mobile Number <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Mobile Number" name="mob_num" value="<?= htmlspecialchars($_POST['mob_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required pattern="[6-9]{1}[0-9]{9}" title="Please enter correct mobile no">
                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Email Address <span class="text-danger">*<span></label> 
                    <input type="email" class="form-control" autocomplete="off" placeholder="Email Address" name="email_id" value="<?= htmlspecialchars($_POST['email_id'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$" title="Please enter correct Email ID" required>
                  </div>
				  
				   <div class="col-sm-3 mb-3 individual-fields">
                    <label>Source of Income <span class="text-danger">*<span></label> 
					<select name="sourceincome" class="form-control" data-required="true" required>
					    <?= $sourceincomesel = htmlspecialchars($_POST['sourceincome'] ?? ''); 
					 if($sourceincomesel==true){
					   echo '<option value="'.$sourceincomesel.'">'.$sourceincomesel.'</option>';  
					 }
					 ?>  
					<option value="Income from Other sources">Income from Other sources</option>   
					<option value="No income">No income</option>
					<option value="Capital Gains">Capital Gains</option>
					<option value="Income from House property">Income from House property</option> 
					<option value="Salary">Salary</option> 
					<option value="Income from Business / Profession">Income from Business / Profession</option> 
					</select>
                  </div>
      <div class="col-sm-3 mb-3 individual-fields">
                    <label>Residential Status <span class="text-danger">*<span></label> 
					<?php 
$residentialstatusl = $_POST['residentialstatus'] ?? '';
?>

<select name="residentialstatus" id="residentialstatus" class="form-control" data-required="true" required>

    <option value="Resident" 
        <?= ($residentialstatusl == "Resident") ? 'selected' : '' ?>>
        Resident
    </option>

    <option value="Non Resident" 
        <?= ($residentialstatusl == "Non Resident") ? 'selected' : '' ?>>
        Non Resident
    </option>

    <option value="Resident but Not ordinarily Resident" 
        <?= ($residentialstatusl == "Resident but Not ordinarily Resident") ? 'selected' : '' ?>>
        Resident but Not ordinarily Resident
    </option>
</select>
                  </div>
                  
                   <div class="col-sm-3 mb-3 individual-fields" id="passportDiv" style="display:none;">
    <label>Passport Number <span class="text-danger">*<span></label> 
    <input type="text" class="form-control" 
        name="passportno"
        value="<?= htmlspecialchars($_POST['passportno'] ?? '') ?>" 
        autocomplete="off" 
        placeholder="Enter Passport Number"
        onkeyup="this.value = this.value.toUpperCase();">
    <small>(Mandatory for Non-Resident / RNOR)</small>
</div>            
 <div class="col-sm-3 mb-3">
      <label>Address for Communication <span class="text-danger">*</span></label>
      <select name="add_communication" class="form-control add_communication" required>
        <?= $add_communicationsel = htmlspecialchars($_POST['add_communication'] ?? ''); 
        if ($add_communicationsel) {
          echo '<option value="' . $add_communicationsel . '">' . $add_communicationsel . '</option>';  
        }
        ?>   
        <option value="Residence">Residence</option>
        <option value="Office">Office</option>
      </select>
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Flat/Room/Door/Block No. <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Flat/Room/Door/Block No." name="office_address1" id="office_address1" value="<?= htmlspecialchars($_POST['office_address1'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="validateAddress(this);" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Building/Village Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Building/Village" name="office_address2" id="office_address2" value="<?= htmlspecialchars($_POST['office_address2'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Road/Street/Lane/Post Office <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Road/Street/Lane/Post Office" name="office_address3" id="office_address3" value="<?= htmlspecialchars($_POST['office_address3'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Area/Locality/Sub-Division <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Area/Locality/Sub-Division" name="office_address4" id="office_address4" value="<?= htmlspecialchars($_POST['office_address4'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Town/City/District <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Town/City/District" name="office_address5" id="office_address5" value="<?= htmlspecialchars($_POST['office_address5'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office State/Union Territory <span class="text-danger">*</span></label>
        <select id="office__state" name="office__state" class="form-control" >
            <?= $office__stateel = htmlspecialchars($_POST['office__state'] ?? ''); 
            if ($office__stateel) {
                echo '<option value="' . $office__stateel . '" selected>' . $office__stateel . '</option>';  
            }
            ?>  
             <option value="">Please Select</option>
            <option value="1">ANDAMAN AND NICOBAR ISLANDS</option>
            <option value="2">ANDHRA PRADESH</option>
            <option value="3">ARUNACHAL PRADESH</option>
            <option value="4">ASSAM</option>
            <option value="5">BIHAR</option>
            <option value="6">CHANDIGARH</option>
            <option value="33">CHHATISHGARH</option>
            <option value="7">DADRA & NAGAR HAVELI</option>
            <option value="8">DAMAN & DIU</option>
            <option value="9">DELHI</option>
            <option value="10">GOA</option>
            <option value="11">GUJARAT</option>
            <option value="12">HARYANA</option>
            <option value="13">HIMACHAL PRADESH</option>
            <option value="14">JAMMU & KASHMIR</option>
            <option value="35">JHARKHAND</option>
            <option value="15">KARNATAKA</option>
            <option value="16">KERALA</option>
            <option value="37">LADAKH</option>
            <option value="17">LAKHSWADEEP</option>
            <option value="18">MADHYA PRADESH</option>
            <option value="19">MAHARASHTRA</option>
            <option value="20">MANIPUR</option>
            <option value="21">MEGHALAYA</option>
            <option value="22">MIZORAM</option>
            <option value="23">NAGALAND</option>
            <option value="24">ODISHA</option>
            <option value="88">OUTSIDE INDIA</option>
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

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Pin code <span class="text-danger">*</span> <a href="https://pin.go24.info/" target="_blank"><b>Verify Online</b></a></label> 
        <input type="text" class="form-control" autocomplete="off" placeholder="Pincode" name="office_pincode" id="office_pincode" value="<?= htmlspecialchars($_POST['office_pincode'] ?? '') ?>" maxlength="6" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
    </div>


	
<hr>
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
           <?= $user_statesel = htmlspecialchars($_POST['user_state'] ?? ''); 
					 if($user_statesel==true){
					   echo '<option value="'.$user_statesel.'">'.$user_statesel.'</option>';  
					 }
					 ?>  
        <option value="">Please Select</option>
        <option value="1">ANDAMAN AND NICOBAR ISLANDS</option>
        <option value="2">ANDHRA PRADESH</option>
        <option value="3">ARUNACHAL PRADESH</option>
        <option value="4">ASSAM</option>
        <option value="5">BIHAR</option>
        <option value="6">CHANDIGARH</option>
        <option value="33">CHHATISHGARH</option>
        <option value="7">DADRA & NAGAR HAVELI</option>
        <option value="8">DAMAN & DIU</option>
        <option value="9">DELHI</option>
        <option value="10">GOA</option>
        <option value="11">GUJARAT</option>
        <option value="12">HARYANA</option>
        <option value="13">HIMACHAL PRADESH</option>
        <option value="14">JAMMU & KASHMIR</option>
        <option value="35">JHARKHAND</option>
        <option value="15">KARNATAKA</option>
        <option value="16">KERALA</option>
        <option value="37">LADAKH</option>
        <option value="17">LAKHSWADEEP</option>
        <option value="18">MADHYA PRADESH</option>
        <option value="19">MAHARASHTRA</option>
        <option value="20">MANIPUR</option>
        <option value="21">MEGHALAYA</option>
        <option value="22">MIZORAM</option>
        <option value="23">NAGALAND</option>
        <option value="24">ODISHA</option>
        <option value="88">OUTSIDE INDIA</option>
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
    <span class="text-danger" id="stateerror"></span>                
</div>
<div class="col-sm-3 mb-3">
    <label>Pincode <span class="text-danger">*</span>
        <a href="https://pin.go24.info/" target="_blank"><b>Verify Online</b></a></label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Pincode" name="pincode" id="pincode" value="<?= htmlspecialchars($_POST['pincode'] ?? '') ?>" maxlength="6" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
    <span class="text-danger" id="pinerror"></span>
</div>          
             
				   <select style="display:none;" id="pan_type"  name="pan_type" class="form-control" onchange="TypeFunction(this.value)"  data-required="true" required>
					<option value="Normal">Normal</option>
					<option value="Minor">Minor</option>
					</select>  
    </div>              
<div class="form-group row">				  
				   <div class="col-sm-6 mb-3">
                    <label>State/Union Territory <span class="text-danger">*<span></label>
                    <?php
$query = "SELECT DISTINCT `state_name` FROM aocodedetails ORDER BY state_name";
$stmt = $conn->prepare($query);

try {
    $stmt->execute();
} catch (PDOException $e) {
    // Handle query execution errors
    error_log($e->getMessage()); // Log error message
    die('Query execution failed.'); // Display a generic error message
}

// Fetch all results
$results = $stmt->fetchAll();

// Start generating the select options
?>
<select name="state_name" id="state_name" class="form-control" onchange="FetchState(this.value)" >
    <option value="">Select State Name</option>
    <?php
    // Fetch and display the options
    if ($results) {
        foreach ($results as $row) {
            // Sanitize output to prevent XSS
            $state_name = htmlspecialchars($row['state_name'], ENT_QUOTES, 'UTF-8');
            echo '<option value="' . $state_name . '">' . $state_name . '</option>';
        }
    }
    ?>
</select>
			
                  </div>
				  <div class="col-sm-6 mb-3">
                    <label>City <span class="text-danger">*<span></label> 
                   <select name="city" id="state" class="form-control" onchange="FetchCity(this.value)"  >
								
							<option value="">------------Select City / District Name -------------</option></select>
                  </div>
				  <table id="table_id" border="1" style="overflow-y: scroll;height: 200px;display:  block; width:100%;">
                           <tbody name="city" id="city"><tr>
                              <td>Select</td>
                              <td>Description</td>
                              <td>Additional Description</td>
                              <td>Area Code</td>
                              <td>AO Type</td>
                              <td>Range Code</td>
                              <td>AO Number</td>
                           </tr>

       
                        </tbody></table><br>
				<div class="col-sm-3 mb-3">
                    <label>Area Code <span class="text-danger">*<span></label> 
                    <input id="area_code" name="area_code" value="<?= htmlspecialchars($_POST['area_code'] ?? '') ?>" type="text" readonly placeholder="Auto Fill Area Code" class="form-control" autocomplete="off" value="" size="25" maxlength="3">
       
                </div> 
				<div class="col-sm-3 mb-3">
                    <label>Ao Type <span class="text-danger">*<span></label> 
                    <input id="ao_type" name="ao_type" value="<?= htmlspecialchars($_POST['ao_type'] ?? '') ?>" type="text" readonly placeholder="Auto Fill AO Type" class="form-control" autocomplete="off" value="" size="25" maxlength="2">
                </div> 
				<div class="col-sm-3 mb-3">
                    <label>Range Code <span class="text-danger">*<span></label> 
                    <input id="range_code" name="rangecode" value="<?= htmlspecialchars($_POST['rangecode'] ?? '') ?>" readonly placeholder="Auto Fill Range Code" type="text" class="form-control" autocomplete="off" value="" size="25" maxlength="3">
                </div> 
				<div class="col-sm-3 mb-3">
                    <label>Ao No <span class="text-danger">*<span></label> 
                   <input id="ao_num" name="aocode" value="<?= htmlspecialchars($_POST['aocode'] ?? '') ?>" type="text" readonly placeholder="Auto Fill AO Number" class="form-control" autocomplete="off" value="" size="25" maxlength="2">
                </div>  &nbsp;&nbsp;&nbsp;

                </div>
				
				
				<div  id="ra">
                </div><hr>
                <script>
function calculateAge(dobString) {
    const parts = dobString.split('/');
    if (parts.length !== 3) return NaN;

    const [day, month, year] = parts.map(Number);
    const birthDate = new Date(year, month - 1, day);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
}

function handleDOBChange() {
    const dobInput = document.getElementById("dob").value;
    const age = calculateAge(dobInput);
    const panType = document.getElementById("pan_type");

    if (!isNaN(age)) {
        if (age < 18) {
            panType.value = "Minor";
            panType.setAttribute("readonly", true);
        } else {
            panType.value = "Normal";
            panType.removeAttribute("readonly");
        }
        var catApplicant = document.querySelector('.cat_applicant').value;

    if (catApplicant === 'Individual') {
        TypeFunction(panType.value);
    }
    }
}

document.getElementById("dob").addEventListener("change", handleDOBChange);
document.getElementById("pan_type").addEventListener("change", function () {
    var catApplicant = document.querySelector('.cat_applicant').value;

    if (catApplicant === 'Individual') {
        TypeFunction(this.value);
    }
});

document.querySelector('.cat_applicant').addEventListener("change", function () {
    RepresentativeAssesseefcn(this.value);
});
window.addEventListener("load", function() {
    RepresentativeAssesseefcn(document.querySelector('.cat_applicant').value);
});
function TypeFunction(value) {
    var catApplicant = document.querySelector('.cat_applicant').value;

    if (value === 'Minor' && catApplicant === 'Individual') {
        const fal_name = document.getElementsByName('fal_name')[0].value;
        const faf_name = document.getElementsByName('faf_name')[0].value;
        const fam_name = document.getElementsByName('fam_name')[0].value;
        const address1 = document.getElementsByName('address1')[0].value;
        const address2 = document.getElementsByName('address2')[0].value;
        const address3 = document.getElementsByName('address3')[0].value;
        const address4 = document.getElementsByName('address4')[0].value;
        const address5 = document.getElementsByName('address5')[0].value;
        const user_state = document.getElementsByName('user_state')[0].value;
        const pincode = document.getElementsByName('pincode')[0].value;

        document.getElementById("ra").innerHTML = `
        <h5>Representative Assessee (RA)</h5><hr><h6>Fill Father/Mother/Guardian Name & Address</h6>
        <div class="form-group row">
            <div class="col-sm-12 mb-2">
        <input type="checkbox" id="sameAsFather" onchange="toggleRAFill()">
        <label for="sameAsFather">
            Same as Above (auto-fill Representative Assessee details)
        </label>
    </div>
            <div class="col-sm-3 mb-3">
                <label>Last Name/ Surname <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="rl_name" placeholder="Last Name/ Surname" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>First Name</label>
                <input type="text" class="form-control" name="rf_name" placeholder="First Name">
            </div>
            <div class="col-sm-3 mb-3">
                <label>Middle Name</label>
                <input type="text" class="form-control" name="rm_name" placeholder="Middle Name">
            </div>
            <div class="col-sm-3 mb-3">
                <label>Flat/Room/Door/Block No. <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address1" placeholder="Flat/Room/Door/Block No." maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Building/Village Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address2" placeholder="Building/Village" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Road/Street/Lane/Post Office <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address3" placeholder="Road/Street/Lane/Post Office" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Area/Locality/Sub-Division <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address4" placeholder="Area/Locality/Sub-Division" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Town/City/District <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address5" placeholder="Town/City/District" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>State/Union Territory <span class="text-danger">*</span></label>
                <select name="r_state" class="form-control" required>
                    ${document.getElementById('user_state').innerHTML}
                </select>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Pincode <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_pincode" placeholder="Pincode" maxlength="6" required>
            </div>
            <div class="col-sm-3 mb-3">
                    <label>Permanent Account Number (PAN) <small class="text-black"> (if any)</small></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Enter Guardian PAN No" name="r_panno" value="<?= htmlspecialchars($_POST['r_panno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" >
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Aadhaar Number <small class="text-black"> (if PAN is not available)</small></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Enter Guardian Aadhar No" name="r_uidno" value="<?= htmlspecialchars($_POST['r_uidno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="12" >
                  </div>
            <div class="col-sm-3 mb-3">
                    <label>Mobile Number <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Mobile Number" name="r_mob_num" value="<?= htmlspecialchars($_POST['r_mob_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required pattern="[6-9]{1}[0-9]{9}" title="Please enter correct mobile no">
                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Email Address <span class="text-danger">*<span></label> 
                    <input type="email" class="form-control" autocomplete="off" placeholder="Email Address" name="r_email_id" value="<?= htmlspecialchars($_POST['r_email_id'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$" title="Please enter correct Email ID" required>
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Designation Name</label> 
                    <input type="text" class="form-control" value="Father" autocomplete="off" placeholder="Enter Designation ex. Father/Mother/Guardian" name="r_designation" value="<?= htmlspecialchars($_POST['r_designation'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                  </div>
        </div>`;
        
        document.getElementsByName('r_state')[0].value = user_state;
        autoFillRAFields(); // Fill default if title already selected
    } else {
        document.getElementById("ra").innerHTML = "";
    }
}

function toggleRAFill() {
    const checkbox = document.getElementById("sameAsFather");

    if (checkbox.checked) {
        // Call existing function
        autoFillRAFields();
    } else {
        // Clear all RA fields
        document.querySelector('input[name="rl_name"]').value = "";
        document.querySelector('input[name="rf_name"]').value = "";
        document.querySelector('input[name="rm_name"]').value = "";

        document.querySelector('input[name="r_address1"]').value = "";
        document.querySelector('input[name="r_address2"]').value = "";
        document.querySelector('input[name="r_address3"]').value = "";
        document.querySelector('input[name="r_address4"]').value = "";
        document.querySelector('input[name="r_address5"]').value = "";
        document.querySelector('select[name="r_state"]').value = "";
        document.querySelector('input[name="r_pincode"]').value = "";
    }
}
function autoFillRAFields() {
        document.querySelector('input[name="rl_name"]').value = document.querySelector('input[name="fal_name"]').value.toUpperCase();
        document.querySelector('input[name="rf_name"]').value = document.querySelector('input[name="faf_name"]').value.toUpperCase();
        document.querySelector('input[name="rm_name"]').value = document.querySelector('input[name="fam_name"]').value.toUpperCase();

        document.querySelector('input[name="r_address1"]').value = document.querySelector('input[name="address1"]').value.toUpperCase();
        document.querySelector('input[name="r_address2"]').value = document.querySelector('input[name="address2"]').value.toUpperCase();
        document.querySelector('input[name="r_address3"]').value = document.querySelector('input[name="address3"]').value.toUpperCase();
        document.querySelector('input[name="r_address4"]').value = document.querySelector('input[name="address4"]').value.toUpperCase();
        document.querySelector('input[name="r_address5"]').value = document.querySelector('input[name="address5"]').value.toUpperCase();
        document.querySelector('select[name="r_state"]').value = document.querySelector('select[name="user_state"]').value;
        document.querySelector('input[name="r_pincode"]').value = document.querySelector('input[name="pincode"]').value.toUpperCase();
        document.querySelector('input[name="r_email_id"]').value = document.querySelector('input[name="email_id"]').value.toUpperCase();
        document.querySelector('input[name="r_mob_num"]').value = document.querySelector('input[name="mob_num"]').value.toUpperCase();
}


function RepresentativeAssesseefcn(value) {
   var catApplicant = document.querySelector('.cat_applicant').value;

    if (catApplicant !== 'Individual') {
        const fal_name = document.getElementsByName('fal_name')[0].value;
        const faf_name = document.getElementsByName('faf_name')[0].value;
        const fam_name = document.getElementsByName('fam_name')[0].value;
        const address1 = document.getElementsByName('address1')[0].value;
        const address2 = document.getElementsByName('address2')[0].value;
        const address3 = document.getElementsByName('address3')[0].value;
        const address4 = document.getElementsByName('address4')[0].value;
        const address5 = document.getElementsByName('address5')[0].value;
        const user_state = document.getElementsByName('user_state')[0].value;
        const pincode = document.getElementsByName('pincode')[0].value;

        document.getElementById("ra").innerHTML = `
        <h5>Representitive Assessee (RA)/Authorized Representative (AR)</h5><hr><h6>Details of the person who is filling this form</h6>
        <div class="form-group row">
            <div class="col-sm-3 mb-3">
                <label>Last Name/ Surname <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="rl_name" placeholder="Last Name/ Surname" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>First Name</label>
                <input type="text" class="form-control" name="rf_name" placeholder="First Name">
            </div>
            <div class="col-sm-3 mb-3">
                <label>Middle Name</label>
                <input type="text" class="form-control" name="rm_name" placeholder="Middle Name">
            </div>
            <div class="col-sm-3 mb-3">
                <label>Flat/Room/Door/Block No. <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address1" placeholder="Flat/Room/Door/Block No." maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Building/Village Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address2" placeholder="Building/Village" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Road/Street/Lane/Post Office <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address3" placeholder="Road/Street/Lane/Post Office" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Area/Locality/Sub-Division <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address4" placeholder="Area/Locality/Sub-Division" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Town/City/District <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_address5" placeholder="Town/City/District" maxlength="24" required>
            </div>
            <div class="col-sm-3 mb-3">
                <label>State/Union Territory <span class="text-danger">*</span></label>
                <select name="r_state" class="form-control" required>
                    ${document.getElementById('user_state').innerHTML}
                </select>
            </div>
            <div class="col-sm-3 mb-3">
                <label>Pincode <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="r_pincode" placeholder="Pincode" maxlength="6" required>
            </div>
            <div class="col-sm-3 mb-3">
                    <label>Permanent Account Number (PAN) <small class="text-black"> (if any)</small></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Enter Guardian PAN No" name="r_panno" value="<?= htmlspecialchars($_POST['r_panno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" >
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Aadhaar Number <small class="text-black"> (if PAN is not available)</small></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Enter Guardian Aadhar No" name="r_uidno" value="<?= htmlspecialchars($_POST['r_uidno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="12" >
                  </div>
            <div class="col-sm-3 mb-3">
                    <label>Mobile Number <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Mobile Number" name="r_mob_num" value="<?= htmlspecialchars($_POST['r_mob_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required pattern="[6-9]{1}[0-9]{9}" title="Please enter correct mobile no">
                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Email Address <span class="text-danger">*<span></label> 
                    <input type="email" class="form-control" autocomplete="off" placeholder="Email Address" name="r_email_id" value="<?= htmlspecialchars($_POST['r_email_id'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$" title="Please enter correct Email ID" required>
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Designation Name</label> 
                    <input type="text" class="form-control" value="Owner" autocomplete="off" placeholder="Enter Designation ex. Father/Mother/Guardian" name="r_designation" value="<?= htmlspecialchars($_POST['r_designation'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Registration Number</label> 
                    <input type="text" class="form-control" value="" autocomplete="off" placeholder="Enter Registration No
(for Company, Firm, Limited Liability
Partnership, Association of Persons
Body of Individuals, Artifical Juridicial
Person and Trust)" name="registrationno" value="<?= htmlspecialchars($_POST['registrationno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                  </div>
        </div>`;
        
        document.getElementsByName('r_state')[0].value = user_state;
        autoFillRAFields(); // Fill default if title already selected
    } else {

        document.getElementById("ra").innerHTML = "";
    }
}
</script>

				
                  <div class="form-group row">
				  <div class="col-sm-4 mb-3">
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
   <option>Certificate of Registration issued by Registrar of Firms</option>
   <option>Partnership Deed</option>
   <option>Agreement</option>
   <option>Certificate of Registration Number issued by any other Competent Authority</option>
   <option>Certificate of Registration Number issued by Charity Commissioner</option>
   <option>Certificate of Registration Number issued by Registrar of Co-op Society</option>
   <option>Any document originating from any Central or State Govt. Department establishing identity of such person.</option>
	<option data-firm="true">Certificate of Registration issued by Registrar of Firms</option>
   <option data-firm="true">Partnership Deed</option>
   <option data-associationperson="true">Agreement</option>
   <option data-trust="true">Certificate of Registration Number issued by Charity Commissioner</option>
   <option data-trust="true">Trust Deed</option>
   <option data-associationperson="true">Certificate of Registration Number issued by any other Competent Authority</option>
   <option data-associationperson="true">Certificate of Registration Number issued by Charity Commissioner</option>
   <option data-associationperson="true">Certificate of Registration Number issued by Registrar of Co-op Society</option>
   <option data-associationperson="true">Any document originating from any Central or State Govt. Department establishing identity of such person.</option>
					</select>
				 </div> 
				 
				 <div class="col-sm-4 mb-3">
                    <label>Proof of Address <span class="text-danger">*<span></label>
				   <select id="proof_add" name="proof_add" class="form-control" required>
					<option value="">Please Select</option>
				   <option>Latest property tax assessment order</option>
   <option>Depository account statement (Not more than 3 months old from the date of application)</option>
   <option>Credit card statement (Not more than 3 months old from the date of application)</option>
   <option>Bank account statement/passbook (Not more than 3 months old from the date of application)</option>
   <option>Landline Telephone Bill (Not more than 3 months old from the date of application)</option>
   <option>Certificate of Address signed by a Municipal Councillor</option>
   <option>Driving License</option>
   <option>Passport</option>
   <option>Property Registration Document</option>
   <option>Electricity Bill (Not more than 3 months old from the date of application)</option>
   <option>Bank Account Statement in the country of residence (Not more than 3 months old from the date of application)</option>
   <option>NRE bank account statement (Not more than 3 months old from the date of application)</option>
   <option>Employer certificate in original</option>
   <option>Elector's photo identity card</option>
   <option>Certificate of Address signed by a Gazetted Officer</option>
   <option>Passport of the spouse</option>
   <option>Post office passbook having address of the applicant</option>
   <option>Domicile certificate issued by the Government</option>
   <option>Allotment letter of accommodation issued by Central or State Government of not more than three years old</option>
   <option>Certificate of Address signed by a Member of Legislative Assembly</option>
   <option>Certificate of Address signed by a Member of Parliament</option>
   <option selected>AADHAAR Card issued by the Unique Identification Authority of India</option>
   <option>Consumer gas connection card or book or piped gas bill(Not more than 3 months old from date of application)</option>
   <option>Water Bill (Not more than 3 months old from the date of application)</option>
   <option>Broadband Connection Bill (Not more than 3 months old from the date of application)</option>
   <option>Certificate of Registration issued by Registrar of Firms</option>
   <option>Partnership Deed</option>
   <option>Agreement</option>
   <option>Certificate of Registration Number issued by any other Competent Authority</option>
   <option>Certificate of Registration Number issued by Charity Commissioner</option>
   <option>Certificate of Registration Number issued by Registrar of Co-op Society</option>
   <option>Any document originating from any Central or State Govt. Department establishing identity of such person.</option>
<option data-firm="true">Certificate of Registration issued by Registrar of Firms</option>
   <option data-firm="true">Partnership Deed</option>
   <option data-associationperson="true">Agreement</option>
   <option data-trust="true">Certificate of Registration Number issued by Charity Commissioner</option>
   <option data-trust="true">Trust Deed</option>
   <option data-associationperson="true">Certificate of Registration Number issued by any other Competent Authority</option>
   <option data-associationperson="true">Certificate of Registration Number issued by Charity Commissioner</option>
   <option data-associationperson="true">Certificate of Registration Number issued by Registrar of Co-op Society</option>
   <option data-associationperson="true">Any document originating from any Central or State Govt. Department establishing identity of such person.</option>
					</select>
				 </div>
				 
				 <div class="col-sm-4 mb-3">
                    <label>Proof of DOB <span class="text-danger">*<span></label>
				   <select id="proof_dob" name="proof_dob" class="form-control" required>
					<option value="">Please Select</option>
					<option>Birth Certificate issued by the Municipal Authority or any office authorized to issue Birth and Death Certificate by the Registrar of Birth and Death of the Indian Consulate</option>
   <option>Pension payment order</option>
   <option>Marriage certificate issued by Registrar of Marriages</option>
   <option>Matriculation certificate</option>
   <option>Driving License</option>
   <option>Domicile certificate issued by the Government</option>
   <option>Affidavit sworn before a magistrate stating the date of birth</option>
   <option>Matriculation Marksheet of recognised board</option>
   <option>Elector's photo identity card</option>
   <option>Photo identity card issued by the Central Government or State Government or Public Sector Undertaking.</option>
   <option>Central Government Health Scheme Card</option>
   <option>Ex-Servicemen Contributory Health Scheme photo card</option>
   <option>Passport</option>
   <option data-firm="true">Certificate of Registration issued by Registrar of Firms</option>
   <option data-firm="true">Partnership Deed</option>
   <option data-associationperson="true">Agreement</option>
   <option data-trust="true">Certificate of Registration Number issued by Charity Commissioner</option>
   <option data-trust="true">Trust Deed</option>
   <option data-associationperson="true">Certificate of Registration Number issued by any other Competent Authority</option>
   <option data-associationperson="true">Certificate of Registration Number issued by Charity Commissioner</option>
   <option data-associationperson="true">Certificate of Registration Number issued by Registrar of Co-op Society</option>
   <option data-associationperson="true">Any document originating from any Central or State Govt. Department establishing identity of such person.</option>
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
            <input type="file" name="photo" id="photo-input" accept="image/gif,image/jpeg,image/jpg,image/png" class="form-control" data-required="true" required>
            <input type="hidden" id="cropped-photo" name="cropped_photo">
        </div>
        
        <div class="col-sm-3 mb-3">
            <label>Upload Signature<span class="text-danger">*</span></label>
            <input type="file" name="sign" id="sign-input" accept="image/gif,image/jpeg,image/jpg,image/png" class="form-control" required>
            <input type="hidden" id="cropped-signature" name="cropped_signature">
            <input type="hidden" id="adminsignature" name="adminsignature">
        </div>
<?php } ?>
<div class="col-sm-3 mb-3">
<label>Charges</label>
<input id="amount" value="Fee <?php echo $userdata['p_nsdl']; ?>" class="form-control" readonly>
</div>	  
       <div class="col-sm-3">
	   <label>Apply</label>
        <button class="btn btn-primary bg-primary text-white btn-block" name="action" type="submit">Submit</button>
       </div>
       
       <div class="col-sm-3">
        <label>Fillable PAN Form PDF</label>   
        <button class="btn btn-primary bg-primary text-white btn-block" id="printbtn" type="button">Print Out</button>
       </div>
       
	   </div>
	   
	   
	   <script type="text/javascript">
  function FetchState(id){
    $('#state').html('');
    $('#city').html('');
    $.ajax({
      type:'post',
      url: 'ajaxdata',
      data : { state_id : id},
      success : function(data){
         $('#state').html(data);
      }

    })
  }

  function FetchCity(city_id) { 
    // Clear the city dropdown
    $('#city').html('<option value="">------------Select AO Code Details-------------</option>');
    
    // Get the selected state ID
    var state_id = $('#state_name').val();
    
    $.ajax({
        type: 'post',
        url: 'ajaxdata',
        data: { 
            city_id: city_id,
            aucode_id: state_id // Include state_id in the request
        },
        success: function(data) {
            $('#city').html(data);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error: ' + textStatus + ' : ' + errorThrown);
            // Optionally handle errors here
        }
    });
}

</script>
	   
	   
	   
<script>
function typeFun(str){
if(str=='Y'){
var amt =  <?php echo $userdata['p_nsdl']; ?>;
document.getElementById("amount").value = 'Processing Fee '+amt;
}else if(str=='N'){
var amt =  <?php echo $userdata['e_nsdl']; ?>;
document.getElementById("amount").value = 'Processing Fee '+amt;	
}else{
document.getElementById("amount").value = 'Processing Fee 0';		
}	
}
</script>
            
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

function normalizeInput(input) {
  // Remove extra spaces inside the input and keep single spaces
  input.value = input.value.replace(/\s+/g, ' ');
}
function removeWhitespace(input) {
            input.value = input.value.trim();
        }
function GetName() {
  var f = document.getElementById("f_name").value.trim();
  var m = document.getElementById("m_name").value.trim();
  var l = document.getElementById("l_name").value.trim();
  
  var parts = [];
  if (f) parts.push(f);
  if (m) parts.push(m);
  if (l) parts.push(l);
  
  // Join parts with a single space and normalize spaces
  var full_name = parts.join(' ').replace(/\s+/g, ' ');

  document.getElementById("name_card").value = full_name;
  document.getElementById("name_aadhaar").value = full_name;
}
</script>

    



<script defer>
$(document).ready(function(){

    $('#printbtn').click(function () {
        
        var panInput = document.getElementsByName("r_panno")[0];
var aadhaarInput = document.getElementsByName("r_uidno")[0];

// Check karo element exist karta hai ya nahi
if (panInput && aadhaarInput) {

    var pan = panInput.value.trim();
    var aadhaar = aadhaarInput.value.trim();

    // Remove old error
    $(panInput).removeClass("error-input");
    $(aadhaarInput).removeClass("error-input");

    if (pan === "" && aadhaar === "") {
        alert("Please enter either PAN or Aadhaar number");

        $(panInput).addClass("error-input");
        $(aadhaarInput).addClass("error-input");

        e.preventDefault();
        return false;
    }
}
   
        // File inputs (optional)
       let photoInput = $('input[name="photo"]')[0];
let signInput  = $('input[name="sign"]')[0];

let photoFile = photoInput && photoInput.files.length > 0 ? photoInput.files[0] : null;
let signFile  = signInput && signInput.files.length > 0 ? signInput.files[0] : null;

var printmf = $("select[name=type_parent]").val();
var singleparentstatus = $("select[name=single_parent]").val();
if($("input[name=aadhaar_num]").val()){
    var aadhaarname = $("input[name=name_aadhaar]").val();
}else{
    var aadhaarname = '';
}

const d = new Date($('input[name=dob]').val());
let year = d.getFullYear();

var dobed = "<?php echo date("Y",time()); ?>" - year;

if($('select[name=cat_applicant]').val()=="Individual" && $('select[name=gender]').val()=="Male"){
    var title = "Shri";
}else if($('select[name=cat_applicant]').val()=="Individual" && $('select[name=gender]').val()=="Female" && dobed > 17){
    var title = "Smt";
}else if($('select[name=cat_applicant]').val()=="Individual" && $('select[name=gender]').val()=="Female"){
    var title = "Kumari";
}else{
   var title = "Ms";
}


var catappKey = "";
var catappVal = "on";

switch ($('select[name=cat_applicant]').val()) {
    case "Individual": catappKey = "st_ind"; break;
    case "Firm": catappKey = "st_pf"; break;
    case "Body of Individuals": catappKey = "st_boi"; break;
    case "Hindu Undivided Family": catappKey = "st_huf"; break;
    case "Association of Persons": catappKey = "st_aop"; break;
    case "Local Authority": catappKey = "st_la"; break;
    case "Trust": catappKey = "st_trust"; break;
    case "Artificial Juridical Person": catappKey = "st_ajp"; break;
    case "Government": catappKey = "st_govt"; break;
    case "Limited Liability Partnership": catappKey = "st_llp"; break;
}

// Source of Income
var incomeKey = "";
switch ($('select[name=sourceincome]').val()) {
    case "Income from Other sources": incomeKey = "soi_ifos"; break;
    case "No income": incomeKey = "soi_noinc"; break;
    case "Capital Gains": incomeKey = "soi_cg"; break;
    case "Income from House property": incomeKey = "incomehouse"; break;
    case "Salary": incomeKey = "soi_salary"; break;
    case "Income from Business / Profession": incomeKey = "soi_ifbp"; break;
}

// Proof values (shorten if needed)
var proof_add = $("select[name=proof_add]").val().substr(0, 20);
var proof_id  = $("select[name=proof_id]").val().substr(0, 20);
var proof_dob = $("select[name=proof_dob]").val().substr(0, 20);


        // State mapping
        const stateMap = {
            "1": "Andaman And Nicobar Islands", "2": "Andhra Pradesh", "3": "Arunachal Pradesh", "4": "Assam", "5": "Bihar",
            "6": "Chandigarh", "7": "Dadra and Nagar Haveli", "8": "Daman and Diu", "9": "Delhi", "10": "Goa",
            "11": "Gujarat", "12": "Haryana", "13": "Himachal Pradesh", "14": "Jammu and Kashmir", "15": "Karnataka",
            "16": "Kerala", "18": "Madhya Pradesh", "19": "Maharashtra", "20": "Manipur", "21": "Meghalaya",
            "22": "Mizoram", "23": "Nagaland", "24": "Orissa", "25": "Puducherry", "26": "Punjab", "27": "Rajasthan",
            "28": "Sikkim", "29": "Tamil Nadu", "30": "Tripura", "31": "Uttar Pradesh", "32": "West Bengal",
            "33": "Chhattisgarh", "34": "Uttarakhand", "35": "Jharkhand", "36": "Telangana"
        };

        const userState = stateMap[$('select[name="user_state"]').val()] || "";
        const officeState = stateMap[$('select[name="office__state"]').val()] || "";

        let formData = new FormData();

        // Required values
        formData.append("apply_date", "<?= date("d-m-Y") ?>");
        formData.append("title", $('select[name="gender"]').val() === "Male" ? "Shri" : "Ms");
        formData.append("residentialstatus", $("select[name=residentialstatus]").val());
        formData.append("passportno", $('input[name="passportno"]').val());
        formData.append("fname", $('input[name="f_name"]').val());
        formData.append("mname", $('input[name="m_name"]').val());
        formData.append("lname", $('input[name="l_name"]').val());
        formData.append("gender", $('select[name="gender"]').val());
        formData.append("dob", $('input[name="dob"]').val());
        formData.append("printname", $('input[name="name_card"]').val());
        formData.append("f_fname", $('input[name="faf_name"]').val());
        formData.append("f_mname", $('input[name="fam_name"]').val());
        formData.append("f_lname", $('input[name="fal_name"]').val());
        formData.append("maf_name", $('input[name="maf_name"]').val());
        formData.append("mam_name", $('input[name="mam_name"]').val());
        formData.append("mal_name", $('input[name="mal_name"]').val());
        formData.append("flat", $('input[name="address1"]').val());
        formData.append("building", $('input[name="address2"]').val());
        formData.append("street", $('input[name="address3"]').val());
        formData.append("area", $('input[name="address4"]').val());
        formData.append("town", $('input[name="address5"]').val());
        formData.append("state", userState);
        formData.append("pincode", $('input[name="pincode"]').val());
        if ($("select[name=add_communication]").val() == "Office") {
    formData.append("office_state", officeState);
    formData.append("office_flat", $('input[name="office_address1"]').val());
    formData.append("office_building", $('input[name="office_address2"]').val());
    formData.append("office_street", $('input[name="office_address3"]').val());
    formData.append("office_area", $('input[name="office_address4"]').val());
    formData.append("office_town", $('input[name="office_address5"]').val());
    formData.append("office_pincode", $('input[name="office_pincode"]').val());
}
        formData.append("mobile", $('input[name="mob_num"]').val());
        formData.append("email", $('input[name="email_id"]').val());
        formData.append("aadhaarno", $('input[name="aadhaar_num"]').val());
        formData.append("aadhaarname", aadhaarname);
        if (catappKey) formData.append(catappKey, catappVal);
if (incomeKey) formData.append(incomeKey, "on");
formData.append("poi", proof_id);
formData.append("poa", proof_add);
formData.append("pob", proof_dob);
        formData.append("address_comm", $("select[name=add_communication]").val());
        formData.append("printmf", printmf);
        formData.append("singleparentstatus", singleparentstatus);
        formData.append("title", title);
        formData.append("capacity", "HIMSELF/HERSELF");
        formData.append("aono", $('input[name="aocode"]').val());
        formData.append("rangecode", $('input[name="rangecode"]').val());
        formData.append("aotype", $('input[name="ao_type"]').val());
        formData.append("areacode", $('input[name="area_code"]').val());
        formData.append("registrationno", $('input[name="registrationno"]').val());
        
      if ($("input[name=rl_name]").val()) {
    let gstateCode = $("select[name=r_state]").val();
    let gstate = stateMap[gstateCode] || "";

    formData.append("gfname", $("input[name=rf_name]").val());
    formData.append("gmname", $("input[name=rm_name]").val());
    formData.append("glname", $("input[name=rl_name]").val());
    formData.append("gflat", $("input[name=r_address1]").val());
    formData.append("gbuilding", $("input[name=r_address2]").val());
    formData.append("gstreet", $("input[name=r_address3]").val());
    formData.append("garea", $("input[name=r_address4]").val());
    formData.append("gtown", $("input[name=r_address5]").val());
    formData.append("gstate", gstate);
    formData.append("gpincode", $("input[name=r_pincode]").val());
    
    formData.append("r_panno", $("input[name=r_panno]").val());
    formData.append("r_uidno", $("input[name=r_uidno]").val());
    formData.append("r_mob_num", $("input[name=r_mob_num]").val());
    formData.append("r_email_id", $("input[name=r_email_id]").val());
    formData.append("r_designation", $("input[name=r_designation]").val());
}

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

    fetch("https://<?php echo $_SERVER['HTTP_HOST']; ?>/dist/paamform/new_pdf_form_filling_naya.php", {
    method: "POST",
    body: formData
}).then(res => res.blob())
  .then(blob => {
      let url = URL.createObjectURL(blob);
      window.open(url, '_blank');
  }).catch(err => {
      console.error("Form submit failed:", err);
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

        if (now - parsedData.timestamp < 1200000) { // 20 minutes
            const formData = parsedData.formData;

            // First, populate all normal fields
            for (const [key, value] of Object.entries(formData)) {
                const input = document.querySelector(`[name="${key}"]`);
                if (input && input.type !== 'file') {
                    input.value = value;
                }
            }

            // If pan_type is Minor and applicant is Individual, we call TypeFunction
            if (formData['pan_type'] === 'Minor' && formData['cat_applicant'] === 'Individual') {
                // Call TypeFunction to render the RA section
                TypeFunction('Minor');

                // Wait briefly for RA section to render in DOM
                setTimeout(() => {
                    // Now populate RA dynamic fields
                    for (const [key, value] of Object.entries(formData)) {
                        const input = document.querySelector(`[name="${key}"]`);
                        if (input && input.type !== 'file') {
                            input.value = value;
                        }
                    }
                }, 100); // wait 100ms before filling dynamic fields
            }
        } else {
            localStorage.removeItem(currentUrl);
        }
    }
});

// Save to localStorage on input
document.querySelector('form').addEventListener('input', function (event) {
    const formData = new FormData(event.target.form);
    const formObject = {};

    formData.forEach((value, key) => {
        formObject[key] = value;
    });

    const currentUrl = window.location.href;
    const dataToStore = {
        formData: formObject,
        timestamp: new Date().getTime()
    };

    localStorage.setItem(currentUrl, JSON.stringify(dataToStore));
});

// Clear localStorage on submit
document.querySelector('form').addEventListener('submit', function () {
    const currentUrl = window.location.href;
    localStorage.removeItem(currentUrl);
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
  const communicationSelect = document.querySelector('.add_communication');
  const officeFields = document.querySelectorAll('.office-fields');

  function toggleOfficeFields() {
    officeFields.forEach(field => {
      if (communicationSelect.value === 'Office') {
        field.style.display = 'block';
      } else {
        field.style.display = 'none';
      }
    });
  }

  communicationSelect.addEventListener('change', toggleOfficeFields);
  toggleOfficeFields();  // Run on initial load
});
</script>

<script>
function toggleFields() {
    var catApplicant = document.querySelector('.cat_applicant').value;

    // Handle individual fields (your existing logic)
    var individualFields = document.querySelectorAll('.individual-fields');

    individualFields.forEach(function(field) {
        var allInputs = field.querySelectorAll('input, select, textarea');

        if (catApplicant === 'Individual') {
            field.style.display = 'block';

            allInputs.forEach(function(input) {
                if (input.dataset.required === "true") {
                    input.setAttribute('required', '');
                }
            });

        } else {
            field.style.display = 'none';

            allInputs.forEach(function(input) {
                if (input.dataset.required === "true") {
                    input.removeAttribute('required');
                }
            });
        }
    });

    //  NEW: Filter dropdown options
    filterOptions('proof_id', catApplicant);
    filterOptions('proof_add', catApplicant);
    filterOptions('proof_dob', catApplicant);
    handleParentLogic();
}

// Function to filter options
function filterOptions(selectId, category) {
    var select = document.getElementById(selectId);
    var options = select.querySelectorAll('option');

    options.forEach(function(option) {

        // Always keep "Please Select"
        if (option.value === "") {
            option.style.display = 'block';
            return;
        }

        // Remove selection if hidden
       // option.selected = false;

        if (category === 'Firm') {
            option.style.display = option.dataset.firm ? 'block' : 'none';

        } else if (category === 'Association of Persons') {
            option.style.display = option.dataset.associationperson ? 'block' : 'none';

        } else if (category === 'Trust') {
            option.style.display = option.dataset.trust ? 'block' : 'none';

        } else {
            // Individual + all other categories â†’ show only normal options
            option.style.display = (!option.dataset.firm && 
                                    !option.dataset.associationperson && 
                                    !option.dataset.trust) ? 'block' : 'none';
        }
    });
}

setTimeout(() => {
   toggleFields();
}, 500);

</script>
<script>
function validateForm() {
    var pan = document.getElementsByName("r_panno")[0].value.trim();
    var aadhaar = document.getElementsByName("r_uidno")[0].value.trim();

    if (pan === "" && aadhaar === "") {
        alert("Please enter either PAN or Aadhaar number");
        return false;
    }
    return true;
}
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    function togglePassportField() {
        var status = document.getElementById("residentialstatus").value;
        var passportDiv = document.getElementById("passportDiv");
        var passportInput = document.querySelector("input[name='passportno']");

        if (status === "Resident") {
            passportDiv.style.display = "none";
            passportInput.removeAttribute("required");
            TypeFunction('Normal');
        } else {
            TypeFunction('Minor');
            passportDiv.style.display = "block";
            passportInput.setAttribute("required", "required");
        }
    }

    setTimeout(() => {
   togglePassportField();
}, 500);

    // Change event
    document.getElementById("residentialstatus")
        .addEventListener("change", togglePassportField);
});
</script>

<script>
// Run on page load
document.addEventListener("DOMContentLoaded", function() {
    handleParentLogic();
});

document.getElementById("single_parent").addEventListener("change", handleParentLogic);
document.getElementById("type_parent").addEventListener("change", handleParentLogic);

function handleParentLogic() {
    let singleParent = document.getElementById("single_parent").value;
    let typeParent = document.getElementById("type_parent").value;
    let catApplicant = document.querySelector('.cat_applicant').value;
    // Father fields - only last name is mandatory
    let fatherLastName = document.getElementById("fal_name");
    let fatherFirstName = document.getElementById("faf_name");
    let fatherMiddleName = document.getElementById("fam_name");
    
    // Mother fields - only last name is mandatory
    let motherLastName = document.getElementById("mal_name");
    let motherFirstName = document.getElementById("maf_name");
    let motherMiddleName = document.getElementById("mam_name");
 if (catApplicant !== "Individual") {

        [fatherLastName, fatherFirstName, fatherMiddleName,
         motherLastName, motherFirstName, motherMiddleName].forEach(field => {
            if (field) {
                field.required = false;
                field.disabled = false;
                updateLabelAsterisk(field, false);
            }
        });

        return; // ðŸš€ stop further logic
    }
    if (singleParent === "NO") {
        // Both parents - only last names are required
        if(fatherLastName) {
            fatherLastName.required = true;
            fatherLastName.disabled = false;
            updateLabelAsterisk(fatherLastName, true);
        }
        if(fatherFirstName) {
            fatherFirstName.required = false;
            fatherFirstName.disabled = false;
            updateLabelAsterisk(fatherFirstName, false);
        }
        if(fatherMiddleName) {
            fatherMiddleName.required = false;
            fatherMiddleName.disabled = false;
            updateLabelAsterisk(fatherMiddleName, false);
        }
        
        if(motherLastName) {
            motherLastName.required = true;
            motherLastName.disabled = false;
            updateLabelAsterisk(motherLastName, true);
        }
        if(motherFirstName) {
            motherFirstName.required = false;
            motherFirstName.disabled = false;
            updateLabelAsterisk(motherFirstName, false);
        }
        if(motherMiddleName) {
            motherMiddleName.required = false;
            motherMiddleName.disabled = false;
            updateLabelAsterisk(motherMiddleName, false);
        }
        
    } else if (singleParent === "YES") {
        // Clear all fields when switching to single parent
        clearAllFields();
        
        if (typeParent === "FATHER") {
            // Only father last name required, mother all fields disabled
            if(fatherLastName) {
                fatherLastName.required = true;
                fatherLastName.disabled = false;
                updateLabelAsterisk(fatherLastName, true);
            }
            if(fatherFirstName) {
                fatherFirstName.required = false;
                fatherFirstName.disabled = false;
                updateLabelAsterisk(fatherFirstName, false);
            }
            if(fatherMiddleName) {
                fatherMiddleName.required = false;
                fatherMiddleName.disabled = false;
                updateLabelAsterisk(fatherMiddleName, false);
            }
            
            // Disable all mother fields
            if(motherLastName) {
                motherLastName.required = false;
                motherLastName.disabled = true;
                updateLabelAsterisk(motherLastName, false);
            }
            if(motherFirstName) {
                motherFirstName.required = false;
                motherFirstName.disabled = true;
                updateLabelAsterisk(motherFirstName, false);
            }
            if(motherMiddleName) {
                motherMiddleName.required = false;
                motherMiddleName.disabled = true;
                updateLabelAsterisk(motherMiddleName, false);
            }
        } 
        else if (typeParent === "MOTHER") {
            // Only mother last name required, father all fields disabled
            if(motherLastName) {
                motherLastName.required = true;
                motherLastName.disabled = false;
                updateLabelAsterisk(motherLastName, true);
            }
            if(motherFirstName) {
                motherFirstName.required = false;
                motherFirstName.disabled = false;
                updateLabelAsterisk(motherFirstName, false);
            }
            if(motherMiddleName) {
                motherMiddleName.required = false;
                motherMiddleName.disabled = false;
                updateLabelAsterisk(motherMiddleName, false);
            }
            
            // Disable all father fields
            if(fatherLastName) {
                fatherLastName.required = false;
                fatherLastName.disabled = true;
                updateLabelAsterisk(fatherLastName, false);
            }
            if(fatherFirstName) {
                fatherFirstName.required = false;
                fatherFirstName.disabled = true;
                updateLabelAsterisk(fatherFirstName, false);
            }
            if(fatherMiddleName) {
                fatherMiddleName.required = false;
                fatherMiddleName.disabled = true;
                updateLabelAsterisk(fatherMiddleName, false);
            }
        }
    }
}

// Function to clear all field values
function clearAllFields() {
    let allFields = [
        document.getElementById("fal_name"),
        document.getElementById("faf_name"),
        document.getElementById("fam_name"),
        document.getElementById("mal_name"),
        document.getElementById("maf_name"),
        document.getElementById("mam_name")
    ];
    
    allFields.forEach(field => {
        if(field) {
            field.value = "";
        }
    });
}

// Function to update label asterisk based on required status
function updateLabelAsterisk(inputElement, isRequired) {
    if(!inputElement) return;
    
    let parentDiv = inputElement.closest('.individual-fields');
    if(parentDiv) {
        let label = parentDiv.querySelector('label');
        if(label) {
            let asteriskSpan = label.querySelector('.text-danger');
            if(isRequired) {
                if(!asteriskSpan) {
                    let star = document.createElement('span');
                    star.className = 'text-danger';
                    star.innerHTML = '*';
                    label.appendChild(star);
                }
            } else {
                if(asteriskSpan) {
                    asteriskSpan.remove();
                }
            }
        }
    }
}
</script>

<?php if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){ ?>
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
    aspectRatio: 3.5 / 4.5, //  PAN Photo Ratio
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
        
        // Show preview
        $('#sign-input')
    .siblings('.mt-2')
    .remove();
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
    
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dob = document.getElementById("dob");
    if (!dob) return;

    // change event listener
    dob.addEventListener("change", handleDOBChange);

    // agar POST se value aayi ho, to auto trigger
    if (dob.value.trim() !== "") {
        dob.dispatchEvent(new Event('change'));
    }
});
</script>

<?php include('includes/footer.php');?>


</body>
</html>
