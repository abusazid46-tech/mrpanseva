<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php if($userdata['usertype']=="mainadmin"){?> 
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        
        
        <main class="app-content">
 
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="nav-icon fa fa-forward"></i> &nbsp;Transfer UserID</h3>
                            </div>
<?php
if (isset($_POST['submit']) && !empty($_POST['fusers']) && !empty($_POST['tusers'])) {

    // Sanitize user inputs
    $fusers = filter_var($_POST['fusers'], FILTER_SANITIZE_STRING);
    $tusers = filter_var($_POST['tusers'], FILTER_SANITIZE_STRING);

    // Data array
    $data = [
        $tusers,
        $fusers
    ];

    // Prepare the SQL statement
    $sql = $conn->prepare("UPDATE loginusers SET createby = ? WHERE username = ?");
    
    // Step 12: Send WhatsApp notification
$wa_api = "https://sms.2cfast.in/send-message";
$message = "*[ USER TRANSFER SUCCESSFULLY ]*\n\nDear User, $usernames \n\nYour Add Money Transaction is Successful.\n Credited in your wallet.\n\nThanks for Using PAN SERVICE";
$query = http_build_query([
    "api_key" => "Ty2O87J1MDoF999P6n6zSNV0Vl7F2X",
    "sender" => "919242819292",
    "number" => "91" . $mobile_no,
    "message" => $message,
]);
@file_get_contents($wa_api . "?" . $query);
    
    // Execute the query
    if ($sql->execute($data)) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Transfer!</strong> Users Successfully!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
        echo '<script>setTimeout(function(){window.location.href=window.location.href;},300)</script>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> Data Not Inserted!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>';
    }
}
?>

                            <div class="card-body">
                                <div class='row'>
                                    <div class='col-md-6'>
<!-- Include Select2 CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
/* Custom CSS for Select2 elements */
.select2-container .select2-selection--single {
    height: 38px; /* Adjusts the height of the select box */
    padding: 8px 12px; /* Increases padding inside the select box */
    font-size: 16px; /* Adjusts the font size */
    border-radius: 4px; /* Adds rounded corners */
    border: 1px solid #ced4da; /* Border styling */
    box-sizing: border-box; /* Ensures padding doesn't affect total width */
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 20px; /* Ensures text is vertically centered */
    padding-left: 0; /* Reset padding on the left side */
    padding-right: 0; /* Reset padding on the right side */
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px; /* Arrow icon height */
    right: 8px; /* Positioning the arrow closer to the edge */
}

/* To increase padding for options inside the dropdown */
.select2-results__option {
    padding: 8px 12px; /* Adjusts padding for dropdown options */
    font-size: 16px; /* Adjusts the font size */
}

/* Styling for the placeholder */
.select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #6c757d; /* Placeholder color */
}

</style>
<form action="" method="post" class="form-horizontal">
    <div class="form-group">
        <label class="col-sm-2 control-label">From User <span style="color:red">*</span></label>
        <div class="col-sm-6">
            <select name="fusers" class="form-control select2"  required="">
                <option value="">Select From User</option>
                <?php
                $stmt = $conn->prepare("SELECT `usertype`, `username`, `owner_name` FROM loginusers WHERE `usertype` IN ('retailer', 'distributor')");
                $stmt->execute();
                while($row = $stmt->fetch()) {
                    echo "<option value='" . htmlspecialchars($row['username']) . "'>" . strtoupper(htmlspecialchars($row['username'])) . " - " . strtoupper(htmlspecialchars($row['usertype'])) . "</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="col-sm-2 control-label">To User <span style="color:red">*</span></label>
        <div class="col-sm-6">
            <select name="tusers" class="form-control select2" required="">
                <option value="">Select To User</option>
                <?php
                $stmt = $conn->prepare("SELECT `usertype`, `username`, `owner_name` FROM loginusers WHERE `usertype` IN ('distributor', 'supdistributor', 'mainadmin')");
                $stmt->execute();
                while($row = $stmt->fetch()) {
                    echo "<option value='" . htmlspecialchars($row['username']) . "'>" . strtoupper(htmlspecialchars($row['username'])) . " - " . strtoupper(htmlspecialchars($row['usertype'])) . "</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-4">
            <input type="submit" name="submit" value="Transfer Now" class="btn btn-primary">
        </div>
    </div>
</form>

<!-- Initialize Select2 on the dropdowns -->
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select an option",
        allowClear: true
    });
});
</script>



                                    </div>
                                </div>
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
