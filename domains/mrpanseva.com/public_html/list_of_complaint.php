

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
        <h3 class="card-title">List Of Complaint</h3>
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
                    <strong>Complaint!</strong> Deleted Successfully!
                  </div>';
            echo '<script>setTimeout(function(){window.location.href=window.location.href;},3000)</script>';            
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
      <th>ACTION</th> 
    </tr>
  </thead>
  <tbody>
<?php
// Fetch complaints from the database
$stmt = $conn->prepare("SELECT * FROM complaints WHERE userid = ? ORDER BY `id` DESC");
$stmt->execute([$userdata['id']]);
$sl = 1;

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Escape output to prevent XSS
    $subject = htmlspecialchars(strtoupper($row['subject']), ENT_QUOTES, 'UTF-8');
    $details = htmlspecialchars(strtoupper($row['details']), ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars(strtoupper($row['status']), ENT_QUOTES, 'UTF-8');
    $reply = htmlspecialchars(strtoupper($row['reply']), ENT_QUOTES, 'UTF-8');
    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');
    if($row['base64_output']==true){
    $Screenshot = htmlspecialchars($row['base64_output'], ENT_QUOTES, 'UTF-8');
    }else{
    $Screenshot = htmlspecialchars($row['base64img'], ENT_QUOTES, 'UTF-8');
    }

    echo "<tr>
            <td>{$sl}</td>
            <td>{$subject}</td>
            <td><button class='btn btn-info btn-sm' data-toggle='modal' data-target='#detailsModal' data-details='{$details}' data-reply='{$reply}' data-screenshot='{$Screenshot}'>View</button></td>
            <td>{$status}</td>
            <td>{$reply}</td>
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
        <h6><strong>Reply:</strong></h6>
        <p id="modalReply"></p>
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
        var reply = button.data('reply'); 
        var screenshot = button.data('screenshot'); 

        var modal = $(this);
        modal.find('#modalDetails').text(details);
        modal.find('#modalReply').text(reply);
        modal.find('#modalScreenshot').attr('src', screenshot);
    });
});
</script>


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