<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// Fetch Fee
$fee = 10; // Default fee
$fee_query = mysqli_query($ak47_conn, "SELECT `Farmer_details` FROM `service_free` WHERE `id` = 1");
if ($fee_query && mysqli_num_rows($fee_query) > 0) {
    $fee_row = mysqli_fetch_assoc($fee_query);
    if ($fee_row['Farmer_details'] !== '' && $fee_row['Farmer_details'] !== null) {
        $fee = $fee_row['Farmer_details'];
    }
}  

$resdata = [];
$farmerData = [];
$show_profile_form = false;

// Variables initialized for Form Autofill
$db_state = "";
$db_farmer_id = "";
$db_mobile = "";
$db_name = "";
$db_name_local = "";
$db_dob = "";
$db_gender = "";
$db_enrollment_date = "";
$db_district = "";
$db_tehsil = "";
$db_village = "";
$db_survey_no = "";
$db_pincode = "";
$db_address = "";
$db_address_local = "";
$db_photo_base64 = "";

// 1. STEP 1: API SEARCH / DETAILS FETCH HANDLING
if (isset($_POST['search_details']) && isset($_POST['inputNumber'])) {
    $inputNumber = mysqli_real_escape_string($ak47_conn, trim($_POST['inputNumber']));
    $state_name = urlencode(ucwords(strtolower(trim($_POST['state_name']))));
    $appliedby = $udata['phone'];
    $debit_fee = $udata['balance'] - $fee;

    if ($udata['balance'] >= $fee) {
        $api_key = urlencode($flexsecure_key); 
        $url = "https://" . htmlspecialchars($flexsecureapiurl) . "/api/farmer_details.php?token=$api_key&uid=$inputNumber&state=$state_name";
        
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            echo "<script>$(function(){ Swal.fire('Error', 'Connection failed: " . addslashes($err) . "', 'error') });</script>";
        } else {
            $resdata = json_decode($response, true) ?? [];
            $farmerData = $resdata['farmer'] ?? [];

            if (isset($resdata['sampleCode']) && $resdata['sampleCode'] == "100") {
                // Debit Wallet Balance immediately on successful fetch
                mysqli_query($ak47_conn, "UPDATE users SET balance=balance-$fee WHERE phone='$appliedby'");
                mysqli_query($ak47_conn, "INSERT INTO `wallethistory`(`userid`, `amount`, `balance`, `purpose`, `status`, `type`) VALUES ('$appliedby','$fee','$debit_fee','DBT Farmer PDF','1','Debit')");

                // Populate form variables from API
                $db_state = urldecode($state_name);
                $db_farmer_id = $farmerData['farmer_id'] ?? '';
                $db_mobile = $farmerData['mobile'] ?? '';
                $db_name = $farmerData['name'] ?? '';
                $db_name_local = $farmerData['aadhaar_name_local'] ?? '';
                $db_dob = !empty($farmerData['dob']) ? date("Y-m-d", strtotime($farmerData['dob'])) : '';
                $db_gender = $farmerData['gender'] ?? '';
                $db_enrollment_date = !empty($farmerData['enrollment_date']) ? date("Y-m-d", strtotime($farmerData['enrollment_date'])) : '';
                $db_district = $farmerData['district'] ?? '';
                $db_tehsil = $farmerData['tehsil'] ?? '';
                $db_village = $farmerData['village'] ?? '';
                $db_survey_no = $farmerData['survey_no'] ?? '';
                $db_pincode = $farmerData['pincode'] ?? '';
                $db_address = $farmerData['address'] ?? '';
                $db_address_local = $farmerData['address_local'] ?? '';
                $db_photo_base64 = $farmerData['photo_base64'] ?? '';
                
                $show_profile_form = true;
                echo "<script>$(function(){ Swal.fire('Success', 'Farmer details loaded! Please verify and add land details if any.', 'success') });</script>";
            } else {
                $msg = $resdata['message'] ?? 'Invalid details or API error. Switching to manual mode.';
                $show_profile_form = true; 
                echo "<script>$(function(){ Swal.fire('Notice', '" . addslashes($msg) . "', 'info') });</script>";
            }
        }
    } else {
        echo "<script>$(function(){ Swal.fire('Wallet Balance is Low!', 'Please Recharge Now!', 'error') }); setTimeout(() => { window.location='wallet.php'; }, 1200);</script>";
    }
}

