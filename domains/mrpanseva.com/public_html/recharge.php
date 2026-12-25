<?php
session_start();
require_once('includes/config.php');

date_default_timezone_set('Asia/Kolkata');

/*
|--------------------------------------------------------------------------
| LOGIN CHECK
|--------------------------------------------------------------------------
*/

$userid = $_SESSION['username'] ?? ($_SESSION['user_id'] ?? null);

if (!$userid) {
    header("Location: login.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| USER DETAILS
|--------------------------------------------------------------------------
*/

$error = "";
$success = "";

$mobile = "";
$operator = "";
$circle = "";
$amount = "";
$recharge_type = "Prepaid";

$current_balance = 0;

try {

    $stmt = $conn->prepare("
        SELECT *
        FROM loginusers
        WHERE username = :username OR id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':username' => $userid,
        ':id'       => $userid
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        session_destroy();
        header("Location: login.php");
        exit();
    }

    $current_balance = (float)($user['balance'] ?? 0);

} catch (Exception $e) {

    $error = "User details load nahi ho paye.";

}


/*
|--------------------------------------------------------------------------
| OPERATORS
|--------------------------------------------------------------------------
*/

$operators = [
    "Jio"   => "Jio",
    "Airtel" => "Airtel",
    "Vi"    => "Vi",
    "BSNL"  => "BSNL",
    "MTNL"  => "MTNL"
];


/*
|--------------------------------------------------------------------------
| CIRCLES
|--------------------------------------------------------------------------
*/

$circles = [
    "Andhra Pradesh",
    "Assam",
    "Bihar & Jharkhand",
    "Delhi NCR",
    "Gujarat",
    "Haryana",
    "Himachal Pradesh",
    "Jammu & Kashmir",
    "Karnataka",
    "Kerala",
    "Kolkata",
    "Madhya Pradesh & Chhattisgarh",
    "Maharashtra & Goa",
    "Mumbai",
    "North East",
    "Odisha",
    "Punjab",
    "Rajasthan",
    "Tamil Nadu",
    "Telangana",
    "Uttar Pradesh East",
    "Uttar Pradesh West",
    "Uttarakhand",
    "West Bengal"
];


/*
|--------------------------------------------------------------------------
| FORM SUBMIT
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recharge_submit'])) {

    try {

        $mobile = trim($_POST['mobile'] ?? '');
        $recharge_type = trim($_POST['recharge_type'] ?? 'Prepaid');
        $operator = trim($_POST['operator'] ?? '');
        $circle = trim($_POST['circle'] ?? '');
        $amount = trim($_POST['amount'] ?? '');


        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
            throw new Exception("Please enter valid 10 digit mobile number.");
        }

        if (!in_array($recharge_type, ['Prepaid', 'Postpaid'], true)) {
            throw new Exception("Invalid recharge type.");
        }

        if (!isset($operators[$operator])) {
            throw new Exception("Please select operator.");
        }

        if (!in_array($circle, $circles, true)) {
            throw new Exception("Please select circle/state.");
        }

        if (!is_numeric($amount)) {
            throw new Exception("Please enter valid recharge amount.");
        }

        $amount = (float)$amount;

        if ($amount <= 0) {
            throw new Exception("Recharge amount ₹1 se zyada hona chahiye.");
        }

        if ($amount > 100000) {
            throw new Exception("Maximum recharge amount ₹1,00,000 hai.");
        }


        /*
        |--------------------------------------------------------------------------
        | FRESH BALANCE CHECK
        |--------------------------------------------------------------------------
        */

        $balanceStmt = $conn->prepare("
            SELECT *
            FROM loginusers
            WHERE username = :username OR id = :id
            LIMIT 1
        ");

        $balanceStmt->execute([
            ':username' => $userid,
            ':id'       => $userid
        ]);

        $freshUser = $balanceStmt->fetch(PDO::FETCH_ASSOC);

        if (!$freshUser) {
            throw new Exception("User account not found.");
        }

        $current_balance = (float)$freshUser['balance'];


        if ($current_balance < $amount) {

            throw new Exception(
                "Insufficient wallet balance. Available Balance: ₹" .
                number_format($current_balance, 2)
            );

        }


        /*
        |--------------------------------------------------------------------------
        | ORDER ID
        |--------------------------------------------------------------------------
        */

        $order_id =
            "RCH" .
            date("YmdHis") .
            rand(1000, 9999);


        /*
        |--------------------------------------------------------------------------
        | API ABHI CONNECT NAHI HAI
        |--------------------------------------------------------------------------
        |
        | Isliye wallet deduct nahi hoga.
        | Sirf pending request create hogi.
        |
        |--------------------------------------------------------------------------
        */

        $conn->beginTransaction();


        $description =
            "Mobile Recharge Pending - " .
            $mobile .
            " - " .
            $operator .
            " - " .
            $recharge_type;


        /*
        |--------------------------------------------------------------------------
        | TRANSACTION INSERT
        |--------------------------------------------------------------------------
        */

        $txn = $conn->prepare("
            INSERT INTO transactions
            (
                user_id,
                pay_details,
                type,
                mode,
                reference,
                amount,
                balance,
                description,
                date
            )
            VALUES
            (
                :user_id,
                :pay_details,
                'PENDING',
                'MOBILE_RECHARGE',
                :reference,
                :amount,
                :balance,
                :description,
                NOW()
            )
        ");


        $txn->execute([

            ':user_id'     => $freshUser['id'],

            ':pay_details' => $mobile,

            ':reference'   => $order_id,

            ':amount'      => $amount,

            ':balance'     => $current_balance,

            ':description' => $description

        ]);


        $conn->commit();


        $success =
            "Recharge request successfully created. " .
            "Order ID: " .
            $order_id .
            ". API connect hone ke baad actual recharge process hoga.";


        /*
        |--------------------------------------------------------------------------
        | RESET FORM
        |--------------------------------------------------------------------------
        */

        $mobile = "";
        $operator = "";
        $circle = "";
        $amount = "";
        $recharge_type = "Prepaid";


    } catch (Exception $e) {

        if ($conn->inTransaction()) {
            $conn->rollBack();
        }

        $error = $e->getMessage();

    }

}

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mobile Recharge</title>


<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}


/* HEADER */

.top-header {
    width: 100%;
    background: linear-gradient(135deg, #0d6efd, #174ea6);
    color: white;
    padding: 16px 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}

.top-header-inner {
    max-width: 1100px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo-text {
    font-size: 21px;
    font-weight: bold;
}

.balance-small {
    background: rgba(255,255,255,0.15);
    padding: 9px 15px;
    border-radius: 25px;
    font-size: 14px;
}


/* PAGE */

.page {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 15px;
}


/* MAIN CARD */

.recharge-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #0d6efd, #174ea6);
    color: white;
    padding: 20px 25px;
}

.card-header h2 {
    margin: 0;
    font-size: 22px;
}

.card-header p {
    margin: 6px 0 0;
    opacity: .9;
    font-size: 13px;
}

.card-body {
    padding: 25px;
}


/* ALERT */

.alert {
    padding: 14px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.alert-info {
    background: #e0f2fe;
    color: #075985;
    border: 1px solid #bae6fd;
}


/* WALLET */

.wallet-box {
    background: linear-gradient(135deg, #111827, #334155);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.wallet-title {
    font-size: 13px;
    opacity: .8;
}

.wallet-value {
    font-size: 28px;
    font-weight: bold;
    margin-top: 4px;
}


/* FORM */

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    width: 100%;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 8px;
    color: #334155;
}

input,
select {
    width: 100%;
    height: 46px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 0 13px;
    font-size: 15px;
    outline: none;
    background: white;
}

input:focus,
select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13,110,253,.1);
}


/* AMOUNT */

.amount-wrapper {
    position: relative;
}

.amount-symbol {
    position: absolute;
    left: 13px;
    top: 13px;
    font-weight: bold;
    color: #475569;
}

.amount-wrapper input {
    padding-left: 32px;
}


/* BALANCE PREVIEW */

.preview-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px;
}

