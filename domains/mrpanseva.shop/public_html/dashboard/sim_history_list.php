<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

$user_phone = $udata['phone'];
$user_role = $udata['role']; 

$query = ($user_role == 'Admin') ? "SELECT * FROM `sim_history` ORDER BY id DESC" : "SELECT * FROM `sim_history` WHERE `username` = '$user_phone' ORDER BY id DESC";
$result = mysqli_query($ak47_conn, $query);
?>

<div class="card mb-3">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">SIM Check History</h5>
        <a href="sim-info.php" class="btn btn-sm btn-primary">New Check</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-striped fs-10 mb-0">
                <thead class="bg-200">
                    <tr>
                        <th>#</th>
                        <th>Mobile Number</th>
                        <th>Operator</th>
                        <th>Circle</th>
                        <th>Company</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['application_no'] ?></td>
                        <td class="fw-bold"><?= $row['mobile_no'] ?></td>
                        <td><?= $row['operator'] ?></td>
                        <td><?= $row['circle'] ?></td>
                        <td><?= $row['company'] ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['date'])) ?></td>
                        <td><span class="badge badge-subtle-success">Success</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>