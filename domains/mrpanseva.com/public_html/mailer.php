<?php
require 'dist/phpmailer/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mailjson_objc = json_decode($mw_data['mailjson']);

$emailid = $mailjson_objc->{'emailid'};
$apppassword = $mailjson_objc->{'apppassword'};
$host = $mailjson_objc->{'host'};
$port = $mailjson_objc->{'port'};
if($emailid==true && $apppassword==true && $host==true && $port==true){
$webname = $mw_data['webname'];
$usernames = $usernames ?? '';
$description = "[ APEX PAN SERVICE ].\n\nDear User,\nYour Account Created Successfully.\n\nUser ID : ".$usernames."\nPassword : ".$usernames."\n\nLogin Url - https://" . $_SERVER['HTTP_HOST'] . "/login \n\nNote : Do not share your credentials with anyone.";
//$description = "Dear ".$owner_name.", Your User id is ".$usernames." Your Password is ".$usernames." Login Link : https://".$_SERVER['HTTP_HOST']."/ Please do not share this Password. Please Login and make Payment Regards Team, ".$webname.".";
$mail = new PHPMailer(true);
if (isset($_POST['register'])) {
try {
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $emailid;
    $mail->Password = $apppassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = $port;

    $mail->setFrom($emailid, $webname);
    $mail->addAddress($email_id, $owner_name);

    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == UPLOAD_ERR_OK) {
        $mail->addStringAttachment(file_get_contents($_FILES['screenshot']['tmp_name']), $_FILES['screenshot']['name'], 'base64', $_FILES['screenshot']['type']);
    }

    $mail->isHTML(true);
    $mail->Subject = "Alert User Details " . $usernames;
    $mail->Body = $description;

    if ($mail->send()) {
        echo '<script>alert("Login Details has been successfully sent to the mail.");</script>';
    } else {
        //echo '<script>alert("Details could not be sent"); window.location.href="https://'.$_SERVER['HTTP_HOST'].'/";</script>';
    }
} catch (Exception $e) {
    ///echo '<script>alert("Mail could not be sent. Mailer Error: '.$mail->ErrorInfo.'"); window.location.href="https://'.$_SERVER['HTTP_HOST'].'/";</script>';
}
}

if (isset($_POST['login_user']) && isset($usrdata['login_note']) && ($usrdata['login_note']=="" || strtolower($usrdata['login_note'])=="enabled")) {
 $email_id = $usrdata['email_id'];
 $owner_name = $usrdata['owner_name'];  

 $htmlbody = '<div class="a3s aiL ">
Hello,<br>
<br>
Your security is very important to us. This email address was used to access the '.$webname.' dashboard from a new IP address:<br>
<br>
------------------------------<wbr>------------<br>
email: '.$email_id.'<br>
time: '.$date_time.'<br>
IP address: '.$ipaddress.'<br>
browser: '.$_SERVER['HTTP_USER_AGENT'].'<br>
------------------------------<wbr>------------<br>
<br>
If this was you, you can ignore this alert. If you noticed any suspicious activity on your account, please change your password and enable two-factor authentication on your account page at <a href="https://'.$_SERVER['HTTP_HOST'].'/edit_profile" rel="noreferrer" target="_blank" >https://'.$_SERVER['HTTP_HOST'].'/edit_profile</a>.<br>
<br>
Thanks,<br>
<br>
The '.$webname.' Team<div class="yj6qo"></div><div class="adL"><br>
</div></div>';   

try {
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $emailid;
    $mail->Password = $apppassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = $port;

    $mail->setFrom($emailid, $webname);
    $mail->addAddress($email_id, $owner_name);

    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] == UPLOAD_ERR_OK) {
        $mail->addStringAttachment(file_get_contents($_FILES['screenshot']['tmp_name']), $_FILES['screenshot']['name'], 'base64', $_FILES['screenshot']['type']);
    }

    $mail->isHTML(true);
    $mail->Subject = "Alert - Your account has been accessed from a new IP Address";
    $mail->Body = $htmlbody;

    if ($mail->send()) {
     //   echo '<script>alert("Login History has been successfully sent to the mail.");</script>';
    } else {
      //  echo '<script>alert("Details could not be sent");</script>';
    }
} catch (Exception $e) {
  // echo '<script>alert("Mail could not be sent. Mailer Error: '.$mail->ErrorInfo.'");</script>';
}
}

