

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php if($userdata['usertype']=="mainadmin" || $userdata['usertype']=="wluser"){?>  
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
                                <h3 class="card-title"><i class="fa fa-plus"></i> &nbsp;Add New Slider</h3>
                            </div>
        <div class="card-body">
<?php
if (isset($_POST['submit']) && !empty($_POST['int_id'])) {
    // Sanitize input
    $int_id = filter_var($_POST['int_id'], FILTER_SANITIZE_NUMBER_INT);

    // Validate input
    if (filter_var($int_id, FILTER_VALIDATE_INT) !== false) {
        $sql = "DELETE FROM `sliderimg` WHERE id = :id";
        $stmt = $conn->prepare($sql);

        // Bind parameter
        $stmt->bindParam(":id", $int_id, PDO::PARAM_INT);

        // Execute and check the result
        if ($stmt->execute()) {
            echo '<div class="alert alert-success" role="alert">
                    <strong>Slider!</strong> Deleted Successfully!
                  </div>';
            echo '<script>setTimeout(function(){window.location.href="slider_upload";},3000)</script>';       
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
    // Initialize variables
    $web_url = $_SERVER['HTTP_HOST'];
    $file = $_FILES['sliderimg'];
    $file_name = $file['name'];
    $file_size = $file['size'];
    $file_tmp = $file['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Allowed file extensions
    $allowedExts = ['jpg', 'jpeg', 'png', 'bmp', 'gif'];

    // Generate a random file name
    $randfile = rand(100000, 999999) . '.' . $file_ext;

    // Validate file extension
    if (!in_array($file_ext, $allowedExts)) {
         echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> This file type is not allowed. Please try again.
              </div>';
    } elseif ($file_size > 5097152) { // Validate file size
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> File size must not exceed 5 MB
              </div>';
    } else {
        // Move the uploaded file securely
        $uploadDir = "uploads/";
        $imglink = $uploadDir . $randfile;

        if (move_uploaded_file($file_tmp, $imglink)) {
            // Sanitize input
            $linkurl = filter_var($_POST['weburl'], FILTER_SANITIZE_URL);

            // Prepare the query using PDO
            $query = "INSERT INTO sliderimg (web_url,imgurl, datetime, showstatus, anchorlink) VALUES (:web_url,:imgurl, :datetime, 'Show', :anchorlink)";
            $stmt = $conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':web_url', $web_url);
            $stmt->bindParam(':imgurl', $imglink);
            $stmt->bindParam(':datetime', date('Y-m-d H:i:s'));
            $stmt->bindParam(':anchorlink', $linkurl);

            // Execute the query
            if ($stmt->execute()) {
                echo '<div class="alert alert-success" role="alert">
                <strong>Slider!</strong> Upload Successful!
              </div>';
        echo '<script>setTimeout(function(){window.location.href="slider_upload";},3000)</script>';  
            } else {
               
                echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Upload Failed.
              </div>';
            }
        } else {
            echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> File upload failed.
              </div>';
            
        }
    }
}
?>


               <form class="user" action="" method="POST" enctype="multipart/form-data">
            <div class="form-group row">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label>Slider Related URL/Link</label> 
                      <input type="url" autocomplete="off" class="form-control" placeholder="Enter UTRL https://example.com/signup" name="weburl" >
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="remark">Upload Slider Image</label> 
                    <input required="required" type="file" class="form-control" accept="image/*"  name="sliderimg" >
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="remark">Update</label> 
                    <input required="required" type="submit" name="addslider" class="btn btn-primary btn-block" value="Submit Now">
                </div>
            </div> 
        </form>  
                                </div>
                          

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
        <h3 class="card-title">Slider Upload</h3>
    </div>

    <div class="card-body">
              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th style='display:none;'>SL No.</th>
                      <th>Upload Image</th>
                      <th>Date time Details</th>
                      <th>Delect Action</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
// Fetch data from the database
$stmt = $conn->prepare("SELECT * FROM sliderimg WHERE webnote is null AND web_url = '".$_SERVER['HTTP_HOST']."' ORDER BY id DESC");
$stmt->execute();
$sl = 1;

// Generate table rows
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $imgurl = htmlspecialchars($row['imgurl'], ENT_QUOTES, 'UTF-8');
    $datetime = htmlspecialchars($row['datetime'], ENT_QUOTES, 'UTF-8');
    $showstatus = htmlspecialchars($row['showstatus'], ENT_QUOTES, 'UTF-8');
    $id = htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8');

    echo "<tr>
            <td>{$sl}</td>
            <td><img src='{$imgurl}' width='213' height='180'></td>
            <td>" . strtoupper($datetime) . "</td>
            <td>
                <form action='' method='post'>
                    <input type='hidden' value='{$id}' name='int_id'>
                    <input type='submit' name='submit' class='btn btn-sm btn-danger' value='Delete' onclick=\"return confirm('Are you sure you want to delete?')\">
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
        $updateStmt = $conn->prepare("UPDATE sliderimg SET showstatus = :status WHERE id = :id");
        $updateStmt->bindParam(':status', $status, PDO::PARAM_STR);
        $updateStmt->bindParam(':id', $randno, PDO::PARAM_INT);

        if ($updateStmt->execute()) {
            echo "<script>alert('Status updated successfully.');</script>";
            echo '<script>setTimeout(function(){window.location.href="slider_upload";},2000)</script>';  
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