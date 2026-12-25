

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
        <h3 class="card-title">List Of Pan Card</h3>
    </div>
    <div class="card-body">
              <div class="table-responsive">
                  			  <form class="row mb-3" method="post" action="">
	
	 <div class="col-md-3 mb-2">
		<input type="text" placeholder="From Date" id="typea" onclick="dateaFunction()" name="fromdate"  value="<?php echo $date; ?>" class="form-control" />			 
		
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="text" placeholder="To Date" id="typeb"  onclick="datebFunction()" name="todate" value="<?php echo $date; ?>" class="form-control"  />			
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="submit" name="search" class='btn btn-primary' value="Search" >			
	</div>
</form>
<script>
function dateaFunction() {
  document.getElementById("typea").type = 'date';
}
function datebFunction() {
  document.getElementById("typeb").type = 'date';
}
</script>
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                                     <tr>
                      <th style='display:none;'>SL No.</th>
                      <th >USER DETAILS</th>
                      <th >PAN DETAILS</th>
                      <th >DOCS DETAILS</th>
                      <th >AMOUNT</th>
                      <th >BALANCE</th>
                      <th >ACK DETAILS</th>
                      <th >RESPONSE</th>
                      <th >STATUS</th>
                      <th >ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
// Initialize default date values
$fromdate = date("Y-m-d 00:00:00");
$todate = date("Y-m-d 23:59:59");

// Validate and sanitize input from POST request
if (isset($_POST['search'])) {
    $fromdate = filter_input(INPUT_POST, 'fromdate', FILTER_SANITIZE_STRING);
    $todate = filter_input(INPUT_POST, 'todate', FILTER_SANITIZE_STRING);
    $fromdate = date("Y-m-d 00:00:00", strtotime($fromdate));
    $todate = date("Y-m-d 23:59:59", strtotime($todate));
}
$stmt = $conn->prepare("select * from nsdlpancard WHERE date_time between '".$fromdate."' AND '".$todate."' AND  user_id=? ORDER BY `id` DESC");
$stmt->execute([$userdata['id']]);
$sl=1;
while($row=$stmt->fetch()) {


$usql = $conn->prepare("select * from loginusers WHERE id = ?");
$usql->execute([$row['user_id']]);
$usr_d=$usql->fetch();

if(strtoupper($row['type'])=="NEWPAN"){
$type = 'NEW PAN';	
$pan_number = '';
}else{
$type = 'CSF PAN';		
$pan_number = $row['pan_number'];
}

if(strtoupper($row['ack_no'])==""){
$ack = "<a target='_blank' href='nsdlreceipt?order_id=".$row['order_id']."'><b>Token Slip</b></a>";
}else{
$ack = "<a target='_blank' href='".$row['ack_pdf']."'><b>".$row['ack_no']."</b></a><br><a href='https://tin.tin.proteantech.in/pantan/StatusTrack.html?ST_ACK_NUM=".$row['ack_no']."' target='_blank'>Track Status</a>";		
}

if(strtolower($row['status'])=="objection"){
  $oblink = "<form action='panviewupdate' target='_blank' method='post'>
					  <input type='hidden' name='datakey' value='".base64_encode($row['id'])."'>
					  <input type='hidden' name='keypass' value='".base64_encode($row['order_id'])."'>
					  <button name='pdf_merge' class='btn btn-primary btn-sm mb-2'>Resubmit</button>
					  </form>";    
}else{
  $oblink = "";    
}

if($row['hard_copy']==1){
$hard_copy = '<span style="color:green;">Hard copy yet received</span>';	
}else{
$hard_copy = '<span style="color:red;">Hard copy not yet received</span>';	
}
		      echo "<tr>
                      <td style='display:none;'>".$sl."</td>
					  <td >".strtoupper($usr_d['username'])."<br>".strtoupper($row['date_time'])."<br>#".strtoupper($row['order_id'])."<br>".$type."</td>
                      <td >".strtoupper($row['name_card'])."<br>".strtoupper($row['faf_name'])." ".strtoupper($row['fam_name'])." ".strtoupper($row['fal_name'])."<br>".strtoupper($row['dob'])."<br>".strtoupper($row['gender'])."</td>
					  <td >".strtoupper($row['email_id'])."<br>".strtoupper($row['mob_num'])."<br><a target='_blank' href='".$row['form_pdf']."'>".strtoupper($row['aadhaar_num'])."</a><br>".strtoupper($pan_number)."</td> 
					  <td ><b>Rs.".strtoupper($row['amount'])."</b></td> 
					  <td ><b>Rs.".strtoupper($row['balance'])."</b></td> 
					  <td >".$ack."</td> 
					  <td style='font-size:12px' >".strtoupper($row['remark'])."<br>".strtoupper($hard_copy)."</td> 
                      <td ><b>".strtoupper($row['status'])."</b></td>
                      <td >$oblink</td>
                    </tr>";
$sl++;
}						
?>		
                  </tbody>
                </table>
              </div>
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