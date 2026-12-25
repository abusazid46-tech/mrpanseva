<?php
include('../includes/session.php');
include('../includes/config.php');
include('header.php');

$appliedby = $udata['phone'];

// Agar koi record delete karna ho (Optional Action)
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    
    // File delete karne ke liye query
    $get_file = mysqli_query($ak47_conn, "SELECT pdf_file FROM `dl_pdf_records` WHERE id='$del_id' AND userid='$appliedby'");
    if ($row_file = mysqli_fetch_assoc($get_file)) {
        $file_to_del = "uploads/dl_pdfs/" . $row_file['pdf_file'];
        if (file_exists($file_to_del)) {
            unlink($file_to_del);
        }
        mysqli_query($ak47_conn, "DELETE FROM `dl_pdf_records` WHERE id='$del_id' AND userid='$appliedby'");
        echo "<script>
            Swal.fire('Deleted!', 'Record removed successfully.', 'success').then(() => {
                window.location.href = 'dl_pdf_list.php';
            });
        </script>";
    }
}
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="icon-item bg-danger-subtle shadow-none me-3">
                        <span class="fas fa-list-alt text-danger fs-4"></span>
                    </div>
                    <div>
                        <h6 class="text-danger fs-10 mb-0">Transport Records</h6>
                        <h4 class="text-primary fw-bold mb-0">DL PDF Download <span class="text-danger fw-medium">History</span></h4>
                    </div>
                </div>
                <div class="col-md-auto mt-3 mt-md-0">
                    <a href="dl_pdf.php" class="btn btn-sm btn-danger shadow-none fw-bold">
                        <i class="fas fa-plus me-1"></i> Generate New DL PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm border-top border-4 border-danger">
    <div class="card-body p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0" id="dlPdfTable">
                <thead class="bg-danger text-white">
                    <tr class="text-center">
                        <th style="width: 60px;">#</th>
                        <th>DL Number</th>
                        <th>Date of Birth</th>
                        <th>Txn ID</th>
                        <th>Generated On</th>
                        <th>Status</th>
                        <th style="width: 180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($ak47_conn, "SELECT * FROM `dl_pdf_records` WHERE userid='$appliedby' ORDER BY id DESC");
                    
                    if (mysqli_num_rows($query) > 0) {
                        $sn = 1;
                        while ($row = mysqli_fetch_assoc($query)) {
                            $pdf_path = "../uploads/dl_pdfs/" . $row['pdf_file'];
                            $file_exists = file_exists($pdf_path);
                    ?>
                        <tr class="text-center">
                            <td class="fw-bold"><?php echo $sn++; ?></td>
                            <td>
                                <span class="badge bg-primary fs-11"><?php echo htmlspecialchars($row['dl_number']); ?></span>
                            </td>
                            <td class="fw-semibold text-secondary"><?php echo htmlspecialchars($row['dob']); ?></td>
                            <td class="small text-muted"><?php echo htmlspecialchars($row['txn_id']); ?></td>
                            <td class="small"><?php echo date('d-M-Y h:i A', strtotime($row['created_at'])); ?></td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success px-2 py-1">
                                    <i class="fas fa-check-circle me-1"></i><?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($file_exists && !empty($row['pdf_file'])): ?>
                                    <!-- View/Open in New Tab -->
                                    <a href="<?php echo $pdf_path; ?>" target="_blank" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View PDF">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <!-- Direct Download -->
                                    <a href="<?php echo $pdf_path; ?>" download class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Download PDF">
                                        <i class="fas fa-download"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-danger">File Missing</span>
                                <?php endif; ?>
                                
                                <!-- Delete Button -->
                                <button onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete Record">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-folder-open fa-3x mb-2 text-secondary"></i><br>
                                No DL PDF records found!
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This record and the generated PDF file will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'dl_pdf_list.php?delete_id=' + id;
        }
    });
}
</script>

<?php include('footer.php'); ?>