<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

$user_phone = $udata['phone'];
$user_role = $udata['role']; 

$query = ($user_role == 'Admin') ? "SELECT * FROM `pincode_history` ORDER BY id DESC" : "SELECT * FROM `pincode_history` WHERE `username` = '$user_phone' ORDER BY id DESC";
$result = mysqli_query($ak47_conn, $query);
?>

<div class="card mb-3 shadow-none border">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-900">Pincode Search History</h5>
        <a href="pinecode-info.php" class="btn btn-sm btn-primary shadow-none">New Search</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-10 mb-0">
                <thead class="bg-200">
                    <tr>
                        <th class="py-3">App No</th>
                        <th class="py-3">Pincode</th>
                        <th class="py-3">State</th>
                        <th class="py-3">District</th>
                        <th class="py-3">Offices Found</th>
                        <th class="py-3">Date</th>
                        <th class="py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="py-3 text-primary fw-semi-bold"><?= $row['application_no'] ?></td>
                        <td class="py-3 fw-bold text-900"><?= $row['pincode'] ?></td>
                        <td class="py-3"><?= $row['state'] ?></td>
                        <td class="py-3"><?= $row['district'] ?></td>
                        <td class="py-3"><span class="badge bg-secondary"><?= $row['total_offices'] ?></span></td>
                        <td class="py-3"><?= date('d-m-Y H:i A', strtotime($row['date'])) ?></td>
                        <td class="py-3 text-center"><span class="badge badge-subtle-success">Success</span></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center py-4 text-danger fw-bold">No history found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>