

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
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-plus"></i> &nbsp;Add Help Tutorials Content</h3>
                            </div>
        <div class="card-body">
<?php
if (isset($_POST['deletebtn']) && !empty($_POST['int_id'])) {
    // Sanitize input
    $int_id = filter_var($_POST['int_id'], FILTER_SANITIZE_NUMBER_INT);

    // Validate input
    if (filter_var($int_id, FILTER_VALIDATE_INT) !== false) {
        $sql = "DELETE FROM `help_tutorials_manage` WHERE id = :id";
        $stmt = $conn->prepare($sql);

        // Bind parameter
        $stmt->bindParam(":id", $int_id, PDO::PARAM_INT);

        // Execute and check the result
        if ($stmt->execute()) {
            echo '<div class="alert alert-success" role="alert">
                    <strong>Slider!</strong> Deleted Successfully!
                  </div>';
            echo '<script>setTimeout(function(){window.location.href="help_tutorials_manage";},3000)</script>';       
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
if (isset($_POST['addslider'])) {
            // Sanitize input
            $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
            $categorize = filter_var($_POST['categorize'], FILTER_SANITIZE_STRING);
            $details = $_POST['details'];
            $linkurl = filter_var($_POST['weburl'], FILTER_SANITIZE_URL);

            function generateUUID() {
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

$query = "INSERT INTO help_tutorials_manage (uidtoken, title, categorize, webnote, datetime, showstatus, anchorlink) 
          VALUES (:uidtoken, :title, :categorize, :webnote, :datetime, 'Show', :anchorlink)";
$stmt = $conn->prepare($query);

$uuid = generateUUID();
$stmt->bindParam(':uidtoken', $uuid);
$stmt->bindParam(':title', $title);
$stmt->bindParam(':categorize', $categorize);
$stmt->bindParam(':webnote', $details);
$stmt->bindParam(':datetime', date('Y-m-d H:i:s'));
$stmt->bindParam(':anchorlink', $linkurl);

            // Execute the query
            if ($stmt->execute()) {
                echo '<div class="alert alert-success" role="alert">
                <strong>Slider!</strong> Update Successful!
              </div>';
        echo '<script>setTimeout(function(){window.location.href="help_tutorials_manage";},3000)</script>';  
            } else {
               
                echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Update Failed.
              </div>';
            }
}
?>

<script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
               <form class="user" action="" method="POST" enctype="multipart/form-data">
            <div class="form-group row">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label>Topic Categorize</label> 
                      <input required="required" type="text" autocomplete="off" class="form-control" placeholder="Enter Categorize" name="categorize" list="categories">
        <datalist id="categories">
            <?php 
             $query = "SELECT DISTINCT categorize FROM help_tutorials_manage ORDER BY `categorize` ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= htmlspecialchars($category['categorize']) ?>"></option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="No categories found"></option>
            <?php endif; ?>
        </datalist>
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label>Topic Title</label> 
                      <input required="required" type="text" autocomplete="off" class="form-control" placeholder="Enter Title" name="title" >
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0"><br>
                    <label>Slider Related URL/Link</label> 
                      <input required="required" type="url" autocomplete="off" class="form-control" placeholder="Enter UTRL https://example.com/signup" name="weburl" >
                </div>
                <div class="col-sm-12 mb-12 mb-sm-0"><br>
                <label>Enter Topic Full Content</label> 
                <textarea id="editor" required name="details" placeholder="Enter your complaint details......." style="height:200px"><?php echo $not_data['webnote']; ?></textarea>
         <input type="hidden" name="not_id" value="<?php echo $not_data['id']; ?>">
         </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="remark">Update</label> 
                    <input required="required" type="submit" name="addslider" class="btn btn-primary btn-block" value="Submit Now">
                </div>
            </div> 
        </form>  
                                </div>
               	<script>
    CKEDITOR.replace( 'editor' );
</script>            

                        </div>
                    </div>
                </div>
            </div>
        </main>
    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">Help Tutorials List</h3>
    </div>

    <div class="card-body">
              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style='display:block;'>SL No.</th>
                      <th>Title</th>
                      <th>Categorize</th>
                      <th>Date time Details</th>
                      <th>Delect Action</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
// Fetch data from the database
$stmt = $conn->prepare("SELECT * FROM help_tutorials_manage ORDER BY id DESC");
$stmt->execute();
$sl = 1;

// Generate table rows
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
    $categorize = htmlspecialchars($row['categorize'], ENT_QUOTES, 'UTF-8');
    $datetime = htmlspecialchars($row['datetime'], ENT_QUOTES, 'UTF-8');
    $showstatus = htmlspecialchars($row['showstatus'], ENT_QUOTES, 'UTF-8');
    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');

    echo "<tr>
            <td>{$sl}</td>
            <td>{$title}</td>
            <td>" . strtoupper($categorize) . "</td>
            <td>" . strtoupper($datetime) . "</td>
            <td>
                <form action='' method='post'>
                    <input type='hidden' value='{$id}' name='int_id'>
                    <input type='submit' name='deletebtn' class='btn btn-sm btn-danger' value='Delete' onclick=\"return confirm('Are you sure you want to delete?')\">
                </form>
            </td>
            <td>
                <form action='' method='post'>
                    <select name='status' class='form-control form-control-sm mb-2'>
                        <option>" . strtoupper($showstatus) . "</option>
                        <option>Show</option>
                        <option>Hide</option>
                    </select>
                    <input type='hidden' name='randno' value='{$id}'>
                    <input type='submit' value='Update' name='update' class='btn btn-success btn-sm bg-success'>
                </form>
            </td>
          </tr>";
    $sl++;
}

// Handling form submission for updating status
if (isset($_POST['update'])) {
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
    $randno = filter_input(INPUT_POST, 'randno', FILTER_SANITIZE_NUMBER_INT);

    if ($status && $randno) {
        $updateStmt = $conn->prepare("UPDATE help_tutorials_manage SET showstatus = :status WHERE id = :id");
        $updateStmt->bindParam(':status', $status, PDO::PARAM_STR);
        $updateStmt->bindParam(':id', $randno, PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            echo "<script>alert('Status updated successfully.');</script>";
            echo '<script>setTimeout(function(){window.location.href="help_tutorials_manage";},2000)</script>';  
        } else {
            echo "<script>alert('Failed to update the status.');</script>";
        }
    }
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
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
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