<?php 
include('includes/header.php');

// Database connection & Session check
$userid = $_SESSION['username'] ?? ($_SESSION['user_id'] ?? null);
if (!$userid) {
    echo '<script>window.location = "login.php"</script>';
    exit();
}

$msg = "";
$error = "";
$gst_fee = 1250.00; // GST Registration Fee

// Form field default values to prevent clearing on error
$full_name = $father_name = $mobile = $email = $dob = $pan_no = $aadhaar_no = $business_name = $trade_name = $business_type = $nature_of_business = $address = $district = $state = $pincode = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmtUser = $conn->prepare("SELECT * FROM loginusers WHERE username = :u OR id = :uid");
        $stmtUser->execute([':u' => $userid, ':uid' => $userid]);
        $currentUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if (!$currentUser) throw new Exception("User not found!");

        if ($currentUser['balance'] < $gst_fee) {
            $error = "Insufficient wallet balance! Required: ₹{$gst_fee}, Available: ₹{$currentUser['balance']}";
        } else {
            // Assigning values to variables for persistence
            $full_name = $_POST['full_name'];
            $father_name = $_POST['father_name'];
            $mobile = $_POST['mobile'];
            $email = $_POST['email'];
            $dob = $_POST['dob'];
            $pan_no = strtoupper($_POST['pan_no']);
            $aadhaar_no = $_POST['aadhaar_no'];
            $business_name = $_POST['business_name'];
            $trade_name = $_POST['trade_name'];
            $business_type = $_POST['business_type'];
            $nature_of_business = $_POST['nature_of_business'];
            $address = $_POST['address'];
            $district = $_POST['district'];
            $state = $_POST['state'];
            $pincode = $_POST['pincode'];

            $new_balance = $currentUser['balance'] - $gst_fee;
            $conn->beginTransaction();

            // 1. Deduct Balance in loginusers table
            $updateWallet = $conn->prepare("UPDATE loginusers SET balance = :bal WHERE username = :u OR id = :uid");
            $updateWallet->execute([':bal' => $new_balance, ':u' => $userid, ':uid' => $userid]);

            // 2. Insert into gst_applications table
            $appStmt = $conn->prepare("INSERT INTO gst_applications 
            (user_id, name_card, father_name, mob_num, email_id, dob, pan_no, aadhaar_no, business_name, name_aadhaar, business_type, nature_of_business, address, district, user_state, pincode, amount, balance, status, date_time) 
            VALUES 
            (:user_id, :full_name, :father_name, :mobile, :email, :dob, :pan_no, :aadhaar_no, :business_name, :trade_name, :business_type, :nature_of_business, :address, :district, :state, :pincode, :amount, :balance, 'Pending', NOW())");
            
            $appStmt->execute([
                ':user_id' => $currentUser['id'],
                ':full_name' => $full_name,
                ':father_name' => $father_name,
                ':mobile' => $mobile,
                ':email' => $email,
                ':dob' => $dob,
                ':pan_no' => $pan_no,
                ':aadhaar_no' => $aadhaar_no,
                ':business_name' => $business_name,
                ':trade_name' => $trade_name,
                ':business_type' => $business_type,
                ':nature_of_business' => $nature_of_business,
                ':address' => $address,
                ':district' => $district,
                ':state' => $state,
                ':pincode' => $pincode,
                ':amount' => $gst_fee,
                ':balance' => $new_balance
            ]);
            
            $order_id = $conn->lastInsertId();

            // 3. Insert into Wallet Transactions table
            $txn_id = "TXN_GST" . mt_rand(100000, 999999);
            $desc = "GST REGISTRATION FEE - GST" . date('Ymd') . $order_id;
            
            $txnStmt = $conn->prepare("INSERT INTO transactions (user_id, pay_details, type, mode, reference, amount, balance, description, date) VALUES (?, ?, 'DEBIT', 'GSTREGISTRATION', ?, ?, ?, ?, NOW())");
            $txnStmt->execute([
                $currentUser['id'],
                $mobile,
                $txn_id,
                $gst_fee,
                $new_balance,
                $desc
            ]);

            // 4. Handle Multiple Document Uploads (Fixed Path Handling)
            if (isset($_FILES['documents']) && !empty($_FILES['documents']['name'][0])) {
                $uploadDir = 'uploads/gst_docs/';
                
                // Absolute path check for server directory creation
                $server_upload_dir = __DIR__ . '/' . $uploadDir;
                if (!is_dir($server_upload_dir)) {
                    mkdir($server_upload_dir, 0777, true);
                }

                foreach ($_FILES['documents']['name'] as $key => $name) {
                    if ($_FILES['documents']['error'][$key] === 0) {
                        $fileTmp = $_FILES['documents']['tmp_name'][$key];
                        $fileExt = pathinfo($name, PATHINFO_EXTENSION);
                        $fileName = $order_id . "_" . $key . "_" . time() . "." . $fileExt;
                        
                        $destination = $server_upload_dir . $fileName;
                        $dbFilePath = $uploadDir . $fileName; // Clean path for database

                        if (move_uploaded_file($fileTmp, $destination)) {
                            $docType = $_POST['doc_type'][$key] ?? 'other_document';

                            $docStmt = $conn->prepare("INSERT INTO gst_documents (app_id, doc_type, file_path, uploaded_at) VALUES (:app_id, :doc_type, :file_path, NOW())");
                            $docStmt->execute([
                                ':app_id' => $order_id,
                                ':doc_type' => $docType,
                                ':file_path' => $dbFilePath
                            ]);
                        }
                    }
                }
            }

            $conn->commit();
            $msg = "GST Application submitted successfully! Order ID: <a href='gst-receipt.php?order_id={$order_id}' target='_blank' class='alert-link'>{$order_id} (Click to View Receipt)</a>";
            
            $full_name = $father_name = $mobile = $email = $dob = $pan_no = $aadhaar_no = $business_name = $trade_name = $business_type = $nature_of_business = $address = $district = $state = $pincode = '';
        }
    } catch (Exception $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}
