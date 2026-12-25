<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set("Asia/Kolkata"); 
$user = $udata['phone'];
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-primary-subtle shadow-none me-3">
                        <span class="fas fa-list text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Banking History</h6>
                        <h4 class="text-primary fw-bold mb-0">NPCI Status <span class="fw-medium">History List</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="npci_status.php" class="btn btn-sm btn-outline-primary shadow-none fw-bold">
                        <i class="fas fa-plus me-1"></i> Check New Status
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border mb-4">
    <div class="card-header bg-light border-bottom py-3">
        <h5 class="mb-0 text-900 fw-bold"><i class="fas fa-history me-2"></i> All NPCI Request Logs</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs-10 mb-0 text-center table-hover">
                <thead class="bg-200 text-900">
                    <tr>
                        <th class="py-2">#</th>
                        <th class="py-2">Application No</th>
                        <th class="py-2">Aadhaar No</th>
                        <th class="py-2">Mapped Bank</th>
                        <th class="py-2">Date & Time</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM `npci_status_history` WHERE `username` = '$user' ORDER BY `id` DESC";
                    $result = mysqli_query($ak47_conn, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $app_no = htmlspecialchars($row['application_no']);
                            $v_id = htmlspecialchars($row['aadhar_no']);
                            $bank = htmlspecialchars($row['bank_name'] ?? 'N/A');
                            $status_msg = htmlspecialchars($row['status_msg'] ?? 'Active');
                            $date = date('d M Y, h:i A', strtotime($row['date']));
                            
                            $status_badge = '<span class="badge bg-success-subtle text-success fw-bold"><i class="fas fa-check-circle me-1"></i> ' . $status_msg . '</span>';
                            ?>
                            <tr class="align-middle">
                                <td><?= $count++; ?></td>
                                <td class="fw-semi-bold text-primary"><?= $app_no; ?></td>
                                <td class="fw-bold text-secondary"><?= $v_id; ?></td>
                                <td class="fw-bold text-start ps-3 text-primary"><?= $bank; ?></td>
                                <td class="text-muted"><?= $date; ?></td>
                                <td><?= $status_badge; ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="py-4 text-center fw-bold text-danger fs-9">No NPCI Check Log History Found!</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>