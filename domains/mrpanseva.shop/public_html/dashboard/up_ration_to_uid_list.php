<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

// टाइमज़ोन कॉन्फ़िगरेशन
date_default_timezone_set("Asia/Kolkata"); 

$appliedby = $udata['phone'] ?? '';
$is_admin = ($udata['role'] ?? '') == 'admin'; // यदि एडमिन है तो सभी का रिकॉर्ड दिखेगा, नहीं तो सिर्फ यूजर का

// डेटा फेच करने की क्वेरी (एडमिन सभी का देख सकता है, नॉर्मल यूजर सिर्फ अपना)
if ($is_admin) {
    $query = "SELECT * FROM `up_rashan_uid_history` ORDER BY `id` DESC";
} else {
    $stmt_check = mysqli_prepare($ak47_conn, "SELECT * FROM `up_rashan_uid_history` WHERE `username` = ? ORDER BY `id` DESC");
    mysqli_stmt_bind_param($stmt_check, "s", $appliedby);
    mysqli_stmt_execute($stmt_check);
    $result = mysqli_stmt_get_result($stmt_check);
}

if ($is_admin) {
    $result = mysqli_query($ak47_conn, $query);
}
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
                        <h6 class="text-primary fs-10 mb-0">Identity & Family Services</h6>
                        <h4 class="text-primary fw-bold mb-0">UP Ration <span class="fw-medium">Family History</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="up_ration_to_uid.php" class="btn btn-sm btn-primary shadow-none fw-bold"><i class="fas fa-search me-1"></i> Find New Ration UID</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-body-tertiary border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-history me-2"></i>Fetched History & Family Details</h5>
            </div>
            <div class="card-body bg-body-tertiary p-3">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered fs-10 mb-0 bg-white align-middle" id="rationHistoryTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Application No</th>
                                <th>Ration Number</th>
                                <th>User / Applied By</th>
                                <th>Family Members Details</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($result && mysqli_num_rows($result) > 0) {
                                $sl = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $family_json = $row['family_data'] ?? '';
                                    $family_members = json_decode($family_json, true);
                            ?>
                            <tr>
                                <td class="fw-bold"><?php echo $sl++; ?></td>
                                <td>
                                    <span class="badge bg-info-subtle text-info fw-bold"><?php echo htmlspecialchars($row['application_no']); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success fw-bold"><?php echo htmlspecialchars($row['ration_no'] ?? $row['aadhar_no']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td>
                                    <?php if (!empty($family_members) && is_array($family_members)): ?>
                                        <button class="btn btn-sm btn-outline-primary py-0 px-2 fs-10 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#familyCollapse<?php echo $row['id']; ?>" aria-expanded="false">
                                            <i class="fas fa-users me-1"></i> View Members (<?php echo count($family_members); ?>)
                                        </button>
                                        <div class="collapse mt-2" id="familyCollapse<?php echo $row['id']; ?>">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered fs-10 mb-0 bg-light">
                                                    <thead>
                                                        <tr class="table-secondary">
                                                            <th>Name</th>
                                                            <th>Relation</th>
                                                            <th>DOB / Gender</th>
                                                            <th>UID (Aadhaar)</th>
                                                            <th>Father Name</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($family_members as $member): ?>
                                                        <tr>
                                                            <td class="fw-bold"><?php echo htmlspecialchars($member['name'] ?? ''); ?></td>
                                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($member['relation'] ?? ''); ?></span></td>
                                                            <td><?php echo htmlspecialchars($member['dob'] ?? ''); ?> (<?php echo htmlspecialchars($member['gender'] ?? ''); ?>)</td>
                                                            <td><code><?php echo htmlspecialchars($member['uid'] ?? ''); ?></code></td>
                                                            <td><?php echo htmlspecialchars($member['father_name'] ?? ''); ?></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">No details saved</span>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?php echo htmlspecialchars($row['date']); ?></small></td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo '<tr><td colspan="6" class="text-center py-4 text-muted">No history found!</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>