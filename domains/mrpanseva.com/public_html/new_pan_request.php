<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>
<style>
  /* Default hover effect for all buttons */
  button:hover {
    background-color: #0056b3; /* Change hover color */
    color: white;
  }

  /* Style for clicked buttons */
  .clicked-btn {
    background-color: #003366 !important; /* Darker color for clicked button */
    color: white !important; /* Make text white for better contrast */
  }
</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  

    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">New Pan Request : <b style="color:red;"><?php echo walletbalancecount(); ?></b></h3>
    </div>
<?php if($userdata['usertype']=="mainadmin"){?>
    <div class="card-body">
<?php
if (isset($_POST['action']) && !empty($_POST['data_id']) && !empty($_POST['status']) && !empty($_POST['ack_no']) && !empty($_POST['remark'])) {
    
    $data_id = filter_var($_POST['data_id'], FILTER_SANITIZE_STRING);
    // Fetch current status from the database
    $currentStatusQuery = "SELECT status FROM nsdlpancard WHERE id = :id";
    $stmt = $conn->prepare($currentStatusQuery);
    $stmt->bindParam(':id', $data_id);
    $stmt->execute();
    $currentStatus = $stmt->fetchColumn();
    
    // Define allowed file extensions
    $allowedExts = ['pdf'];

    // Get the file extension
    $ackexn = strtolower(pathinfo($_FILES["ack_pdf"]["name"], PATHINFO_EXTENSION));

    // Validate file and status
    if ($_POST['status'] == 'success') {
         if ($currentStatus !== 'success') {
        if ($_FILES["ack_pdf"]["type"] === "application/pdf" && $_FILES["ack_pdf"]["size"] < 3000000 && in_array($ackexn, $allowedExts)) {
            // File upload processing
            $ack_pdf = $_POST['ack_no'] . "-" . date('Ymdhis') . "_Ack.pdf";
            $ack_link = $mw_data['root_directory_url'].$ack_pdf;
            $upload_path = $mw_data['root_directory_path'] . $ack_pdf;

            if (move_uploaded_file($_FILES["ack_pdf"]["tmp_name"], $upload_path)) {
                // Database update for successful status
                $status = 'success';
                $nsdlsql = "UPDATE nsdlpancard SET ack_no = :ack_no, ack_pdf = :ack_pdf, remark = :remark, status = :status WHERE id = :id";
                $nsdl = $conn->prepare($nsdlsql);
                $nsdl->bindValue(":ack_no", filter_var($_POST["ack_no"], FILTER_SANITIZE_STRING));
                $nsdl->bindValue(":ack_pdf", $ack_link);
                $nsdl->bindValue(":remark", filter_var($_POST["remark"], FILTER_SANITIZE_STRING));
                $nsdl->bindValue(":status", $status);
                $nsdl->bindValue(":id", filter_var($_POST["data_id"], FILTER_SANITIZE_STRING));

                if ($nsdl->execute()) {
                    // Fetch user data
                    $userId = filter_var($_POST['user'], FILTER_SANITIZE_NUMBER_INT);
                    $usql = $conn->prepare("SELECT * FROM loginusers WHERE id = ?");
                    $usql->execute([$userId]);
                    $usr_d = $usql->fetch();

                    // Fetch data for commission
                    $disql = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
                    $disql->execute([$usr_d['createby']]);
                    $dis_data = $disql->fetch();

                    $susql = $conn->prepare("SELECT * FROM loginusers WHERE username = ?");
                    $susql->execute([$dis_data['createby']]);
                    $sup_data = $susql->fetch();

                    $csql = $conn->prepare("SELECT * FROM nsdlpancard WHERE id = ?");
                    $csql->execute([$_POST['data_id']]);
                    $pan_data = $csql->fetch();

                    $epan_flag = $pan_data['epan_flag'] == 'Y' ? 'p_nsdl' : ($pan_data['epan_flag'] == 'N' ? 'e_nsdl' : 0);
                    $coupon_type = $pan_data['epan_flag'] == 'Y' ? 'P-PAN' : ($pan_data['epan_flag'] == 'N' ? 'E-PAN' : '');

                    // Update user balances and insert transactions
                    $users = [$usr_d, $dis_data, $sup_data];
                    $previous_user = $usr_d;

                    foreach ($users as $user) {
                        if (isset($user['id']) && $user['id'] !== $previous_user['id']) {
                            $tcom = $previous_user[$epan_flag] - $user[$epan_flag];
                            $total_credit = $user['balance'] + $tcom;

                            $sqlu = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
                            $sqlu->execute([$total_credit, $user['id']]);

                            $txnsql = "INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
                                        VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
                            $txn = $conn->prepare($txnsql);
                            $txn->bindValue(":date_time", date('Y-m-d H:i:s'));
                            $txn->bindValue(":user", $user['username']);
                            $txn->bindValue(":bank", $previous_user['username']);
                            $txn->bindValue(":mode", 'COMMISSION');
                            $txn->bindValue(":type", 'credit');
                            $txn->bindValue(":amount", $tcom);
                            $txn->bindValue(":balance", $total_credit);
                            $txn->bindValue(":reference", 'TXN' . $order_id);
                            $txn->bindValue(":remark", 'OrderId:' . $pan_data['order_id'] . ' NSDL ' . $coupon_type . ' Commission Credit Rs.' . $tcom);
                            $txn->bindValue(":status", 'success');
                            $txn->execute();

                            $previous_user = $user;
                        }
                    }

                    echo '
                      <div class="alert alert-success alert-dismissible col-md-12 mb-4">
                      <button type="button" class="close" data-dismiss="alert">&times;</button>
                      <strong>'.strtoupper($_POST['status']).'!</strong> Application Successfully Updated!
                    </div>';
                } else {
                    echo '
                      <div class="alert alert-danger alert-dismissible col-md-12 mb-4">
                      <button type="button" class="close" data-dismiss="alert">&times;</button>
                      <strong>Error!</strong> Server Down!
                    </div>';
                }
            } else {
                echo '
                  <div class="alert alert-danger alert-dismissible col-md-12 mb-4">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  <strong>Error!</strong> File upload failed!
                </div>';
            }
        } else {
            echo '
              <div class="alert alert-danger alert-dismissible col-md-12 mb-4">
              <button type="button" class="close" data-dismiss="alert">&times;</button>
              <strong>Error!</strong> File Invalid or Large!
            </div>';
        }
         } else {
            echo '
            <div class="alert alert-info alert-dismissible col-md-12 mb-4">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Info!</strong> Status already success.
            </div>';
        }     
    } elseif ($_POST['status'] == 'rejected') {
        if ($currentStatus !== 'rejected') {
        $status = 'rejected';
        $nsdlsql = "UPDATE nsdlpancard SET ack_no = :ack_no, remark = :remark, status = :status WHERE id = :id";
        $nsdl = $conn->prepare($nsdlsql);
        $nsdl->bindValue(":ack_no", filter_var($_POST["ack_no"], FILTER_SANITIZE_STRING));
        $nsdl->bindValue(":remark", filter_var($_POST["remark"], FILTER_SANITIZE_STRING));
        $nsdl->bindValue(":status", $status);
        $nsdl->bindValue(":id", filter_var($_POST["data_id"], FILTER_SANITIZE_STRING));

        if ($nsdl->execute()) {
            // Fetch user data
            $userId = filter_var($_POST['user'], FILTER_SANITIZE_NUMBER_INT);
            $usql = $conn->prepare("SELECT * FROM loginusers WHERE id = ?");
            $usql->execute([$userId]);
            $usr_d = $usql->fetch();

            // Fetch data for commission
            $csql = $conn->prepare("SELECT * FROM nsdlpancard WHERE id = ?");
            $csql->execute([$_POST['data_id']]);
            $pan_data = $csql->fetch();

            $epan_flag = $pan_data['epan_flag'] == 'Y' ? 'p_nsdl' : ($pan_data['epan_flag'] == 'N' ? 'e_nsdl' : 0);
            $coupon_type = $pan_data['epan_flag'] == 'Y' ? 'P-PAN' : ($pan_data['epan_flag'] == 'N' ? 'E-PAN' : '');

            // Update user balance and insert refund transaction
            $total_credit = $usr_d['balance'] + $usr_d[$epan_flag];
            $sqlu = $conn->prepare("UPDATE loginusers SET balance = ? WHERE id = ?");
            $sqlu->execute([$total_credit, $usr_d['id']]);

            $txnsql = "INSERT INTO paymentreq (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
                        VALUES (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)";
            $txn = $conn->prepare($txnsql);
            $txn->bindValue(":date_time", date('Y-m-d H:i:s'));
            $txn->bindValue(":user", $usr_d['username']);
            $txn->bindValue(":bank", $userdata['username']);
            $txn->bindValue(":mode", 'REFUND');
            $txn->bindValue(":type", 'credit');
            $txn->bindValue(":amount", $usr_d[$epan_flag]);
            $txn->bindValue(":balance", $total_credit);
            $txn->bindValue(":reference", 'TXN' . $order_id);
            $txn->bindValue(":remark", 'OrderId:' . $pan_data['order_id'] . ' NSDL ' . $coupon_type . ' Payment Refund Rs.' . $usr_d[$epan_flag]);
            $txn->bindValue(":status", 'success');
            $txn->execute();

            echo '
              <div class="alert alert-success alert-dismissible col-md-12 mb-4">
              <button type="button" class="close" data-dismiss="alert">&times;</button>
              <strong>'.strtoupper($_POST['status']).'!</strong> Application Successfully Updated!
            </div>';
        } else {
            echo '
              <div class="alert alert-danger alert-dismissible col-md-12 mb-4">
              <button type="button" class="close" data-dismiss="alert">&times;</button>
              <strong>Error!</strong> Server Down!
            </div>';
        }
    } else {
            echo '
            <div class="alert alert-info alert-dismissible col-md-12 mb-4">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>Info!</strong> Status already rejected.
            </div>';
        }    
    } else {
        echo '
          <div class="alert alert-danger alert-dismissible col-md-12 mb-4">
          <button type="button" class="close" data-dismiss="alert">&times;</button>
          <strong>Error!</strong> Invalid Status!
        </div>';
    }
}
?>

              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                 <thead>
                    <tr>
                      <th style='display:none;'>SL No.</th>
                      <th>USER DETAILS</th>
                      <th>PAN DETAILS</th>
                      <th>DOCS DETAILS</th>
                      <th>AMOUNT</th>
                      <th>BALANCE</th>
                      <th>PAAM</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
// Secure database connection
$stmt = $conn->prepare("SELECT * FROM nsdlpancard WHERE type = ? AND status = ? ORDER BY id DESC");
$stmt->execute(['newpan', 'pending']);
$sl = 1;

?>

<script>
function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  //alert("Successfully Copy to Clipboard!");
  $temp.remove();
}   
</script>
<script>
function copyToClipboard2(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  //alert("Successfully Copy to Clipboard!");
  $temp.remove();
}   
</script>