.preview-label {
    font-size: 12px;
    color: #64748b;
}

.preview-value {
    font-size: 20px;
    font-weight: bold;
    margin-top: 3px;
}


/* BUTTON */

.submit-area {
    margin-top: 25px;
}

.recharge-btn {
    width: 100%;
    height: 50px;
    border: 0;
    border-radius: 9px;
    background: linear-gradient(135deg, #16a34a, #15803d);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.recharge-btn:hover {
    opacity: .92;
}

.recharge-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}


/* NOTE */

.note {
    margin-top: 20px;
    padding: 15px;
    border-radius: 9px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 13px;
    color: #475569;
}

.note strong {
    color: #1e293b;
}


/* RESPONSIVE */

@media (max-width: 700px) {

    .top-header-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .card-body {
        padding: 18px;
    }

    .page {
        margin-top: 15px;
    }

}

</style>

</head>


<body>


<!-- HEADER -->

<div class="top-header">

    <div class="top-header-inner">

        <div class="logo-text">
            Mobile Recharge
        </div>

        <div class="balance-small">
            Wallet:
            ₹<?php echo number_format($current_balance, 2); ?>
        </div>

    </div>

</div>


<!-- PAGE -->

<div class="page">


<div class="recharge-card">


<!-- CARD HEADER -->

