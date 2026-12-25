<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('../includes/session.php');
include('../includes/config.php');


if(checkAdmin($udata['type']) == false){
    ?>
    <script>
        window.location='index.php';
    </script>
    <?php
    die();
}


include('header.php'); // आपके प्रोजेक्ट के अनुसार 'header.php' या 'header.php' रखें

// --- 1. पासवर्ड रीसेट लॉजिक ---
if (isset($_GET['id']) && isset($_GET['reset']) && $_GET['reset'] == 1) {
    $id = base64_decode($_GET['id']);
    $vpass = rand(100000, 999999);
    $pass = password_hash($vpass, PASSWORD_DEFAULT);
    
    $reset = mysqli_query($ak47_conn, "UPDATE users SET password='$pass' WHERE id='$id'");
    if ($reset) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Password Reset Successfully',
                html: 'Temporary Password: <b class=\"text-danger fs-9\">$vpass</b><br><small class=\"text-muted\">Copy this password and give it to the user.</small>',
                confirmButtonText: 'Done'
            }).then(() => { window.location='users.php'; });
        });
        </script>";
    }
}

// --- 2. LOGIN AS USER LOGIC (एडमिन किसी भी यूजर के अकाउंट में सीधे जा सकता है) ---
if (isset($_GET['login']) && $_GET['login'] == 1 && !empty($_GET['phone'])) {
    $phone = base64_decode($_GET['phone']);
    $_SESSION['phone'] = $phone;
    $_SESSION['adminasuser']  = true;
    $_SESSION['adminusername']  = $udata['phone'];
    
    echo "<script>window.location='../index.php';</script>"; // यूजर के होम/डैशबोर्ड पर भेजें
    exit;
}

// --- 3. यूज़र डिलीट, बैन और एक्टिवेट लॉजिक ---
if (isset($_GET['deleteuser']) && $_GET['deleteuser'] == 1 && !empty($_GET['id'])) {
    $id = base64_decode(mysqli_real_escape_string($ak47_conn, $_GET['id']));
    $delete = mysqli_query($ak47_conn, "DELETE FROM users WHERE id='$id'");
    if ($delete) {
        echo "<script>alert('User Deleted Successfully'); window.location='users.php';</script>";
        exit;
    }
}

if (isset($_GET['banid']) && isset($_GET['ban']) && $_GET['ban'] == '1') {
    $banid = base64_decode(mysqli_real_escape_string($ak47_conn, $_GET['banid']));
    $ban = mysqli_query($ak47_conn, "UPDATE users SET status='0' WHERE id='$banid'");
    if ($ban) {
        echo "<script>alert('User Banned Successfully'); window.location='users.php';</script>";
        exit;
    }
}

