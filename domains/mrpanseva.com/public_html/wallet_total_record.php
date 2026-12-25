

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php if($userdata['usertype']=="mainadmin"){?>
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
        <h3 class="card-title">List Of Total Wallet</h3>
    </div>

    <div class="card-body">
       <?php
// Check if the 'delete_id' POST parameter is set
if (isset($_POST['delete_id'])) {
    // Decode the parameter
    $data_id = base64_decode($_POST['delete_id']);

    // Validate decoded value
    if (filter_var($data_id, FILTER_VALIDATE_INT) === false) {
        echo '<div class="alert alert-danger" role="alert">
        <strong>Error!</strong> Invalid Data ID!</div>';
        exit;
    }

    // Prepare and execute the SQL statement to delete the record
    $paysql = "DELETE FROM paymentreq WHERE id = :id";
    $nsdl = $conn->prepare($paysql);
    $nsdl->bindParam(":id", $data_id, PDO::PARAM_INT);

    if ($nsdl->execute()) {
        echo '<div class="alert alert-success" role="alert">
        <strong>Record!</strong> Deleted Successfully!</div>
        <script>
        setTimeout(function(){
            window.location = "wallet_total_record";
        }, 3000);
        </script>';
    } else {
        echo '<div class="alert alert-danger" role="alert">
        <strong>Invalid!</strong> Data Not Deleted!</div>';
    }
}
?>
              <div class="table-responsive">
         <form class="row mb-3" method="post" action="">
	 <div class="col-md-2 mb-2">
	    <input type="text" placeholder="Enter Username/Reference" autocomplete="off" name="vleuser" value="" class="form-control"  />			
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="submit" name="utrbtn" class='btn btn-primary' value="Search" >			
	</div>
</form>          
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
                      <th>USER DETAILS</th>
                      <th>PAY DETAILS</th>
                      <th>TYPE</th>
                      <th>MODE</th>
                      <th>REFERENCE</th>
                      <th>AMOUNT</th>
                      <th>BALANCE</th>
                      <th>STATUS</th> 
                      <th>ACTION</th> 
                    </tr>
                  </thead>
                  <tbody>
<?php
if ($_POST['fromdate']==true || $_POST['vleuser']==true) {
    // Sanitize and validate date inputs
    $fromdate = filter_var($_POST['fromdate'], FILTER_SANITIZE_STRING);
    $todate = filter_var($_POST['todate'], FILTER_SANITIZE_STRING);

    // Convert dates to a valid format
    $fromdate = date("Y-m-d 00:00:00", strtotime($fromdate));
    $todate = date("Y-m-d 23:59:59", strtotime($todate));
    if ($_POST['fromdate']==true){
    // Ensure the dates are valid
    if (!$fromdate || !$todate || $fromdate > $todate) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Invalid date range.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        exit;
    }
    }
     if ($_POST['fromdate']==true) {
    // Prepare and execute the statement with named parameters
    $stmt = $conn->prepare("SELECT * FROM paymentreq WHERE date_time BETWEEN :fromdate AND :todate ORDER BY `id` DESC");
    $stmt->bindParam(':fromdate', $fromdate);
    $stmt->bindParam(':todate', $todate);
    $stmt->execute();
     }
     if ($_POST['vleuser']==true) {
 // Sanitize the input
     $vleuser = filter_var($_POST['vleuser'], FILTER_SANITIZE_STRING);

    // Prepare the query
    $queryss = "SELECT * FROM paymentreq WHERE user = '$vleuser' OR reference = '$vleuser' ORDER BY `id` DESC;";

    $stmt = $conn->prepare($queryss);
    $stmt->execute();
    }

    $sl = 1;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>
                <td style='display:none;'>".$sl."</td>
                <td>".htmlspecialchars(strtoupper($row['user']))."<br>".htmlspecialchars(strtoupper($row['date_time']))."</td>
                <td>".htmlspecialchars(strtoupper($row['bank']))."</td>
                <td><b>".htmlspecialchars(strtoupper($row['type']))."</b></td> 
                <td><b>".htmlspecialchars(strtoupper($row['mode']))."</b></td> 
                <td>".htmlspecialchars(strtoupper($row['reference']))."<br>".htmlspecialchars(strtoupper($row['remark']))."</td> 
                <td><b>Rs.".htmlspecialchars(strtoupper($row['amount']))."</b></td> 
                <td><b>Rs.".htmlspecialchars(strtoupper($row['balance']))."</b></td> 
                <td ><b>".htmlspecialchars(strtoupper($row['status']))."</b></td>
                <td ><form action='' target='_blank' method='post'>
					  <input type='hidden' name='delete_id' value='".base64_encode($row['id'])."'>
					  <button onclick=\"return confirm('Are you sure Delete?')\" class='btn btn-danger btn-sm mb-2'>Delete</button>
					  </form></td>
              </tr>";
        $sl++;
    }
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