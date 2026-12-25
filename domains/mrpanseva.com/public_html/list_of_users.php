

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  
<?php if($userdata['usertype']=="mainadmin" || $userdata['usertype']=="wluser" || $userdata['usertype']=="supdistributor" || $userdata['usertype']=="distributor"){?> 
    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">List of Users</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
<?php
if (isset($_POST['update']) && !empty($_POST['usrid']) && !empty($_POST['mobile_no']) && !empty($_POST['email_id'])) {

    // Sanitize and validate inputs
    $usrid2 = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);
    $usrid = preg_replace('/[^0-9]mi/','',$usrid2);
    $mobile_no2 = filter_var($_POST['mobile_no'], FILTER_SANITIZE_NUMBER_INT);
    $mobile_no = preg_replace('/[^0-9]mi/','',$mobile_no2);
    $email_id1 = filter_var($_POST['email_id'], FILTER_SANITIZE_EMAIL);
    $email_id = preg_replace('/[^0-9a-zA-Z.@-]+/m','',$email_id1);
    $p_nsdl2 = filter_var($_POST['p_nsdl'], FILTER_SANITIZE_NUMBER_INT);
    $p_nsdl = preg_replace('/[^0-9]mi/','',$p_nsdl2);
    $e_nsdl2 = filter_var($_POST['e_nsdl'], FILTER_SANITIZE_NUMBER_INT);
    $e_nsdl = preg_replace('/[^0-9]mi/','',$e_nsdl2);
    $pnsdlekyc2 = filter_var($_POST['pnsdlekyc'], FILTER_SANITIZE_NUMBER_INT);
    $pnsdlekyc = preg_replace('/[^0-9]mi/','',$pnsdlekyc2);
    $ensdlekyc2 = filter_var($_POST['ensdlekyc'], FILTER_SANITIZE_NUMBER_INT);
    $ensdlekyc = preg_replace('/[^0-9]mi/','',$ensdlekyc2);
    

    // Check if inputs are valid
    if (filter_var($email_id, FILTER_VALIDATE_EMAIL) === false) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Invalid email format.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        echo '<script>setTimeout(function(){ window.location.href=window.location.href; },3000)</script>';
        exit;
    }

    // Ensure NSDL values are numeric and greater than zero
    if (!is_numeric($p_nsdl) || !is_numeric($e_nsdl) || $p_nsdl <= 0 || $e_nsdl <= 0) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Invalid NSDL values.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        echo '<script>setTimeout(function(){ window.location.href=window.location.href; },3000)</script>';
        exit;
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

    // Prepare data for the update query
    $data = [
        $mobile_no,
        $email_id,
        $p_nsdl,
        $e_nsdl,
        $pnsdlekyc,
        $ensdlekyc,
        $usrid,
        $userdata['username']
    ];

    // Check if NSDL values are greater than current values
    if ($p_nsdl > $userdata['p_nsdl'] && $e_nsdl > $userdata['e_nsdl']) {
        $sql = $conn->prepare("UPDATE loginusers SET mobile_no = ?, email_id = ?, p_nsdl = ?, e_nsdl = ?, pnsdlekyc = ?, ensdlekyc = ? WHERE id = ? AND createby = ?");
        if ($sql->execute($data)) {

            echo '<script>setTimeout(function(){ window.location.href=window.location.href; },3000)</script>';
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Update!</strong> User successfully updated!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
        }
        
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Invalid NSDL values.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
    }
}
?>





<?php
if(isset($_POST['action'])){

if($userdata['usertype']=="mainadmin"){
$sql = $conn->prepare("DELETE FROM loginusers WHERE id=?");
$usrid2 = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);
$usrid = preg_replace('/[^0-9]mi/','',$usrid2);
if($sql->execute([$usrid])){
echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Delete!</strong> Users Successfully!
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';

echo '<script>setTimeout(function(){ window.location.href=window.location.href; },3000)</script>'; 
}else{
echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> Data Not Insert!
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';		
}
}else{
echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> Permission Denied!
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';		
}

	
}
?>   

