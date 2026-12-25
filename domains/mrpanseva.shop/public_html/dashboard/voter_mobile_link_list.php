<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

$appliedby = $udata['phone'];

// Table se user ki history fetch karne ki query
$history_query = mysqli_query($ak47_conn, "SELECT * FROM `voter_mobile_link_history` WHERE `userid` = '$appliedby' ORDER BY `id` DESC");
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-success-subtle shadow-none me-3">
                        <span class="fas fa-list text-success fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-success fs-10 mb-0">Election Commission</h6>
                        <h4 class="text-primary fw-bold mb-0">Voter Mobile <span class="text-success fw-medium">Link History</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="voter_mobile_link.php" class="btn btn-sm btn-outline-success shadow-none fw-bold">
                        <i class="fas fa-plus me-1"></i> Link New Mobile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">
                <!-- Quick Search Input -->
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-gray-400"></i></span>
                            <input type="text" id="historySearch" class="form-control border-start-0 shadow-none" placeholder="Search EPIC or Mobile...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0 text-dark fw-bold"><i class="fas fa-history me-2 text-success"></i>Linking Records</h5>
            </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-striped table-hover align-middle mb-0 fs-11">
                <thead class="bg-200 text-900 font-weight-600">
                    <tr>
                                <th class="p-3">S.No.</th>
                                <th class="p-3">EPIC Number</th>
                                <th class="p-3">Linked Mobile</th>
                                <th class="p-3">Ref ID</th>
                                <th class="p-3">Application No</th>
                                <th class="p-3">Charge</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($history_query) > 0) {
                                $sn = 1;
                                while ($row = mysqli_fetch_assoc($history_query)) {
                                    $status = $row['status'];
                                    $status_badge = '<span class="badge badge-subtle-success fs-11"><i class="fas fa-check-circle me-1"></i>Success</span>';
                                    
                                    if (strtolower($status) !== 'success') {
                                        $status_badge = '<span class="badge badge-subtle-danger fs-11"><i class="fas fa-times-circle me-1"></i>Failed</span>';
                                    }

                                    echo "<tr>
                                        <td class='p-3 fw-bold'>{$sn}</td>
                                        <td class='p-3 text-primary'><strong>".htmlspecialchars($row['epic_no'])."</strong></td>
                                        <td class='p-3 fw-semibold'>".htmlspecialchars($row['mobile_no'])."</td>
                                        <td class='p-3'><code>".htmlspecialchars($row['ref_id'])."</code></td>
                                        <td class='p-3'>".htmlspecialchars($row['application_no'])."</td>
                                        <td class='p-3 text-success fw-bold'>₹".number_format($row['charge'], 2)."</td>
                                        <td class='p-3'>{$status_badge}</td>
                                        <td class='p-3 text-secondary'>".date('d M Y, h:i A', strtotime($row['created_at']))."</td>
                                    </tr>";
                                    $sn++;
                                }
                            } else {
                                echo "<tr>
                                    <td colspan='8' class='text-center p-5 text-secondary'>
                                        <i class='fas fa-folder-open fs-3 mb-2 d-block text-gray-300'></i>
                                        No voter linking records found.
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Search function to instantly filter records without page reload
document.getElementById('historySearch').addEventListener('keyup', function() {
    var value = this.value.toLowerCase();
    var rows = document.querySelectorAll('#historyTable tbody tr');
    
    rows.forEach(function(row) {
        // Agar table empty message wala row hai toh usko skip karein
        if (row.cells.length === 1) return;
        
        var epic = row.cells[1].textContent.toLowerCase();
        var mobile = row.cells[2].textContent.toLowerCase();
        var refId = row.cells[3].textContent.toLowerCase();
        
        if (epic.indexOf(value) > -1 || mobile.indexOf(value) > -1 || refId.indexOf(value) > -1) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

<?php include('footer.php'); ?>