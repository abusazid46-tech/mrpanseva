
<?php
session_start();
require_once('includes/config.php');

date_default_timezone_set('Asia/Kolkata');

$success = false;
$error = '';
$registered = [];

$webName = $webdata['webname'] ?? 'BABY PAN SERVICE';
$logo = $webdata['weblogo'] ?? '';
$siteShort = $site_short ?? 'BABY';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$states = [
    '1'=>'ANDAMAN AND NICOBAR ISLANDS',
    '2'=>'ANDHRA PRADESH',
    '3'=>'ARUNACHAL PRADESH',
    '4'=>'ASSAM',
    '5'=>'BIHAR',
    '6'=>'CHANDIGARH',
    '33'=>'CHHATTISGARH',
    '7'=>'DADRA AND NAGAR HAVELI',
    '8'=>'DAMAN AND DIU',
    '9'=>'DELHI',
    '10'=>'GOA',
    '11'=>'GUJARAT',
    '12'=>'HARYANA',
    '13'=>'HIMACHAL PRADESH',
    '14'=>'JAMMU AND KASHMIR',
    '35'=>'JHARKHAND',
    '15'=>'KARNATAKA',
    '16'=>'KERALA',
    '17'=>'LAKSHADWEEP',
    '18'=>'MADHYA PRADESH',
    '19'=>'MAHARASHTRA',
    '20'=>'MANIPUR',
    '21'=>'MEGHALAYA',
    '22'=>'MIZORAM',
    '23'=>'NAGALAND',
    '24'=>'ODISHA',
    '99'=>'OTHER',
    '25'=>'PONDICHERRY',
    '26'=>'PUNJAB',
    '27'=>'RAJASTHAN',
    '28'=>'SIKKIM',
    '29'=>'TAMILNADU',
    '36'=>'TELANGANA',
    '30'=>'TRIPURA',
    '31'=>'UTTAR PRADESH',
    '34'=>'UTTARAKHAND',
    '32'=>'WEST BENGAL'
];

$panType = strtoupper($mw_data['pantype'] ?? '');

$showPaam = (
    $panType === 'NSDL PAAM SERVICES' ||
    $panType === 'BOTH SERVICE ACTIVE'
);

$showEkyc = (
    $panType === 'NSDL E-KYC SERVICE' ||
    $panType === 'BOTH SERVICE ACTIVE'
);

$charges = [
    'retailer' => [
        'id' => (float)($webdata['retailer'] ?? 0),
        'paam' => (float)($webdata['r_pnsdl'] ?? 0),
        'ekyc' => (float)($webdata['r_pnsdlekyc'] ?? 0)
    ],
    'distributor' => [
        'id' => (float)($webdata['distributor'] ?? 0),
        'paam' => (float)($webdata['d_pnsdl'] ?? 0),
        'ekyc' => (float)($webdata['d_pnsdlekyc'] ?? 0)
    ],
    'supdistributor' => [
        'id' => (float)($webdata['supperdistributor'] ?? 0),
        'paam' => (float)($webdata['sd_pnsdl'] ?? 0),
        'ekyc' => (float)($webdata['sd_pnsdlekyc'] ?? 0)
    ]
];

if (empty($_SESSION['register_csrf'])) {
    $_SESSION['register_csrf'] = bin2hex(random_bytes(32));
}

