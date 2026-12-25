

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  
<?php if($userdata['usertype']=="mainadmin"){?> 
    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">List of Paywait</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">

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
if (isset($_POST['approvedupdate'])) {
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

        $sql = $conn->prepare("UPDATE loginusers SET status=? WHERE id=? AND createby=?");
        if ($sql->execute(['approved', $usrid, $userdata['username']])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Message!</strong> Approved Successfully!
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
$stmt = $conn->prepare("SELECT * FROM loginusers WHERE status = 'paywait' ORDER BY `id` DESC");
$stmt->execute();
$sl = 1;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
       $crt = $conn->prepare("SELECT * FROM loginusers WHERE status = 'paywait' && username = :username");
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
					 <form action='edit_user_data' method='post' target='_blank'>
					 <input type='hidden' name='usrid' value='".$row['id']."'>
					 <input type='submit' name='type' class='btn btn-info btn-sm btn-block mb-2' value='update'>
					 </form>
					 
					 <form action='' method='post' target='_blank'>
					 <input type='hidden' name='usrid' value='".$row['id']."'>
					 <input type='submit' name='approvedupdate' class='btn btn-success btn-sm btn-block mb-2' value='Approved Now' onclick=\"return confirm('Are you sure Approved?')\">
					 </form>
					 <form action='' method='post' target='_blank'>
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