if (isset($_POST['googlebtn'])) {
 $email_id = $userdata['email_id'];
 $owner_name = $userdata['owner_name'];    
 $htmlbody = '<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
        }
        h2 {
            color: #333333;
        }
        p {
            color: #555555;
        }
        .info {
            background-color: #e7f3fe;
            border: 1px solid #d0e7fd;
            border-radius: 4px;
            padding: 10px;
            margin: 20px 0;
        }
        .info p {
            margin: 0;
        }
        a {
            color: #1a73e8;
            text-decoration: none;
        }
    </style><div class="container">
        <p>Dear User,</p>
        <p>We wanted to inform you that Google Two-Factor Authentication (2FA) has been successfully enabled on your account.</p>
        <p>If ever Google Authenticator Apps gets tampered with in the future, you can get the Two-Factor Authentication code by scanning the QR Code given below to get the Google Authenticator Code again.</p>
        <div class="info">
            <p><strong>What is Two-Factor Authentication?</strong></p>
            <p>Two-Factor Authentication (2FA) adds an additional layer of security to your account by requiring not only your password but also a verification code generated by your mobile device.</p>
        </div>
        <p>If you did not enable 2FA or believe an unauthorized person has accessed your account, please change your password immediately and contact our support team.</p>
        <p>For more information on how to manage your 2FA settings, please visit our <a href="https://support.google.com/accounts/answer/185839">Help Center</a>.</p>
        <p>Thank you for helping to keep your account secure.</p>
        <p>Best regards,</p>
        <p>The Security Team</p>
    </div>';   

try {
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $emailid;
    $mail->Password = $apppassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = $port;

    $mail->setFrom($emailid, $webname);
    $mail->addAddress($email_id, $owner_name);

    // Fetch the image content from the URL
    $imageContent = file_get_contents($_REQUEST['qrCodeUrl']);
    
    // Add the image as an attachment
    $mail->addStringAttachment($imageContent, 'qrcode.png');

    $mail->isHTML(true);
    $mail->Subject = "Alert - Two-Factor Authentication Enabled";
    $mail->Body = $htmlbody;

    if ($mail->send()) {
      echo '<script>alert("Two-Factor Authentication Enabled Successfully");</script>';
    } else {
      // echo '<script>alert("Details could not be sent");</script>';
    }
} catch (Exception $e) {
  //echo '<script>alert("Mail could not be sent. Mailer Error: '.$mail->ErrorInfo.'");</script>';
}
}

if (isset($_POST['lowbalance'])) { 
    $email_id = $userdata['email_id'];
    $owner_name = $userdata['owner_name'];

    // Build the HTML body for Low Balance Notification
    $htmlbody = '
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h2 {
            color: #e53935;
        }
        p {
            color: #333333;
            line-height: 1.6;
        }
        .highlight {
            background-color: #fff8c6;
            padding: 10px;
            border-left: 4px solid #fbc02d;
            margin: 15px 0;
        }
    </style>

    <div class="container">
        <h2>🔕 LOW BALANCE NOTIFICATION</h2>
        <p>Dear <strong>' . htmlspecialchars($owner_name) . '</strong>,</p>

        <p>Your account wallet balance is currently below the minimum threshold of <strong>Rs. 107</strong>.</p>

        <div class="highlight">
            <p><strong>Current Wallet Balance:</strong> Rs. ' . htmlspecialchars($user['balance']) . '</p>
            <p><strong>User ID:</strong> ' . htmlspecialchars($user['username']) . '</p>
            <p><strong>Login URL:</strong> <a href="https://' . $_SERVER['HTTP_HOST'] . '/" target="_blank">https://' . $_SERVER['HTTP_HOST'] . '/</a></p>
        </div>

        <p>Please top up your wallet at your earliest convenience to ensure uninterrupted service.</p>

        <p>Thank you for choosing <strong>APEX PAN SERVICE</strong>.</p>
    </div>';

    try {
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $emailid;
        $mail->Password = $apppassword;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $port;

        $mail->setFrom($emailid, $webname);
        $mail->addAddress($email_id, $owner_name);

        $mail->isHTML(true);
        $mail->Subject = "Low Wallet Balance Alert - APEX PAN SERVICE";
        $mail->Body = $htmlbody;

        if ($mail->send()) {
           //echo '<script>alert("Low balance email sent successfully.");</script>';
        } else {
            // echo '<script>alert("Email could not be sent.");</script>';
        }
    } catch (Exception $e) {
        // echo '<script>alert("Mailer Error: '.$mail->ErrorInfo.'");</script>';
    }
}

}
?>
