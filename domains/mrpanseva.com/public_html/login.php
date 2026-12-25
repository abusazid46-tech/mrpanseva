
<?php
/* ==========================================
   BABY PAN SERVICE - PREMIUM LOGIN SYSTEM
========================================== */

$isRemember = (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['remember_me'])
);

$isHttps = (
    !empty($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
);

session_set_cookie_params([
    'lifetime' => $isRemember ? 2592000 : 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once('includes/config.php');

date_default_timezone_set('Asia/Kolkata');

$webName = $webdata['webname'] ?? 'BABY PAN SERVICE';
$logo = $webdata['weblogo'] ?? '';

$error = '';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* CSRF TOKEN */

if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

/* ==========================================
   LOGIN PROCESS
========================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_user'])) {

    try {

        if (
            empty($_POST['csrf_token']) ||
            !hash_equals($_SESSION['login_csrf'], $_POST['csrf_token'])
        ) {
            throw new Exception('Session expired. Please refresh the page.');
        }

        $login_input = trim($_POST['mobile_no'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login_input === '') {
            throw new Exception('Please enter Mobile Number or User ID.');
        }

        if ($password === '') {
            throw new Exception('Please enter your password.');
        }

        if (strlen($login_input) > 150) {
            throw new Exception('Invalid Mobile Number or User ID.');
        }

        /*
         * LOGIN WITH:
         * 1. Mobile Number
         * 2. Username / User ID
         */

        $stmt = $conn->prepare("
            SELECT *
            FROM loginusers
            WHERE mobile_no = ? OR username = ?
            LIMIT 1
        ");

        $stmt->execute([
            $login_input,
            $login_input
        ]);

        $usrdata = $stmt->fetch(PDO::FETCH_ASSOC);

        /* PASSWORD VERIFICATION */

        if (
            !$usrdata ||
            !password_verify($password, $usrdata['password'])
        ) {
            throw new Exception('Invalid Mobile Number / User ID or Password.');
        }

        /* REGENERATE SESSION */

        session_regenerate_id(true);

        $username = $usrdata['username'];

        $login_key = bin2hex(random_bytes(32));

        $_SESSION['login_key'] = $login_key;
        $_SESSION['username'] = $username;

        /* UPDATE LOGIN KEY */

        $update = $conn->prepare("
            UPDATE loginusers
            SET login_key = ?
            WHERE username = ?
        ");

        $update->execute([
            $login_key,
            $username
        ]);

        /* NEW CSRF TOKEN */

        $_SESSION['login_csrf'] = bin2hex(random_bytes(32));

        /* REMEMBER ME */

        $_SESSION['remember_login'] = $isRemember;

        /* REDIRECT */

        header("Location: dashboard");
        exit;

    } catch (Throwable $ex) {

        error_log('Login Error: ' . $ex->getMessage());

        $error = $ex->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - <?php echo h($webName); ?></title>

<meta name="description" content="Login to your <?php echo h($webName); ?> account.">

<meta name="robots" content="noindex,follow">

<link rel="icon" href="<?php echo h($logo); ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<style>

/* ==========================================
   GLOBAL CSS
========================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 25px 12px;

    font-family: 'Inter', sans-serif;

    color: #173b32;

    background-color: #faf6eb;

    background-image:
        repeating-linear-gradient(
            to bottom,
            transparent 0px,
            transparent 37px,
            rgba(191,163,119,.20) 38px,
            transparent 39px
        );
}

/* ==========================================
   LOGIN CARD
========================================== */

.login-card {

    width: 100%;

    max-width: 460px;

    background: rgba(255,255,252,.96);

    border: 2px dashed #d98b18;

    border-radius: 13px;

    padding: 35px 38px 28px;

    box-shadow: 0 12px 35px rgba(66,51,25,.08);

    position: relative;

    animation: cardShow .6s ease;

}

@keyframes cardShow {

    from {
        opacity: 0;
        transform: translateY(18px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}

/* ==========================================
   LOGO SECTION
========================================== */

.logo-section {

    text-align: center;

    margin-bottom: 15px;

}

.shield-icon {

    width: 54px;

    height: 54px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 12px;

    background: #153b32;

    color: #e7b735;

    border-radius: 50%;

    font-size: 23px;

    box-shadow: 0 7px 18px rgba(21,59,50,.15);

}

.logo-image {

    max-width: 175px;

    max-height: 65px;

    object-fit: contain;

    display: block;

    margin: 0 auto 8px;

}

.logo-text {

    color: #082a64;

    font-size: 24px;

    font-weight: 800;

    letter-spacing: -1px;

    margin-bottom: 8px;

    text-transform: uppercase;

}

/* ==========================================
   WELCOME HEADING
========================================== */

.welcome-title {

    text-align: center;

    font-family: 'Playfair Display', serif;

    color: #133b32;

    font-size: 25px;

    font-weight: 700;

    margin-bottom: 5px;

}

.welcome-title span {

    color: #b77a19;

}

.welcome-subtitle {

    text-align: center;

    font-size: 12px;

    color: #818080;

    margin-bottom: 28px;

}

/* ==========================================
   ERROR
========================================== */

.error-message {

    background: #fff1ed;

    border: 1px solid #efc3b5;

    color: #a6402c;

    padding: 12px 13px;

    border-radius: 7px;

    font-size: 12px;

    margin-bottom: 20px;

    line-height: 1.5;

}

.error-message i {

    margin-right: 6px;

}

/* ==========================================
   FORM FIELDS
========================================== */

.form-group {

    margin-bottom: 24px;

}

.form-group label {

    display: block;

    color: #17251f;

    font-size: 12px;

    font-weight: 700;

    margin-bottom: 8px;

}

.input-box {

    display: flex;

    align-items: center;

    height: 46px;

    border: 1px solid #e9d5b6;

    border-radius: 7px;

    background: #faf5eb;

    padding: 0 13px;

    transition: .25s;

}

.input-box:focus-within {

    border-color: #b98020;

    box-shadow: 0 0 0 3px rgba(185,128,32,.09);

    background: #fffdf7;

}

.input-icon {

    color: #9a876b;

    font-size: 14px;

    width: 20px;

    flex-shrink: 0;

}

/* INPUT */

.input-box input {

    width: 100%;

    min-width: 0;

    height: 100%;

    border: none;

    outline: none;

    background: transparent;

    color: #25382e;

    font-family: 'Inter',sans-serif;

    font-size: 13px;

    padding: 0 8px;

}

.input-box input::placeholder {

    color: #98918a;

}

/* PASSWORD BUTTON */

.password-toggle {

    border: none;

    background: transparent;

    color: #958d81;

    font-size: 15px;

    cursor: pointer;

    padding: 5px;

    flex-shrink: 0;

}

.password-toggle:hover {

    color: #153b32;

}

/* ==========================================
   REMEMBER / FORGOT
========================================== */

.form-options {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    margin: 2px 0 28px;

}

.remember {

    display: flex;

    align-items: center;

    gap: 9px;

    font-size: 11px;

    color: #77716b;

    cursor: pointer;

}

.remember input {

    width: 18px;

    height: 18px;

    accent-color: #153b32;

    cursor: pointer;

}

.forgot-link {

    color: #a96912;

    text-decoration: none;

    font-size: 11px;

    font-weight: 700;

}

.forgot-link:hover {

    text-decoration: underline;

}

/* ==========================================
   SIGN IN BUTTON
========================================== */

.signin-btn {

    width: 100%;

    height: 50px;

    border: none;

    border-radius: 7px;

    background: #153b32;

    color: #ffc33b;

    font-size: 14px;

    font-family: 'Inter',sans-serif;

    font-weight: 800;

    cursor: pointer;

    box-shadow: 0 8px 20px rgba(21,59,50,.13);

    transition: .25s;

}

.signin-btn:hover {

    background: #0d2d26;

    transform: translateY(-2px);

    box-shadow: 0 10px 23px rgba(21,59,50,.2);

}

.signin-btn:active {

    transform: scale(.99);

}

/* ==========================================
   DIVIDER
========================================== */

.divider {

    display: flex;

    align-items: center;

    gap: 12px;

    margin: 23px 0 25px;

    color: #a27b43;

    font-size: 9px;

    letter-spacing: 2px;

    justify-content: center;

}

.divider:before,
.divider:after {

    content: "";

    height: 1px;

    flex: 1;

    border-top: 1px dashed #e7d3b5;

}

/* ==========================================
   REGISTER LINK
========================================== */

.signup-text {

    text-align: center;

    color: #77716b;

    font-size: 11px;

    margin-bottom: 25px;

}

.signup-text a {

    color: #a96912;

    font-weight: 800;

    text-decoration: none;

}

.signup-text a:hover {

    text-decoration: underline;

}

/* ==========================================
   TRUST BADGES
========================================== */

.trust-badges {

    display: flex;

    justify-content: center;

    align-items: center;

    flex-wrap: wrap;

    gap: 8px;

    margin-bottom: 16px;

}

.trust-badge {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    border: 1px solid #ead8bb;

    background: #fcf7ec;

    padding: 7px 11px;

    border-radius: 30px;

    color: #796344;

    font-size: 9px;

    white-space: nowrap;

}

.trust-badge i {

    color: #9db000;

    font-size: 11px;

}

/* ==========================================
   SECURITY FOOTER
========================================== */

.security-text {

    text-align: center;

    color: #858078;

    font-size: 10px;

    margin-top: 14px;

}

.security-text i {

    color: #09a878;

    margin-right: 5px;

}

/* ==========================================
   MOBILE RESPONSIVE
========================================== */

@media(max-width:480px) {

    body {

        padding: 12px 10px;

    }

    .login-card {

        padding: 28px 22px 23px;

        border-radius: 11px;

    }

    .shield-icon {

        width: 50px;

        height: 50px;

        font-size: 21px;

    }

    .logo-image {

        max-width: 155px;

        max-height: 58px;

    }

    .logo-text {

        font-size: 21px;

    }

    .welcome-title {

        font-size: 23px;

    }

    .welcome-subtitle {

        font-size: 11px;

        margin-bottom: 25px;

    }

    .form-group {

        margin-bottom: 22px;

    }

    .input-box {

        height: 45px;

    }

    .form-options {

        margin-bottom: 25px;

    }

    .trust-badges {

        gap: 6px;

    }

    .trust-badge {

        padding: 7px 9px;

        font-size: 8px;

    }

}

@media(max-width:350px) {

    .login-card {

        padding: 23px 15px;

    }

    .welcome-title {

        font-size: 21px;

    }

}

</style>

</head>

<body>

<div class="login-card">


    <!-- LOGO -->

    <div class="logo-section">

        <div class="shield-icon">

            <i class="fa-solid fa-shield-halved"></i>

        </div>

        <?php if (!empty($logo)): ?>

            <img
                src="<?php echo h($logo); ?>"
                class="logo-image"
                alt="<?php echo h($webName); ?>"
            >

        <?php else: ?>

            <div class="logo-text">

                <?php echo h($webName); ?>

            </div>

        <?php endif; ?>

    </div>


    <!-- WELCOME -->

    <h1 class="welcome-title">

        Welcome to <span><?php echo h($webName); ?></span>

    </h1>

    <p class="welcome-subtitle">

        Sign in to your merchant dashboard

    </p>


    <!-- ERROR -->

    <?php if ($error): ?>

        <div class="error-message">

            <i class="fa-solid fa-circle-exclamation"></i>

            <?php echo h($error); ?>

        </div>

    <?php endif; ?>


    <!-- LOGIN FORM -->

    <form method="POST" action="" autocomplete="on">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo h($_SESSION['login_csrf']); ?>"
        >


        <!-- MOBILE / USERNAME -->

        <div class="form-group">

            <label for="mobile_no">

                Mobile Number / User ID

            </label>

            <div class="input-box">

                <i class="fa-solid fa-user input-icon"></i>

                <input
                    type="text"
                    name="mobile_no"
                    id="mobile_no"
                    placeholder="Enter Mobile Number or User ID"
                    maxlength="150"
                    autocomplete="username"
                    value="<?php echo h($_POST['mobile_no'] ?? ''); ?>"
                    required
                >

            </div>

        </div>


        <!-- PASSWORD -->

        <div class="form-group">

            <label for="passwordInput">

                Password

            </label>

            <div class="input-box">

                <i class="fa-solid fa-lock input-icon"></i>

                <input
                    type="password"
                    name="password"
                    id="passwordInput"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    id="togglePassword"
                    aria-label="Show password"
                >

                    <i class="fa-regular fa-eye" id="eyeIcon"></i>

                </button>

            </div>

        </div>


        <!-- REMEMBER / FORGOT -->

        <div class="form-options">

            <label class="remember">

                <input
                    type="checkbox"
                    name="remember_me"
                    value="1"
                    <?php echo isset($_POST['remember_me']) ? 'checked' : ''; ?>
                >

                Remember me

            </label>


            <a href="recoverPassword" class="forgot-link">

                Forgot password?

            </a>

        </div>


        <!-- LOGIN BUTTON -->

        <button
            type="submit"
            name="login_user"
            class="signin-btn"
        >

            Sign In

        </button>

    </form>


    <!-- DIVIDER -->

    <div class="divider">

        NEW HERE?

    </div>


    <!-- REGISTER -->

    <div class="signup-text">

        Don't have an account?

        <a href="register">

            Create Account

        </a>

    </div>


    <!-- TRUST BADGES -->

    <div class="trust-badges">

        <div class="trust-badge">

            <i class="fa-solid fa-bolt"></i>

            Instant Setup

        </div>


        <div class="trust-badge">

            <i class="fa-solid fa-shield-halved"></i>

            Secure Login

        </div>


        <div class="trust-badge">

            <i class="fa-regular fa-clock"></i>

            24/7 Support

        </div>

    </div>


    <!-- SECURITY -->

    <div class="security-text">

        <i class="fa-solid fa-lock"></i>

        Secure Login Connection

    </div>


</div>


<script>

/* ==========================================
   SHOW / HIDE PASSWORD
========================================== */

const passwordInput = document.getElementById('passwordInput');

const togglePassword = document.getElementById('togglePassword');

const eyeIcon = document.getElementById('eyeIcon');

togglePassword.addEventListener('click', function() {

    const hidden = passwordInput.type === 'password';

    passwordInput.type = hidden ? 'text' : 'password';

    eyeIcon.classList.toggle('fa-eye');

    eyeIcon.classList.toggle('fa-eye-slash');

    togglePassword.setAttribute(
        'aria-label',
        hidden ? 'Hide password' : 'Show password'
    );

});

</script>

</body>
</html>
