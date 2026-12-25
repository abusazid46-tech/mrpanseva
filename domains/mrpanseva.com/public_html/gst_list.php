<?php 
include('includes/header.php');

// Database connection & Session check
$userid = $_SESSION['username'] ?? ($_SESSION['user_id'] ?? null);

if (!$userid) {
    echo '<script>window.location = "login.php"</script>';
    exit();
}

// 1. Logged-in user ki sahi Numeric ID database se nikalenge
$userQuery = $conn->prepare("SELECT id FROM loginusers WHERE username = :u OR id = :uid");
$userQuery->execute([':u' => $userid, ':uid' => $userid]);
$userData = $userQuery->fetch(PDO::FETCH_ASSOC);
$current_user_id = $userData['id'] ?? 0;
?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header bg-primary text-white">
                                <h3 class="card-title mb-0"><i class="fa fa-list"></i> &nbsp;GST Registration Applications List</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Applicant Name</th>
                                                <th>Trade Name</th>
                                                <th>Mobile</th>
                                                <th>State</th>
                                                <th>Amount</th>
                                                <th>Balance</th>
                                                <th>Date & Time</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // 2. Sirf usi user ka data fetch hoga jisne apply kiya hai
                                            $stmt = $conn->prepare("SELECT * FROM gst_applications WHERE user_id = ? ORDER BY id DESC");
                                            $stmt->execute([$current_user_id]);
                                            $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                            if (count($applications) > 0) {
                                                foreach ($applications as $row) {
                                                    $status = strtolower($row['status']);
                                                    
                                                    // Status ke hisaab se Badge ka rang
                                                    $badge_class = 'badge-warning';
                                                    if ($status == 'success' || $status == 'approved') {
                                                        $badge_class = 'badge-success';
                                                    } elseif ($status == 'rejected') {
                                                        $badge_class = 'badge-danger';
                                                    }

                                                    echo "<tr>";
                                                    echo "<td>#" . htmlspecialchars($row['id']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['name_card'] ?? '') . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['name_aadhaar'] ?? '') . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['mob_num'] ?? '') . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['user_state'] ?? '') . "</td>";
                                                    
                                                    // Amount aur Balance columns (Agar table me columns ke naam alag hain jaise 'amount' / 'closing_balance', to aap bata sakte hain)
                                                    echo "<td>Rs." . htmlspecialchars($row['amount'] ?? '0') . "</td>";
                                                    echo "<td>Rs." . htmlspecialchars($row['balance'] ?? '0') . "</td>";

                                                    echo "<td>" . htmlspecialchars($row['date_time'] ?? '') . "</td>";
                                                    echo "<td><span class='badge {$badge_class} p-2'>" . strtoupper(htmlspecialchars($row['status'] ?? 'Pending')) . "</span></td>";
                                                    
                                                    // Action Buttons
                                                    echo "<td>";
                                                    // View Receipt button
                                                    echo "<a href='gst-receipt.php?order_id=" . $row['id'] . "' target='_blank' class='btn btn-xs btn-info mb-1 mr-1'><i class='fa fa-print'></i> View Receipt</a><br>";
                                                    
                                                    // Agar Success/Approved hai aur PDF uploaded hai toh Download Certificate button
                                                    if (($status == 'success' || $status == 'approved') && !empty($row['admin_pdf'])) {
                                                        echo "<a href='" . htmlspecialchars($row['admin_pdf']) . "' target='_blank' class='btn btn-xs btn-success mb-1'><i class='fa fa-download'></i> Download GST Certificate</a>";
                                                    }
                                                    
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='10' class='text-center text-danger'>No GST applications found for your account!</td></tr>";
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
        </main>
    </div>
</div>
<?php include('includes/footer.php');?>
</body>
</html>