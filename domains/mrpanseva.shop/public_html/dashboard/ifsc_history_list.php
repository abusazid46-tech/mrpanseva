<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन सेट करें
date_default_timezone_set("Asia/Kolkata");

$user_phone = $udata['phone'];
$user_role = $udata['role']; // मान लीजिए कि 'role' कॉलम एडमिन/यूजर चेक करने के लिए है

// अगर एडमिन है तो सबका डेटा दिखाए, वरना सिर्फ अपना
if ($user_role == 'Admin') {
    $query = "SELECT * FROM `ifsc_history` ORDER BY id DESC";
} else {
    $query = "SELECT * FROM `ifsc_history` WHERE `username` = '$user_phone' ORDER BY id DESC";
}

$result = mysqli_query($ak47_conn, $query);
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-primary-subtle shadow-none me-3">
                        <span class="fas fa-history text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Banking Services</h6>
                        <h4 class="text-primary fw-bold mb-0">IFSC Search <span class="text-info fw-medium">History</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="ifsc_info.php" class="btn btn-sm btn-primary shadow-none fw-bold">
                        <i class="fas fa-plus-circle me-1"></i> New Search
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-none border">
    <div class="card-header bg-light">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0 text-900">Recent Transactions</h5>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-10 mb-0">
                <thead class="bg-200 text-900">
                    <tr>
                        <th class="white-space-nowrap py-3">#</th>
                        <th class="white-space-nowrap py-3">App No</th>
                        <?php if($user_role == 'Admin'): ?>
                        <th class="white-space-nowrap py-3">User</th>
                        <?php endif; ?>
                        <th class="white-space-nowrap py-3">IFSC Code</th>
                        <th class="white-space-nowrap py-3">Bank Name</th>
                        <th class="white-space-nowrap py-3">Branch</th>
                        <th class="white-space-nowrap py-3">Date & Time</th>
                        <th class="white-space-nowrap py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="list">
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td class="py-3"><?= $count++; ?></td>
                        <td class="py-3 fw-semi-bold text-primary"><?= $row['application_no']; ?></td>
                        <?php if($user_role == 'Admin'): ?>
                        <td class="py-3"><?= $row['username']; ?></td>
                        <?php endif; ?>
                        <td class="py-3 fw-bold text-900"><?= $row['ifsc_code']; ?></td>
                        <td class="py-3 text-700"><?= $row['bank_name']; ?></td>
                        <td class="py-3"><?= $row['branch']; ?></td>
                        <td class="py-3"><?= date('d M Y, h:i A', strtotime($row['date'])); ?></td>
                        <td class="py-3 text-center">
                            <span class="badge badge-subtle-success fs-11">
                                <i class="fas fa-check-circle me-1"></i> Success
                            </span>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center py-4 text-danger fw-bold'>No Records Found!</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light py-2">
        <p class="mb-0 fs-11 text-600">Showing all previous bank details search history.</p>
    </div>
</div>

<?php include('footer.php'); ?>