/* =====================================
   REGISTRATION PROCESS
===================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {

    try {

        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['register_csrf'], $_POST['csrf_token'])
        ) {
            throw new Exception('Session expired. Please refresh the page.');
        }

        $owner_name = trim($_POST['owner_name'] ?? '');
        $shop_name = trim($_POST['shop_name'] ?? '');
        $mobile_no = trim($_POST['mobile_no'] ?? '');
        $email_id = trim($_POST['email_id'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $pin_code = trim($_POST['pin_code'] ?? '');
        $uid_no = trim($_POST['uid_no'] ?? '');
        $pan_no = strtoupper(trim($_POST['pan_no'] ?? ''));
        $usertype = trim($_POST['usertype'] ?? '');

        if ($owner_name === '' || mb_strlen($owner_name) > 100) {
            throw new Exception('Please enter your full name.');
        }

        if ($shop_name === '' || mb_strlen($shop_name) > 150) {
            throw new Exception('Please enter your shop name.');
        }

        if (!preg_match('/^[0-9]{10}$/', $mobile_no)) {
            throw new Exception('Please enter a valid 10 digit mobile number.');
        }

        if (!filter_var($email_id, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }

        if (!isset($states[$state])) {
            throw new Exception('Please select your state.');
        }

        if ($address === '') {
            throw new Exception('Please enter your full address.');
        }

        if (!preg_match('/^[0-9]{6}$/', $pin_code)) {
            throw new Exception('Please enter a valid PIN code.');
        }

        if (!preg_match('/^[0-9]{12}$/', $uid_no)) {
            throw new Exception('Please enter a valid 12 digit Aadhaar number.');
        }

        if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan_no)) {
            throw new Exception('Please enter a valid PAN number.');
        }

        if (!isset($charges[$usertype])) {
            throw new Exception('Please select an account type.');
        }

        // Duplicate check
        $check = $conn->prepare(
            "SELECT id FROM loginusers
             WHERE mobile_no = ? OR email_id = ?
             LIMIT 1"
        );

        $check->execute([$mobile_no, $email_id]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            throw new Exception('Mobile number or Email already registered.');
        }

        // Generate User ID
        $username = $siteShort . $mobile_no;

        // Existing system password compatibility
        $initialPassword = $username;
        $passwordHash = password_hash($initialPassword, PASSWORD_DEFAULT);

        // Account registration amount
        $amount = $charges[$usertype]['id'];

        if ($amount < 0) {
            throw new Exception('Invalid registration amount.');
        }

        // Service charges
        switch ($usertype) {

            case 'retailer':
                $p_nsdl = $webdata['r_pnsdl'] ?? 107;
                $e_nsdl = $webdata['r_ensdl'] ?? 72;
                $pnsdlekyc = $webdata['r_pnsdlekyc'] ?? 107;
                $ensdlekyc = $webdata['r_ensdlekyc'] ?? 72;
                break;

            case 'distributor':
                $p_nsdl = $webdata['d_pnsdl'] ?? 107;
                $e_nsdl = $webdata['d_ensdl'] ?? 72;
                $pnsdlekyc = $webdata['d_pnsdlekyc'] ?? 107;
                $ensdlekyc = $webdata['d_ensdlekyc'] ?? 72;
                break;

            case 'supdistributor':
                $p_nsdl = $webdata['sd_pnsdl'] ?? 107;
                $e_nsdl = $webdata['sd_ensdl'] ?? 72;
                $pnsdlekyc = $webdata['sd_pnsdlekyc'] ?? 107;
                $ensdlekyc = $webdata['sd_ensdlekyc'] ?? 72;
                break;
        }

        // Registration creator
        $createby = '';

        $creator = $conn->prepare(
            "SELECT username FROM loginusers WHERE id = ? LIMIT 1"
        );

        $creator->execute([$webdata['users'] ?? 0]);
        $creatorData = $creator->fetch(PDO::FETCH_ASSOC);

        if ($creatorData) {
            $createby = $creatorData['username'];
        }

        $status = ($amount == 0) ? 'approved' : 'paywait';
        $balance = '0';
        $web_url = $webdata['weburl'] ?? '';

        // Database transaction
        $conn->beginTransaction();

        $insert = $conn->prepare("
            INSERT INTO loginusers (
                web_url,
                username,
                password,
                owner_name,
                shop_name,
                mobile_no,
                email_id,
                pan_no,
                uid_no,
                address,
                state,
                pin_code,
                usertype,
                createby,
                p_nsdl,
                e_nsdl,
                pnsdlekyc,
                ensdlekyc,
                date_time,
                status,
                balance
            )
            VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $insert->execute([
            $web_url,
            $username,
            $passwordHash,
            $owner_name,
            $shop_name,
            $mobile_no,
            $email_id,
            $pan_no,
            $uid_no,
            $address,
            $state,
            $pin_code,
            $usertype,
            $createby,
            $p_nsdl,
            $e_nsdl,
            $pnsdlekyc,
            $ensdlekyc,
            date('Y-m-d H:i:s'),
            $status,
            $balance
        ]);

        $conn->commit();

        $success = true;

        $registered = [
            'username' => $username,
            'password' => $initialPassword,
            'name' => $owner_name,
            'type' => ucfirst($usertype),
            'status' => $status
        ];

        $_SESSION['register_csrf'] = bin2hex(random_bytes(32));

    } catch (Throwable $ex) {

        if (isset($conn) && $conn->inTransaction()) {
            $conn->rollBack();
        }

        error_log('Registration Error: ' . $ex->getMessage());

        $error = $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo h($webName); ?> - Registration Form</title>

<meta name="description" content="<?php echo h($webdata['webnote'] ?? 'Registration Form'); ?>">
<meta name="keywords" content="<?php echo h($webdata['webtag'] ?? 'PAN Registration'); ?>">
<meta name="robots" content="index,follow">

<link rel="icon" href="<?php echo h($logo); ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* =====================================
   BABY PAN SERVICE REGISTRATION DESIGN
===================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #edf3fa;
    font-family: Arial, sans-serif;
    color: #222;
    padding: 20px 12px;
}

.page-wrapper {
    max-width: 950px;
    margin: auto;
    background: white;
    border: 2px solid #0877c9;
    position: relative;
}

/* HEADER */

