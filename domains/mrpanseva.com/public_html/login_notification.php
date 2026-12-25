
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        
<?php
    $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
    $stmt->bindParam(':id', $userdata['id'], PDO::PARAM_INT);
    $stmt->execute();
    $usrrow = $stmt->fetch(PDO::FETCH_ASSOC);

?>
        

    <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                        <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-bell"></i> &nbsp;Login Notification on Email Address</h3>
                            </div>    
                    <?php  
if (isset($_POST['login_notification'])) {
    $sql = "UPDATE loginusers SET login_note = :login_note WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $nullValue = preg_replace('/[^a-zA-Z0-9]+/','',$_REQUEST['login_notification']); // Define a null variable
    $stmt->bindParam(":login_note", $nullValue, PDO::PARAM_STR); // Bind the null variable with PDO::PARAM_NULL
    $stmt->bindParam(":id", $userdata['id'], PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success" role="alert">
                <strong>Congrats!</strong> Login Notification '.$nullValue.'!
              </div>';
        echo '<script> setTimeout( function(){ window.location = "" },4000); </script>';      
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Data Insert!
              </div>';
    }
}
?>        
                            <div class="card-body">    
<div class="col-sm-12 mb-3">
  <style>
        /* Container for the toggle switch */
        .toggle-container {
            width: 80px;
            height: 40px;
            background-color: #ccc; /* Default: Disabled (Grey) */
            position: relative;
            cursor: pointer;
            border-radius: 20px; /* Rounded corners */
            transition: background-color 0.3s ease; /* Smooth color transition */
        }

        /* The actual switch (slider) */
        .toggle-slider {
            position: absolute;
            width: 36px;
            height: 36px;
            background-color: white;
            top: 2px;
            left: 2px;
            border-radius: 50%; /* Circle shape */
            transition: all 0.3s ease;
        }

        /* Checked state for the slider (Right side) */
        .toggle-container.checked {
            background-color: #28a745; /* Green color for Enabled state */
        }

        .toggle-container.checked .toggle-slider {
            left: 42px; /* Move slider to the right */
        }

        /* Optional text labels */
        .label-container {
            display: flex;
            justify-content: space-between;
            width: 80px;
            margin-top: 10px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .label-left, .label-right {
            color: #555;
        }
    </style>

<!-- Form with the toggle switch -->
<form action="" id="notebtn" method="POST">
    <!-- Toggle switch container -->
    <div class="toggle-container <?php
    if($usrrow['login_note']=="" || strtolower($usrrow['login_note'])=="enabled"){
        echo "checked";
    }
    ?>" id="toggle-switch">
        <div class="toggle-slider"></div>
    </div>

    <!-- Hidden input to store the value of the toggle switch -->
    <input type="hidden" name="login_notification" id="toggle-value" value="Enabled">

    <!-- Labels for Enabled and Disabled -->
    <div class="label-container">
        <span class="label-left">Disabled&nbsp;/</span>
        <span class="label-right">&nbsp;Enabled</span>
    </div>
</form>

<script>
    // JavaScript to handle the toggle functionality
    const toggleSwitch = document.getElementById('toggle-switch');
    const hiddenInput = document.getElementById('toggle-value');
    const notebtn = document.getElementById('notebtn');
    toggleSwitch.addEventListener('click', function() {
        // Toggle the checked class on the container
        toggleSwitch.classList.toggle('checked');

        // Set the hidden input value based on the state
        if (toggleSwitch.classList.contains('checked')) {
            hiddenInput.value = 'Enabled';
            console.log('Enabled');
            notebtn.submit();
        } else {
            hiddenInput.value = 'Disabled';
            console.log('Disabled');
            notebtn.submit();
        }
    });
</script>
                                </div>
                          </div>
                      </div>
                      </div>
                      </div>
                    </main>                   
    </div>

<?php include('includes/footer.php');?>


</body>
</html>
