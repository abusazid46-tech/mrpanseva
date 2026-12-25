<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/config.php');
include('includes/header.php');

// Status Update & Auto Refund Handling
if (isset($_POST['update_gst'])) {
    try {
        $app_id = $_POST['app_id'];
        $status = $_POST['status']; 
        $gst_number = !empty($_POST['gst_number']) ? $_POST['gst_number'] : NULL;
        
        // Fetching application details including the paid amount
        $stmt_old = $conn->prepare("SELECT user_id, admin_pdf, status, amount FROM gst_applications WHERE id = ?");
        $stmt_old->execute([$app_id]);
        $old_data = $stmt_old->fetch(PDO::FETCH_ASSOC);
        
        $user_id = $old_data['user_id'] ?? 0;
        $current_status = $old_data['status'] ?? '';
        $admin_pdf_path = $old_data['admin_pdf'] ?? '';
        
        // Ensure paid amount is numeric and fallback to 1250 if empty/zero
        $paid_amount = (!empty($old_data['amount']) && floatval($old_data['amount']) > 0) ? floatval($old_data['amount']) : 1250.00;

        if (isset($_FILES['admin_pdf_file']) && $_FILES['admin_pdf_file']['error'] == 0) {
            $target_dir = "uploads/admin_gst_certificates/";
            if (!is_dir('../' . $target_dir)) {
                mkdir('../' . $target_dir, 0777, true);
            }
            $file_name = "GST_" . $app_id . "_" . time() . ".pdf";
            $target_file = $target_dir . $file_name;
            $full_target_file = '../' . $target_file;
            
            if (strtolower(pathinfo($target_file, PATHINFO_EXTENSION)) == "pdf") {
                if (move_uploaded_file($_FILES['admin_pdf_file']['tmp_name'], $full_target_file)) {
                    $admin_pdf_path = $target_file;
                }
            }
        }

        // Update application status
        $updateStmt = $conn->prepare("UPDATE gst_applications SET status = ?, gst_number = ?, admin_pdf = ? WHERE id = ?");
        $updateStmt->execute([$status, $gst_number, $admin_pdf_path, $app_id]);
        
        // Full Refund Logic if status changed to Rejected
        if (strtolower($status) == 'rejected' && strtolower($current_status) != 'rejected') {
            
            // Fetch user current balance safely
            $balStmt = $conn->prepare("SELECT balance FROM loginusers WHERE id = ?");
            $balStmt->execute([$user_id]);
            $user_bal = $balStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user_bal) {
                $current_balance = floatval($user_bal['balance']);
                $new_balance = $current_balance + $paid_amount;
                
                // Update user wallet balance
                $updWallet = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
                $updWallet->execute([$new_balance, $user_id]);

                // Insert Credit Transaction Entry with clear description for user history
                $txn_id = "TXN_REF" . mt_rand(100000, 999999);
                $desc = "GST Registration Rejected - Full Refund for Order #" . $app_id;
                $mode = "GSTREFUND";
                $type = "CREDIT";
                
                $txnStmt = $conn->prepare("INSERT INTO transactions (user_id, pay_details, type, mode, reference, amount, balance, description, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $txnStmt->execute([
                    $user_id,
                    $txn_id,
                    $type,
                    $mode,
                    $txn_id,
                    $paid_amount,
                    $new_balance,
                    $desc
                ]);
            }
        }
        
        echo "<script>alert('Application Updated Successfully and Refund Record Created!'); window.location.href='admin_gst_list.php';</script>";
        exit();
        
    } catch (Exception $e) {
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    }
}

// Delete Application Action
if (isset($_GET['delete_id'])) {
    try {
        $del_id = $_GET['delete_id'];
        $delStmt = $conn->prepare("DELETE FROM gst_applications WHERE id = ?");
        $delStmt->execute([$del_id]);
        
        $delDocStmt = $conn->prepare("DELETE FROM gst_documents WHERE app_id = ?");
        $delDocStmt->execute([$del_id]);

        echo "<script>alert('Application Deleted Successfully!'); window.location.href='admin_gst_list.php';</script>";
        exit();
    } catch (Exception $e) {
        echo "<script>alert('Error deleting: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>

<!-- Improved JavaScript for Copying Details -->
<script>
function copyCustomerDetails(containerId) {
    var textElement = document.getElementById(containerId);
    var text = textElement.innerText;
    
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            alert("Customer & Business details copied to clipboard successfully!");
        }).catch(function(err) {
            fallbackCopyText(text);
        });
    } else {
        fallbackCopyText(text);
    }
}