.card-banner {
    position: relative;
    overflow: hidden;
    text-align: center;
    color: white;
    padding: 24px 15px 23px;
    background: linear-gradient(120deg,#0051a2,#087dc9);
    border-bottom: 2px solid #0877c9;
}

.card-banner:before,
.card-banner:after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 25px solid rgba(255,255,255,.055);
    transform: rotate(45deg);
}

.card-banner:before {
    left: -100px;
    top: -100px;
}

.card-banner:after {
    right: -100px;
    top: -100px;
}

.logo-area {
    position: relative;
    z-index: 2;
    margin-bottom: 10px;
}

.logo-area img {
    width: 66px;
    height: 66px;
    object-fit: contain;
    background: white;
    border-radius: 5px;
    padding: 5px;
}

.logo-fallback {
    width: 65px;
    height: 65px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: white;
    color: #0066b5;
    border-radius: 5px;
    font-size: 27px;
}

.brand-title {
    position: relative;
    z-index: 2;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 7px;
    text-transform: uppercase;
}

.card-banner h1 {
    position: relative;
    z-index: 2;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.card-banner p {
    position: relative;
    z-index: 2;
    font-size: 11px;
    margin-top: 8px;
    color: #e1efff;
    letter-spacing: 1px;
}

/* FORM CONTENT */

.form-content {
    padding: 25px;
}

.section-title {
    color: #006bb9;
    text-align: center;
    font-size: 19px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 3px 0 22px;
    padding-bottom: 14px;
    border-bottom: 1px solid #83b8e9;
}

.section-title i {
    display: none;
}

/* GRID */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    column-gap: 27px;
    row-gap: 15px;
    margin-bottom: 30px;
}

.field {
    display: grid;
    grid-template-columns: 105px minmax(0,1fr);
    align-items: center;
    gap: 8px;
    min-width: 0;
}

.field label {
    color: #3c3c3c;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    margin: 0;
}

.field label span {
    color: #e53935;
}

/* UNDERLINE INPUTS */

