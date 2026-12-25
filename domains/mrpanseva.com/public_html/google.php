<?php
require_once('dist/google-sign/vendor/autoload.php');
include('includes/config.php');

// Initialize Google Client
$google_client = new Google_Client();
$oauth_objc = json_decode($mw_data['oauthclient']);
$google_client->setClientId($oauth_objc->clientid);
$google_client->setClientSecret($oauth_objc->clientsecret);
$google_client->setRedirectUri($oauth_objc->authorised_redirect);
$google_client->addScope('email');
$google_client->addScope('profile');

session_start();
if($_REQUEST['forgotpassword']==true){
$_SESSION['forgotpassword'] = "1";
}

if($_SESSION['forgotpassword']==true){
    $loginlink = 'https://' . $_SERVER['HTTP_HOST'] . '/password_change';
}else{
    $loginlink = 'https://' . $_SERVER['HTTP_HOST'] . '/dashboard';
}

date_default_timezone_set('Asia/Kolkata');
$date = date('d-m-Y h:i:s A', time());

try {
    
    if (isset($_GET["code"])) {
        $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);

        if (!isset($token['error'])) {
            $google_client->setAccessToken($token['access_token']);
            $_SESSION['access_token'] = $token['access_token'];

            $google_service = new Google_Service_Oauth2($google_client);
            $data = $google_service->userinfo->get();
            $_SESSION['user_email_address'] = $data['email'];
            $_SESSION['user_first_name'] = $data['given_name'];
            $_SESSION['user_last_name'] = $data['family_name'];
            $_SESSION['user_image'] = $data['picture'];
            $_SESSION['verifiedEmail'] = $data['verified_email'];
            $_SESSION['login_button'] = false;

            // Check if user already exists
            $stmt = $conn->prepare("SELECT * FROM loginusers WHERE email_id = :email_id");
            $stmt->execute([':email_id' => $_SESSION['user_email_address']]);
            if ($stmt->rowCount() > 0) {
                $stmt = $conn->prepare("UPDATE loginusers SET oauthtoken = :oauthtoken, verifiedEmail = :verifiedEmail WHERE email_id = :email_id");
                $stmt->execute([
                    ':oauthtoken' => $_SESSION['access_token'],
                    ':verifiedEmail' => $_SESSION['verifiedEmail'],
                    ':email_id' => $_SESSION['user_email_address']
                ]);
            } else {
                echo '<script>alert("No Record Found, Please Register New Account!"); window.location.href="https://' . $_SERVER['HTTP_HOST'] . '/register";</script>';
                exit;
            }
        }
    }

    if (isset($_SESSION['login_button'])) {
        $login_button = $_SESSION['login_button'];
        // Check if user already exists
        $stmt = $conn->prepare("SELECT * FROM loginusers WHERE email_id = :email_id");
        $stmt->execute([':email_id' => $_SESSION['user_email_address']]);
        if ($stmt->rowCount() > 0) {
            $usrdata = $stmt->fetch();
            $login_key = md5(microtime() . $_SERVER['REMOTE_ADDR']);
            $_SESSION['login_key'] = $login_key;
            $_SESSION['username'] = $usrdata['username'];

            if ($usrdata['status'] == 'approved' || $usrdata['status'] == 'paywait') {
                $stmt = $conn->prepare("UPDATE loginusers SET login_key = :login_key WHERE email_id = :email_id");
                $stmt->execute([
                    ':login_key' => $login_key,
                    ':email_id' => $_SESSION['user_email_address']
                ]);

                if (isset($_REQUEST['remember']) && $_REQUEST['remember'] == 1) {
                    setcookie('username', $_SESSION['username'], time() + (86400 * 7), "/"); // 86400 = 1 day
                }

                echo '<script>window.location = "'.$loginlink.'";</script>';
                exit;
            }
        } else {
            $google_client->revokeToken();
            session_destroy();
            echo '<script>alert("No Record Found, Please Register New Account!"); window.location.href="https://' . $_SERVER['HTTP_HOST'] . '/register";</script>';
            exit;
        }
    } else {
        $login_button = true;
    }
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
    exit;
}
?>

<?php if ($login_button) : ?>
<script>
window.location = "<?= $google_client->createAuthUrl() ?>";
</script>
<?php endif; ?>