// 2. STEP 2: FINAL DATA SUBMISSION HANDLING (Saves everything in ONE SINGLE ROW)
if (isset($_POST['submit_farmer_data'])) {
    $appliedby = $udata['phone'];
    
    $db_aadhaar = mysqli_real_escape_string($ak47_conn, $_POST['uid']);
    $db_state = mysqli_real_escape_string($ak47_conn, $_POST['form_state']);
    
    $db_farmer_id = mysqli_real_escape_string($ak47_conn, $_POST['form_farmer_id']);
    $db_mobile = mysqli_real_escape_string($ak47_conn, $_POST['form_mobile']);
    $db_name = mysqli_real_escape_string($ak47_conn, $_POST['form_name']);
    $db_name_local = mysqli_real_escape_string($ak47_conn, $_POST['form_name_local']);
    $db_dob = !empty($_POST['form_dob']) ? mysqli_real_escape_string($ak47_conn, $_POST['form_dob']) : NULL;
    $db_gender = mysqli_real_escape_string($ak47_conn, $_POST['form_gender']);
    $db_enrollment_date = !empty($_POST['form_enrollment_date']) ? mysqli_real_escape_string($ak47_conn, $_POST['form_enrollment_date']) : NULL;
    $db_pincode = mysqli_real_escape_string($ak47_conn, $_POST['form_pincode']);
    $db_address = mysqli_real_escape_string($ak47_conn, $_POST['form_address']);
    $db_address_local = mysqli_real_escape_string($ak47_conn, $_POST['form_address_local']);
    $db_photo_base64 = mysqli_real_escape_string($ak47_conn, $_POST['form_photo_base64']);

    // Multiple Land arrays
    $districts = $_POST['land_district'] ?? [];
    $tehsils = $_POST['land_tehsil'] ?? [];
    $villages = $_POST['land_village'] ?? [];
    $surveys = $_POST['land_survey'] ?? [];

    // क्लीन और सैनिटाइज्ड डेटा कलेक्ट करने के लिए एरे
    $cleaned_districts = [];
    $cleaned_tehsils = [];
    $cleaned_villages = [];
    $cleaned_surveys = [];

    if (is_array($districts)) {
        for ($i = 0; $i < count($districts); $i++) {
            $dist_val = trim($districts[$i] ?? '');
            $survey_val = trim($surveys[$i] ?? '');
            
            // अगर कोई रो पूरी खाली है तो उसे छोड़ दें
            if(empty($dist_val) && empty($survey_val)) {
                continue;
            }

            $cleaned_districts[] = mysqli_real_escape_string($ak47_conn, $dist_val);
            $cleaned_tehsils[] = mysqli_real_escape_string($ak47_conn, trim($tehsils[$i] ?? ''));
            $cleaned_villages[] = mysqli_real_escape_string($ak47_conn, trim($villages[$i] ?? ''));
            $cleaned_surveys[] = mysqli_real_escape_string($ak47_conn, $survey_val);
        }
    }

    // [FIX] सभी ज़मीनों के विवरण को कोमा (,) से जोड़कर सिंगल स्ट्रिंग बनाया
    $final_district = implode(", ", $cleaned_districts);
    $final_tehsil = implode(", ", $cleaned_tehsils);
    $final_village = implode(", ", $cleaned_villages);
    $final_survey = implode(", ", $cleaned_surveys);

    mysqli_set_charset($ak47_conn, "utf8");

    // सिर्फ एक सिंगल SQL Query चलेगी जो पूरा डेटा 1 ही रो में सेव करेगी
    $insert_query = "INSERT INTO `farmer_verifications` 
    (`applied_by`, `aadhaar`, `state`, `farmer_name`, `farmer_name_local`, `dob`, `gender`, `farmer_id`, `mobile`, `district`, `tehsil`, `village`, `survey_no`, `address`, `address_local`, `pincode`, `enrollment_date`, `photo_base64`) 
    VALUES 
    ('$appliedby', '$db_aadhaar', '$db_state', '$db_name', '$db_name_local', " . ($db_dob ? "'$db_dob'" : "NULL") . ", '$db_gender', '$db_farmer_id', '$db_mobile', '$final_district', '$final_tehsil', '$final_village', '$final_survey', '$db_address', '$db_address_local', '$db_pincode', " . ($db_enrollment_date ? "'$db_enrollment_date'" : "NULL") . ", '$db_photo_base64')";
    
    if (mysqli_query($ak47_conn, $insert_query)) {
       $alert_message = "
    Swal.fire({
        title: 'सफलतापूर्वक सुरक्षित किया गया!',
        text: 'किसान कार्ड प्रिंट विवरण सहेज लिया गया है।',
        icon: 'success',
        timer: 2000, // 2 सेकंड बाद अलर्ट अपने आप बंद हो जाएगा
        showConfirmButton: false // ओके बटन छुपाने के लिए ताकि ऑटो-रीडायरेक्ट निर्बाध हो
    }).then(() => {
        window.location.href = 'FarmerDetails_List.php'; // अपने आप लिस्ट पेज पर ले जाएगा
    });
";
    } else {
      $alert_message = "
    Swal.fire({
        title: 'त्रुटि (Error)!',
        text: 'विवरण सहेजने में विफलता आई। कृपया पुनः प्रयास करें।',
        icon: 'error',
        timer: 3000, // 3 सेकंड बाद अलर्ट अपने आप बंद हो जाएगा
        showConfirmButton: false // ओके बटन छुपाने के लिए
    }).then(() => {
        window.location.reload(); // पेज को ऑटोमैटिक रीलोड कर देगा ताकि डेटा रीसेट हो सके
    });
";
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-success-subtle shadow-none me-3">
                        <span class="fas fa-tractor text-success fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-success fs-10 mb-0">Agri Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Farmer <span class="text-success fw-medium">Card Print</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="FarmerDetails_List.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold"><i class="fas fa-list me-1"></i> View History</a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-body bg-body-tertiary p-4">
                <div class="alert alert-success border-0 d-flex align-items-center mb-4">
                    <i class="fas fa-rupee-sign fs-3 me-3 text-success"></i>
                    <p class="mb-0 fs-11">Service charge: <strong>₹<?php echo number_format($fee, 2); ?></strong> will be deducted upon successful PDF generation.</p>
                </div>
<!-- UI STEP 1: Fetch/Search Module Form -->
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">किसान विवरण सत्यापन (Farmer Details Verification)</h3>
    </div>
    <form action="" method="POST">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="state_name">राज्य का नाम / State Name <span class="text-danger">*</span></label>
                    <select name="state_name" id="state_name" class="form-control" required>
                        <option value="">-- Choose State --</option>
                        <option value="maharashtra">Maharashtra</option>
                        <option value="haryana">Haryana</option>
                        <option value="bihar">Bihar</option>
                        <option value="madhya pradesh">Madhya Pradesh</option>
                        <option value="chhattisgarh">Chhattisgarh</option>
                        <option value="punjab">Punjab</option>
                        <option value="assam">Assam</option>
                        <option value="mizoram">Mizoram</option>
                        <option value="arunachal pradesh">Arunachal Pradesh</option>
                        <option value="andhra pradesh">Andhra Pradesh</option>
                        <option value="telangana">Telangana</option>
                        <option value="tripura">Tripura</option>
                        <option value="uttarakhand">Uttarakhand</option>
                        <option value="jharkhand">Jharkhand</option>
                        <option value="kerala">Kerala</option>
                        <option value="rajasthan">Rajasthan</option>
                        <option value="west bengal">West Bengal</option>
                        <option value="tamil nadu">Tamil Nadu</option>
                        <option value="karnataka">Karnataka</option>
                        <option value="odisha">Odisha</option>
                        <option value="gujarat">Gujarat</option>
                        <option value="uttar pradesh">Uttar Pradesh</option>
                        <option value="himachal pradesh">Himachal Pradesh</option>
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label for="inputNumber">खोज संख्या / Search ID <span class="text-danger">*</span></label>
                    <input type="text" name="inputNumber" id="inputNumber" class="form-control" placeholder="Enter ID/Aadhaar" required>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" name="search_details" class="btn btn-primary btn-block">विवरण खोजें (Search Details)</button>
        </div>
    </form>
</div>

<hr>

<!-- UI STEP 2: Main Profile Editor Form -->

<form action="" method="POST">
    <div class="card card-success">
        <div class="card-header">
            <h3 class="card-title">किसान प्रोफाइल डेटा संपादन (Farmer Profile & Land Records)</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Hidden Structural States -->
                <input type="hidden" name="form_state" value="<?php echo htmlspecialchars($db_state); ?>">
               <input type="hidden" name="form_photo_base64" id="form_photo_base64" value="<?php echo htmlspecialchars($db_photo_base64); ?>">

               <!-- Photo View & Manual Upload -->
<div class="col-md-3 text-center mb-3">
    <label><b>किसान का फोटो / Photo</b></label><br>
    
    <!-- फोटो प्रिव्यू इमेज एलिमेंट (इसे एक ID 'farmer_photo_preview' दी गई है) -->
    <div class="mb-2">
        <?php if (!empty($db_photo_base64)): ?>
            <img id="farmer_photo_preview" src="data:image/jpeg;base64,<?php echo $db_photo_base64; ?>" alt="Farmer Photo" class="img-thumbnail img-fluid" style="max-height: 200px; min-height: 150px;">
        <?php else: ?>
            <img id="farmer_photo_preview" src="../assets/dist/img/avatar.png" alt="Default" class="img-thumbnail img-fluid" style="max-height: 200px; min-height: 150px;">
        <?php endif; ?>
    </div>
    
    <!-- मैन्युअल फाइल अपलोड बटन -->
    <div class="custom-file mt-2">
        <input type="file" class="custom-file-input" id="manual_photo_uploader" accept="image/*" onchange="previewAndConvertPhoto(this)">
        <label class="custom-file-label text-left" for="manual_photo_uploader" style="font-size: 13px;">नया फोटो अपलोड करें</label>
    </div>
    <small class="text-muted d-block mt-1">PNG, JPG, या JPEG फ़ाइल चुनें</small>
</div>
             
                <!-- Info Grid -->
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>किसान आईडी / Farmer ID</label>
                            <input type="text" name="form_farmer_id" class="form-control" value="<?php echo htmlspecialchars($db_farmer_id); ?>">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>आधार नंबर / Aadhaar Number</label>
                            <input type="text" name="uid" class="form-control" value="<?php echo htmlspecialchars($inputNumber ?? ($_POST['uid'] ?? '')); ?>" >
                        </div>
                        <div class="col-md-4 form-group">
                            <label>मोबाइल नंबर / Mobile</label>
                            <input type="text" name="form_mobile" class="form-control" value="<?php echo htmlspecialchars($db_mobile); ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>नाम (English)</label>
                            <input type="text" name="form_name" class="form-control" value="<?php echo htmlspecialchars($db_name); ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>नाम (स्थानीय भाषा)</label>
                            <input type="text" name="form_name_local" class="form-control" value="<?php echo htmlspecialchars($db_name_local); ?>">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>जन्म तिथि / DOB</label>
                            <input type="date" name="form_dob" class="form-control" value="<?php echo htmlspecialchars($db_dob); ?>">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>लिंग / Gender</label>
                            <input type="text" name="form_gender" class="form-control" value="<?php echo htmlspecialchars($db_gender); ?>">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>पंजीकरण तिथि / Enrollment Date</label>
                            <input type="text" name="form_enrollment_date" class="form-control" value="<?php echo htmlspecialchars($db_enrollment_date); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <h5 class="mt-4 text-primary"><b>भूमि का विवरण (Dynamic Land Multi-Entry)</b></h5>
            <hr class="mt-0">

            <!-- Land Dynamic Wrapper Container -->
            <div id="landRows">
                <div class="row land-row mb-3 align-items-end">
                    <div class="col-md-3 form-group">
                        <label>जनपद / District</label>
                        <input type="text" name="land_district[]" class="form-control land-district" value="<?php echo htmlspecialchars($db_district); ?>" required />
                    </div>
                    <div class="col-md-3 form-group">
                        <label>तहसील / Tehsil</label>
                        <input type="text" name="land_tehsil[]" class="form-control land-tehsil" value="<?php echo htmlspecialchars($db_tehsil); ?>" required />
                    </div>
                    <div class="col-md-3 form-group">
                        <label>ग्राम / Village</label>
                        <input type="text" name="land_village[]" class="form-control land-village" value="<?php echo htmlspecialchars($db_village); ?>" required />
                    </div>
                    <div class="col-md-3 form-group">
                        <label>सर्वे / गाटा संख्या (Area)</label>
                        <input type="text" name="land_survey[]" class="form-control land-survey" placeholder="e.g. 60 – 2.5" value="<?php echo htmlspecialchars($db_survey_no); ?>" required />
                    </div>
                </div>
            </div>

            <!-- Add Row Control Block 
            <div class="row mb-4">
                <div class="col-md-12">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="addLandRow()">
                        <i class="fas fa-plus"></i> + Add another land
                    </button>
                </div>
            </div>
                -->
            <h5 class="mt-4 text-primary"><b>पते का विवरण (Address Details)</b></h5>
            <hr class="mt-0">
            <div class="row">
                <div class="col-md-3 form-group">
                    <label>पिनकोड / Pincode</label>
                    <input type="text" name="form_pincode" class="form-control" value="<?php echo htmlspecialchars($db_pincode); ?>">
                </div>
                <div class="col-md-9 form-group">
                    <label>पूर्ण पता / Full Address (English)</label>
                    <textarea name="form_address" class="form-control" rows="1"><?php echo htmlspecialchars($db_address); ?></textarea>
                </div>
                <div class="col-md-12 form-group">
                    <label>पूर्ण पता / Full Address (Local Language)</label>
                    <textarea name="form_address_local" class="form-control" rows="1"><?php echo htmlspecialchars($db_address_local); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Submit Button Panel -->
        <div class="card-footer text-right">
            <button type="submit" name="submit_farmer_data" class="btn btn-success">
                <i class="fas fa-check-circle"></i> सुरक्षित करें (Submit Details)
            </button>
        </div>
    </div>
</form>

<script>
function addLandRow() {
    var container = document.getElementById("landRows");
    var newRow = document.createElement("div");
    newRow.className = "row land-row mb-3 align-items-end";
    
    newRow.innerHTML = `
        <div class="col-md-3 form-group">
            <label>जनपद / District</label>
            <input type="text" name="land_district[]" class="form-control land-district" required />
        </div>
        <div class="col-md-3 form-group">
            <label>तहसील / Tehsil</label>
            <input type="text" name="land_tehsil[]" class="form-control land-tehsil" required />
        </div>
        <div class="col-md-3 form-group">
            <label>ग्राम / Village</label>
            <input type="text" name="land_village[]" class="form-control land-village" required />
        </div>
        <div class="col-md-3 form-group">
            <label>सर्वे / गाटा संख्या (Area)</label>
            <div class="input-group">
                <input type="text" name="land_survey[]" class="form-control land-survey" placeholder="e.g. 60 – 2.5" required />
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger" onclick="removeLandRow(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newRow);
}

function removeLandRow(button) {
    button.closest('.land-row').remove();
}

function previewAndConvertPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function (e) {
            // स्क्रीन पर तुरंत नई फोटो दिखाएं
            document.getElementById('farmer_photo_preview').src = e.target.result;
            
            // डेटा को बेस64 स्ट्रिंग में बदलें
            var rawBase64 = e.target.result.split(',')[1];
            
            // हिडन इनपुट में वैल्यू डालें ताकि PHP इसे डेटाबेस में सेव कर सके
            document.getElementById('form_photo_base64').value = rawBase64;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showProcessingLoader() {
        Swal.fire({
            title: 'Verifying Agristack Record...',
            html: 'Fetching information and compiling PDF. Please wait...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }
    <?php if(!empty($alert_message)) { echo $alert_message; } ?>
</script>

<?php include('footer.php'); ?>