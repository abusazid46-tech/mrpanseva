<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
if (strtolower($userdata['usertype']) !== 'mainadmin') {
    header("Location:dashboard");
    exit();
}

// Each migration is safe to re-run: `check` says whether it is already applied.
// type column: [table, column]; type table: [table]; type enum: [table, column, value that must be allowed].
$migrations = [
    'nsdl2_ekyc_server' => [
        'title' => 'NSDL Server 2: ekycpancard.server',
        'type'  => 'column', 'target' => ['ekycpancard', 'server'],
        'sql'   => "ALTER TABLE `ekycpancard` ADD COLUMN `server` TINYINT NOT NULL DEFAULT 1",
    ],
    'nsdl2_ekyc_commission' => [
        'title' => 'NSDL Server 2: ekycpancard.commission_done',
        'type'  => 'column', 'target' => ['ekycpancard', 'commission_done'],
        'sql'   => "ALTER TABLE `ekycpancard` ADD COLUMN `commission_done` TINYINT NOT NULL DEFAULT 0",
    ],
    'nsdl2_user_rate' => [
        'title' => 'NSDL Server 2: loginusers.pnsdlekyc_2 (commission rate)',
        'type'  => 'column', 'target' => ['loginusers', 'pnsdlekyc_2'],
        'sql'   => "ALTER TABLE `loginusers` ADD COLUMN `pnsdlekyc_2` VARCHAR(10) NULL DEFAULT NULL",
    ],
    'ekyc_status_enum' => [
        'title' => 'NSDL eKYC: ekycpancard.status must allow Pending',
        'type'  => 'enum', 'target' => ['ekycpancard', 'status', 'Pending'],
        'sql'   => "ALTER TABLE `ekycpancard` MODIFY `status` ENUM('Success','Pending','Failed') NOT NULL DEFAULT 'Pending'",
    ],
    'uti_user_rate_1' => [
        'title' => 'UTI Coupon: loginusers.uti_rate_1 (Physical price)',
        'type'  => 'column', 'target' => ['loginusers', 'uti_rate_1'],
        'sql'   => "ALTER TABLE `loginusers` ADD COLUMN `uti_rate_1` VARCHAR(10) NULL DEFAULT NULL",
    ],
    'uti_user_rate_2' => [
        'title' => 'UTI Coupon: loginusers.uti_rate_2 (E-Coupon price)',
        'type'  => 'column', 'target' => ['loginusers', 'uti_rate_2'],
        'sql'   => "ALTER TABLE `loginusers` ADD COLUMN `uti_rate_2` VARCHAR(10) NULL DEFAULT NULL",
    ],
    'uti_psa_table' => [
        'title' => 'UTI Coupon: uti_psa table',
        'type'  => 'table', 'target' => ['uti_psa'],
        'sql'   => "CREATE TABLE `uti_psa` (`id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY, `user_id` INT NOT NULL, `username` VARCHAR(50) NOT NULL, `vle_id` VARCHAR(60) NOT NULL, `registration_code` VARCHAR(30) NULL, `vle_name` VARCHAR(150) NOT NULL, `mobile` VARCHAR(15) NOT NULL, `created_at` DATETIME NOT NULL, UNIQUE KEY `vle_id` (`vle_id`))",
    ],
    'uti_subscription_table' => [
        'title' => 'UTI Coupon: uti_subscription table',
        'type'  => 'table', 'target' => ['uti_subscription'],
        'sql'   => "CREATE TABLE `uti_subscription` (`user_id` INT NOT NULL PRIMARY KEY, `username` VARCHAR(50) NOT NULL, `fee` DECIMAL(10,2) NOT NULL DEFAULT 0, `activated_at` DATETIME NOT NULL)",
    ],
    'aadhaar_link_orders_table' => [
        'title' => 'Aadhaar Mobile Link: aadhaar_link_orders table',
        'type'  => 'table', 'target' => ['aadhaar_link_orders'],
        'sql'   => "CREATE TABLE `aadhaar_link_orders` (`id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY, `order_id` VARCHAR(40) NOT NULL, `user_id` INT NOT NULL, `username` VARCHAR(50) NOT NULL, `customer_name` VARCHAR(150) NOT NULL, `aadhaar_last4` VARCHAR(4) NOT NULL, `mobile` VARCHAR(10) NOT NULL, `amount` DECIMAL(10,2) NOT NULL DEFAULT 0, `old_balance` DECIMAL(15,2) NOT NULL DEFAULT 0, `new_balance` DECIMAL(15,2) NOT NULL DEFAULT 0, `application_no` VARCHAR(40) NULL, `srn_number` VARCHAR(60) NULL, `status` VARCHAR(20) NOT NULL DEFAULT 'Pending', `remark` VARCHAR(255) NULL, `created_at` DATETIME NOT NULL, UNIQUE KEY `order_id` (`order_id`), KEY `user_id` (`user_id`))",
    ],
    'app_keys_table' => [
        'title' => 'API Key Setup: app_keys table',
        'type'  => 'table', 'target' => ['app_keys'],
        'sql'   => "CREATE TABLE `app_keys` (`k` VARCHAR(50) NOT NULL PRIMARY KEY, `v` TEXT NOT NULL, `updated_at` DATETIME NOT NULL)",
    ],
];

