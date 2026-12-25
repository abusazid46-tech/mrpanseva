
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


require 'dist/google-authenticator/vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

$g = new GoogleAuthenticator();

    $secret = $g->generateSecret();
    $siteName = $_SERVER['HTTP_HOST'];
    $userName = $usrrow['email_id']; // Replace with the actual user's email or username
    $qrCodeUrl = GoogleQrUrl::generate($userName, $secret, $siteName);
    
?>
 <script>
        function toggleOTPForm() {
            var otpForm = document.getElementById('otpForm');
            var googleOtpCheckbox = document.getElementById('googleotp');
            otpForm.style.display = googleOtpCheckbox.checked ? 'block' : 'none';
        }
    </script>
 <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                        <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-mobile"></i> &nbsp;Google Authenticator <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en_IN" target="_blank">Apps</a></h3>
                            </div>    
                    <?php  
if (isset($_POST['googlebtn']) && !empty($_POST['secret']) && !empty($_POST['google_otp'])) {
    if ($g->checkCode($_POST['secret'], $_POST['google_otp'])) {
        $sql = "UPDATE loginusers SET googletotp_secret = :googletotp_secret WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(":googletotp_secret", $_POST['secret'], PDO::PARAM_STR);
        $stmt->bindParam(":id", $userdata['id'], PDO::PARAM_INT);

        if ($stmt->execute()) {
            include('mailer.php');
            echo '<div class="alert alert-success" role="alert">
                    <strong>Congrats!</strong> Your OTP Verified and Activated!
                  </div>';
            echo '<script> setTimeout( function(){ window.location = "" },4000); </script>';      
        } else {
            echo '<div class="alert alert-danger" role="alert">
                    <strong>Error!</strong> Data Insert!
                  </div>';
        }
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Invalid OTP, re-Scan QR Code!
              </div>';
    }
}

if (isset($_POST['googlebtnclose'])) {
    $sql = "UPDATE loginusers SET googletotp_secret = :googletotp_secret WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $nullValue = null; // Define a null variable
    $stmt->bindParam(":googletotp_secret", $nullValue, PDO::PARAM_NULL); // Bind the null variable with PDO::PARAM_NULL
    $stmt->bindParam(":id", $userdata['id'], PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success" role="alert">
                <strong>Congrats!</strong> Your Google Authenticator Service Deactivated!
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
        <h6><b>Login OTP (Ask OTP on Login?)</b></h6>
        <input type="checkbox" name="googleotp" value="Y" id="googleotp" onchange="toggleOTPForm()" <?php echo $usrrow['googletotp_secret'] ? 'checked' : ''; ?>>
        <label for="googleotp">On Google Authenticator OTP <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2&hl=en_IN" target="_blank">Apps</a></label>
    </div>
    <hr>
    <?php
    if($usrrow['googletotp_secret']==false){
    ?>
    <form class="user" action="" method="POST" id="otpForm" style="display: none;">
        <div class="form-group row">
            <div class="col-sm-3 mb-3 mb-sm-2">
                <label for="qrcode">Scan QR With Google Authenticator Apps</label> 
                <img src="<?php echo $qrCodeUrl; ?>" />
                <input type="hidden" name="qrCodeUrl" value="<?php echo $qrCodeUrl; ?>">
                <input type="hidden" name="secret" value="<?php echo $secret; ?>">
            </div>
            <div class="col-sm-3 mb-3 mb-sm-2">
                <label for="google_otp">Enter OTP</label>  
                <input required="required" type="text" class="form-control" placeholder="Enter Google Authenticator OTP" name="google_otp">
                <br><button class="btn btn-primary bg-primary text-white btn-block" name="googlebtn" type="submit">Verify OTP and Activate</button>
            </div>
            <div class="col-sm-6">
                <label for="googlebtn">Setup Process/Example</label>   
                <img src="dist/img/googleauth2login.gif" style="width:100%;"/>
            </div>
        </div>
    </form>
     <?php
    }else if($usrrow['googletotp_secret']==true){
    // Get the current authentication code using the secret key
$currentCode = $g->getCode($usrrow['googletotp_secret']); 
  echo '<p>Your Current Code : '.$currentCode.'</p>';
    ?>
    <form class="user" action="" method="POST">
        <div class="form-group row">
            <div class="col-sm-3 mb-3 mb-sm-2">
                <button class="btn btn-danger bg-danger text-white btn-block" name="googlebtnclose" type="submit">Remove Google Authenticator</button>
            </div>
        </div>
    </form>
     <?php
    }
    ?>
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
