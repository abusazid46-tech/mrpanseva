<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/function.php');
require_once('./includes/apikeys.php');
require_once('./includes/uti.php');

$isAdmin = strtolower($userdata['usertype']) === 'mainadmin';
if (!in_array(strtolower($userdata['usertype']), ['mainadmin', 'supdistributor', 'distributor'])) {
    header("Location:dashboard");
    exit();
}
$h = function ($v) { return htmlspecialchars((string) $v); };
$msg = '';

// Save one downline user's coupon prices. A user can't be priced below the one who sets it.
if (isset($_POST['save_rate'])) {
    $uid = (int) $_POST['uid'];
    $tq = $conn->prepare("SELECT id FROM loginusers WHERE id = ? " . ($isAdmin ? "AND usertype != 'mainadmin'" : "AND createby = ?"));
    $tq->execute($isAdmin ? [$uid] : [$uid, $userdata['username']]);
    $bad = '';
    $vals = [];
    foreach ([1, 2] as $t) {
        $v = trim($_POST['rate_' . $t] ?? '');
        if ($v !== '' && (!is_numeric($v) || $v < 0)) {
            $bad = 'Prices must be numbers.';
        } elseif ($v !== '' && !$isAdmin && $v < uti_rate($t, $userdata)) {
            $bad = 'Price cannot be lower than your own (Rs. ' . uti_rate($t, $userdata) . ').';
        }
        $vals[$t] = $v;
    }
    if (!$tq->fetch()) {
        $msg = '<div class="alert alert-danger">User not found.</div>';
    } elseif ($bad !== '') {
        $msg = '<div class="alert alert-danger">' . $h($bad) . '</div>';
    } else {
        $conn->prepare("UPDATE loginusers SET uti_rate_1 = ?, uti_rate_2 = ? WHERE id = ?")
             ->execute([$vals[1] === '' ? null : $vals[1], $vals[2] === '' ? null : $vals[2], $uid]);
        $msg = '<div class="alert alert-success">Coupon prices updated.</div>';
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
          <h6 class="m-0 font-weight-bold">UTI Coupon - Price Setup</h6>
          <span class="badge badge-light text-dark">Default: Physical Rs. <?= $h(uti_default_rate(1)) ?> | E-Coupon Rs. <?= $h(uti_default_rate(2)) ?></span>
        </div>
        <div class="card-body">
          <?= $msg ?>
          <p class="text-muted mb-3">
            Price per coupon a user pays. Leave a field blank to use the default price<?= $isAdmin ? ' (set on API Key Setup)' : '' ?>.
            <?= $isAdmin ? '' : 'You cannot price a user below your own price.' ?>
          </p>
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%">
              <thead class="thead-light">
                <tr><th>User</th><th>Type</th><th>Created By</th><th>Physical (Rs.)</th><th>E-Coupon (Rs.)</th><th></th></tr>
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
    $id = (int) $u['id'];
    $forms .= '<form id="f' . $id . '" method="post"></form>';
    echo '<tr>' .
         '<td>' . $h($u['username']) . '<div class="text-muted small">' . $h($u['owner_name']) . '</div></td>' .
         '<td>' . $h(strtoupper($u['usertype'])) . '</td>' .
         '<td>' . $h($u['createby']) . '</td>' .
         '<td><input type="hidden" name="uid" value="' . $id . '" form="f' . $id . '">' .
         '<input type="number" step="0.01" min="0" name="rate_1" form="f' . $id . '" class="form-control" style="max-width:130px" placeholder="' . $h(uti_default_rate(1)) . '" value="' . $h($u['uti_rate_1'] ?? '') . '"></td>' .
         '<td><input type="number" step="0.01" min="0" name="rate_2" form="f' . $id . '" class="form-control" style="max-width:130px" placeholder="' . $h(uti_default_rate(2)) . '" value="' . $h($u['uti_rate_2'] ?? '') . '"></td>' .
         '<td><button type="submit" name="save_rate" form="f' . $id . '" class="btn btn-primary btn-sm">Save</button></td>' .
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
