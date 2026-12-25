

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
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
        <h3 class="card-title">List Of Wallet</h3>
    </div>

<?php
if (isset($_POST['submit']) && !empty($_POST['int_id'])) {
    // Sanitize input
    $int_id = filter_var($_POST['int_id'], FILTER_SANITIZE_NUMBER_INT);

    // Validate input
    if (filter_var($int_id, FILTER_VALIDATE_INT) !== false) {
        $sql = "DELETE FROM `banklist` WHERE id = :id";
        $stmt = $conn->prepare($sql);

        // Bind parameter
        $stmt->bindParam(":id", $int_id, PDO::PARAM_INT);

        // Execute and check the result
        if ($stmt->execute()) {
            echo '<div class="alert alert-success" role="alert">
                    <strong>Bank!</strong> Deleted Successfully!
                  </div>';
        } else {
            echo '<div class="alert alert-danger" role="alert">
                    <strong>Invalid!</strong> Data Not Deleted!
                  </div>';
        }
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Invalid ID!
              </div>';
    }
}
?>

    <div class="card-body">
              <div class="table-responsive">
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
                    </tr>
                  </thead>
                  <tbody>
<?php
$stmt = $conn->prepare("SELECT * FROM paymentreq WHERE user = :user ORDER BY id DESC");
$stmt->execute(['user' => $userdata['username']]);
$sl = 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Sanitize and format data
    $user = htmlspecialchars(strtoupper($row['user']));
    $date_time = htmlspecialchars(strtoupper($row['date_time']));
    $bank = htmlspecialchars(strtoupper($row['bank']));
    $type = htmlspecialchars(strtoupper($row['type']));
    $mode = htmlspecialchars(strtoupper($row['mode']));
    $reference = htmlspecialchars(strtoupper($row['reference']));
    $remark = htmlspecialchars(strtoupper($row['remark']));
    $amount = htmlspecialchars(strtoupper($row['amount']));
    $balance = htmlspecialchars(strtoupper($row['balance']));
    $status = htmlspecialchars(strtoupper($row['status']));

    // Output table row
    echo "<tr>
        <td style='display:none;'>$sl</td>
        <td>$user<br>$date_time</td>
        <td>$bank</td>
        <td><b>$type</b></td>
        <td><b>$mode</b></td>
        <td>$reference<br>$remark</td>
        <td><b>Rs.$amount</b></td>
        <td><b>Rs.$balance</b></td>
        <td ><b>$status</b></td>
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