?>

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
                            <div class="card-header bg-primary text-white">
                                <h3 class="card-title mb-0"><i class="fa fa-file-text-o"></i> &nbsp;New GST Registration Application</h3>
                            </div>
                            <div class="card-body">
                                
                                <?php if (!empty($msg)): ?>
                                    <div class="alert alert-success"><?php echo $msg; ?></div>
                                <?php endif; ?>
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>

                                <form action="" method="post" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Full Name (As per PAN)</label>
                                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Father's Name</label>
                                            <input type="text" name="father_name" value="<?php echo htmlspecialchars($father_name); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Mobile Number</label>
                                            <input type="text" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" maxlength="10" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Email ID</label>
                                            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Date of Birth</label>
                                            <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">PAN Number</label>
                                            <input type="text" name="pan_no" value="<?php echo htmlspecialchars($pan_no); ?>" maxlength="10" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">[Aadhaar Omitted] Number</label>
                                            <input type="text" name="aadhaar_no" value="<?php echo htmlspecialchars($aadhaar_no); ?>" maxlength="12" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">Business Name</label>
                                            <input type="text" name="business_name" value="<?php echo htmlspecialchars($business_name); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Trade Name</label>
                                            <input type="text" name="trade_name" value="<?php echo htmlspecialchars($trade_name); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Business Type</label>
                                            <select name="business_type" class="form-control" required>
                                                <option value="">Select Type</option>
                                                <option value="Proprietorship" <?php if($business_type=='Proprietorship') echo 'selected'; ?>>Proprietorship</option>
                                                <option value="Partnership" <?php if($business_type=='Partnership') echo 'selected'; ?>>Partnership</option>
                                                <option value="Private Limited" <?php if($business_type=='Private Limited') echo 'selected'; ?>>Private Limited</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Nature of Business</label>
                                            <input type="text" name="nature_of_business" value="<?php echo htmlspecialchars($nature_of_business); ?>" placeholder="e.g. Retail / Wholesale" class="form-control" required>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="font-weight-bold">Complete Business Address</label>
                                            <textarea name="address" rows="2" class="form-control" required><?php echo htmlspecialchars($address); ?></textarea>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">District</label>
                                            <input type="text" name="district" value="<?php echo htmlspecialchars($district); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">State</label>
                                            <input type="text" name="state" value="<?php echo htmlspecialchars($state); ?>" class="form-control" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="font-weight-bold">Pincode</label>
                                            <input type="text" name="pincode" value="<?php echo htmlspecialchars($pincode); ?>" maxlength="6" class="form-control" required>
                                        </div>

                                        <!-- Document Uploads Section with Full GST Document Lists in Dropdowns -->
                                        <div class="col-md-12 mb-2">
                                            <hr>
                                            <h5 class="text-primary font-weight-bold"><i class="fa fa-upload"></i> Upload Required Documents</h5>
                                            <p class="text-muted small">Please select the specific document type from each list and upload the file.</p>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">1. PAN Card</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="pan_card">PAN Card of the Applicant</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">2. [Aadhaar Omitted] Card</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="aadhaar_card">[Aadhaar Omitted] Card issued by UIDAI</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">3. Passport-size Photo (JPG)</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="photo">Passport-size Photograph of Applicant</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">4. Bank Passbook / Cancelled Cheque</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="bank_proof">Bank Account Statement / Passbook First Page / Cancelled Cheque</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">5. Business Address Proof</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="address_proof">Electricity Bill / Water Bill / Property Tax Receipt / Municipal Khata Copy</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">6. Rent Agreement / Ownership Proof</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="property_or_rent_agreement">Rent Agreement / Lease Deed / Consent Letter from Owner / Ownership Deed</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="font-weight-bold">7. Business Constitution Document</label>
                                            <select name="doc_type[]" class="form-control mb-2">
                                                <option value="constitution_doc">Partnership Deed / Certificate of Incorporation / Memorandum & Articles of Association</option>
                                            </select>
                                            <input type="file" name="documents[]" class="form-control-file border p-2 w-100">
                                        </div>

                                        <div class="col-12 mt-3">
                                            <div class="alert alert-info">GST Registration service fee is <strong>₹1250</strong>, which will be deducted from your wallet automatically upon submission.</div>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-success btn-lg"><i class="fa fa-paper-plane"></i> Submit GST Application</button>