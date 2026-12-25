<?php
session_start();
include('../includes/config.php');

if (isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

$alert_script = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = mysqli_real_escape_string($ak47_conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    // FIX: Fixed the broken quotes and spacing in the SQL query
    $fetch = mysqli_query(
        $ak47_conn, 
        "SELECT * FROM users 
         WHERE phone='$username' 
         OR email='$username' 
         OR name='$username' 
         LIMIT 1"
    );

    if ($fetch && mysqli_num_rows($fetch) > 0) {

        $userData = mysqli_fetch_assoc($fetch);

        if ($userData['status'] == 1) {

            if (
                password_verify($password, $userData['password']) || 
                $password === $userData['password']
            ) {

                session_regenerate_id(true);
                $new_token = bin2hex(random_bytes(16));

                mysqli_query(
                    $ak47_conn, 
                    "UPDATE users 
                     SET reset_token='$new_token' 
                     WHERE id='".$userData['id']."'"
                );

                $_SESSION['id']    = $userData['id'];
                $_SESSION['name']  = $userData['name'];
                $_SESSION['phone'] = $userData['phone'];
                $_SESSION['token'] = $new_token;

                // FIX: Native SweetAlert script structure (Pure JS format)
                $alert_script = "
                
                
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Successful',
                        text: 'Welcome " . htmlspecialchars($userData['name']) . "',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                    
                    confetti({
                        particleCount: 150,
                        spread: 80,
                        origin: { y: 0.6 }
                    });
                ";

            } else {
                $alert_script = "Swal.fire({ icon: 'error', title: 'Incorrect Password' });";
            }

        } else {
            $alert_script = "Swal.fire({ icon: 'warning', title: 'Account Inactive' });";
        }

    } else {
        $alert_script = "Swal.fire({ icon: 'error', title: 'User Not Registered' });";
    }
}
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Secure Access | <?php echo web('webname'); ?></title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script disable-devtool-auto src="https://cdn.jsdelivr.net/npm/disable-devtool@latest"></script>
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-hover: #3730a3;
            --bg-gradient: linear-gradient(135deg, #f8faff 0%, #e0e7ff 100%);
            --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            --input-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .auth-container {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            width: 100%;
            max-width: 1000px;
            display: flex;
            overflow: hidden;
            min-height: 600px;
        }

        /* Side Illustration Section */
        .auth-side {
            background: var(--primary-color);
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png'), 
                              linear-gradient(225deg, #4361ee 0%, #7209b7 100%);
            padding: 60px;
            width: 45%;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .auth-side h2 { font-weight: 800; font-size: 2.5rem; letter-spacing: -1px; }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 15px;
            backdrop-filter: blur(5px);
        }

        /* Form Section */
        .auth-form-area {
            padding: 60px;
            width: 55%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .brand-logo-sq {
            width: 45px;
            height: 45px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .brand-name {
            font-weight: 800;
            font-size: 1.5rem;
            color: #1e293b;
            margin: 0;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 10;
        }

        .form-control {
            height: 55px;
            padding-left: 45px;
            border-radius: 14px;
            border: 2px solid #f1f5f9;
            background: var(--input-bg);
            font-weight: 500;
            transition: all 0.3s;
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        .btn-login {
            height: 55px;
            background: var(--primary-color);
            border: none;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
        }

        .btn-login:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .pass-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            z-index: 10;
            border: none;
            background: none;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {
            .auth-side { display: none; }
            .auth-form-area { width: 100%; padding: 40px 30px; }
            .auth-container { max-width: 450px; border-radius: 30px; }
        }

        @media (max-width: 576px) {
            body { background: #fff; padding: 0; }
            .auth-container { border-radius: 0; box-shadow: none; height: 100vh; }
            .auth-form-area { justify-content: flex-start; padding-top: 60px; }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- Side Content -->
        <div class="auth-side">
            <div>
                <h2><?php echo web('webname'); ?></h2>
                <p class="opacity-75 mt-2">Leading Digital Service & Printing Portal in India.</p>
                
                <div class="mt-5">
                    <div class="feature-item">
                        <i class="fas fa-bolt fa-lg text-warning"></i>
                        <span><strong>Instant Processing</strong><br><small>One-click HD PDF downloads</small></span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-halved fa-lg text-info"></i>
                        <span><strong>Military Grade Security</strong><br><small>Your data is always encrypted</small></span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-headset fa-lg text-success"></i>
                        <span><strong>Live Support</strong><br><small>Dedicated VLE support team</small></span>
                    </div>
                </div>
            </div>
            
            <div class="footer-note">
                <small class="opacity-50">© 2026 <?php echo web('webname'); ?> Portal. All rights reserved.</small>
            </div>
        </div>

        <!-- Login Form Area -->
        <div class="auth-form-area">
            <div class="brand-wrapper">
                <div class="brand-logo-sq"><i class="fas fa-print"></i></div>
                <h1 class="brand-name">Secure Login</h1>
            </div>

            <p class="text-muted mb-4">Please enter your credentials to access your dashboard.</p>

            <form method="POST" id="loginForm">
                <div class="mb-3">
                    <label class="form-label">Email or Username</label>
                    <div class="input-group-custom">
                        <i class="fas fa-envelope"></i>
                        <input type="text" name="username" class="form-control" placeholder="example@mail.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label">Password</label>
                       
                    </div>
                    <div class="input-group-custom">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="passInput" class="form-control" placeholder="••••••••" required>
                        <button type="button" class="pass-toggle" onclick="togglePass()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label text-muted small" for="remember">Keep me logged in</label>
                </div>

                <button type="submit" name="submit" class="btn btn-login" id="submitBtn">
                    <span>Sign In to Portal</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <div class="mt-5 text-center">
                <p class="text-muted">Don't have an account?</p>
                <a href="register.php" class="btn btn-outline-primary w-100 fw-bold py-3 border-2" style="border-radius: 14px;">
                    Create a New Account
                </a>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function togglePass() {
            const input = document.getElementById('passInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Form loading state
        document.getElementById('loginForm').onsubmit = function() {
            const btn = document.getElementById('submitBtn');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Signing in...';
            btn.disabled = true;
        };

        // Backend Alerts
        <?php if (!empty($alert_script)) { echo $alert_script; } ?>
    </script>
</body>
</html>