if (isset($_GET['apid']) && isset($_GET['approve']) && $_GET['approve'] == '1') {
    $apid = base64_decode(mysqli_real_escape_string($ak47_conn, $_GET['apid']));
    $approve = mysqli_query($ak47_conn, "UPDATE users SET status='1' WHERE id='$apid'");
    if ($approve) {
        echo "<script>alert('User Activated Successfully'); window.location='users.php';</script>";
        exit;
    }
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="avatar avatar-xl me-3 bg-200 rounded-circle text-center d-flex align-items-center justify-content-center">
                        <span class="fas fa-users text-primary fs-2"></span>
                    </div>
                    <div>
                        <h4 class="text-primary fw-bold mb-0">Registered Members Directory</h4>
                        <p class="mb-0 fs-11 text-muted">Monitor, manage balances, freeze accounts, or easily log in as any portal user.</p>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="adduser.php" class="btn btn-sm btn-primary shadow-none fw-bold"><i class="fas fa-user-plus me-1"></i> Add New User</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border mb-4">
    <div class="card-header bg-light border-bottom py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-900 fw-bold"><i class="fas fa-list-alt me-2 text-primary"></i>All Portal Registered Users</h5>
        <div style="max-width: 250px; width: 100%;">
            <input type="text" id="userSearch" class="form-control form-control-sm shadow-none" placeholder="Search name, phone, email...">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-11 mb-0 text-center table-hover align-middle">
                <thead class="bg-200 text-900 text-uppercase">
                    <tr>
                        <th class="py-2">#</th>
                        <th class="py-2">Mobile Number</th>
                        <th class="py-2">Full Name</th>
                        <th class="py-2">Email Address</th>
                        <th class="py-2">Account Role</th>
                        <th class="py-2">Wallet Funds</th>
                        <th class="py-2">Manage & Actions</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <?php
                    $res = mysqli_query($ak47_conn, "SELECT * FROM users ORDER BY id DESC");
                    if (mysqli_num_rows($res) > 0) {
                        $count = 0;
                        while ($data = mysqli_fetch_assoc($res)) {
                            // सूची में एडमिन को छोड़ें (स्किप करें)
                            if (strtolower($data['type']) == 'admin') {
                                continue;
                            }
                            $count++;
                            $u_id = $data['id'];
                            $u_status = $data['status'];
                            $u_balance = !empty($data['balance']) ? (float)$data['balance'] : 0.00;
                            ?>
                            <tr>
                                <td class="fw-semi-bold"><?= $count; ?></td>
                                <td class="fw-bold text-900"><?= htmlspecialchars($data['phone']); ?></td>
                                <td class="fw-semi-bold text-start ps-3 text-primary"><?= htmlspecialchars($data['name']); ?></td>
                                <td class="text-muted text-start ps-2"><?= htmlspecialchars($data['email']); ?></td>
                                <td>
                                    <span class="badge badge-subtle-primary text-primary fw-bold px-2 py-1">
                                        <?= strtoupper(htmlspecialchars($data['type'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column align-items-center">
                                        <span class="fw-bold text-success mb-1 fs-11">₹<?= number_format($u_balance, 2); ?></span>
                                        <form action="wallet_transfer.php" method="POST">
                                            <input type="hidden" name="username" value="<?= htmlspecialchars($data['email']); ?>">
                                            <button class="btn btn-xs btn-outline-success py-0 px-2 shadow-none fs-12" type="submit">
                                                <i class="fas fa-plus me-1"></i>Add Fund
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-4 d-flex justify-content-center gap-2">
                                        <a class="btn btn-xs btn-light text-success border shadow-none" title="Login As User" href="users.php?phone=<?= base64_encode($data['phone']); ?>&login=1">
                                            <i class="bx bx-log-in-circle fs-6"></i>
                                        </a>
                                        
                                        <a class="btn btn-xs btn-light text-warning border shadow-none" title="Reset Password" href="users.php?id=<?= base64_encode($u_id); ?>&reset=1" onclick="return confirm('Are you sure to reset password?');">
                                            <i class='bx bx-refresh fs-6'></i>
                                        </a>
                                        
                                        <a class="btn btn-xs btn-light text-primary border shadow-none" title="Edit User" href="EditUser.php?id=<?= base64_encode($u_id); ?>">
                                            <i class='bx bx-pencil fs-6'></i>
                                        </a>
                                        
                                        <?php if ($u_status == '0'): ?>
                                            <a class="btn btn-xs btn-subtle-danger text-danger border shadow-none" title="Approve & Activate User" href="?apid=<?= base64_encode($u_id); ?>&approve=1">
                                                <i class='bx bx-check fs-6 text-success'></i>
                                            </a>
                                        <?php else: ?>
                                            <a class="btn btn-xs btn-subtle-success text-success border shadow-none" title="Ban Account" href="?banid=<?= base64_encode($u_id); ?>&ban=1">
                                                <i class='bx bx-block fs-6 text-danger'></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a class="btn btn-xs btn-light text-danger border shadow-none" title="Delete User Permanent" href="?deleteuser=1&id=<?= base64_encode($u_id); ?>" onclick="return confirm('WARNING! This will delete user records permanently. Proceed?');">
                                            <i class='bx bx-trash fs-6'></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" class="py-4 text-center fw-bold text-danger fs-9">No Registered Portal Clients Found!</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function(){
        $("#userSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#userTableBody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>

<style>
    .card { border-radius: 0.75rem; overflow: hidden; }
    .btn-xs { padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 0.25rem; }
    .gap-2 { gap: 0.5rem !important; }
    .fs-6 { font-size: 1.1rem !important; }
</style>

<?php include('footer.php'); ?>