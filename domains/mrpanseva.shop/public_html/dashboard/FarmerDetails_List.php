<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

$user_phone = $udata['phone'];
mysqli_set_charset($ak47_conn,"utf8");
// Search Filter Logic
$search_query = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_val = mysqli_real_escape_string($ak47_conn, trim($_GET['search']));
    $search_query = "AND (`farmer_name` LIKE '%$search_val%' OR `aadhaar` LIKE '%$search_val%' OR `district` LIKE '%$search_val%')";
}
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-light py-3 border-0 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-dark font-weight-600"><i class="bx bx-list-ol me-2"></i> Saved Verifications History</h5>
                    </div>
                    
                    <!-- Search & Navigation Block -->
                    <div class="d-flex align-items-center gap-2">
                        <form method="GET" action="" class="d-flex gap-1">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search Name, District..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" style="max-width: 200px;">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="bx bx-search"></i></button>
                            <?php if(isset($_GET['search'])) { ?>
                                <a href="FarmerDetails.php" class="btn btn-sm btn-secondary"><i class="bx bx-x"></i></a>
                            <?php } ?>
                        </form>
                        <a href="FarmerDetails.php" class="btn btn-sm btn-success rounded-pill">
                            <i class="bx bx-plus"></i> New Verification
                        </a>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Farmer Photo</th>
                                    <th>Farmer Name</th>
                                   
                                    <th>State</th>
                                    <th>District</th>
                                    <th>Pincode</th>
                                    <th>Verified At</th>
                                    <th>Print Pdf</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $list_sql = "SELECT * FROM `farmer_verifications` WHERE `applied_by` = '$user_phone' $search_query ORDER BY `id` DESC";
                                $list_query = mysqli_query($ak47_conn, $list_sql);
                                
                                if (mysqli_num_rows($list_query) > 0) {
                                    while ($row = mysqli_fetch_assoc($list_query)) {
                                        ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td>
                                                <?php if(!empty($row['photo_base64'])){ ?>
                                                    <img src="data:image/jpeg;base64,<?= $row['photo_base64'] ?>" width="45" height="45" class="rounded-circle border" alt="Profile">
                                                <?php } else { ?>
                                                    <i class="bx bx-user-circle fs-3 text-muted"></i>
                                                <?php } ?>
                                            </td>
                                            <td class="text-start font-weight-600 text-dark">
                                                <?= htmlspecialchars($row['farmer_name']) ?><br>
                                                <small class="text-muted"><?= htmlspecialchars($row['farmer_name_local']) ?></small>
                                            </td>
                                           
                                            <td><span class="badge bg-secondary text-capitalize"><?= htmlspecialchars($row['state']) ?></span></td>
                                            <td><?= htmlspecialchars($row['district']) ?></td>
                                            <td><code><?= htmlspecialchars($row['pincode']) ?></code></td>
                                            <td class="small text-muted"><?= date("d-M-Y h:i A", strtotime($row['verified_at'])) ?></td>
                                       
                                        
                                         <td><a href="dacoment/fermer-print.php?searchid=<?php echo rtrim(base64_encode($row['id']), '='); ?>" target="_blank" class="btn btn-sm btn-falcon-success me-1" title="Print PDF">
                                            <i class="fas fa-print me-1"></i> Print
                                        </a></td>
                                         
                                       
                                         </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-muted py-4'>No history found. Perform a search to record data.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>