<div class="card-header">

    <h2>Mobile Recharge</h2>

    <p>
        Fast & Secure Mobile Recharge Service
    </p>

</div>


<!-- CARD BODY -->

<div class="card-body">


<?php if (!empty($success)): ?>

<div class="alert alert-success">

    ✓ <?php echo htmlspecialchars($success); ?>

</div>

<?php endif; ?>


<?php if (!empty($error)): ?>

<div class="alert alert-danger">

    ✕ <?php echo htmlspecialchars($error); ?>

</div>

<?php endif; ?>


<!-- WALLET -->

<div class="wallet-box">

    <div class="wallet-title">
        Available Wallet Balance
    </div>

    <div class="wallet-value">
        ₹<?php echo number_format($current_balance, 2); ?>
    </div>

</div>


<!-- FORM -->

<form
    method="POST"
    action=""
    id="rechargeForm"
>


<div class="form-grid">


<!-- RECHARGE TYPE -->

<div class="form-group">

<label for="recharge_type">

Recharge Type

</label>

<select
    name="recharge_type"
    id="recharge_type"
    required
>

<option value="Prepaid"
<?php
if ($recharge_type === "Prepaid") {
    echo " selected";
}
?>
>
Prepaid
</option>

<option value="Postpaid"
<?php
if ($recharge_type === "Postpaid") {
    echo " selected";
}
?>
>
Postpaid
</option>

</select>

</div>


<!-- MOBILE -->

<div class="form-group">

<label for="mobile">

Mobile Number

</label>

<input
    type="text"
    name="mobile"
    id="mobile"
    maxlength="10"
    minlength="10"
    pattern="[0-9]{10}"
    inputmode="numeric"
    placeholder="Enter 10 digit mobile number"
    value="<?php echo htmlspecialchars($mobile); ?>"
    required
>

</div>


<!-- OPERATOR -->

<div class="form-group">

<label for="operator">

Operator

</label>

<select
    name="operator"
    id="operator"
    required
>

<option value="">
-- Select Operator --
</option>

<?php foreach ($operators as $key => $value): ?>

<option
    value="<?php echo htmlspecialchars($key); ?>"
    <?php
    if ($operator === $key) {
        echo " selected";
    }
    ?>
>
<?php echo htmlspecialchars($value); ?>
</option>

<?php endforeach; ?>

</select>

</div>


<!-- CIRCLE -->

<div class="form-group">

<label for="circle">

Circle / State

</label>

<select
    name="circle"
    id="circle"
    required
>

<option value="">
-- Select Circle / State --
</option>

<?php foreach ($circles as $value): ?>

<option
    value="<?php echo htmlspecialchars($value); ?>"
    <?php
    if ($circle === $value) {
        echo " selected";
    }
    ?>
>
<?php echo htmlspecialchars($value); ?>
</option>

<?php endforeach; ?>

</select>

</div>


<!-- AMOUNT -->

<div class="form-group">

<label for="amount">

Recharge Amount

</label>

<div class="amount-wrapper">

<span class="amount-symbol">₹</span>

<input
    type="number"
    name="amount"
    id="amount"
    min="1"
    max="100000"
    step="1"
    placeholder="Enter recharge amount"
    value="<?php echo htmlspecialchars($amount); ?>"
    required