<?php
if (isset($_POST['resetpass'])) {
    $usrid2 = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);
    $usrid = preg_replace('/[^0-9]mi/','',$usrid2);
    // Check if user ID is valid
    if ($usrid === false) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Invalid User ID!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
    $stmt->bindParam(':id', $usrid, PDO::PARAM_INT); // Assuming id is an integer
    $stmt->execute();
    $urow = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($urow) {
        $newpassword = "12345678";
        $hash = password_hash($newpassword, PASSWORD_DEFAULT);

        $sql = $conn->prepare("UPDATE loginusers SET password=? WHERE id=?");
        if ($sql->execute([$hash, $usrid])) {
            
$api_url = "https://naaaaaaaaa/send-message";
$api_key = "naaaaaaaaa";
$sender = "naaaaaaaaa"; // Your WhatsApp-enabled number
$number = "91" . $urow['mobile_no']; // Recipient's number

$message = "*[ RESET PASSWORD SUCCESSFULLY ]*\n\nDear User,\nWe're writing to inform you that your password reset request has been successfully processed:\n\nUser ID : " . $urow['username'] . "\nPassword : " . $newpassword . "\n\nLogin Url : https://apexpan.com/\n\nYour account is now secure with the new password you've set. If you did not initiate this request, please contact us immediately at apexwallet24@gmail.com\n\nThank you for choosing APEX PAN SERVICE.";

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

            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Reset!</strong> Password Successfully!!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
  
            echo '<script>setTimeout(function(){ window.location.href=window.location.href; },3000)</script>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Data Not Inserted!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>';
        }
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> User not found/Permission Denied!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
    }
}
?>


<?php
if(isset($_POST['usr_update']) && !empty($_POST['status'])  && !empty($_POST['usertype'])  ){
    $usrid2 = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);
    $usrid = preg_replace('/[^0-9]mi/','',$usrid2);
    $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
    $stmt->bindParam(':id', $usrid, PDO::PARAM_INT); // Assuming id is an integer
    $stmt->execute();
    $urow = $stmt->fetch(PDO::FETCH_ASSOC);

$hash = password_hash($urow['username'],PASSWORD_DEFAULT);	
$sql = $conn->prepare("UPDATE loginusers SET status=?, usertype=?  WHERE id=?");

$usrid2 = filter_var($_POST['usrid'], FILTER_SANITIZE_NUMBER_INT);
$usrid = preg_replace('/[^0-9]mi/','',$usrid2);

$status2 = filter_var($_POST['status'], FILTER_SANITIZE_EMAIL);
$status = preg_replace('/[^0-9a-zA-Z.@-]+/m','',$status2);

$usertype2 = filter_var($_POST['usertype'], FILTER_SANITIZE_EMAIL);
$usertype = preg_replace('/[^0-9a-zA-Z.@-]+/m','',$usertype2);
    
if($sql->execute([$status,$usertype,$usrid])){
echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Users!</strong> Update Successfully!
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';
// Clear $_POST data
echo '<script>setTimeout(function(){ window.location.href=window.location.href; },3000)</script>'; 
}else{
echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> Data Not Insert!
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>';		
}


	
}
?>    
			