function fallbackCopyText(text) {
    var elem = document.createElement("textarea");
    elem.value = text;
    document.body.appendChild(elem);
    elem.select();
    try {
        var successful = document.execCommand('copy');
        if (successful) {
            alert("Customer & Business details copied successfully!");
        } else {
            alert("Failed to copy text.");
        }
    } catch (err) {
        alert("Browser does not support copying.");
    }
    document.body.removeChild(elem);
}
</script>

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
                                <h3 class="card-title mb-0"><i class="fa fa-file-text"></i> &nbsp;Pending User GST Applications (Admin Panel)</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Customer Details</th>
                                                <th>GST Details</th>
                                                <th>User Documents</th>
                                                <th>Status</th>
                                                <th>Action / Update Panel</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $stmt = $conn->prepare("SELECT * FROM gst_applications WHERE status = 'Pending' OR status = '' OR status IS NULL ORDER BY id DESC");
                                            $stmt->execute();
                                            $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                            if (count($applications) > 0) {
                                                foreach ($applications as $row) {
                                                    $app_id = $row['id'];
                                                    $hiddenBoxId = "copy_box_" . $app_id;

                                                    // Multi-column mapping to pull data safely
                                                    $fullName   = $row['name_card'] ?? ($row['full_name'] ?? ($row['name'] ?? ''));
                                                    $fatherName = $row['father_name'] ?? ($row['fathers_name'] ?? '');
                                                    $mobile     = $row['mob_num'] ?? ($row['mobile'] ?? ($row['phone'] ?? ''));
                                                    $email      = $row['email_id'] ?? ($row['email'] ?? '');
                                                    $dob        = $row['dob'] ?? ($row['date_of_birth'] ?? '');
                                                    $pan        = $row['pan_no'] ?? ($row['pan'] ?? '');
                                                    $aadhaar    = $row['aadhaar_no'] ?? ($row['aadhaar'] ?? '');
                                                    $busName    = $row['business_name'] ?? ($row['company_name'] ?? '');
                                                    $tradeName  = $row['name_aadhaar'] ?? ($row['trade_name'] ?? '');
                                                    $busType    = $row['business_type'] ?? '';
                                                    $natBus     = $row['nature_of_business'] ?? '';
                                                    $address    = $row['address'] ?? ($row['full_address'] ?? '');
                                                    $district   = $row['district'] ?? '';
                                                    $state      = $row['user_state'] ?? ($row['state'] ?? '');
                                                    $pincode    = $row['pincode'] ?? ($row['pin_code'] ?? '');

                                                    // Clean text format for clipboard copying
                                                    $copyText = "Order ID: #" . $app_id . "\n" .
                                                                "Full Name: " . $fullName . "\n" .
                                                                "Father's Name: " . $fatherName . "\n" .
                                                                "Mobile: " . $mobile . "\n" .
                                                                "Email: " . $email . "\n" .
                                                                "DOB: " . $dob . "\n" .
                                                                "PAN: " . $pan . "\n" .
                                                                "Aadhaar: " . $aadhaar . "\n" .
                                                                "Business Name: " . $busName . "\n" .
                                                                "Trade Name: " . $tradeName . "\n" .
                                                                "Business Type: " . $busType . "\n" .
                                                                "Nature of Business: " . $natBus . "\n" .
                                                                "Address: " . $address . "\n" .
                                                                "District: " . $district . "\n" .
                                                                "State: " . $state . "\n" .
                                                                "Pincode: " . $pincode;
                                                    
                                                    echo "<tr>";
                                                    echo "<td><strong>#" . htmlspecialchars($app_id) . "</strong><br><small class='text-muted'>" . htmlspecialchars($row['date_time'] ?? '') . "</small><br><br>";
                                                    echo "<a href='admin_gst_list.php?delete_id=" . $app_id . "' class='btn btn-xs btn-danger' onclick='return confirm(\"Are you sure you want to delete this application?\")'><i class='fa fa-trash'></i> Delete</a></td>";
                                                    
                                                    // Customer Details Column with Complete Display and Copy Button
                                                    echo "<td>";
                                                    echo "<div id='" . $hiddenBoxId . "' style='position:absolute; left:-9999px;'>" . htmlspecialchars($copyText) . "</div>";
                                                    
                                                    echo "<b>User ID:</b> " . htmlspecialchars($row['user_id'] ?? '') . "<br>";
                                                    echo "<b>Full Name:</b> " . htmlspecialchars($fullName) . "<br>";
                                                    echo "<b>Father's Name:</b> " . htmlspecialchars($fatherName) . "<br>";
                                                    echo "<b>Mobile:</b> " . htmlspecialchars($mobile) . "<br>";
                                                    echo "<b>Email:</b> " . htmlspecialchars($email) . "<br>";
                                                    echo "<b>DOB:</b> " . htmlspecialchars($dob) . "<br>";
                                                    echo "<b>PAN:</b> " . htmlspecialchars($pan) . "<br>";
                                                    echo "<b>Aadhaar:</b> " . htmlspecialchars($aadhaar) . "<br>";
                                                    echo "<b>Business Name:</b> " . htmlspecialchars($busName) . "<br>";
                                                    echo "<b>Trade Name:</b> " . htmlspecialchars($tradeName) . "<br>";
                                                    echo "<b>Business Type:</b> " . htmlspecialchars($busType) . "<br>";
                                                    echo "<b>Nature of Business:</b> " . htmlspecialchars($natBus) . "<br>";
                                                    echo "<b>Address:</b> " . htmlspecialchars($address) . "<br>";
                                                    echo "<b>District:</b> " . htmlspecialchars($district) . "<br>";
                                                    echo "<b>State:</b> " . htmlspecialchars($state) . "<br>";
                                                    echo "<b>Pincode:</b> " . htmlspecialchars($pincode) . "<br><br>";
                                                    
                                                    echo "<button type='button' class='btn btn-primary btn-sm' onclick='copyCustomerDetails(\"" . $hiddenBoxId . "\")'><i class='fa fa-copy'></i> Copy Details</button>";
                                                    echo "</td>";

                                                    echo "<td><b>Trade Name:</b> " . htmlspecialchars($tradeName) . "<br><b>State:</b> " . htmlspecialchars($state) . "<br><b>GST No:</b> <span class='text-success font-weight-bold'>" . (!empty($row['gst_number']) ? htmlspecialchars($row['gst_number']) : 'Not Generated') . "</span></td>";

                                                    // User Documents
                                                    echo "<td>";
                                                    $docStmt = $conn->prepare("SELECT * FROM gst_documents WHERE app_id = ?");
                                                    $docStmt->execute([$app_id]);
                                                    $documents = $docStmt->fetchAll(PDO::FETCH_ASSOC);

                                                    if (count($documents) > 0) {
                                                        foreach ($documents as $doc) {
                                                            $docName = ucwords(str_replace('_', ' ', $doc['doc_type']));
                                                            echo "<a href='../" . htmlspecialchars($doc['file_path']) . "' target='_blank' class='btn btn-xs btn-info mb-1 mr-1'><i class='fa fa-eye'></i> " . $docName . "</a><br>";
                                                        }
                                                    } else {
                                                        echo "<span class='text-danger'>No Docs</span>";
                                                    }
                                                    echo "</td>";

                                                    echo "<td><span class='badge badge-warning p-2'>PENDING</span></td>";
                                                    
                                                    // Update Form
                                                    echo "<td>";
                                                    echo "<form method='POST' enctype='multipart/form-data' style='min-width: 220px;'>";
                                                    echo "<input type='hidden' name='app_id' value='" . $app_id . "'>";
                                                    
                                                    echo "<select name='status' class='form-control form-control-sm mb-2' required>";
                                                    echo "<option value=''>Select Status</option>";
                                                    echo "<option value='Success'>Success (Approve)</option>";
                                                    echo "<option value='Rejected'>Rejected (Auto Full Refund)</option>";
                                                    echo "</select>";

                                                    echo "<input type='text' name='gst_number' class='form-control form-control-sm mb-2' placeholder='Enter GST Number' value='" . htmlspecialchars($row['gst_number'] ?? '') . "'>";

                                                    echo "<div class='mb-2'><small class='text-primary font-weight-bold'>Upload/Change PDF:</small>";
                                                    echo "<input type='file' name='admin_pdf_file' accept='.pdf' class='form-control-file form-control-sm border p-1'></div>";

                                                    if(!empty($row['admin_pdf'])) {
                                                        echo "<a href='../" . $row['admin_pdf'] . "' target='_blank' class='btn btn-xs btn-secondary mb-2'><i class='fa fa-file-pdf-o'></i> View Current PDF</a><br>";
                                                    }

                                                    echo "<button type='submit' name='update_gst' class='btn btn-sm btn-success btn-block font-weight-bold'><i class='fa fa-check-circle'></i> Update</button>";
                                                    echo "</form>";
                                                    echo "</td>";

                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center text-success font-weight-bold p-4'>No pending GST applications found! All caught up.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include('includes/footer.php');?>
</body>
</html>