>

</div>

</div>


<!-- BALANCE AFTER RECHARGE -->

<div class="form-group">

<label>

Balance After Recharge

</label>

<div class="preview-box">

<div class="preview-label">
Estimated Wallet Balance
</div>

<div
    class="preview-value"
    id="balancePreview"
>
₹<?php echo number_format($current_balance, 2); ?>
</div>

</div>

</div>


<!-- INFO -->

<div class="form-group full">

<div class="alert alert-info">

<strong>Before Recharge:</strong>

Please check the mobile number, operator,
circle and recharge amount carefully before
submitting.

</div>

</div>


</div>


<!-- SUBMIT -->

<div class="submit-area">

<button
    type="submit"
    name="recharge_submit"
    id="rechargeButton"
    class="recharge-btn"
>

⚡ Submit Recharge

</button>

</div>


</form>


<!-- NOTE -->

<div class="note">

<strong>Important:</strong>

Abhi recharge API connect nahi ki gayi hai.
Isliye is page par request create hogi lekin
wallet se amount deduct nahi hoga.

API milne ke baad isi page mein actual recharge,
SUCCESS / FAILED / PENDING status aur wallet
debit system connect kiya jayega.

</div>


</div>

</div>

</div>


<script>

/*
|--------------------------------------------------------------------------
| MOBILE NUMBER
|--------------------------------------------------------------------------
*/

document.getElementById("mobile").addEventListener(
    "input",
    function () {

        this.value = this.value
            .replace(/[^0-9]/g, "")
            .substring(0, 10);

    }
);


/*
|--------------------------------------------------------------------------
| BALANCE PREVIEW
|--------------------------------------------------------------------------
*/

const walletBalance =
    <?php echo json_encode($current_balance); ?>;

const amountInput =
    document.getElementById("amount");

const balancePreview =
    document.getElementById("balancePreview");


function updateBalance() {

    let amount =
        parseFloat(amountInput.value) || 0;

    let remaining =
        walletBalance - amount;


    if (amount <= 0) {

        balancePreview.innerHTML =
            "₹" + walletBalance.toFixed(2);

        balancePreview.style.color =
            "";

        return;

    }


    if (remaining < 0) {

        balancePreview.innerHTML =
            "Insufficient Balance";

        balancePreview.style.color =
            "#dc2626";

    } else {

        balancePreview.innerHTML =
            "₹" + remaining.toFixed(2);

        balancePreview.style.color =
            "#15803d";

    }

}


amountInput.addEventListener(
    "input",
    updateBalance
);


/*
|--------------------------------------------------------------------------
| FORM SUBMIT VALIDATION
|--------------------------------------------------------------------------
*/

document.getElementById("rechargeForm").addEventListener(
    "submit",
    function(event) {

        const mobile =
            document.getElementById("mobile").value.trim();

        const operator =
            document.getElementById("operator").value;

        const circle =
            document.getElementById("circle").value;

        const amount =
            parseFloat(
                document.getElementById("amount").value
            );


        if (!/^[0-9]{10}$/.test(mobile)) {

            event.preventDefault();

            alert(
                "Please enter valid 10 digit mobile number."
            );

            return;

        }


        if (!operator) {

            event.preventDefault();

            alert("Please select operator.");

            return;

        }


        if (!circle) {

            event.preventDefault();

            alert("Please select circle/state.");

            return;

        }


        if (!amount || amount <= 0) {

            event.preventDefault();

            alert("Please enter recharge amount.");

            return;

        }


        if (amount > walletBalance) {

            event.preventDefault();

            alert(
                "Insufficient wallet balance."
            );

            return;

        }


        const confirmRecharge = confirm(

            "Confirm Recharge\n\n" +

            "Mobile: " + mobile + "\n" +

            "Operator: " + operator + "\n" +

            "Circle: " + circle + "\n" +

            "Amount: ₹" + amount.toFixed(2)

        );


        if (!confirmRecharge) {

            event.preventDefault();

            return;

        }


        const button =
            document.getElementById("rechargeButton");


        button.disabled = true;

        button.innerHTML =
            "Processing...";

    }
);

</script>


</body>

</html>