function migration_applied($conn, $m) {
    if ($m['type'] === 'column') {
        $q = $conn->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
        $q->execute($m['target']);
    } elseif ($m['type'] === 'enum') {
        $q = $conn->prepare("SELECT COLUMN_TYPE FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
        $q->execute([$m['target'][0], $m['target'][1]]);
        $type = $q->fetchColumn();
        return $type !== false && stripos($type, "'" . $m['target'][2] . "'") !== false;
    } else {
        $q = $conn->prepare("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
        $q->execute($m['target']);
    }
    return $q->fetchColumn() > 0;
}

function table_exists($conn, $t) {
    $q = $conn->prepare("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
    $q->execute([$t]);
    return $q->fetchColumn() > 0;
}

$results = [];
if (isset($_POST['run'])) {
    $ids = $_POST['run'] === 'all' ? array_keys($migrations) : [$_POST['run']];
    foreach ($ids as $id) {
        if (!isset($migrations[$id]) || migration_applied($conn, $migrations[$id])) {
            continue;
        }
        $m = $migrations[$id];
        if (in_array($m['type'], ['column', 'enum']) && !table_exists($conn, $m['target'][0])) {
            $results[] = ['bad', $m['title'], 'Table ' . $m['target'][0] . ' does not exist'];
            continue;
        }
        try {
            $conn->exec($m['sql']);
            $results[] = ['ok', $m['title'], 'Applied'];
        } catch (Exception $e) {
            $results[] = ['bad', $m['title'], $e->getMessage()];
        }
    }
}
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-database"></i> Database Migration</h3></div>
        <div class="card-body">
          <?php foreach ($results as $r): ?>
            <div class="alert alert-<?= $r[0] === 'ok' ? 'success' : 'danger' ?>"><b><?= htmlspecialchars($r[1]) ?></b>: <?= htmlspecialchars($r[2]) ?></div>
          <?php endforeach; ?>

          <p class="text-muted">Run these once on every database (local and live). Applied changes are detected automatically and skipped. Take a database backup before running on live.</p>

          <form method="post">
            <table class="table table-bordered">
              <thead class="thead-light"><tr><th>Migration</th><th>Status</th><th></th></tr></thead>
              <tbody>
              <?php $pending = 0; foreach ($migrations as $id => $m):
                  $done = migration_applied($conn, $m);
                  $pending += $done ? 0 : 1; ?>
                <tr>
                  <td><?= htmlspecialchars($m['title']) ?><div class="text-muted small"><code><?= htmlspecialchars($m['sql']) ?></code></div></td>
                  <td><span class="badge badge-<?= $done ? 'success' : 'warning' ?>"><?= $done ? 'Applied' : 'Pending' ?></span></td>
                  <td><?php if (!$done): ?><button type="submit" name="run" value="<?= htmlspecialchars($id) ?>" class="btn btn-outline-primary btn-sm">Run</button><?php endif; ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
            <?php if ($pending): ?>
              <button type="submit" name="run" value="all" class="btn btn-primary" onclick="return confirm('Run all pending migrations?')">Run All Pending (<?= $pending ?>)</button>
            <?php else: ?>
              <div class="alert alert-success mb-0">Database is up to date.</div>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>