<?php

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
 
    $usql = $conn->prepare("SELECT * FROM loginusers WHERE id = ?");
    $usql->execute([$row['user_id']]);
    $usr_d = $usql->fetch(PDO::FETCH_ASSOC);

    $type = strtoupper($row['type']) === "NEWPAN" ? 'NEW PAN' : 'CSF PAN';
    $pan_number = strtoupper($row['type']) === "NEWPAN" ? '' : $row['pan_number'];

    $hard_copy = $row['hard_copy'] == 1 ? '<span style="color:green;">Hard copy yet received</span>' : '<span style="color:red;">Hard copy not yet received</span>';
 // Define an array of keys to ignore
$keys_to_ignore = ['id', 'web_url', 'order_id', 'type', 'status', 'hard_copy', 'remark', 'ack_pdf', 'date_time', 'user_id', 'balance', 'amount', 'epan_flag', 'sign', 'photo', 'form_pdf'];  
    $arr2 = new stdClass();
foreach ($row as $key => $value) {
    if (!in_array($key, $keys_to_ignore)) {
        $arr2->$key = $value;
    }
}
    $copy_value2 = json_encode($arr2, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
    
    $arr = new stdClass();
    $arr->cat_applicant = $row['cat_applicant'];
    $arr->f_name = $row['f_name'];
    $arr->m_name = $row['m_name'];
    $arr->l_name = $row['l_name'];
    $arr->faf_name = $row['faf_name'];  
    $arr->fam_name = $row['fam_name'];
    $arr->fal_name = $row['fal_name'];
    $arr->mal_name = $row['mal_name'];  
    $arr->maf_name = $row['maf_name'];
    $arr->mam_name = $row['mam_name'];
    $arr->type_parent = $row['type_parent'];
    $arr->single_parent = $row['single_parent'];
    $arr->residentialstatus = $row['residentialstatus'];
    $arr->rm_name = $row['rm_name'];
    $arr->rf_name = $row['rf_name'];
    $arr->rl_name = $row['rl_name'];
    $arr->r_uidno = $row['r_uidno'];
    $arr->r_panno = $row['r_panno'];
    $arr->dob = $row['dob'];
    $arr->tel_num_isdcode = '91';
    $arr->tel_num_stdcode = '';
    $arr->tel_num = $row['mob_num'];
    $arr->pincode = $row['pincode'];
    $arr->email_id = $row['email_id'];
    $arr->add_comm = 'INDIAN';
    $arr->name_aadhaar = $row['name_aadhaar'];
    $arr->check_aadhaar_eid = 'A';
    $arr->ra_add = 'INDIAN';
    $arr->proof_id = html_entity_decode($row['proof_id'], ENT_QUOTES, 'UTF-8');
    $arr->proof_add = html_entity_decode($row['proof_add'], ENT_QUOTES, 'UTF-8');
    $arr->proof_dob = html_entity_decode($row['proof_dob'], ENT_QUOTES, 'UTF-8');
    $arr->area_code = $row['area_code'];
    $arr->ao_type = $row['ao_type'];
    $arr->range_code = $row['rangecode'];
    $arr->ao_num = $row['aocode'];
    $arr->aadhaarNo = $row['aadhaar_num'];
    $arr->user_state = $row['user_state'];
    $arr->gender = $row['gender'];
    $copy_value = json_encode($arr, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
   if(strtoupper($mw_data['nsdlpanservicedoctype'])==strtoupper("alldocument")){  
       $alldocuments = "<a href='" . htmlentities($row['photo']) . "' target='_blank' onclick='markAsClicked(this)' class='btn btn-primary btn-sm mb-2'>Photo</a><br>
              <a href='" . htmlentities($row['sign']) . "' target='_blank' onclick='markAsClicked(this)' class='btn btn-primary btn-sm mb-2'>Sign</a><br>
              ";
   }
    echo "<tr>
            <td style='display:none;'>{$sl}</td>
            <td>" . htmlentities(strtoupper($usr_d['username'])) . "<br>" . htmlentities(strtoupper($row['date_time'])) . "<br>#" . htmlentities(strtoupper($row['order_id'])) . "<br>{$type}<br>" . htmlentities(strtoupper($row['pan_type'])) . "</td>
            <td><b>" . htmlentities(strtoupper($row['name_card'])) . "</b><br>" . htmlentities(strtoupper($row['faf_name'])) . " " . htmlentities(strtoupper($row['fam_name'])) . " " . htmlentities(strtoupper($row['fal_name'])) . "<br>" . htmlentities(strtoupper($row['dob'])) . "<br>" . htmlentities(strtoupper($row['gender'])) . "</td>
            <td>" . htmlentities(strtoupper($row['email_id'])) . "<br>" . htmlentities(strtoupper($row['mob_num'])) . "<br>" . htmlentities(strtoupper($row['aadhaar_num'])) . "<br>" . htmlentities(strtoupper($pan_number)) . "</td>
            <td><b>Rs." . htmlentities(strtoupper($row['amount'])) . "</b></td>
            <td><b>Rs." . htmlentities(strtoupper($row['balance'])) . "</b></td>
            <td class='text-primary'>
              <p id='{$sl}' style='display:none;'>{$copy_value}</p>
              <button class='btn btn-primary btn-sm mb-2' onclick=\"markAsClicked(this); copyToClipboard('#{$sl}');this.enabled=true;\">Copy</button><br>
              <a href='" . htmlentities($row['form_pdf']) . "' target='_blank' onclick='markAsClicked(this)' class='btn btn-primary btn-sm mb-2'>Docs</a><br>
              $alldocuments
              <p id='{$sl}_all' style='display:none;'>{$copy_value2}</p>
              <button class='btn btn-primary btn-sm mb-2'  onclick=\"markAsClicked(this); copyToClipboard2('#{$sl}_all');this.enabled=true;\">All Copy</button><br>
              
            </td>
            <td class='text-primary'>
              <form action='' method='post' enctype='multipart/form-data'>
                <select name='status' class='form-control form-control-sm mb-2' required>
                  <option value=''>Select</option>
                  <option value='success'>Success</option>
                  <option value='rejected'>Rejected</option>
                </select>
                <input type='hidden' value='" . htmlentities($row['id']) . "' name='data_id'>
                <input type='hidden' name='user' value='" . htmlentities($row['user_id']) . "'>
                <input type='text' name='ack_no' class='form-control form-control-sm mb-2' maxlength='15' placeholder='Acknowledgement No.' required>
                <input type='text' name='remark' class='form-control form-control-sm' placeholder='Remarks' required>
                <input type='file' name='ack_pdf' class='form-control-sm mb-2'>
                <button name='action' class='btn btn-primary btn-sm'>Update</button>
              </form>
            </td>
          </tr>";
    $sl++;
}
?>
	
                  </tbody>
                </table>
              </div>
</div>
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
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
<script>
  function markAsClicked(button) {
    // Remove clicked class from all buttons
    document.querySelectorAll('button').forEach(btn => btn.classList.remove('clicked-btn'));
    
    // Add clicked class to the clicked button
    button.classList.add('clicked-btn');
  }
</script>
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

</body>
</html>