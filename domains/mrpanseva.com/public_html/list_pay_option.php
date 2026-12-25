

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
        <h3 class="card-title">List of Pay Option</h3>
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
                      <th>SL No.</th>
                      <th>ACCOUNT NAME</th>
                      <th>ACCOUNT NUMBER</th>
                      <th>BANK IFSC</th>
                      <th>BANK NAME</th>
                      <th>REMARK</th>
                      <th>ACTION</th> 
                    </tr>
                  </thead>
                  <tbody>
<?php
$stmt = $conn->prepare("SELECT * FROM banklist WHERE user = ? ORDER BY `id` DESC");
$stmt->execute([$userdata['username']]);
$sl = 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Escape output to prevent XSS
    $ac_name = htmlspecialchars(strtoupper($row['ac_name']), ENT_QUOTES, 'UTF-8');
    $ac_no = htmlspecialchars(strtoupper($row['ac_no']), ENT_QUOTES, 'UTF-8');
    $bank_ifsc = htmlspecialchars(strtoupper($row['bank_ifsc']), ENT_QUOTES, 'UTF-8');
    $bank_name = htmlspecialchars(strtoupper($row['bank_name']), ENT_QUOTES, 'UTF-8');
    $remark = htmlspecialchars(strtoupper($row['remark']), ENT_QUOTES, 'UTF-8');
    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');

    echo "<tr>
            <td>{$sl}</td>
            <td>{$ac_name}</td>
            <td>{$ac_no}</td>
            <td>{$bank_ifsc}</td>
            <td>{$bank_name}</td>
            <td>{$remark}</td>
            <td>
                <form action='' method='post'>
                    <input type='hidden' value='{$id}' name='int_id'>
                    <input type='submit' name='submit' class='btn btn-sm btn-danger' value='Delete' onclick=\"return confirm('Are you sure you want to delete?')\">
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