<?php if($userdata['usertype']=="mainadmin"){?>		
			
              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>SL No.</th>
                      <th>VLE Details</th>
                      <th>Address</th>
                      <th>Documents</th>
                      <th>Type/Date</th>
                      <th>Created</th><!--th>Status</th-->
                      <th>Balance</th>
                      <th>Action</th>  
                    </tr>
                  </thead>
                  <tbody>
<?php
$stmt = $conn->prepare("SELECT * FROM loginusers ORDER BY `id` DESC");
$stmt->execute();
$sl = 1;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
       $crt = $conn->prepare("SELECT * FROM loginusers WHERE username = :username");
        $crt->bindParam(':username', $row['createby'], PDO::PARAM_STR);
        $crt->execute();
        $created = $crt->fetch(PDO::FETCH_ASSOC);
        $State = $row['state'];

switch ($State) {
        case "2":
        $StateName= "Andhra Pradesh";
        break;
        case "3":
        $StateName= "Arunachal Pradesh";
        break;
        case "4":
        $StateName= "Assam";
        break;
        case "5":
        $StateName= "Bihar";
        break;
        case "33":
        $StateName= "Chhattisgarh";
        break;
        case "10":
        $StateName= "Goa";
        break;
        case "11":
        $StateName= "Gujarat";
        break;
        case "12":
        $StateName= "Haryana";
        break;
        case "13":
        $StateName= "Himachal";
        break;
        case "14":
        $StateName= "Jammu";
        break;
        case "35":
        $StateName= "Jharkhand";
        break;
        case "15":
        $StateName= "Karnataka";
        break;
        case "16":
        $StateName= "Kerala";
        break;
        case "18":
        $StateName= "Madhya Pradesh";
        break;
        case "19":
        $StateName= "Maharashtra";
        break;
        case "20":
        $StateName= "Manipur";
        break;
        case "21":
        $StateName= "Meghalaya";
        break;
        case "22":
        $StateName= "Mizoram";
        break;
        case "24":
        $StateName= "Orissa";
        break;
        case "26":
        $StateName= "Punjab";
        break;
        case "27":
        $StateName= "Rajasthan";
        break;
        case "28":
        $StateName= "Sikkim";
        break;
        case "29":
        $StateName= "Tamil Nadu";
        break;
        case "30":
        $StateName= "Tripura";
        break;
        case "31":
        $StateName= "Uttar Pradesh";
        break;
        case "34":
        $StateName= "Uttarakhand";
        break;
        case "32":
        $StateName= "West Bengal";
        break;
        case "9":
        $StateName= "Delhi";
        break;
        case "6":
        $StateName= "Chandigarh";
        break;
        case "36":
        $StateName= "Telangana";
        break;
        default:
        $StateName= "";
		break;
}	
if($row['balance']==""){
$ubalance = 0;	
}else{
$ubalance = $row['balance'];		
}

if($row['usertype']=="mainadmin"){
}else{
        echo "<tr>
                      <td style='display:block;'>".$sl."</td>
                      <td style='font-size:13px'>".strtoupper($row['username'])."<br>".strtoupper($row['owner_name'])."<br>".strtoupper($row['mobile_no'])."<br>".strtoupper($row['email_id'])."</td>
                      <td><i style='font-size:13px'>".strtoupper($row['address'])."<br>".strtoupper($StateName)."<br>".strtoupper($row['pin_code'])."<i></td>
                      <td style='font-size:13px'>".strtoupper($row['uid_no'])."<br>".strtoupper($row['pan_no'])."</td>
                      <td style='font-size:13px'>".strtoupper($row['usertype'])."<br>".$row['date_time']."<br><b><i>".strtoupper($row['status'])."</i></b></td>
                      <td style='font-size:13px'>".strtoupper($row['createby'])."<br>".strtoupper($created['owner_name'])."</td>     
                      <!--td ><b><i>".strtoupper($row['status'])."</i></b></td--> 
					  <td ><b><i>Rs.".number_format($ubalance)."</i></b></td> 
					 <td  style='width: 200px;'>
					 <form action='edit_user_data' method='post'>
					 <input type='hidden' name='usrid' value='".$row['id']."'>
					 <input type='submit' name='type' class='btn btn-info btn-sm btn-block mb-2' value='update' onclick=\"return confirm('Are you sure Edit User Details?')\">
					 </form>
					 
					 <form action='' method='post'>
					 <input type='hidden' name='usrid' value='".$row['id']."'>
					 <input type='submit' name='resetpass' class='btn btn-warning btn-sm btn-block mb-2' value='Reset Pass' onclick=\"return confirm('Are you sure Password Reset?')\">
					 </form>
					 <form action='' method='post'>
					 <input type='hidden' name='usrid' value='".$row['id']."'>
					 <input type='submit' name='action' class='btn btn-danger btn-sm btn-block' value='Delete' onclick=\"return confirm('Are you sure Delete?')\">
					 </form>
					 </td>
					 </tr>";
$sl++;
}
}							
?>					
                  </tbody>
                </table>
              </div>
<?php } ?>	
	
