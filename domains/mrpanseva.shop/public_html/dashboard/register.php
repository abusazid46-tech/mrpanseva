<?php
include('../includes/config.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$alert_script = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name             = mysqli_real_escape_string($ak47_conn, $_POST['name'] ?? '');
    $shop             = mysqli_real_escape_string($ak47_conn, $_POST['shop_name'] ?? '');
    $email            = mysqli_real_escape_string($ak47_conn, $_POST['email'] ?? '');
    $phone            = mysqli_real_escape_string($ak47_conn, $_POST['phone'] ?? '');
    $usertype         = mysqli_real_escape_string($ak47_conn, $_POST['user_type'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($shop) || empty($email) || empty($phone) || empty($password) || empty($usertype)) {
        $alert_script = "Swal.fire('Error', 'All fields are required.', 'error');";
    } elseif ($password !== $confirm_password) {
        $alert_script = "Swal.fire('Error', 'Passwords do not match.', 'error');";
    } elseif (strlen($phone) !== 10) {
        $alert_script = "Swal.fire('Error', 'Invalid Mobile Number.', 'error');";
    } else {

        $check = mysqli_query($ak47_conn, "SELECT id FROM users WHERE phone='$phone' OR email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $alert_script = "Swal.fire('Exists', 'Email or Mobile already registered.', 'warning');";
        } else {
            $vpass = password_hash($password, PASSWORD_DEFAULT);
           
            $insert = mysqli_query($ak47_conn, "
                INSERT INTO users (name, shop, phone, email, password, type, status, balance) 
                VALUES ('$name', '$shop', '$phone', '$email', '$vpass', '$usertype', '1', '0')
            ");

            if (!$insert) {
                $err = mysqli_real_escape_string($ak47_conn, mysqli_error($ak47_conn));
                $alert_script = "Swal.fire('Database Error', '$err', 'error');";
            } else {
               // Success SweetAlert with Confetti
                $alert_script = "
                    confetti({ particleCount: 150, spread: 80, origin: { y: 0.6 } });
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration Successful!',
                        text: 'Welcome to " . web('webname') . ". Please login to continue.',
                        confirmButtonColor: '#4361ee'
                    }).then((result) => {
                         if (result.isConfirmed) { window.location.href = 'login.php'; }
                    });
                ";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Create Account | <?php echo web('webname'); ?></title>
    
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
            --input-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-container {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 1100px;
            display: flex;
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Side Info */
        .auth-side {
            background: var(--primary-color);
            background-image: linear-gradient(225deg, #4361ee 0%, #7209b7 100%);
            padding: 50px;
            width: 40%;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-side h2 { font-weight: 800; font-size: 2.2rem; margin-bottom: 20px; }

        .feature-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Form Area */
        .auth-form-area {
            padding: 50px;
            width: 60%;
        }

        .brand-logo-sq {
            width: 45px; height: 45px;
            background: var(--primary-color);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.5rem; margin-bottom: 20px;
        }

        .form-label {
            font-weight: 700; font-size: 0.8rem;
            color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;
        }

        .form-control, .form-select {
            height: 50px;
            border-radius: 12px;
            border: 2px solid #f1f5f9;
            background: var(--input-bg);
            padding-left: 15px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background: #fff; border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.08);
        }

        .btn-register {
            height: 55px; background: var(--primary-color); border: none;
            border-radius: 14px; color: white; font-weight: 700;
            transition: all 0.3s; width: 100%; margin-top: 10px;
        }

        .btn-register:hover {
            background: var(--primary-hover); transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        @media (max-width: 992px) {
            .auth-side { display: none; }
            .auth-form-area { width: 100%; padding: 40px 25px; }
            .auth-container { max-width: 500px; }
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- Side Illustration -->
        <div class="auth-side">
            <h2>Welcome to <?php echo web('webname'); ?></h2>
            <p class="opacity-75 mb-4">Start your digital service journey with India's #1 Print Portal.</p>
            
            <div class="feature-box">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-bolt text-warning fs-4"></i>
                    <div>
                        <h6 class="mb-0 fw-bold">Instant Activation</h6>
                        <small class="opacity-75">Get your ID within seconds</small>
                    </div>
                </div>
            </div>

            <div class="feature-box">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-headset text-info fs-4"></i>
                    <div>
                        <h6 class="mb-0 fw-bold">VLE Support</h6>
                        <small class="opacity-75">Dedicated support for your shop</small>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-top border-white border-opacity-10 text-center">
                <p class="mb-2">Already have an account?</p>
                <a href="login.php" class="btn btn-outline-light w-100 fw-bold rounded-pill">Sign In to Dashboard</a>
            </div>
        </div>

        <!-- Form Area -->
        <div class="auth-form-area">
            <div class="brand-logo-sq"><i class="fas fa-user-plus"></i></div>
            <h1 class="h3 fw-bold text-dark mb-1">Create Account</h1>
            <p class="text-muted mb-4 small">Enter your details to register your shop portal.</p>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Shop Name</label>
                        <input type="text" name="shop_name" class="form-control" placeholder="Shop/Center Name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="10 Digit No." maxlength="10" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">User Role</label>
                        <select class="form-select" name="user_type" required>
                            <option value="" disabled selected>Select Account Type</option>
                            <option value="Retailer">Retailer Account</option>
                            <option value="Distributor">Distributor Account</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-check mt-3 mb-4">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label text-muted small" for="terms">
                        I agree to the <a href="#" class="text-primary fw-bold text-decoration-none">Terms & Privacy Policy</a>.
                    </label>
                </div>

                <button type="submit" class="btn btn-register" id="regBtn">
                    Register & Start Printing <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="mt-4 text-center d-md-none">
                <p class="small text-muted">Joined us before? <a href="login.php" class="fw-bold text-primary">Login Now</a></p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    
    <script>
        document.getElementById('regBtn').onclick = function() {
            if(document.querySelector('form').checkValidity()) {
                this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Creating ID...';
            }
        };

        window.onload = function() {
            <?php if (!empty($alert_script)) { echo $alert_script; } ?>
        };
    </script>
</body>
</html>