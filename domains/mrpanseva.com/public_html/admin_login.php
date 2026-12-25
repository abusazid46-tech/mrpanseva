<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
session_start();
session_regenerate_id(true);

require_once('includes/config.php');
require 'dist/google-authenticator/vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
$g = new GoogleAuthenticator();

$invalid = 0;
$showOtp = false;
$usrdata = null;

if(isset($_POST['login_user'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $otp      = $_POST['otp'] ?? null;

    $stmt = $conn->prepare("SELECT * FROM loginusers WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $usrdata = $stmt->fetch(PDO::FETCH_ASSOC);
   
    if(!$usrdata){
        $invalid = 1;
    }elseif(!password_verify($password,$usrdata['password'])){
        $invalid = 1;
    }elseif($usrdata['status']!='approved' && $usrdata['status']!='paywait'){
        $invalid = 2;
    }else{

        if(!empty($usrdata['googletotp_secret'])){
            $showOtp = true;
            if(empty($otp) || !$g->checkCode($usrdata['googletotp_secret'],$otp)){
                $invalid = 3;
            }
        }

        if($invalid==0){
            
            // 🔐 Strong random login key (NO IP)
            $login_key = bin2hex(random_bytes(32));

            $conn->prepare("UPDATE loginusers SET login_key=? WHERE username=?")
                 ->execute([$login_key,$username]);

            $_SESSION['username']  = $username;
            $_SESSION['login_key'] = $login_key;

            if(isset($_POST['remember'])){
                setcookie("username",$username,time()+604800,"/", "", false, true);
            }

            header("Location: dashboard.php");
            exit;
        }
       
    }
}
?>
<head>
<meta charset="UTF-8">
<link href="<?php echo $webdata['weblogo']; ?>" rel="icon">
<title>Welcome Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#c94b8a,#7b4397);
}

.container{
width:900px;
max-width:95%;
height:500px;
background:#fff;
border-radius:20px;
display:flex;
box-shadow:0 20px 40px rgba(0,0,0,0.3);
overflow:hidden;
}

/* LEFT SIDE */
.left{
width:50%;
background:linear-gradient(135deg,#ff4e8a,#ff6a88);
position:relative;
display:flex;
justify-content:center;
align-items:center;
color:#fff;
padding:40px;
}

.left:before{
content:'';
position:absolute;
top:-150px;
left:-150px;
width:400px;
height:400px;
background:#fff;
border-radius:50%;
opacity:0.08;
}

.left-content{
text-align:center;
z-index:1;
}

.left-content h2{
font-size:28px;
margin-bottom:10px;
}

.left-content p{
font-size:15px;
opacity:0.9;
}

/* RIGHT SIDE */
.right{
width:50%;
display:flex;
justify-content:center;
align-items:center;
padding:40px;
}

.login-box{
width:100%;
max-width:300px;
}

.login-box h2{
text-align:center;
margin-bottom:25px;
color:#333;
}

.input-box{
margin-bottom:20px;
}

.input-box input{
width:100%;
padding:10px;
border:none;
border-bottom:2px solid #ddd;
outline:none;
font-size:14px;
}

.input-box input:focus{
border-color:#ff4e8a;
}

button{
width:100%;
padding:10px;
border:none;
background:linear-gradient(135deg,#ff4e8a,#ff6a88);
color:#fff;
border-radius:20px;
cursor:pointer;
font-weight:bold;
margin-top:10px;
}

button:hover{
opacity:0.9;
}

.links{
text-align:center;
margin-top:15px;
}

.links a{
display:block;
text-decoration:none;
font-size:13px;
color:#555;
margin-top:5px;
}

.error{
background:#ff4d4d;
color:#fff;
padding:8px;
border-radius:5px;
text-align:center;
margin-bottom:15px;
font-size:13px;
}

@media(max-width:768px){
.container{
flex-direction:column;
height:auto;
}
.left,.right{
width:100%;
height:250px;
}
}
</style>
<body>

<div class="container">

<div class="left">
<div class="left-content">
<h2>WELCOME ADMIN PANEL</h2>
<p>Secure Login Portal</p>
</div>
</div>

<div class="right">
<div class="login-box">

<h2>Login</h2>


<form method="post">

<div class="input-box">
<input type="text" name="username" placeholder="Admin Username" required="">
</div>

<div class="input-box">
<input type="password" name="password" placeholder="Admin Password" required="">
</div>

<button type="submit" name="login_user">LOGIN</button>

<div class="links">
<a href="forgot-password.php">Forgot Password?</a>
</div>

</form>

</div>
</div>

</div>

<script>
document.addEventListener("contextmenu", e=>e.preventDefault());
document.onkeydown = function(e){ if(e.keyCode==123) return false; };
</script>

</body>
</head>