<?php if($userdata['usertype']=="distributor" or $userdata['usertype']=="supdistributor" or $userdata['usertype']=="wluser"){?>		
			
               <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style='display:block;'>SL No.</th>
                      <th>VLE Details</th>
                      <th>Address</th>
                      <th>Documents</th>
                      <th>Type/Date</th>
                      <th>Created</th>
                      <th>Balance</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
<?php

    $stmt = $conn->prepare("SELECT * FROM loginusers WHERE createby = :createby ORDER BY `id` DESC");
    $stmt->bindParam(':createby', $userdata['username'], PDO::PARAM_STR);
    $stmt->execute();
    $sl = 1;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $crt = $conn->prepare("SELECT * FROM loginusers WHERE username = :username");
        $crt->bindParam(':username', $row['createby'], PDO::PARAM_STR);
        $crt->execute();
        $created = $crt->fetch(PDO::FETCH_ASSOC);
        $State = $row['state'];

switch ($State) {
        case "2":
        $StateName= "Andhra Pradesh";
        break;
        case "3":
        $StateName= "Arunachal Pradesh";
        break;
        case "4":
        $StateName= "Assam";
        break;
        case "5":
        $StateName= "Bihar";
        break;
        case "33":
        $StateName= "Chhattisgarh";
        break;
        case "10":
        $StateName= "Goa";
        break;
        case "11":
        $StateName= "Gujarat";
        break;
        case "12":
        $StateName= "Haryana";
        break;
        case "13":
        $StateName= "Himachal";
        break;
        case "14":
        $StateName= "Jammu";
        break;
        case "35":
        $StateName= "Jharkhand";
        break;
        case "15":
        $StateName= "Karnataka";
        break;
        case "16":
        $StateName= "Kerala";
        break;
        case "18":
        $StateName= "Madhya Pradesh";
        break;
        case "19":
        $StateName= "Maharashtra";
        break;
        case "20":
        $StateName= "Manipur";
        break;
        case "21":
        $StateName= "Meghalaya";
        break;
        case "22":
        $StateName= "Mizoram";
        break;
        case "24":
        $StateName= "Orissa";
        break;
        case "26":
        $StateName= "Punjab";
        break;
        case "27":
        $StateName= "Rajasthan";
        break;
        case "28":
        $StateName= "Sikkim";
        break;
        case "29":
        $StateName= "Tamil Nadu";
        break;
        case "30":
        $StateName= "Tripura";
        break;
        case "31":
        $StateName= "Uttar Pradesh";
        break;
        case "34":
        $StateName= "Uttarakhand";
        break;
        case "32":
        $StateName= "West Bengal";
        break;
        case "9":
        $StateName= "Delhi";
        break;
        case "6":
        $StateName= "Chandigarh";
        break;
        case "36":
        $StateName= "Telangana";
        break;
        default:
        $StateName= "";
		break;
}	
if($row['balance']==""){
$ubalance = 0;	
}else{
$ubalance = $row['balance'];		
}



$json_array = base64_encode(json_encode(array('id'=>$row['id'],
'username'=>$row['username'],
'owner_name'=>$row['owner_name'],
'p_nsdl'=>$row['p_nsdl'],
'e_nsdl'=>$row['e_nsdl'],
'pnsdlekyc'=>$row['pnsdlekyc'],
'ensdlekyc'=>$row['ensdlekyc'],
'mobile_no'=>$row['mobile_no'],
'email_id'=>$row['email_id'],
)));
      
        echo "<tr>
                      <td style='display:block;'>".$sl."</td>
                      <td style='font-size:13px'>".strtoupper($row['username'])."<br>".strtoupper($row['owner_name'])."<br>".strtoupper($row['mobile_no'])."<br>".strtoupper($row['email_id'])."</td>
                      <td><i style='font-size:13px'>".strtoupper($row['address'])."<br>".strtoupper($StateName)."<br>".strtoupper($row['pin_code'])."<i></td>
                      <td style='font-size:13px'>".strtoupper($row['uid_no'])."<br>".strtoupper($row['pan_no'])."</td>
                      <td style='font-size:13px'>".strtoupper($row['usertype'])."<br>".$row['date_time']."<br><b><i>".strtoupper($row['status'])."</i></b></td>
                      <td style='font-size:13px'>".strtoupper($row['createby'])."<br>".strtoupper($created['owner_name'])."</td>  ";      
?>
 
<?php					
					echo "  <!--td ><b><i>".strtoupper($row['status'])."</i></b></td--> 
					  <td ><b><i>Rs.".number_format($ubalance)."</i></b></td> 
					 <td  style='width: 120px;'>
					 
					 <button type='submit' data-toggle='modal' onclick=\"UpdateFun('$json_array')\" data-target='#exampleModal' class='btn btn-primary btn-sm btn-block mb-2'>Update</button>
					  <form action='' method='post'>
					 <input type='hidden' name='usrid' value='".$row['id']."'>
					 <input type='submit' name='resetpass' class='btn btn-dark btn-sm btn-block mb-2' value='Reset Pass' onclick=\"return confirm('Are you sure Password Reset?')\">
					 </form></td>";
					 ?>

 
<?php
                    
        echo "</tr>";
$sl++;}							
?>					
                  </tbody>
                </table>
 
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
    <form action='' method='post'>
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Data Update</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body row">
          <div class="col-sm-6 mb-2">
          <label >Username</label >
          <input type="hidden" id="usrid" name="usrid" class="form-control form-control-sm">  
          <input type="text" id="username" class="form-control form-control-sm" readonly>  
         </div>
          <div class="col-sm-6 mb-2">
          <label >Full Name</label >
          <input type="text" id="owner_name" class="form-control form-control-sm" readonly>  
         </div>
          <div class="col-sm-6 mb-2">
          <label >Mobile Number</label >    
          <input type="text" id="mobile_no" placeholder="Mobile Number" name="mobile_no"  maxlength="10" class="form-control form-control-sm">  
         </div>
          <div class="col-sm-6 mb-2">
          <label >Email Address</label >    
          <input type="email" id="email_id" placeholder="Email Address" name="email_id" class="form-control form-control-sm">  
         </div>
         <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL PAAM Services") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
          <div class="col-sm-6 mb-2">
          <label >P-NSDL  ( <?php echo $userdata['p_nsdl'];?> +) </label >    
          <input type="number" id="p_nsdl" placeholder="P-NSDL Rate" name="p_nsdl" class="form-control form-control-sm">  
         </div>
          <div class="col-sm-6 mb-2">
          <label >E-NSDL  ( <?php echo $userdata['e_nsdl'];?> +) </label >    
          <input type="number" id="e_nsdl" placeholder="E-NSDL Rate" name="e_nsdl" class="form-control form-control-sm">  
         </div>
          <?php
    }
    ?>
    <?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){ ?>
         <div class="col-sm-6 mb-2">
          <label >P-eKYC  ( <?php echo $userdata['pnsdlekyc'];?> +) </label >    
          <input type="number" id="pnsdlekyc" placeholder="P-eKYC Rate" name="pnsdlekyc" class="form-control form-control-sm">  
         </div>
          <div class="col-sm-6 mb-2">
          <label >E-eKYC  ( <?php echo $userdata['ensdlekyc'];?> +) </label >    
          <input type="number" id="ensdlekyc" placeholder="E-eKYC Rate" name="ensdlekyc" class="form-control form-control-sm">  
         </div>
         <?php
    }
    ?>  
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="update" class="btn btn-primary">Save changes</button>
      </div>
     </form>
    </div>
  </div>
</div>        

<script>
function UpdateFun(encode){
var json = atob(encode);
var obj = JSON.parse(json);  
document.getElementById("usrid").value = obj.id; 
document.getElementById("username").value = obj.username; 
document.getElementById("owner_name").value = obj.owner_name; 
document.getElementById("mobile_no").value = obj.mobile_no; 
document.getElementById("email_id").value = obj.email_id; 
document.getElementById("p_nsdl").value = obj.p_nsdl; 
document.getElementById("e_nsdl").value = obj.e_nsdl; 
document.getElementById("pnsdlekyc").value = obj.pnsdlekyc; 
document.getElementById("ensdlekyc").value = obj.ensdlekyc; 
}   
    
</script>                     
                
              </div>
<?php } ?>		
</div>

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
    <?php
}else{
     echo '<script>window.location.href="../dashboard";</script>';
}
    ?> 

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