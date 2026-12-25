<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

date_default_timezone_set('Asia/Kolkata');

$user_phone = mysqli_real_escape_string($ak47_conn, $udata['phone'] ?? '');

// Fetch records for the logged-in user
$query = "SELECT * FROM `aadhaar_details_history` WHERE `user_phone` = '$user_phone' ORDER BY `id` DESC";
$result = mysqli_query($ak47_conn, $query);
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-primary-subtle shadow-none me-3">
                        <span class="fas fa-list-alt text-primary fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Identity Services</h6>
                        <h4 class="text-primary fw-bold mb-0">Aadhaar Lookup <span class="text-info fw-medium">History</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-2 mt-md-0">
                    <a href="aadhaar_details.php" class="btn btn-sm btn-primary shadow-none fw-bold">
                        <i class="fas fa-plus me-1"></i> New Search
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border shadow-none mb-4">
    <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center py-2">
        <h5 class="mb-0 text-primary fs-10 fw-bold"><i class="fas fa-history me-2"></i>Search History Records</h5>
        <span class="badge bg-primary-subtle text-primary fw-bold fs-11">
            Total Records: <?php echo mysqli_num_rows($result); ?>
        </span>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0 fs-11 align-middle text-center" id="historyTable">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 15%;">Aadhaar No.</th>
                        <th style="width: 15%;">Photo</th>
                        <th style="width: 20%;">Name</th>
                        <th style="width: 10%;">Gender</th>
                        <th style="width: 20%;">Location</th>
                        <th style="width: 10%;">Charge</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 10%;">Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result && mysqli_num_rows($result) > 0) {
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($result)) { 
                    ?>
                        <tr>
                            <td class="fw-bold"><?php echo $count++; ?></td>
                            <td class="font-family-monospace fw-bold text-primary">
                                <?php 
                                    $aadhaar = $row['aadhar_no'];
                                    echo substr($aadhaar, 0, 4) . ' ' . substr($aadhaar, 4, 4) . ' ' . substr($aadhaar, 8, 4); 
                                ?>
                            </td>
                           <td class="text-center align-middle">
    <?php if (!empty($row['photo'])) { ?>
        <img src="data:image/jpeg;base64,<?php echo $row['photo']; ?>" 
             alt="Photo" 
             class="rounded border shadow-sm" 
             style="width: 45px; height: 50px; object-fit: cover;">
    <?php } else { ?>
        <div class="bg-light border rounded d-inline-flex align-items-center justify-content-center text-muted" 
             style="width: 45px; height: 50px; font-size: 10px;">
            No Img
        </div>
    <?php } ?>
</td>
                            <td class="text-start fw-semibold text-dark">
                                <?php echo htmlspecialchars($row['name'] ?? 'N/A'); ?>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-dark">
                                    <?php echo htmlspecialchars($row['gender'] ?? 'N/A'); ?>
                                </span>
                            </td>
                            <td class="text-start">
                                <small class="d-block text-dark fw-medium"><?php echo htmlspecialchars($row['district'] ?? '-'); ?></small>
                                <small class="text-muted"><?php echo htmlspecialchars($row['state'] ?? '-'); ?></small>
                            </td>
                            <td class="text-danger fw-bold font-family-monospace">
                                ₹<?php echo number_format($row['charge_debited'], 2); ?>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    <i class="fas fa-check-circle me-1"></i> Success
                                </span>
                            </td>
                            <td class="text-muted fs-11">
                                <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-2 text-300"></i>
                                <p class="mb-0">No record history found.</p>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables Initialization (Optional / Auto-enables search and sorting if DataTables is present) -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof $.fn.DataTable !== 'undefined') {
        $('#historyTable').DataTable({
            "order": [[ 0, "asc" ]],
            "pageLength": 10,
            "language": {
                "search": "_INPUT_",
                "searchPlaceholder": "Search records..."
            }
        });
    }
});
</script>

<?php include('footer.php'); ?>