.input-box {
    display: flex;
    align-items: center;
    min-width: 0;
    height: 31px;
    border: none;
    border-bottom: 1px solid #929292;
    border-radius: 0;
    background: transparent;
    transition: .2s;
}

.input-box:focus-within {
    border-bottom: 2px solid #0877c9;
}

.input-box i {
    display: none;
}

.input-box input,
.input-box select {
    width: 100%;
    min-width: 0;
    height: 29px;
    border: none;
    outline: none;
    background: transparent;
    padding: 0 5px;
    font-family: Arial,sans-serif;
    font-size: 11px;
    color: #333;
}

.input-box input::placeholder {
    color: #a1a1a1;
    font-size: 10px;
}

.input-box select {
    cursor: pointer;
}

/* CHARGES */

.charge-box {
    border: none;
    border-bottom: 1px solid #929292;
    border-radius: 0;
    background: transparent;
    padding: 5px 0;
}

.charge-box label {
    font-size: 10px;
    color: #333;
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 5px;
}

.charge-value {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    color: #0066b5;
    font-size: 12px;
    font-weight: 700;
}

/* PAYMENT INFORMATION */

.payment-options {
    display: flex;
    align-items: center;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #929292;
}

.payment-options label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    font-weight: 500;
    text-transform: none;
}

.payment-options input {
    accent-color: #0877c9;
}

/* BUTTON */

.register-btn {
    width: 100%;
    border: none;
    background: linear-gradient(110deg,#0056a5,#087dc9);
    color: white;
    padding: 15px;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    border-radius: 3px;
    transition: .2s;
}

.register-btn:hover {
    background: #004a91;
}

.register-btn i {
    margin-right: 7px;
}

/* LOGIN LINK */

.bottom-note {
    text-align: center;
    padding: 15px 0 0;
    font-size: 11px;
    color: #777;
}

.bottom-note a {
    color: #006bb9;
    font-weight: 700;
    text-decoration: none;
}

/* ERROR */

.alert-error {
    background: #fff1f1;
    color: #b32635;
    border: 1px solid #ffcaca;
    padding: 13px;
    font-size: 12px;
    margin-bottom: 20px;
    border-radius: 3px;
}

/* SUCCESS BOX */

.success-card {
    border: 1px solid #9bd8b2;
    background: #f2fff6;
    padding: 22px;
    margin-bottom: 20px;
}

.success-heading {
    text-align: center;
    color: #13864c;
    margin-bottom: 20px;
}

.success-heading i {
    font-size: 42px;
    margin-bottom: 10px;
}

.success-heading h2 {
    font-size: 22px;
    margin-bottom: 5px;
}

.success-heading p {
    font-size: 12px;
}

.credential-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    background: white;
    border: 1px solid #d5eadc;
    padding: 13px;
    margin-bottom: 10px;
}

.credential-info small {
    display: block;
    color: #777;
    font-size: 10px;
    margin-bottom: 5px;
}

.credential-info strong {
    font-size: 14px;
    color: #17452e;
    word-break: break-all;
}

.copy-btn {
    background: #e4f8ec;
    color: #13864c;
    border: none;
    padding: 9px 12px;
    cursor: pointer;
    border-radius: 3px;
    font-size: 11px;
    font-weight: 700;
}

.success-login {
    display: block;
    text-align: center;
    background: #13864c;
    color: white;
    text-decoration: none;
    padding: 13px;
    margin-top: 17px;
    font-size: 13px;
    font-weight: 800;
}

.password-warning {
    font-size: 11px;
    color: #856b35;
    margin-top: 12px;
    line-height: 1.6;
}

/* FOOTER */

.form-footer {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 10px;
    align-items: end;
    border-top: 1px solid #83b8e9;
    padding-top: 18px;
    margin-top: 20px;
    color: #555;
    font-size: 9px;
    line-height: 1.6;
}

.footer-center {
    border-left: 1px solid #777;
    padding-left: 12px;
}

.signature {
    text-align: center;
    border-bottom: 1px solid #888;
    padding-bottom: 5px;
    margin-bottom: 5px;
}

