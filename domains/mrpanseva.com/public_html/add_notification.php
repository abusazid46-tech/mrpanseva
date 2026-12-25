
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php if($userdata['usertype']=="mainadmin" || $userdata['usertype']=="wluser"){?>  
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        


        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-plus"></i> &nbsp;Add New Notification</h3>
                            </div>
                            
<?php
function sanitizeInput($data, $type) {
    switch ($type) {
        case 'string':
            return filter_var(trim($data), FILTER_SANITIZE_STRING);
        case 'int':
            return filter_var($data, FILTER_SANITIZE_NUMBER_INT);
        // Add more cases if needed
        default:
            return $data;
    }
}

if (isset($_POST['send_now']) && !empty($_POST['details'])) {
    // Allow HTML in details
    $details = $_POST['details'];
    $web_url = $_SERVER['HTTP_HOST'];
    $not_id = !empty($_POST['not_id']) ? sanitizeInput($_POST['not_id'], 'int') : false;

    if ($not_id === false) {
        $sql = "INSERT INTO sliderimg (webnote,web_url) VALUES (:details,:web_url)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":details", $details, PDO::PARAM_STR);
        $stmt->bindParam(":web_url", $web_url, PDO::PARAM_STR);
    } else {
        $sql = "UPDATE sliderimg SET webnote = :details WHERE id = :not_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":details", $details, PDO::PARAM_STR);
        $stmt->bindParam(":not_id", $not_id, PDO::PARAM_INT);
    }

    // Execute and check the result
    if ($stmt->execute()) {
        echo '<div class="alert alert-success" role="alert">
                <strong>Success!</strong> Your Notification has been submitted successfully.
              </div>';
        echo '<script>setTimeout(function(){window.location.href="add_notification";},3000)</script>';      
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Failed to add Notification.
              </div>';
    }
}
?>

           
                                <div class="card-body">
 
              <style>
    .mainform {
        padding: 2rem;
        background-color: white;
        display: flex;
        flex-direction: column; /* Ensure children stack vertically */
    }

    .header {
        font-size: 17px;
        font-family: candara;
        text-align: center; /* Center align the header */
    }

    input[type=text], input[type=url], textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        margin-top: 6px;
        margin-bottom: 16px;
        resize: vertical;
    }

    .drag-drop-area {
        border: 2px dashed #ccc;
        border-radius: 4px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        margin-bottom: 16px;
        position: relative;
    }

    .drag-drop-area.hover {
        border-color: #333;
        background-color: #f9f9f9;
    }

    .drag-drop-area img {
        max-width: 100%;
        height: auto;
        margin-top: 10px;
        display: none; /* Hide by default */
    }

    @media screen and (max-width: 680px) {
        .header, .mainform, input[type=submit] {
            margin: 0;
        }
    }
</style>
<script>
tinymce.init({
    selector: '#myTextarea'
    
});
</script>
<script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
<div class="mainform">
    <form action="" method="post">
        <!-- Header -->
        <div class="header">
            <h1><b>Add Notification</b></h1>
        </div>

<?php
 $msql = $conn->prepare("SELECT * FROM sliderimg WHERE webnote != '' AND web_url = '".$_SERVER['HTTP_HOST']."'");
    $msql->execute();
    $not_data = $msql->fetch();
?>
        <!-- Complaint Details -->
        <label for="editor"><b>Notification Details:</b><span style="color:red;">*</span></label>
        <textarea id="editor" required name="details" placeholder="Enter your complaint details......." style="height:200px"><?php echo $not_data['webnote']; ?></textarea>
         <input type="hidden" name="not_id" value="<?php echo $not_data['id']; ?>">
        <!-- Submit Button -->
        <button type="submit" name="send_now" class="btn btn-primary btn-block">Save Notification</button>
    </form>
</div>



    	<script>
    CKEDITOR.replace( 'editor' );
</script>                     	   
                                </div>
                          </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}

?> 
<?php include('includes/footer.php');?>


</body>
</html>