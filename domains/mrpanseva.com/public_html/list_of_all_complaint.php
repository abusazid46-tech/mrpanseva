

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
        <h3 class="card-title">List Of All Complaint</h3>
    </div>

<?php
if (isset($_POST['submit']) && !empty($_POST['int_id'])) {
    // Sanitize input
    $int_id = filter_var($_POST['int_id'], FILTER_SANITIZE_NUMBER_INT);

    // Validate input
    if (filter_var($int_id, FILTER_VALIDATE_INT) !== false) {
        $sql = "DELETE FROM `complaints` WHERE id = :id";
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

<?php
if (isset($_POST['action']) && !empty($_POST['data_id'])) {
    // Sanitize input
    $data_id = filter_var($_POST['data_id'], FILTER_SANITIZE_NUMBER_INT);
    $reply = filter_var($_POST['reply'], FILTER_SANITIZE_STRING); // Use FILTER_SANITIZE_STRING for text data
    $status = filter_var($_POST['status'], FILTER_SANITIZE_STRING); // Use FILTER_SANITIZE_STRING for text data

    // Handle file upload safely
    if (isset($_FILES['base64_output']) && $_FILES['base64_output']['error'] === UPLOAD_ERR_OK) {
        $file_contents = file_get_contents($_FILES['base64_output']['tmp_name']);
        $base64_output = 'data:image/png;base64,' . base64_encode($file_contents);
    } else {
        // Handle file upload error or absence
        $base64_output = null;
    }

    // Validate input
    if (filter_var($data_id, FILTER_VALIDATE_INT) !== false) {
        $sql = "UPDATE `complaints` SET `status` = :status, `reply` = :reply, `base64_output` = :base64_output WHERE `id` = :id";
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':id', $data_id, PDO::PARAM_INT);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':reply', $reply, PDO::PARAM_STR);
        $stmt->bindParam(':base64_output', $base64_output, PDO::PARAM_STR);

        // Execute and check the result
        if ($stmt->execute()) {
            echo '<div class="alert alert-success" role="alert">
                    <strong>Success!</strong> Updated Successfully!
                  </div>';
                   echo '<script>setTimeout(function(){window.location.href=window.location.href;},3000)</script>';      
        } else {
            echo '<div class="alert alert-danger" role="alert">
                    <strong>Error!</strong> Data Not Updated!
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
   <!-- Include Bootstrap CSS and JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.4.4/dist/umd/popper.min.js"></script>

<table id="example1" class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>SL No.</th>
      <th>SUBJECT NAME</th>
      <th>COMPLAINT DETAILS</th>
      <th>STATUS</th>
      <th>REPLY</th>
      <th>REMOVE</th>
      <th>ACTION</th>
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

// Fetch complaints from the database
$query = "SELECT * FROM complaints WHERE date_time BETWEEN :fromdate AND :todate ORDER BY `id` DESC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':fromdate', $fromdate);
$stmt->bindParam(':todate', $todate);
$stmt->execute();

$sl = 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Escape output to prevent XSS
    $subject = htmlspecialchars(strtoupper($row['subject']), ENT_QUOTES, 'UTF-8');
    $details = htmlspecialchars(strtoupper($row['details']), ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars(strtoupper($row['status']), ENT_QUOTES, 'UTF-8');
    if ($status == strtoupper("In-Progress")) {
        $Screenshot = htmlspecialchars($row['base64img'], ENT_QUOTES, 'UTF-8');
    } else {
        $Screenshot = htmlspecialchars($row['base64_output'], ENT_QUOTES, 'UTF-8');
    }
    $reply = htmlspecialchars(strtoupper($row['reply']), ENT_QUOTES, 'UTF-8');
    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');

    echo "<tr>
            <td>{$sl}</td>
            <td>{$subject}</td>
            <td><button class='btn btn-info btn-sm' data-toggle='modal' data-target='#detailsModal' data-details='{$details}' data-screenshot='{$Screenshot}'>View</button></td>
            <td>{$status}</td>
            <td>{$reply}</td>
            <td>
                <form action='' method='post'>
                    <input type='hidden' value='{$id}' name='int_id'>
                    <input type='submit' name='submit' class='btn btn-sm btn-danger' value='Delete' onclick=\"return confirm('Are you sure you want to delete?')\">
                </form>
            </td>
            <td class='text-primary'>
                <form action='' method='post' enctype='multipart/form-data'>
                    <select name='status' class='form-control form-control-sm mb-2' required>
                        <option value=''>Select</option>
                        <option value='resolved'>Resolved</option>
                        <option value='closed'>Closed</option>
                        <option value='In-Progress'>In Progress</option>
                    </select>
                    <input type='hidden' value='{$id}' name='data_id'>
                    <input type='text' name='reply' class='form-control form-control-sm' placeholder='Reply' required>
                    <input type='file' name='base64_output' class='form-control-sm mb-2'>
                    <button name='action' class='btn btn-primary btn-sm'>Update</button>
                </form>
            </td>
          </tr>";
    $sl++;
}
?>

  </tbody>
</table>

<!-- Modal for Viewing Complaint Details -->
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailsModalLabel">Complaint Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h6><strong>Your Query:</strong></h6>
        <p id="modalDetails"></p>
        <h6><strong>Screenshot:</strong></h6>
        <img id="modalScreenshot" style="width:100%;" alt="Image Preview">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript to populate the modal -->
<script>
$(document).ready(function() {
    $('#detailsModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var details = button.data('details'); // Extract info from data-* attributes
        var screenshot = button.data('screenshot'); 

        var modal = $(this);
        modal.find('#modalDetails').text(details);
       modal.find('#modalScreenshot').attr('src', screenshot);
    });
});
</script>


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