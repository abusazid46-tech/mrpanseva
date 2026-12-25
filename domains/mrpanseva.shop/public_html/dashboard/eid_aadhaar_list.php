<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

$appliedby =$udata['phone'];

// Fetch Search History
$query = "SELECT * FROM `eid_uid_history` WHERE `username` = '$appliedby' ORDER BY `id` DESC";
$result = mysqli_query($ak47_conn,$query);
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
                        <h6 class="text-primary fs-10 mb-0">Aadhaar Services</h6>
                        <h4 class="text-primary fw-bold mb-0">EID to Aadhaar <span class="text-info fw-medium">History Log</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="eid_aadhaar.php" class="btn btn-sm btn-primary shadow-none fw-bold"><i class="fas fa-plus me-1"></i> New Search</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-list me-2"></i>Search History Records</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-striped table-bordered fs-10 mb-0 align-middle">
                        <thead class="bg-200 text-900">
                            <tr>
                                <th class="text-center" width="5%">#</th>
                                <th>App No</th>
                                <th>EID Number</th>
                                <th>Full Name</th>
                                <th>Aadhaar Number</th>
                                <th class="text-center">Date & Time</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($result && mysqli_num_rows($result) > 0) {$i = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $i++; ?></td>
                                        <td class="fw-bold text-primary"><?= htmlspecialchars($row['application_no']); ?></td>
                                        <td><?= htmlspecialchars($row['eid_no']); ?></td>
                                        <td class="fw-bold text-success"><?= htmlspecialchars($row['full_name'] ?? 'N/A'); ?></td>
                                        <td class="fw-bold text-900"><?= htmlspecialchars($row['aadhaar_no']); ?></td>
                                        <td class="text-center text-muted"><?= date('d M Y, h:i A', strtotime($row['date'])); ?></td>
                                        <td class="text-center"><span class="badge bg-success">Success</span></td>
                                    </tr>
                            <?php 
                                }
                            } else {
                            ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted fw-bold">No EID to Aadhaar history records found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>