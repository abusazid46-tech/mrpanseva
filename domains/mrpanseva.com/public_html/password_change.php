
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        

        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-key"></i> Password Change</h3>
                            </div>

                                <div class="card-body">
                               
<?php
// Ensure $conn is a valid PDO instance and $userdata['id'] is set

if (isset($_POST['passreset']) && !empty($_POST['new_pass']) && !empty($_POST['con_pass'])) {
    if ($_POST['new_pass'] === $_POST['con_pass']) {
        $hash = password_hash($_POST['new_pass'], PASSWORD_DEFAULT);

        $sql = "UPDATE loginusers SET password = :password WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":password", $hash, PDO::PARAM_STR);
        $stmt->bindParam(":id", $userdata['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo '<div class="alert alert-success" role="alert">
                    <strong>Password!</strong> Changed Successfully!
                  </div>';
            echo '<script> setTimeout( function(){ window.location = "" },3000); </script>';      
        } else {
            echo '<div class="alert alert-danger" role="alert">
                    <strong>Error!</strong> Data Insert!
                  </div>';
        }
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Confirm Password Not Matched!
              </div>';
    }
}
?>
<form class="user" action="" method="POST">
                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-2">
                   <label for="new_pass">New Password</label> 
                    <input required="required" type="text" class="form-control"  placeholder="New Password" name="new_pass">
                  </div>
                  <div class="col-sm-3 mb-3 mb-sm-2">
                   <label for="con_pass">Confirm Password</label>  
                    <input required="required" type="text" class="form-control"  placeholder="Confirm Password" name="con_pass" >
                  </div>	
				  
		<div class="col-sm-2">
	   <label for="con_pass">Action</label>   
        <button class="btn btn-primary bg-primary text-white btn-block" name="passreset" type="submit">Change Password</button>
       </div>
	    </div>
</form>	
<hr>
</div>
 </div>
                    </div>
                </div>
            </div>
        </main>
 

<?php include('includes/footer.php');?>


</body>
</html>