/* MOBILE RESPONSIVE */

@media(max-width:650px) {

    body {
        padding: 6px;
    }

    .page-wrapper {
        width: 100%;
    }

    .card-banner {
        padding: 22px 10px;
    }

    .logo-area img,
    .logo-fallback {
        width: 53px;
        height: 53px;
    }

    .brand-title {
        font-size: 11px;
    }

    .card-banner h1 {
        font-size: 21px;
    }

    .card-banner p {
        font-size: 9px;
    }

    .form-content {
        padding: 13px;
    }

    .section-title {
        font-size: 15px;
        margin-bottom: 17px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 13px;
        margin-bottom: 25px;
    }

    .field {
        grid-template-columns: 105px minmax(0,1fr);
        gap: 5px;
    }

    .field label {
        font-size: 9px;
    }

    .input-box input,
    .input-box select {
        font-size: 11px;
    }

    .form-footer {
        grid-template-columns: 1fr 1fr;
    }

    .form-footer .footer-sign {
        grid-column: 1 / -1;
        max-width: 180px;
        width: 100%;
        justify-self: end;
    }

    .payment-options {
        justify-content: space-between;
    }

    .payment-options label {
        font-size: 9px;
    }
}

</style>
</head>

<body>

<div class="page-wrapper">

    <!-- BLUE HEADER -->

    <div class="card-banner">

        <div class="logo-area">

            <?php if (!empty($logo)): ?>

                <img src="<?php echo h($logo); ?>" alt="Company Logo">

            <?php else: ?>

                <div class="logo-fallback">
                    <i class="fa fa-id-card"></i>
                </div>

            <?php endif; ?>

        </div>

        <div class="brand-title">
            <?php echo h($webName); ?>
        </div>

        <h1>REGISTRATION FORM</h1>

        <p>CREATE YOUR ACCOUNT - DIGITAL PAN SERVICE</p>

    </div>


    <div class="form-content">

        <?php if ($error): ?>

            <div class="alert-error">
                <i class="fa fa-exclamation-circle"></i>
                <?php echo h($error); ?>
            </div>

        <?php endif; ?>


        <?php if ($success): ?>

            <!-- REGISTRATION SUCCESS BOX -->

            <div class="success-card">

                <div class="success-heading">

                    <i class="fa fa-check-circle"></i>

                    <h2>Registration Successful!</h2>

                    <p>Your account has been created successfully.</p>

                </div>

                <div class="credential-row">

                    <div class="credential-info">
                        <small>YOUR USER ID</small>
                        <strong id="userID"><?php echo h($registered['username']); ?></strong>
                    </div>

                    <button type="button" class="copy-btn"
                    onclick="copyValue('userID',this)">
                        <i class="fa fa-copy"></i> COPY
                    </button>

                </div>

                <div class="credential-row">

                    <div class="credential-info">
                        <small>YOUR PASSWORD</small>
                        <strong id="userPassword"><?php echo h($registered['password']); ?></strong>
                    </div>

                    <button type="button" class="copy-btn"
                    onclick="copyValue('userPassword',this)">
                        <i class="fa fa-copy"></i> COPY
                    </button>

                </div>

                <div class="credential-row">
                    <div class="credential-info">
                        <small>ACCOUNT TYPE</small>
                        <strong><?php echo h($registered['type']); ?></strong>
                    </div>
                </div>

                <div class="credential-row">
                    <div class="credential-info">
                        <small>ACCOUNT STATUS</small>
                        <strong><?php echo h(strtoupper($registered['status'])); ?></strong>
                    </div>
                </div>

                <div class="password-warning">
                    <i class="fa fa-shield-alt"></i>
                    Keep your login details safe. Change your password after your first login.
                </div>

                <a href="login" class="success-login">
                    <i class="fa fa-sign-in-alt"></i>
                    LOGIN TO YOUR ACCOUNT
                </a>

            </div>

        <?php else: ?>


        <!-- REGISTRATION FORM -->

        <form action="" method="POST" autocomplete="off">

            <input type="hidden" name="csrf_token"
            value="<?php echo h($_SESSION['register_csrf']); ?>">


            <!-- PERSONAL INFORMATION -->

            <div class="section-title">
                PERSONAL INFORMATION
            </div>

            <div class="form-grid">

                <div class="field">

                    <label>FULL NAME <span>*</span></label>

                    <div class="input-box">
                        <input type="text"
                        name="owner_name"
                        placeholder="Enter Full Name"
                        maxlength="100"
                        required>
                    </div>

                </div>


                <div class="field">

                    <label>PAN NUMBER <span>*</span></label>

                    <div class="input-box">
                        <input type="text"
                        name="pan_no"
                        id="pan1"
                        placeholder="ABCDE1234F"
                        maxlength="10"
                        pattern="[A-Za-z]{5}[0-9]{4}[A-Za-z]{1}"
                        required>
                    </div>

                </div>


                <div class="field">

                    <label>AADHAAR NO <span>*</span></label>

                    <div class="input-box">
                        <input type="password"
                        name="uid_no"
                        placeholder="12 Digit Aadhaar Number"
                        maxlength="12"
                        pattern="[0-9]{12}"
                        autocomplete="new-password"
                        required>
                    </div>

                </div>


                <div class="field">

                    <label>SHOP NAME <span>*</span></label>

                    <div class="input-box">
                        <input type="text"
                        name="shop_name"
                        placeholder="Enter Shop Name"
                        maxlength="150"
                        required>
                    </div>

                </div>

            </div>


            <!-- CONTACT INFORMATION -->

            <div class="section-title">
                CONTACT INFORMATION
            </div>

            <div class="form-grid">

                <div class="field">

                    <label>ADDRESS <span>*</span></label>

                    <div class="input-box">
                        <input type="text"
                        name="address"
                        placeholder="Enter Full Address"
                        maxlength="500"
                        required>
                    </div>

                </div>


                <div class="field">

                    <label>STATE <span>*</span></label>

                    <div class="input-box">

                        <select name="state" required>

                            <option value="">Select State</option>

                            <?php foreach ($states as $key => $stateName): ?>

                                <option value="<?php echo h($key); ?>">
                                    <?php echo h($stateName); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>


                <div class="field">

                    <label>PIN CODE <span>*</span></label>

                    <div class="input-box">
                        <input type="text"
                        name="pin_code"
                        placeholder="6 Digit PIN Code"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        required>
                    </div>

                </div>


                <div class="field">

                    <label>MOBILE <span>*</span></label>

                    <div class="input-box">
                        <input type="tel"
                        name="mobile_no"
                        placeholder="10 Digit Mobile Number"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        required>
                    </div>

                </div>


                <div class="field">

                    <label>EMAIL <span>*</span></label>

                    <div class="input-box">
                        <input type="email"
                        name="email_id"
                        placeholder="Enter Email Address"
                        maxlength="150"
                        required>
                    </div>

                </div>

            </div>


            <!-- SERVICE INFORMATION -->

            <div class="section-title">
                SERVICE INFORMATION
            </div>

            <div class="form-grid">

                <div class="field">

                    <label>ACCOUNT TYPE <span>*</span></label>

                    <div class="input-box">

                        <select name="usertype"
                        id="usertype"
                        onchange="updateCharges(this.value)"
                        required>

                            <option value="">Select Account Type</option>

                            <option value="retailer">Retailer</option>

                            <option value="distributor">Distributor</option>

                            <option value="supdistributor">Super Distributor</option>

                        </select>

                    </div>

                </div>


                <div class="field charge-box">

                    <label>ID REGISTRATION CHARGE</label>

                    <input type="text"
                    id="charges"
                    class="charge-value"
                    value="Select Account Type"
                    readonly>

                </div>


                <?php if ($showPaam): ?>

                <div class="field charge-box">

                    <label>NSDL PAAM COST PER PAN</label>

                    <input type="text"
                    id="paamcharge"
                    class="charge-value"
                    value="Select Account Type"
                    readonly>

                </div>

                <?php endif; ?>


                <?php if ($showEkyc): ?>

                <div class="field charge-box">

                    <label>EKYC COST PER PAN</label>

                    <input type="text"
                    id="ekyccharge"
                    class="charge-value"
                    value="Select Account Type"
                    readonly>

                </div>

                <?php endif; ?>

            </div>


            <!-- PAYMENT DETAILS -->

            <div class="section-title">
                REGISTRATION DETAILS
            </div>

            <div class="form-grid">

                <div class="field">

                    <label>SERVICE NAME</label>

                    <div class="input-box">
                        <input type="text"
                        value="<?php echo h($webName); ?>"
                        readonly>
                    </div>

                </div>

                <div class="field">

                    <label>ACCOUNT STATUS</label>

                    <div class="input-box">
                        <input type="text"
                        value="Subject to registration charges"
                        readonly>
                    </div>

                </div>

            </div>


            <!-- REGISTER BUTTON -->

            <button type="submit"
            name="register"
            class="register-btn">

                <i class="fa fa-user-plus"></i>
                SUBMIT REGISTRATION FORM

            </button>


            <div class="bottom-note">

                Already have an account?

                <a href="login">LOGIN HERE</a>

                <br><br>

                © <?php echo date('Y'); ?>
                <?php echo h($webName); ?>.
                All Rights Reserved.

            </div>


            <!-- FORM FOOTER -->

            <div class="form-footer">

                <div>
                    <?php echo h($webName); ?><br>
                    Digital PAN Service Portal<br>
                    Registration Support
                </div>

                <div class="footer-center">
                    Registration Form<br>
                    Date: <?php echo date('d-m-Y'); ?><br>
                    India
                </div>

                <div class="footer-sign">
                    <div class="signature"></div>
                    Applicant Signature
                </div>

            </div>

        </form>

        <?php endif; ?>

    </div>

