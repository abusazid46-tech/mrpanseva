<?php include('includes/header.php');
/*error_reporting(E_ALL);
ini_set('display_errors',1);*/
?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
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

    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">PAN Update</h3>
    </div>
<?php if($userdata['usertype']=="mainadmin"){?>
    <div class="card-body">
<?php
    if($_REQUEST['keypass']==true && $_REQUEST['datakey']==true){
        $_SESSION['keypass'] = $_REQUEST['keypass'];
        $_SESSION['datakey'] = $_REQUEST['datakey'];
    }else{
        $_REQUEST['keypass'] = $_SESSION['keypass'];
        $_REQUEST['datakey'] = $_SESSION['datakey'];
    }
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
if (isset($_REQUEST['datakey'])) {
    $datakey = base64_decode($_REQUEST['datakey']);
    $keypass = base64_decode($_REQUEST['keypass']);
    $datakey = filter_var($datakey, FILTER_SANITIZE_STRING);
    $keypass = filter_var($keypass, FILTER_SANITIZE_STRING);
    

    
    $stmt = $conn->prepare("SELECT * FROM nsdlpancard WHERE id = ? AND order_id = ?");
    $stmt->execute([$datakey, $keypass]);
    $row = $stmt->fetch();
    
    if (empty($row)) {
        echo '
        <script>
            alert("Application Data Not Available!");
            window.location.href = "panupdate";
        </script>';
        exit;
    }
    
    $rowobj = json_decode($row['changes'], true);
}
if ($_POST["add_communication"] != "office") {
    $_POST["office_address1"] = "";
    $_POST["office_address2"] = "";
    $_POST["office_address3"] = "";
    $_POST["office_address4"] = "";
    $_POST["office_address5"] = "";
    $_POST["office__state"] = "";
    $_POST["office_pincode"] = "";
}

if (isset($_POST['action'])) {
    $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
    $allowedExts = ["pdf"];
    
    $ack_pdf = "";
    
    if (isset($_FILES["ack_pdf"]) && $_FILES["ack_pdf"]["error"] === UPLOAD_ERR_OK) {
        $formexn = pathinfo($_FILES["ack_pdf"]["name"], PATHINFO_EXTENSION);
        
        if ($_FILES["ack_pdf"]["type"] == "application/pdf" &&
            in_array($formexn, $allowedExts)
        ) {
            $ack_pdf = str_replace(' ', '_', $row["ack_no"]) . "-" . rand(100000, 999999) . "_ack.pdf";
            $ack_link = $mw_data['root_directory_url'].$ack_pdf;
            move_uploaded_file($_FILES["ack_pdf"]["tmp_name"], $mw_data['root_directory_path'] . $ack_pdf);
        }
    }

                $form_pdf = "";
                $photo_link = "";
                $sign_link = "";   
    if (isset($_FILES["form_pdf"]) && $_FILES["form_pdf"]["error"] === UPLOAD_ERR_OK) {
        $formexn = pathinfo($_FILES["form_pdf"]["name"], PATHINFO_EXTENSION);
        
        if (in_array(strtolower($formexn), $allowedExts)) {
            $form_pdf = str_replace(' ', '_', sanitizeInput($_POST['name_card'], 'string')) . "-" . rand(100000, 999999) . "_Form.pdf";
            $form_link = $mw_data['root_directory_url'].$form_pdf;
            move_uploaded_file($_FILES["form_pdf"]["tmp_name"], $mw_data['root_directory_path'] . $form_pdf);
        }
    }
    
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
         
    $ack_pdf = !empty($ack_pdf) ? $ack_link : $row['ack_pdf'];
    $form_link = !empty($form_pdf) ? $form_link : $row['form_pdf'];
    $photo_link = !empty($photo_pdf) ? $photo_link : $row['photo'];
    $sign_link = !empty($sign_pdf) ? $sign_link : $row['sign'];
                        // Helper function
function getValue($key, $type, $rowobj) {
    if (isset($_POST[$key]) && $_POST[$key] !== '') {
        return sanitizeInput($_POST[$key], $type);
    }
    return isset($rowobj[$key]) ? $rowobj[$key] : '';
}
    // Create response object
$response = new stdClass();
$response->full_name = getValue('full_name', 'string', $rowobj);
$response->father_name = getValue('father_name', 'string', $rowobj);
$response->date_brith = getValue('date_brith', 'string', $rowobj);
$response->gender = getValue('gender_c', 'string', $rowobj);
$response->address = getValue('address', 'string', $rowobj);
$response->phone_email = getValue('phone_email', 'string', $rowobj);
$response->mothermismatch = getValue('mothermismatch', 'string', $rowobj);

// Checkbox handling (special case)
$response->proofofidentity = isset($_POST['proofofidentity']) 
    ? 'Y' 
    : (isset($rowobj['proofofidentity']) ? $rowobj['proofofidentity'] : 'N');

$response->proofofaddress = isset($_POST['proofofaddress']) 
    ? 'Y' 
    : (isset($rowobj['proofofaddress']) ? $rowobj['proofofaddress'] : 'N');

$response->proofofdob = isset($_POST['proofofdob']) 
    ? 'Y' 
    : (isset($rowobj['proofofdob']) ? $rowobj['proofofdob'] : 'N');

$response->Documentaryproofinsupport = isset($_POST['Documentaryproofinsupport']) 
    ? 'Y' 
    : (isset($rowobj['Documentaryproofinsupport']) ? $rowobj['Documentaryproofinsupport'] : 'N');

$response->copyofpan = isset($_POST['copyofpan']) 
    ? 'Y' 
    : (isset($rowobj['copyofpan']) ? $rowobj['copyofpan'] : 'N');

$changes = json_encode($response, true);

    $nsdlsql = "UPDATE nsdlpancard 
                SET passportno = :passportno, residentialstatus = :residentialstatus, r_designation = :r_designation, r_email_id = :r_email_id, r_mob_num = :r_mob_num, r_uidno = :r_uidno, r_panno = :r_panno, registrationno = :registrationno,mal_name = :mal_name, maf_name = :maf_name, mam_name = :mam_name, type_parent = :type_parent, single_parent = :single_parent,sourceincome = :sourceincome, cat_applicant = :cat_applicant, pan_number = :pan_number, l_name = :l_name, f_name = :f_name, m_name = :m_name, name_card = :name_card, dob = :dob, gender = :gender, 
                    fal_name = :fal_name, faf_name = :faf_name, fam_name = :fam_name, aadhaar_num = :aadhaar_num, name_aadhaar = :name_aadhaar, mob_num = :mob_num, email_id = :email_id, 
                    address1 = :address1, address2 = :address2, address3 = :address3, address4 = :address4, address5 = :address5, user_state = :user_state, pincode = :pincode, 
                    pan_type = :pan_type, r_title = :r_title, rl_name = :rl_name, rf_name = :rf_name, rm_name = :rm_name, r_address1 = :r_address1, r_address2 = :r_address2, 
                    r_address3 = :r_address3, r_address4 = :r_address4, r_address5 = :r_address5, r_state = :r_state, r_pincode = :r_pincode,add_communication = :add_communication, 
                        office_address1 = :office_address1, 
                        office_address2 = :office_address2, 
                        office_address3 = :office_address3, 
                        office_address4 = :office_address4, 
                        office_address5 = :office_address5, 
                        office__state = :office__state, 
                        office_pincode = :office_pincode, city = :city, area_code = :area_code, 
                    ao_type = :ao_type, rangecode = :rangecode, aocode = :aocode, proof_id = :proof_id, proof_add = :proof_add, proof_dob = :proof_dob, ack_pdf = :ack_pdf, form_pdf = :form_pdf, photo = :photo, sign = :sign, 
                    changes = :changes, ack_no = :ack_no, remark = :remark, status = :status 
                WHERE id = :id";
    
    $nsdl = $conn->prepare($nsdlsql);
    $nsdl->bindParam(":passportno", filter_var($_POST["passportno"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":residentialstatus", filter_var($_POST["residentialstatus"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_designation", filter_var($_POST["r_designation"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_email_id", filter_var($_POST["r_email_id"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_mob_num", filter_var($_POST["r_mob_num"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_uidno", filter_var($_POST["r_uidno"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_panno", filter_var($_POST["r_panno"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":registrationno", filter_var($_POST["registrationno"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":mal_name", filter_var($_POST["mal_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":maf_name", filter_var($_POST["maf_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":mam_name", filter_var($_POST["mam_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":type_parent", filter_var($_POST["type_parent"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":single_parent", filter_var($_POST["single_parent"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":sourceincome", filter_var($_POST["sourceincome"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":cat_applicant", filter_var($_POST["cat_applicant"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":pan_number", filter_var($_POST["pan_number"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":l_name", filter_var($_POST["l_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":f_name", filter_var($_POST["f_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":m_name", filter_var($_POST["m_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":name_card", filter_var($_POST["name_card"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":dob", filter_var($_POST["dob"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":gender", filter_var($_POST["gender"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":fal_name", filter_var($_POST["fal_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":faf_name", filter_var($_POST["faf_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":fam_name", filter_var($_POST["fam_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":aadhaar_num", filter_var($_POST["aadhaar_num"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":name_aadhaar", filter_var($_POST["name_aadhaar"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":mob_num", filter_var($_POST["mob_num"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":email_id", filter_var($_POST["email_id"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":address1", filter_var($_POST["address1"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":address2", filter_var($_POST["address2"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":address3", filter_var($_POST["address3"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":address4", filter_var($_POST["address4"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":address5", filter_var($_POST["address5"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":user_state", filter_var($_POST["user_state"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":pincode", filter_var($_POST["pincode"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":pan_type", filter_var($_POST["pan_type"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_title", filter_var($_POST["r_title"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":rl_name", filter_var($_POST["rl_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":rf_name", filter_var($_POST["rf_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":rm_name", filter_var($_POST["rm_name"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_address1", filter_var($_POST["r_address1"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_address2", filter_var($_POST["r_address2"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_address3", filter_var($_POST["r_address3"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_address4", filter_var($_POST["r_address4"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_address5", filter_var($_POST["r_address5"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_state", filter_var($_POST["r_state"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":r_pincode", filter_var($_POST["r_pincode"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":add_communication", filter_var($_POST["add_communication"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office_address1", filter_var($_POST["office_address1"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office_address2", filter_var($_POST["office_address2"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office_address3", filter_var($_POST["office_address3"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office_address4", filter_var($_POST["office_address4"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office_address5", filter_var($_POST["office_address5"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office__state", filter_var($_POST["office__state"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":office_pincode", filter_var($_POST["office_pincode"], FILTER_SANITIZE_STRING));    
    $nsdl->bindParam(":city", filter_var($_POST["city"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":area_code", filter_var($_POST["area_code"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":ao_type", filter_var($_POST["ao_type"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":rangecode", filter_var($_POST["rangecode"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":aocode", filter_var($_POST["aocode"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":proof_id", filter_var($_POST["proof_id"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":proof_add", filter_var($_POST["proof_add"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":proof_dob", filter_var($_POST["proof_dob"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":ack_pdf", $ack_pdf);
    $nsdl->bindParam(':form_pdf', $form_link);
    $nsdl->bindParam(':photo', $photo_link);
    $nsdl->bindParam(':sign', $sign_link);
    $nsdl->bindParam(":changes", $changes);
    $nsdl->bindParam(":ack_no", filter_var($_POST["ack_no"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":remark", filter_var($_POST["remark"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":status", filter_var($_POST["status"], FILTER_SANITIZE_STRING));
    $nsdl->bindParam(":id", $datakey, PDO::PARAM_INT);
    
    $result = $nsdl->execute();
    
    if ($result) {
        echo '
        <script>
            alert("Application Data Updated!");
            window.location.href = "panupdate";
        </script>';
    } else {
        echo '
        <script>
            alert("Application Data Update Failed!");
            window.location.href = "panupdate";
        </script>';
    }
}
if ($row['add_communication'] == 'office'){
    if(empty($row['office_address1'])){
        $row['office_address1'] = $row['address1'];
    }
    if(empty($row['office_address2'])){
        $row['office_address2'] = $row['address2'];
    }
    if(empty($row['office_address3'])){
        $row['office_address3'] = $row['address3'];
    }
    if(empty($row['office_address4'])){
        $row['office_address4'] = $row['address4'];
    }
    if(empty($row['office_address5'])){
        $row['office_address5'] = $row['address5'];
    }
    if(empty($row['office__state'])){
        $row['office__state'] = $row['user_state'];
    }
    
    if(empty($row['office_pincode'])){
        $row['office_pincode'] = $row['pincode'];
    }
}
?>
 
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Set the value of the text input fields
  document.getElementById("user_state").value  = "<?php echo $row['user_state'];?>";
  document.getElementById("sourceincome").value  = "<?php echo $row['sourceincome'];?>";
  
  // Set the selected value of the select element
  var panTypeSelect = document.getElementById("pan_type");
  var defaultPanType = "<?php echo $row['pan_type']; ?>";

  if (panTypeSelect) {
    panTypeSelect.value = defaultPanType;
  }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const officeStateSelect = document.getElementById('officestate');
  const defaultOfficeState = '<?php echo $row['office__state']; ?>';
  
  console.log("Setting office state to:", defaultOfficeState); // Debugging line
  
  if (officeStateSelect) {
    officeStateSelect.value = defaultOfficeState;
  }
});
  
</script>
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
<form class="user" action="" method="POST" enctype="multipart/form-data">

               
                <div class="form-group row">
                 <div class="col-sm-3 mb-3">
				  <?php
				  if($row['type']=="newpan"){
				  ?>
                    <label>Category of Applicant <span class="text-danger">*<span></label>
					<input name="pan_number" id="pan_number" class="form-control" type="hidden" value="newpan" required>	
                     <select name="cat_applicant" class="form-control cat_applicant" required onchange="toggleFields2()">
    <option value="Individual" <?php if ($row['cat_applicant'] == 'Individual') echo 'selected'; ?>>Individual</option>
    <option value="Firm" <?php if ($row['cat_applicant'] == 'Firm') echo 'selected'; ?>>Firm</option>
    <option value="Body of Individuals" <?php if ($row['cat_applicant'] == 'Body of Individuals') echo 'selected'; ?>>Body of Individuals</option>
    <option value="Hindu Undivided Family" <?php if ($row['cat_applicant'] == 'Hindu Undivided Family') echo 'selected'; ?>>Hindu Undivided Family</option>
    <option value="Association of Persons" <?php if ($row['cat_applicant'] == 'Association of Persons') echo 'selected'; ?>>Association of Persons</option>
    <option value="Local Authority" <?php if ($row['cat_applicant'] == 'Local Authority') echo 'selected'; ?>>Local Authority</option>
    <option value="Trust" <?php if ($row['cat_applicant'] == 'Trust') echo 'selected'; ?>>Trust</option>
    <option value="Artificial Juridical Person" <?php if ($row['cat_applicant'] == 'Artificial Juridical Person') echo 'selected'; ?>>Artificial Juridical Person</option>
    <option value="Government" <?php if ($row['cat_applicant'] == 'Government') echo 'selected'; ?>>Government</option>
    <option value="Limited Liability Partnership" <?php if ($row['cat_applicant'] == 'Limited Liability Partnership') echo 'selected'; ?>>Limited Liability Partnership</option>
</select>

<?php
}else{
?>	
<label>Pan Number <span class="text-danger">*<span></label>
<input name="cat_applicant" class="form-control cat_applicant" type="hidden" value="Individual" required>		
<input name="pan_number" id="pan_number" class="form-control" value="<?php echo $row['pan_number'];?>"  placeholder="Enter Old Pan Number" maxlength="10" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>	

<?php
}
?>
									
                    </div>
			
                  <div class="col-sm-3 mb-3">
                    <label>Last Name/ Surname <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Last Name/ Surname" name="l_name" value="<?php echo $row['l_name'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>First Name</label> 
                    <input type="text" class="form-control" placeholder="First Name" name="f_name" value="<?php echo $row['f_name'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Middle Name</label> 
                    <input type="text" class="form-control" placeholder="Middle Name" name="m_name" value="<?php echo $row['m_name'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
				  
				   <div class="col-sm-6 mb-3">
                    <label>Name (As per Aadhaar) <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Name (As per Aadhaar)" name="name_card" value="<?php echo $row['name_card'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
				  <div class="col-sm-3 mb-3">
                    <label>Date of Birth / Incorporation <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="dd/MM/yyyy" name="dob"  value="<?php echo $row['dob'];?>" onclick=" var v = this.value; if (v.match(/^\d{2}$/) !== null) { this.value = v + '/'; } else if (v.match(/^\d{2}\/\d{2}$/) !== null) { this.value = v + '/'; }" onkeyup=" var v = this.value; if (v.match(/^\d{2}$/) !== null) { this.value = v + '/'; } else if (v.match(/^\d{2}\/\d{2}$/) !== null) { this.value = v + '/'; }" maxlength="10" required>
                  </div>
                  <div class="col-md-3 mb-3" id="regWrapper">
                    <label>Registration Number</label> 
                    <input type="text" class="form-control"
       autocomplete="off"
       placeholder="Enter Registration No..."
       name="registrationno"
       id="registrationno"
       maxlength="13"
       value="<?php echo $row['registrationno'];?>"
       onkeyup="this.value = this.value.toUpperCase();"
       onblur="this.value = this.value.toUpperCase();">
                  </div>
				  <div class="col-sm-3 mb-3 individual-fields">
                    <label>Gender <span class="text-danger">*<span></label> 
					<select name="gender" class="form-control" required>
    <option value="Male" <?php if ($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
    <option value="Female" <?php if ($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
    <option value="TransGender" <?php if ($row['gender'] == 'TransGender') echo 'selected'; ?>>Transgender</option>
</select>

                  </div>
				  
			<?php
				  if(strtolower($row['type'])=="newpan"){
				  ?>	  
				   <div class="col-sm-3 mb-3 individual-fields">
    <label>Whether mother/father is a single parent?
        <span class="text-danger">*</span>
    </label> 
    <select name="single_parent" id="single_parent" class="form-control" required>
        <option value="">Select</option>
        <option value="NO" <?= ($row['single_parent'] ?? '') == 'NO' ? 'selected' : '' ?>>NO</option>
        <option value="YES" <?= ($row['single_parent'] ?? '') == 'YES' ? 'selected' : '' ?>>YES</option>
    </select>
</div>

<div class="col-sm-3 mb-3 individual-fields">
    <label>Name to be Printed on Card (Mother/Father)
        <span class="text-danger">*</span>
    </label> 
    <select name="type_parent" id="type_parent" class="form-control" required>
        <option value="">Select</option>
        <option value="FATHER" <?= ($row['type_parent'] ?? '') == 'FATHER' ? 'selected' : '' ?>>FATHER</option>
        <option value="MOTHER" <?= ($row['type_parent'] ?? '') == 'MOTHER' ? 'selected' : '' ?>>MOTHER</option>
    </select>
</div>
<?php
}
				  ?>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Father's Last Name <span class="text-danger">*<span></label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Father's Last Name" name="fal_name" id="fal_name" value="<?= htmlspecialchars($row['fal_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Father's First Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Father's First Name" name="faf_name" id="faf_name" value="<?= htmlspecialchars($row['faf_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Father's Middle Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Father's Middle Name" name="fam_name" id="fam_name" value="<?= htmlspecialchars($row['fam_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<?php
				  if(strtolower($row['type'])=="newpan"){
				  ?>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Mother's Last Name <span class="text-danger">*<span></label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Mother's Last Name" name="mal_name" id="mal_name" value="<?= htmlspecialchars($row['mal_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Mother's First Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Mother's First Name" name="maf_name" id="maf_name" value="<?= htmlspecialchars($row['maf_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
<div class="col-sm-3 mb-3 individual-fields">
    <label>Mother's Middle Name</label> 
    <input type="text" class="form-control" autocomplete="off" placeholder="Mother's Middle Name" name="mam_name" id="mam_name" value="<?= htmlspecialchars($row['mam_name'] ?? '') ?>" onblur="removeWhitespace(this)" oninput="normalizeInput(this)" onchange="this.value = this.value.toUpperCase();" pattern=".{2,}" title="One digit name not valid plz update aadhar">
</div>
	<?php
				  }
				  ?>			  
				   <div class="col-sm-3 mb-3 individual-fields">
                    <label>Aadhaar Number </label> 
                    <input type="text" class="form-control" placeholder="Aadhaar Number" name="aadhaar_num" value="<?php echo $row['aadhaar_num'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="12" >
                  </div>
                    <input type="hidden" class="form-control" placeholder="Name As Per Aadhaar" name="name_aadhaar"  value="<?php echo $row['name_aadhaar'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                 
                  <?php
                  if($row['type']=="newpan"){
                  ?>
                  <div class="col-sm-3 mb-3">
                    <label>Source of Income <span class="text-danger">*<span></label> 
					<select name="sourceincome" id="sourceincome" class="form-control" required>
    <option value="Income from Other sources" <?php if ($row['sourceincome'] == 'Income from Other sources') echo 'selected'; ?>>Income from Other sources</option>
    <option value="No income" <?php if ($row['sourceincome'] == 'No income') echo 'selected'; ?>>No income</option>
    <option value="Capital Gains" <?php if ($row['sourceincome'] == 'Capital Gains') echo 'selected'; ?>>Capital Gains</option>
    <option value="Income from House property" <?php if ($row['sourceincome'] == 'Income from House property') echo 'selected'; ?>>Income from House property</option>
    <option value="Salary" <?php if ($row['sourceincome'] == 'Salary') echo 'selected'; ?>>Salary</option>
    <option value="Income from Business / Profession" <?php if ($row['sourceincome'] == 'Income from Business / Profession') echo 'selected'; ?>>Income from Business / Profession</option>
</select>

                  </div>
				  <?php
                  }
                  ?>
				  <div class="col-sm-3 mb-3">
                    <label>Mobile Number <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Mobile Number" name="mob_num"  value="<?php echo $row['mob_num'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required>
                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Email Address <span class="text-danger">*<span></label> 
                    <input type="email" class="form-control" placeholder="Email Address" name="email_id"  value="<?php echo $row['email_id'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
                  <div class="col-sm-3 mb-3 individual-fields">
    <label>Residential Status <span class="text-danger">*</span></label> 

    <?php 
    $residentialstatusl = htmlspecialchars($row['residentialstatus'] ?? '');
    ?>

    <select name="residentialstatus" id="residentialstatus" class="form-control" required>
        <option value="">Select Residential Status</option>

        <option value="Resident" <?= ($residentialstatusl == "Resident") ? 'selected' : '' ?>>
            Resident
        </option>

        <option value="Non Resident" <?= ($residentialstatusl == "Non Resident") ? 'selected' : '' ?>>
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
        value="<?= htmlspecialchars($row['passportno'] ?? '') ?>" 
        autocomplete="off" 
        placeholder="Enter Passport Number"
        onkeyup="this.value = this.value.toUpperCase();">
    <small>(Mandatory for Non-Resident / RNOR)</small>
</div>
                  <div class="col-sm-3 mb-3">
      <label>Address for Communication <span class="text-danger">*</span></label>
      <select name="add_communication" class="form-control add_communication" id="add_communication" required>
    <option value="" <?php if ($row['add_communication'] == '') echo 'selected'; ?>>Select</option>
    <option value="residence" <?php if ($row['add_communication'] == 'residence') echo 'selected'; ?>>Residence</option>
    <option value="office" <?php if ($row['add_communication'] == 'office') echo 'selected'; ?>>Office</option>
</select>

    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Flat/Room/Door/Block No. <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Flat/Room/Door/Block No." name="office_address1" id="office_address1" value="<?= htmlspecialchars($row['office_address1'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="validateAddress(this);" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Building/Village Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Building/Village" name="office_address2" id="office_address2" value="<?= htmlspecialchars($row['office_address2'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Road/Street/Lane/Post Office <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Road/Street/Lane/Post Office" name="office_address3" id="office_address3" value="<?= htmlspecialchars($row['office_address3'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Area/Locality/Sub-Division <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Area/Locality/Sub-Division" name="office_address4" id="office_address4" value="<?= htmlspecialchars($row['office_address4'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Town/City/District <span class="text-danger">*</span></label>
        <input type="text" class="form-control" autocomplete="off" placeholder="Town/City/District" name="office_address5" id="office_address5" value="<?= htmlspecialchars($row['office_address5'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" maxlength="24" onblur="this.value = this.value.toUpperCase();" >
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office State/Union Territory <span class="text-danger">*</span></label>
                  <select id="officestate" name="office__state" class="form-control">
    <option value="" <?php if ($row['office__state'] == '') echo 'selected'; ?>>Please Select</option>
    <option value="1" <?php if ($row['office__state'] == '1') echo 'selected'; ?>>ANDAMAN AND NICOBAR ISLANDS</option>
    <option value="2" <?php if ($row['office__state'] == '2') echo 'selected'; ?>>ANDHRA PRADESH</option>
    <option value="3" <?php if ($row['office__state'] == '3') echo 'selected'; ?>>ARUNACHAL PRADESH</option>
    <option value="4" <?php if ($row['office__state'] == '4') echo 'selected'; ?>>ASSAM</option>
    <option value="5" <?php if ($row['office__state'] == '5') echo 'selected'; ?>>BIHAR</option>
    <option value="6" <?php if ($row['office__state'] == '6') echo 'selected'; ?>>CHANDIGARH</option>
    <option value="33" <?php if ($row['office__state'] == '33') echo 'selected'; ?>>CHHATISHGARH</option>
    <option value="7" <?php if ($row['office__state'] == '7') echo 'selected'; ?>>DADRA & NAGAR HAVELI</option>
    <option value="8" <?php if ($row['office__state'] == '8') echo 'selected'; ?>>DAMAN & DIU</option>
    <option value="9" <?php if ($row['office__state'] == '9') echo 'selected'; ?>>DELHI</option>
    <option value="10" <?php if ($row['office__state'] == '10') echo 'selected'; ?>>GOA</option>
    <option value="11" <?php if ($row['office__state'] == '11') echo 'selected'; ?>>GUJARAT</option>
    <option value="12" <?php if ($row['office__state'] == '12') echo 'selected'; ?>>HARYANA</option>
    <option value="13" <?php if ($row['office__state'] == '13') echo 'selected'; ?>>HIMACHAL PRADESH</option>
    <option value="14" <?php if ($row['office__state'] == '14') echo 'selected'; ?>>JAMMU & KASHMIR</option>
    <option value="35" <?php if ($row['office__state'] == '35') echo 'selected'; ?>>JHARKHAND</option>
    <option value="15" <?php if ($row['office__state'] == '15') echo 'selected'; ?>>KARNATAKA</option>
    <option value="16" <?php if ($row['office__state'] == '16') echo 'selected'; ?>>KERALA</option>
    <option value="37" <?php if ($row['office__state'] == '37') echo 'selected'; ?>>LADAKH</option>
    <option value="17" <?php if ($row['office__state'] == '17') echo 'selected'; ?>>LAKHSWADEEP</option>
    <option value="18" <?php if ($row['office__state'] == '18') echo 'selected'; ?>>MADHYA PRADESH</option>
    <option value="19" <?php if ($row['office__state'] == '19') echo 'selected'; ?>>MAHARASHTRA</option>
    <option value="20" <?php if ($row['office__state'] == '20') echo 'selected'; ?>>MANIPUR</option>
    <option value="21" <?php if ($row['office__state'] == '21') echo 'selected'; ?>>MEGHALAYA</option>
    <option value="22" <?php if ($row['office__state'] == '22') echo 'selected'; ?>>MIZORAM</option>
    <option value="23" <?php if ($row['office__state'] == '23') echo 'selected'; ?>>NAGALAND</option>
    <option value="24" <?php if ($row['office__state'] == '24') echo 'selected'; ?>>ODISHA</option>
    <option value="88" <?php if ($row['office__state'] == '88') echo 'selected'; ?>>OUTSIDE INDIA</option>
    <option value="25" <?php if ($row['office__state'] == '25') echo 'selected'; ?>>PONDICHERRY</option>
    <option value="26" <?php if ($row['office__state'] == '26') echo 'selected'; ?>>PUNJAB</option>
    <option value="27" <?php if ($row['office__state'] == '27') echo 'selected'; ?>>RAJASTHAN</option>
    <option value="28" <?php if ($row['office__state'] == '28') echo 'selected'; ?>>SIKKIM</option>
    <option value="29" <?php if ($row['office__state'] == '29') echo 'selected'; ?>>TAMILNADU</option>
    <option value="36" <?php if ($row['office__state'] == '36') echo 'selected'; ?>>TELANGANA</option>
    <option value="30" <?php if ($row['office__state'] == '30') echo 'selected'; ?>>TRIPURA</option>
    <option value="31" <?php if ($row['office__state'] == '31') echo 'selected'; ?>>UTTAR PRADESH</option>
    <option value="34" <?php if ($row['office__state'] == '34') echo 'selected'; ?>>UTTARAKHAND</option>
    <option value="32" <?php if ($row['office__state'] == '32') echo 'selected'; ?>>WEST BENGAL</option>
</select>
   
    </div>

    <div class="col-sm-3 mb-3 office-fields">
        <label>Office Pin code <span class="text-danger">*</span></label> 
        <input type="text" class="form-control" autocomplete="off" placeholder="Pincode" name="office_pincode" id="office_pincode" value="<?= htmlspecialchars($row['office_pincode'] ?? '') ?>" maxlength="6" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
    </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Flat/Room/Door/Block No. <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Flat/Room/Door/Block No." name="address1" value="<?php echo $row['address1'];?>"  onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
				  <div class="col-sm-3 mb-3">
                    <label>Building/Village Name <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Building/Village" name="address2" value="<?php echo $row['address2'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
				  <div class="col-sm-3 mb-3">
                    <label>Road/Street/Lane/Post Office <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Road/Street/Lane/Post Office" name="address3" value="<?php echo $row['address3'];?>"onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
				  <div class="col-sm-3 mb-3">
                    <label>Area/Locality/Sub-Division </label> 
                    <input type="text" class="form-control" placeholder="Area/Locality/Sub-Division" name="address4" value="<?php echo $row['address4'];?>"onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
				  <div class="col-sm-3 mb-3">
                    <label>Town/City/District <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Town/City/District" name="address5" value="<?php echo $row['address5'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
				  <div class="col-sm-3 mb-3">
                    <label>State/Union Territory <span class="text-danger">*<span></label> 
                    <select id="user_state" name="user_state" class="form-control" required>
    <option value="" <?php if ($row['user_state'] == '') echo 'selected'; ?>>Please Select</option>
    <option value="1" <?php if ($row['user_state'] == '1') echo 'selected'; ?>>ANDAMAN AND NICOBAR ISLANDS</option>
    <option value="2" <?php if ($row['user_state'] == '2') echo 'selected'; ?>>ANDHRA PRADESH</option>
    <option value="3" <?php if ($row['user_state'] == '3') echo 'selected'; ?>>ARUNACHAL PRADESH</option>
    <option value="4" <?php if ($row['user_state'] == '4') echo 'selected'; ?>>ASSAM</option>
    <option value="5" <?php if ($row['user_state'] == '5') echo 'selected'; ?>>BIHAR</option>
    <option value="6" <?php if ($row['user_state'] == '6') echo 'selected'; ?>>CHANDIGARH</option>
    <option value="33" <?php if ($row['user_state'] == '33') echo 'selected'; ?>>CHHATISHGARH</option>
    <option value="7" <?php if ($row['user_state'] == '7') echo 'selected'; ?>>DADRA &amp; NAGAR HAVELI</option>
    <option value="8" <?php if ($row['user_state'] == '8') echo 'selected'; ?>>DAMAN &amp; DIU</option>
    <option value="9" <?php if ($row['user_state'] == '9') echo 'selected'; ?>>DELHI</option>
    <option value="10" <?php if ($row['user_state'] == '10') echo 'selected'; ?>>GOA</option>
    <option value="11" <?php if ($row['user_state'] == '11') echo 'selected'; ?>>GUJARAT</option>
    <option value="12" <?php if ($row['user_state'] == '12') echo 'selected'; ?>>HARYANA</option>
    <option value="13" <?php if ($row['user_state'] == '13') echo 'selected'; ?>>HIMACHAL PRADESH</option>
    <option value="14" <?php if ($row['user_state'] == '14') echo 'selected'; ?>>JAMMU &amp; KASHMIR</option>
    <option value="35" <?php if ($row['user_state'] == '35') echo 'selected'; ?>>JHARKHAND</option>
    <option value="15" <?php if ($row['user_state'] == '15') echo 'selected'; ?>>KARNATAKA</option>
    <option value="16" <?php if ($row['user_state'] == '16') echo 'selected'; ?>>KERALA</option>
    <option value="37" <?php if ($row['user_state'] == '37') echo 'selected'; ?>>LADAKH</option>
    <option value="17" <?php if ($row['user_state'] == '17') echo 'selected'; ?>>LAKHSWADEEP</option>
    <option value="18" <?php if ($row['user_state'] == '18') echo 'selected'; ?>>MADHYA PRADESH</option>
    <option value="19" <?php if ($row['user_state'] == '19') echo 'selected'; ?>>MAHARASHTRA</option>
    <option value="20" <?php if ($row['user_state'] == '20') echo 'selected'; ?>>MANIPUR</option>
    <option value="21" <?php if ($row['user_state'] == '21') echo 'selected'; ?>>MEGHALAYA</option>
    <option value="22" <?php if ($row['user_state'] == '22') echo 'selected'; ?>>MIZORAM</option>
    <option value="23" <?php if ($row['user_state'] == '23') echo 'selected'; ?>>NAGALAND</option>
    <option value="24" <?php if ($row['user_state'] == '24') echo 'selected'; ?>>ODISHA</option>
    <option value="88" <?php if ($row['user_state'] == '88') echo 'selected'; ?>>OUTSIDE INDIA</option>
    <option value="25" <?php if ($row['user_state'] == '25') echo 'selected'; ?>>PONDICHERRY</option>
    <option value="26" <?php if ($row['user_state'] == '26') echo 'selected'; ?>>PUNJAB</option>
    <option value="27" <?php if ($row['user_state'] == '27') echo 'selected'; ?>>RAJASTHAN</option>
    <option value="28" <?php if ($row['user_state'] == '28') echo 'selected'; ?>>SIKKIM</option>
    <option value="29" <?php if ($row['user_state'] == '29') echo 'selected'; ?>>TAMILNADU</option>
    <option value="36" <?php if ($row['user_state'] == '36') echo 'selected'; ?>>TELANGANA</option>
    <option value="30" <?php if ($row['user_state'] == '30') echo 'selected'; ?>>TRIPURA</option>
    <option value="31" <?php if ($row['user_state'] == '31') echo 'selected'; ?>>UTTAR PRADESH</option>
    <option value="34" <?php if ($row['user_state'] == '34') echo 'selected'; ?>>UTTARAKHAND</option>
    <option value="32" <?php if ($row['user_state'] == '32') echo 'selected'; ?>>WEST BENGAL</option>
</select>

                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Pincode <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" placeholder="Pincode" name="pincode" value="<?php echo $row['pincode'];?>" maxlength="6" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required>
                  </div>
				  <div class="col-sm-3 mb-3">
<?php
if($row['type']=="newpan"){
?>				  
                    <label>Pan Card Type <span class="text-danger">*<span></label> 
                    <select id="pan_type" name="pan_type" class="form-control" onchange="TypeFunction(this.value)" required="">
    <option value="<?php echo $row['pan_type'];?>"><?php echo $row['pan_type'];?></option>
    <option value="Normal" >Normal</option>
    <option value="Minor" >Minor</option>
</select>



<?php
}
?>	  
                  </div>
						  
<?php
if($row['type']=="newpan"){
    
$state_nameao = '';
$district_nameao = '';

// Only run this if AO fields are filled
if (!empty($row['area_code']) && !empty($row['ao_type']) && !empty($row['rangecode']) && !empty($row['aocode'])) {
    $query = "SELECT state_name, district_name 
              FROM aocodedetails 
              WHERE area_code = :area_code 
                AND aotype = :ao_type 
                AND rangecode = :range_code 
                AND aocode = :ao_number
              LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':area_code' => $row['area_code'],
        ':ao_type' => $row['ao_type'],
        ':range_code' => $row['rangecode'],
        ':ao_number' => $row['aocode']
    ]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $state_nameao = $result['state_name'];
        $district_nameao = $result['district_name'];
    }
}

?>		
<input type="hidden" id="matched_state" value="<?= htmlspecialchars($state_nameao) ?>">
<input type="hidden" id="matched_city" value="<?= htmlspecialchars($district_nameao) ?>">					
</div>
<div class="form-group row">
				  
		<div class="form-group row" style="padding: 30px;">				  
				   <div class="col-sm-6 mb-3">
                    <label>State/Union Territory <span class="text-danger">*<span></label>
<?php
$query = "SELECT DISTINCT `state_name` FROM aocodedetails ORDER BY state_name";
$stmt = $conn->prepare($query);
$stmt->execute();
$results = $stmt->fetchAll();

// Start generating the select options
?>
<select name="state_name" id="state_name" class="form-control" onchange="FetchState(this.value)" >
    <option value="">Select State Name</option>
    <?php
    // Fetch and display the options
    if ($results) {
        foreach ($results as $rowstate) {
            // Sanitize output to prevent XSS
            $state_name = htmlspecialchars($rowstate['state_name'], ENT_QUOTES, 'UTF-8');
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
                    <input id="area_code" name="area_code" value="<?= htmlspecialchars($row['area_code'] ?? '') ?>" type="text" readonly placeholder="Auto Fill Area Code" class="form-control" autocomplete="off" value="" size="25" maxlength="3">
       
                </div> 
				<div class="col-sm-3 mb-3">
                    <label>Ao Type <span class="text-danger">*<span></label> 
                    <input id="ao_type" name="ao_type" value="<?= htmlspecialchars($row['ao_type'] ?? '') ?>" type="text" readonly placeholder="Auto Fill AO Type" class="form-control" autocomplete="off" value="" size="25" maxlength="2">
                </div> 
				<div class="col-sm-3 mb-3">
                    <label>Range Code <span class="text-danger">*<span></label> 
                    <input id="range_code" name="rangecode" value="<?= htmlspecialchars($row['rangecode'] ?? '') ?>" readonly placeholder="Auto Fill Range Code" type="text" class="form-control" autocomplete="off" value="" size="25" maxlength="3">
                </div> 
				<div class="col-sm-3 mb-3">
                    <label>Ao No <span class="text-danger">*<span></label> 
                   <input id="ao_num" name="aocode" value="<?= htmlspecialchars($row['aocode'] ?? '') ?>" type="text" readonly placeholder="Auto Fill AO Number" class="form-control" autocomplete="off" value="" size="25" maxlength="2">
                </div>  &nbsp;&nbsp;&nbsp;

                </div> 
<script type="text/javascript">
  function FetchState(id) {
    $('#state').html('');
    $('#city').html('');
    $.ajax({
      type: 'post',
      url: 'ajaxdata',
      data: { state_id: id },
      success: function(data) {
        $('#state').html(data);
      }
    });
  }

  function FetchCity(city_id) {
    $('#city').html('<option value="">------------Select AO Code Details-------------</option>');
    var state_id = $('#state_name').val();

    $.ajax({
      type: 'post',
      url: 'ajaxdata',
      data: {
        city_id: city_id,
        aucode_id: state_id
      },
      success: function(data) {
        $('#city').html(data);
      },
      error: function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX Error: ' + textStatus + ' : ' + errorThrown);
      }
    });
  }

  $(document).ready(function () {
    var matchedState = $('#matched_state').val();   // From PHP
    var matchedCity = $('#matched_city').val();     // From PHP

    if (matchedState) {
      $('#state_name').val(matchedState); // select state

      // Now fetch city options for selected state
      $.ajax({
        type: 'post',
        url: 'ajaxdata',
        data: { state_id: matchedState },
        success: function(data) {
          $('#state').html(data);

          // Delay selection of city until options are fully loaded
          setTimeout(function () {
            $('#state option').each(function () {
              if ($(this).text().trim() === matchedCity.trim()) {
                $(this).prop('selected', true);
              }
            });

            // Now load AO details into #city table
            if (matchedCity) {
              FetchCity(matchedCity);
            }
          }, 300); // Delay slightly to allow HTML to render
        }
      });
    }
  });
</script>           
<?php
}else{
	
if($rowobj['full_name']=='Y'){
$full_name = 'checked';
}	
if($rowobj['father_name']=='Y'){
$father_name = 'checked';
}	
if($rowobj['date_brith']=='Y'){
$date_brith = 'checked';
}	
if($rowobj['gender']=='Y'){
$gender_c = 'checked';
}	
if($rowobj['address']=='Y'){
$address = 'checked';
}
if($rowobj['mothermismatch']=='Y'){
$mothermismatch = 'checked';
}

if($rowobj['phone_email']=='Y'){
$phone_email = 'checked';
}
?>
<div class="col-sm-12 mb-3">
<h6><b>Changes Or Correction ?</b></label>
    <input type="checkbox" name="full_name" value="Y" id="full_name" <?php echo $full_name;?>>
    <label for="full_name">Full Name</label>

	<input type="checkbox" name="father_name" value="Y" id="father_name" <?php echo $father_name;?>>
    <label for="father_name">Father's Name</label>
	
	<input type="checkbox" name="date_brith" value="Y" id="date_brith" <?php echo $date_brith;?>>
    <label for="date_brith">Date of Birth</label>
	
	<input type="checkbox" name="gender_c" value="Y" id="gender_c" <?php echo $gender_c;?>>
    <label for="gender_c">Gender</label>
	
	<input type="checkbox" name="address" value="Y" id="address" <?php echo $address;?>>
    <label for="address">Address</label>
    
    <input type="checkbox" name="mothermismatch" value="Y" id="mothermismatch" <?php echo $mothermismatch; ?>>
    <label for="mothermismatch">Mother's Name</label>
    
    <input type="checkbox" name="phone_email" value="Y" id="phone_email" <?php echo $phone_email; ?>>
    <label for="phone_email">Mobile Number & Email ID</label>
	
</div>			
<?php
}
?>			  
                </div>
				
				
				
				<div  id="ra">

				
   </div><hr>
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
   <option >AADHAAR Card issued by the Unique Identification Authority of India</option>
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
				 
				 <div class="col-sm-3 mb-3">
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
   <option >AADHAAR Card issued by the Unique Identification Authority of India</option>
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
				 
				 <div class="col-sm-3 mb-3">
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
				 <?php
				 if($row['proof_father']==true){
				 ?>
				 <div class="col-sm-3 mb-3">
                    <label>Proof of Father Name</label>
				   <select id="proof_father" name="proof_father" class="form-control">
    <option value="">Please Select</option>
    <option value="Driving Licence (In Copy)" <?php if($row['proof_father'] == 'Driving Licence (In Copy)') echo 'selected'; ?>>Driving Licence (In Copy)</option>
    <option value="Passport" <?php if($row['proof_father'] == 'Passport') echo 'selected'; ?>>Passport</option>
    <option value="Matriculation Marksheet of recognised board" <?php if($row['proof_father'] == 'Matriculation Marksheet of recognised board') echo 'selected'; ?>>Matriculation Marksheet of recognised board</option>
    <option value="Elector photo identity card" <?php if($row['proof_father'] == "Elector photo identity card") echo 'selected'; ?>>Elector photo identity card</option>
    <option value="Ration Card" <?php if($row['proof_father'] == 'Ration Card') echo 'selected'; ?>>Ration Card</option>
    <option value="No Document" <?php if($row['proof_father'] == 'No Document') echo 'selected'; ?>>No Document</option>
</select>

				 </div>
				<?php
				 }
				 ?>	  
				  </div>
				  
		  
<div class="form-group row">	
<div class="col-sm-3 mb-3">
<label>Acknowledgement No. <span class="text-danger">*<span></label>
<input type="text" name="ack_no" class="form-control"  value="<?php echo $row['ack_no'];?>" maxlength='15' placeholder='Acknowledgement No.' >
</div>		
<div class="col-sm-3 mb-3">
<label>Ack PDF</label>
<input type="file" name="ack_pdf" accept="application/pdf" class="form-control" >
</div>		
<div class="col-sm-3 mb-3">
<label>Remarks <span class="text-danger">*<span></label>
<input type="text" name="remark" class="form-control" placeholder='Remarks' value="<?php echo $row['remark'];?>" required>
</div>		
<div class="col-sm-3 mb-3">
<label>Status <span class="text-danger">*<span></label>
<select name="status" id="status" class="form-control" required>
					<option value="objection">Objection</option>
					<option value="objectionprocess">ObjectionPorcess</option>
					<option value="pending">Pending</option>
					<option value="rejected">Rejected</option>
					<option value="success">Success</option> 
					</select>
</div>	 
<div class="col-sm-3 mb-3">
<label><b>Form + Documents PDF :</b><span class="text-danger">*<span></label>
<input type="file" name="form_pdf" accept="application/pdf" class="form-control" >
</div>	
<?php if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){ ?>
        <div class="col-sm-3 mb-3 individual-fields">
            <label>Upload Photo<span class="text-danger">*</span></label>
            <input type="file" name="photo" id="photo-input" accept="image/gif,image/jpeg,image/jpg,image/png" class="form-control" >
            <input type="hidden" id="cropped-photo" name="cropped_photo">
        </div>
        
        <div class="col-sm-3 mb-3 individual-fields">
            <label>Upload Signature<span class="text-danger">*</span></label>
            <input type="file" name="sign" id="sign-input" accept="image/gif,image/jpeg,image/jpg,image/png" class="form-control" >
            <input type="hidden" id="cropped-signature" name="cropped_signature">
            <input type="hidden" id="adminsignature" name="adminsignature">
        </div>
<?php } ?>
       <div class="col-sm-3">
	   <label>Update</label>
        <button class="btn btn-danger bg-danger text-white btn-block" name="action" type="submit">Update Now</button>
       </div>
        <br>
       <hr>
       <br>
<?php
if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){ 
?>       
       <div class="col-sm-3">
    <label>Photo Image</label>
    <?php if (!empty($row['photo'])): ?>
        <a class="btn btn-info bg-info text-white btn-block" href="<?php echo $row['photo'];?>" target="_blank">Download</a>
    <?php else: ?>
        <span class="btn btn-secondary btn-block disabled" >No File</span>
    <?php endif; ?>
</div>

<div class="col-sm-3">
    <label>Signature Image</label>
    <?php if (!empty($row['sign'])): ?>
        <a class="btn btn-info bg-info text-white btn-block" href="<?php echo $row['sign'];?>" target="_blank">Download</a>
    <?php else: ?>
        <span class="btn btn-secondary btn-block disabled" >No File</span>
    <?php endif; ?>
</div>
<?php
}
?>
<div class="col-sm-3">
    <label>Document PDF</label>
    <?php if (!empty($row['form_pdf'])): ?>
        <a class="btn btn-info bg-info text-white btn-block" href="<?php echo $row['form_pdf'];?>" target="_blank">Download</a>
    <?php else: ?>
        <span class="btn btn-secondary btn-block disabled" >No File</span>
    <?php endif; ?>
</div>

<div class="col-sm-3">
    <label>Receipt PDF</label>
    <?php if (!empty($row['ack_pdf'])): ?>
        <a class="btn btn-info bg-info text-white btn-block" href="<?php echo $row['ack_pdf'];?>" target="_blank">Download</a>
    <?php else: ?>
        <span class="btn btn-secondary btn-block disabled" >No File</span>
    <?php endif; ?>
</div>

	   </div>
	   
<div class="embed-responsive embed-responsive-16by9">
<iframe class="embed-responsive-item" id="getImgUrl" src="<?php echo $row['form_pdf'];?>" allowfullscreen></iframe>
</div>	   
  <script>
function TypeFunction(value) {
            if (value === 'Minor') {
                document.getElementById("ra").innerHTML = `
                <h5>Representative Assessee (RA)</h5><hr>
                <div class="form-group row">
                    <div class="col-sm-3 mb-3">
                        <label>Last Name/ Surname <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="rl_name" name="rl_name" required>
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>First Name</label>
                        <input type="text" class="form-control" id="rf_name" name="rf_name">
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Middle Name</label>
                        <input type="text" class="form-control" id="rm_name" name="rm_name">
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Flat/Room/Door/Block No. <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="r_address1" name="r_address1" required>
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Building/Village Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="r_address2" name="r_address2" required>
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Road/Street/Lane/Post Office <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="r_address3" name="r_address3" required>
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Area/Locality/Sub-Division</label>
                        <input type="text" class="form-control" id="r_address4" name="r_address4">
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Town/City/District <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="r_address5" name="r_address5" required>
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>State/Union Territory <span class="text-danger">*</span></label>
                        <select id="r_state" name="r_state" class="form-control" required>
                         <option value="">Please Select</option> <option value="1">ANDAMAN AND NICOBAR ISLANDS</option> <option value="2">ANDHRA PRADESH</option> <option value="3">ARUNACHAL PRADESH</option> <option value="4">ASSAM</option> <option value="5">BIHAR</option> <option value="6">CHANDIGARH</option> <option value="33">CHHATISHGARH</option> <option value="7">DADRA &amp; NAGAR HAVELI</option> <option value="8">DAMAN &amp; DIU</option> <option value="9">DELHI</option> <option value="10">GOA</option> <option value="11">GUJARAT</option> <option value="12">HARYANA</option> <option value="13">HIMACHAL PRADESH</option> <option value="14">JAMMU &amp; KASHMIR</option> <option value="35">JHARKHAND</option> <option value="15">KARNATAKA</option> <option value="16">KERALA</option> <option value="37">LADAKH</option> <option value="17">LAKHSWADEEP</option> <option value="18">MADHYA PRADESH</option> <option value="19">MAHARASHTRA</option> <option value="20">MANIPUR</option> <option value="21">MEGHALAYA</option> <option value="22">MIZORAM</option> <option value="23">NAGALAND</option> <option value="24">ODISHA</option> <option value="88">OUTSIDE INDIA</option> <option value="25">PONDICHERRY</option> <option value="26">PUNJAB</option> <option value="27">RAJASTHAN</option> <option value="28">SIKKIM</option> <option value="29">TAMILNADU</option> <option value="36">TELANGANA</option> <option value="30">TRIPURA</option> <option value="31">UTTAR PRADESH</option> <option value="34">UTTARAKHAND</option> <option value="32">WEST BENGAL</option> </select>
                    </div>
                    <div class="col-sm-3 mb-3">
                        <label>Pincode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="r_pincode" name="r_pincode" maxlength="6" required>
                    </div>
                    <div class="col-sm-3 mb-3">
                    <label>Permanent Account Number (PAN) <small class="text-black"> (if any)</small></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Enter Guardian PAN No" name="r_panno" id="r_panno" value="<?= htmlspecialchars($_POST['r_panno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" >
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Aadhaar Number <small class="text-black"> (if PAN is not available)</small></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Enter Guardian Aadhar No" name="r_uidno" id="r_uidno" value="<?= htmlspecialchars($_POST['r_uidno'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="12" >
                  </div>
            <div class="col-sm-3 mb-3">
                    <label>Mobile Number <span class="text-danger">*<span></label> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="Mobile Number" name="r_mob_num" id="r_mob_num" value="<?= htmlspecialchars($_POST['r_mob_num'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10" required pattern="[6-9]{1}[0-9]{9}" title="Please enter correct mobile no">
                  </div>
				  
				  <div class="col-sm-3 mb-3">
                    <label>Email Address <span class="text-danger">*<span></label> 
                    <input type="email" class="form-control" autocomplete="off" placeholder="Email Address" name="r_email_id" id="r_email_id" value="<?= htmlspecialchars($_POST['r_email_id'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();"  pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$" title="Please enter correct Email ID" required>
                  </div>
                  <div class="col-sm-3 mb-3">
                    <label>Designation Name</label> 
                    <input type="text" class="form-control" value="" autocomplete="off" placeholder="Enter Designation ex. Father/Mother/Guardian" id="r_designation" name="r_designation" value="<?= htmlspecialchars($_POST['r_designation'] ?? '') ?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                  </div>
                </div>
                `;

                // Fill values from database
                setTimeout(function () {
                    document.getElementById("rl_name").value = "<?php echo $row['rl_name']; ?>";
                    document.getElementById("rf_name").value = "<?php echo $row['rf_name']; ?>";
                    document.getElementById("rm_name").value = "<?php echo $row['rm_name']; ?>";
                    document.getElementById("r_address1").value = "<?php echo $row['r_address1']; ?>";
                    document.getElementById("r_address2").value = "<?php echo $row['r_address2']; ?>";
                    document.getElementById("r_address3").value = "<?php echo $row['r_address3']; ?>";
                    document.getElementById("r_address4").value = "<?php echo $row['r_address4']; ?>";
                    document.getElementById("r_address5").value = "<?php echo $row['r_address5']; ?>";
                    document.getElementById("r_state").value = "<?php echo $row['r_state']; ?>";
                    document.getElementById("r_pincode").value = "<?php echo $row['r_pincode']; ?>";
                    document.getElementById("r_panno").value = "<?php echo $row['r_panno']; ?>";
                    document.getElementById("r_uidno").value = "<?php echo $row['r_uidno']; ?>";
                    document.getElementById("r_mob_num").value = "<?php echo $row['r_mob_num']; ?>";
                    document.getElementById("r_email_id").value = "<?php echo $row['r_email_id']; ?>";
                    document.getElementById("r_designation").value = "<?php echo $row['r_designation']; ?>";
                }, 200);
            } else {
                document.getElementById("ra").innerHTML = "";
            }
        }
         $(document).ready(function () {
            document.getElementById("proof_id").value  = "<?php echo html_entity_decode($row['proof_id'], ENT_QUOTES, 'UTF-8');?>";	
  document.getElementById("proof_add").value  = "<?php echo html_entity_decode($row['proof_add'], ENT_QUOTES, 'UTF-8');?>";	
  document.getElementById("proof_dob").value  = "<?php echo html_entity_decode($row['proof_dob'], ENT_QUOTES, 'UTF-8');?>";	
  if(document.getElementById("proof_father")){
  document.getElementById("proof_father").value  = "<?php echo html_entity_decode($row['proof_father'], ENT_QUOTES, 'UTF-8');?>";	
  }
  document.getElementById("status").value  = "<?php echo $row['status'];?>";	
  document.getElementById("add_communication").value  = "<?php echo strtolower($row['add_communication']);?>";
            const panType = "<?php echo strtolower($row['pan_type']); ?>";
          
            if (panType == "minor") {
                TypeFunction("Minor");
            }

        });
</script>		
                        
     </form>
              
</div>
<?php }else{
   header("Location:../");
    echo '<script>window.location = "../"</script>';
}

?>
    <!-- /.card-body -->
</div>
            <!-- /.card -->
          </div>
          <!-- /.col -->

        </div>
        <!-- /.row -->

        
      </div><!--/. container-fluid -->
    </main>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php include('includes/footer.php');?>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const communicationSelect = document.querySelector('.add_communication');
  const officeFields = document.querySelectorAll('.office-fields');

  function toggleOfficeFields() {
    officeFields.forEach(field => {
      if (communicationSelect.value === 'office') {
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
    document.addEventListener('DOMContentLoaded', function() {
      const communicationSelect = document.querySelector('.add_communication');
      const officeFields = document.querySelectorAll('.office-fields');
      const defaultCommunication = '<?php echo strtolower($row['add_communication']); ?>';
      
      function toggleOfficeFields() {
        officeFields.forEach(field => {
          if (communicationSelect.value === 'office') {
            field.style.display = 'block';
          } else {
            field.style.display = 'none';
          }
        });
      }

      // Set the default value of the select input
      communicationSelect.value = defaultCommunication;

      // Initial toggle when the page loads
      toggleOfficeFields();
      
      // Toggle on change event of the select input
      communicationSelect.addEventListener('change', toggleOfficeFields);
    });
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
                            <div class="mb-3" style="display:none;">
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
    aspectRatio:  4.5 / 2, //  Signature Ratio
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
function toggleFields() {
    let pan = document.getElementById("pan_number").value.toUpperCase();

    let individualFields = document.querySelectorAll('.individual-fields');
    let reg = document.getElementById("regWrapper");

    if (pan.length >= 4&&pan!=="NEWPAN") {
        let fourthChar = pan.charAt(3);

        individualFields.forEach(function(field) {
            var requiredFields = field.querySelectorAll('[required]');

            if (fourthChar === 'P') {
                //  Individual case
                field.style.display = 'block';
                requiredFields.forEach(function(input) {
                    input.setAttribute('required', '');
                });

                //  Hide Registration Number
                reg.style.display = 'none';

            } else {
                //  Non-Individual case
                field.style.display = 'none';
                requiredFields.forEach(function(input) {
                    input.removeAttribute('required');
                });

                // ✅ Show Registration Number
                reg.style.display = 'block';
            }
        });
    }
}

// Events
document.getElementById("pan_number").addEventListener("keyup", toggleFields);
window.addEventListener("load", toggleFields);
</script>
<script>
function togglePassportField() {
    var status = document.getElementById("residentialstatus").value;
    var passportDiv = document.getElementById("passportDiv");
    var passportInput = document.querySelector("input[name='passportno']");

    if (status === "Resident") {
        passportDiv.style.display = "none";
        passportInput.removeAttribute("required");
    } else {
        passportDiv.style.display = "block";
        passportInput.setAttribute("required", "required");
    }
}

// Page load pe check kare
setTimeout(() => {
   togglePassportField();
}, 1000);

// Dropdown change pe bhi check kare
document.getElementById("residentialstatus").addEventListener("change", togglePassportField);
</script>
<script>
function toggleFields2() {
    var catApplicant = document.querySelector('.cat_applicant').value;
    var individualFields = document.querySelectorAll('.individual-fields');
    let reg = document.getElementById("regWrapper");
    individualFields.forEach(function(field) {
        var requiredFields = field.querySelectorAll('[required]');
        
        if (catApplicant === 'Individual') {
            field.style.display = 'block';
           
            requiredFields.forEach(function(f) {
                f.setAttribute('required', 'required');
                
            });
            reg.style.display = 'none';
            
        } else {
            field.style.display = 'none';
            requiredFields.forEach(function(f) {
                f.removeAttribute('required');
                
            });
            reg.style.display = 'block';
             
        }
    });
    handleParentLogic();
}

// Page load pe run hoga
document.addEventListener("DOMContentLoaded", function () {
    toggleFields2();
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

        return; //  stop further logic
    }
    if (singleParent === "NO") {
        // Both parents - only last names are required
        if(fatherLastName) {
            fatherLastName.required = true;
            updateLabelAsterisk(fatherLastName, true);
        }
        if(fatherFirstName) {
            fatherFirstName.required = false;
            updateLabelAsterisk(fatherFirstName, false);
        }
        if(fatherMiddleName) {
            fatherMiddleName.required = false;
            updateLabelAsterisk(fatherMiddleName, false);
        }
        
        if(motherLastName) {
            motherLastName.required = true;
            updateLabelAsterisk(motherLastName, true);
        }
        if(motherFirstName) {
            motherFirstName.required = false;
            updateLabelAsterisk(motherFirstName, false);
        }
        if(motherMiddleName) {
            motherMiddleName.required = false;
            updateLabelAsterisk(motherMiddleName, false);
        }
        
        // Enable all fields
        enableAllFields(true);
        
    } else if (singleParent === "YES") {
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

// Function to enable/disable all fields
function enableAllFields(enable) {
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
            field.disabled = !enable;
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
</body>
</html>