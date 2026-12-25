<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/function.php');
require_once('./includes/nsdl2.php');

$isAdmin = strtolower($userdata['usertype']) === 'mainadmin';
if (!in_array(strtolower($userdata['usertype']), ['mainadmin', 'supdistributor', 'distributor'])) {
    header("Location:dashboard");
    exit();
}
$myRate = nsdl2_rate($userdata);
$msg = '';

// Save one downline user's rate. A user's rate can't go below the rate of the one who sets it.
if (isset($_POST['save_rate'])) {
    $uid  = (int) $_POST['uid'];
    $rate = $_POST['rate'];
    $tq = $conn->prepare("SELECT id FROM loginusers WHERE id = ? " . ($isAdmin ? "AND usertype != 'mainadmin'" : "AND createby = ?"));
    $tq->execute($isAdmin ? [$uid] : [$uid, $userdata['username']]);
    if (!$tq->fetch()) {
        $msg = '<div class="alert alert-danger">User not found.</div>';
    } elseif (!is_numeric($rate) || $rate < 0 || (!$isAdmin && $rate < $myRate)) {
        $msg = '<div class="alert alert-danger">Rate must be a number' . ($isAdmin ? '' : ' not lower than your own rate (Rs. ' . $myRate . ')') . '.</div>';
    } else {
        $conn->prepare("UPDATE loginusers SET pnsdlekyc_2 = ? WHERE id = ?")->execute([(string) $rate, $uid]);
        $msg = '<div class="alert alert-success">Rate updated.</div>';
    }
}
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold">NSDL Server 2 - Commission Setup</h6>
          <span class="badge badge-light text-dark">Your rate: Rs. <?= htmlspecialchars((string) $myRate) ?></span>
        </div>
        <div class="card-body">
          <?= $msg ?>
          <p class="text-muted mb-3">
            Rate = what the user pays per application. When an application succeeds, each user above earns the
            difference between the rate below them and their own rate. Users with no rate set pay Rs. <?= NSDL2_DEFAULT_RATE ?>.
          </p>
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%">
              <thead class="thead-light">
                <tr><th>User</th><th>Type</th><th>Created By</th><th>Rate (Rs.)</th><th></th></tr>
              </thead>
              <tbody>
<?php
$q = $isAdmin
    ? $conn->query("SELECT * FROM loginusers WHERE usertype != 'mainadmin' ORDER BY id DESC")
    : $conn->prepare("SELECT * FROM loginusers WHERE createby = ? ORDER BY id DESC");
if (!$isAdmin) {
    $q->execute([$userdata['username']]);
}
$forms = '';
while ($u = $q->fetch(PDO::FETCH_ASSOC)) {
    $forms .= '<form id="f' . (int) $u['id'] . '" method="post"></form>';
    echo '<tr>' .
         '<td>' . htmlspecialchars($u['username']) . '<div class="text-muted small">' . htmlspecialchars($u['owner_name']) . '</div></td>' .
         '<td>' . htmlspecialchars(strtoupper($u['usertype'])) . '</td>' .
         '<td>' . htmlspecialchars($u['createby']) . '</td>' .
         '<td><input type="hidden" name="uid" value="' . (int) $u['id'] . '" form="f' . (int) $u['id'] . '">' .
         '<input type="number" step="0.01" min="0" name="rate" form="f' . (int) $u['id'] . '" class="form-control" style="max-width:140px" value="' . htmlspecialchars((string) nsdl2_rate($u)) . '"></td>' .
         '<td><button type="submit" name="save_rate" form="f' . (int) $u['id'] . '" class="btn btn-primary btn-sm">Save</button></td>' .
         '</tr>';
}
?>
              </tbody>
            </table>
            <?= $forms ?>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>
