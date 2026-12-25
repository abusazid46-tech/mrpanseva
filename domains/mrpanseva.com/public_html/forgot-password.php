<?php
session_start();
require_once('includes/config.php');

$msg = "";

// Success message after redirect
if(isset($_GET['success'])){
    $msg = "Password reset successful. Check your registered WhatsApp.";
}

if(isset($_POST['reset_pass'])){

    $input = trim($_POST['user_input']);

    if(empty($input)){
        $msg = "Please enter Username or Mobile Number.";
    } else {

        // Check Username OR Mobile
        $stmt = $conn->prepare("SELECT * FROM loginusers WHERE username=? OR mobile_no=? LIMIT 1");
        $stmt->execute([$input,$input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user){

            $mobile = $user['mobile_no'];

            // Generate New Password
            $newpassword = rand(100000,999999);
            $hash = password_hash($newpassword, PASSWORD_DEFAULT);

            // Update Password
            $update = $conn->prepare("UPDATE loginusers SET password=? WHERE id=?");
            $update->execute([$hash,$user['id']]);

            // Send WhatsApp
            $api_url = "https://sms.2cfast.in/send-message";

            $message = "🔐 *PASSWORD RESET SUCCESSFUL*\n\n"
                     . "🏢 PAN Services Portal\n\n"
                     . "👤 User: ".$user['username']."\n"
                     . "📱 Registered Mobile: ".$mobile."\n\n"
                     . "🆕 Your New Password: *".$newpassword."*\n\n"
                     . "⚠️ Please login and change your password immediately.";

            $query = http_build_query([
                "api_key" => "JimjlJAFI8G5iwfQ004fL1uSASL4hZ",
                "sender"  => "919242819292",
                "number"  => "91".$mobile,
                "message" => $message,
            ]);

            @file_get_contents($api_url."?".$query);

            // 🔥 Prevent Double Reset
            header("Location: forgot-password.php?success=1");
            exit();

        } else {
            $msg = "Username or Mobile Not Registered!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Forgot Password | PAN Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#041c2c;
    font-family:Poppins;
}
.box{
    width:420px;
    background:#072a3a;
    padding:40px;
    border-radius:12px;
    box-shadow:0 0 35px #00f2ff;
    color:#fff;
}
h2{
    margin-bottom:25px;
}
input{
    width:100%;
    padding:12px;
    margin-bottom:20px;
    border:none;
    border-bottom:1px solid #00f2ff;
    background:transparent;
    color:#fff;
}
button{
    width:100%;
    padding:12px;
    background:#00f2ff;
    border:none;
    border-radius:25px;
    color:#000;
    font-weight:600;
    cursor:pointer;
}
button:hover{
    background:#00c3cc;
}
.link-btn{
    display:block;
    text-align:center;
    padding:12px;
    border-radius:25px;
    text-decoration:none;
    font-weight:600;
    margin-top:15px;
    background:#ffcc00;
    color:#000;
}
.link-btn:hover{
    background:#ffb300;
}
.msg{
    background:#00c853;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
}
.error{
    background:#ff4d4d;
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
}
body {
    font-family: "Lato", Arial, sans-serif;
    font-size: 16px;
    line-height: 1.8;
    font-weight: normal;
     padding: 10px;
    font-size: 17px;
    font-weight: none;
    background: linear-gradient(270deg, #ff0057, #ff7b00, #00c6ff, #8e2de2, #ff0057);
    background-size: 600% 600%;
    animation: gradientAnimation 15s ease-in-out infinite;
    border-radius: 8px;
}

@keyframes gradientAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

</style>
</head>
<body>

<div class="box">
<h2>Forgot Password</h2>

<?php
if($msg){
    if(strpos($msg,'successful')!==false){
        echo "<div class='msg'>$msg</div>";
    } else {
        echo "<div class='error'>$msg</div>";
    }
}
?>

<form method="post">
<input type="text" name="user_input" placeholder="Enter Username OR Mobile Number" required>
<button type="submit" name="reset_pass">Reset Password</button>
</form>

<a href="login.php" class="link-btn">🔙 Back to Login</a>

</div>

<script>
// Disable Right Click
document.addEventListener("contextmenu", function(e){
    e.preventDefault();
});

// Disable F12
document.onkeydown = function(e){
    if (e.keyCode == 123) return false;
};
</script>

</body>
</html>