</div>


<script>

/* =====================================
   ACCOUNT CHARGES AUTOMATIC
===================================== */

const accountCharges = <?php
echo json_encode(
    $charges,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
?>;

function updateCharges(type) {

    const id = document.getElementById('charges');

    const paam = document.getElementById('paamcharge');

    const ekyc = document.getElementById('ekyccharge');

    if (!accountCharges[type]) {

        id.value = 'Select Account Type';

        if (paam) paam.value = 'Select Account Type';

        if (ekyc) ekyc.value = 'Select Account Type';

        return;
    }

    const data = accountCharges[type];

    id.value = 'Rs. ' + data.id;

    if (paam) {
        paam.value = 'Rs. ' + data.paam;
    }

    if (ekyc) {
        ekyc.value = 'Rs. ' + data.ekyc;
    }
}


/* PAN AUTO CAPITAL */

document.getElementById('pan1')?.addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});


/* COPY USER ID AND PASSWORD */

function copyValue(elementID, button) {

    const value = document.getElementById(elementID).innerText;

    if (navigator.clipboard && window.isSecureContext) {

        navigator.clipboard.writeText(value).then(function() {

            button.innerHTML = '<i class="fa fa-check"></i> COPIED';

        }).catch(function() {

            fallbackCopy(value, button);

        });

    } else {

        fallbackCopy(value, button);

    }
}


function fallbackCopy(value, button) {

    const temp = document.createElement('textarea');

    temp.value = value;

    document.body.appendChild(temp);

    temp.select();

    try {

        document.execCommand('copy');

        button.innerHTML = '<i class="fa fa-check"></i> COPIED';

    } catch (error) {

        alert('Please copy manually: ' + value);

    }

    temp.remove();
}

</script>

</body>
</html>
