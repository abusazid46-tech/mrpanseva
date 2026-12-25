<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/function.php');
require_once('./includes/digikolkata.php');
require_once('./includes/uti.php');
uti_psa_table($conn);
uti_require_subscription($conn, $userdata);

$h = function ($v) { return htmlspecialchars((string) $v); };

$msg = '';
if (!empty($_SESSION['uti_flash'])) {
    $msg = '<div class="alert alert-' . $_SESSION['uti_flash'][0] . '">' . $h($_SESSION['uti_flash'][1]) . '</div>';
    unset($_SESSION['uti_flash']);
}
if (isset($_POST['create_psa'])) {
    list($ok, $text) = uti_create_psa_from_profile($conn, $userdata);
    $msg = '<div class="alert alert-' . ($ok ? 'success' : 'danger') . '">' . $h($text) . '</div>';
}

$list = $conn->prepare("SELECT * FROM uti_psa WHERE user_id = ? ORDER BY id DESC");
$list->execute([$userdata['id']]);
$psas = $list->fetchAll(PDO::FETCH_ASSOC);

// Profile values are never shown, only whether each requirement is met.
$req   = $psas ? [] : uti_profile_requirements($conn, $userdata['id']);
$ready = $req && !in_array(false, array_column($req, 2), true);
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">
      <?= $msg ?>

      <?php if (!$psas): ?>
      <div class="card card-primary mb-4">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-user-plus"></i> Create UTI PSA</h3></div>
        <div class="card-body">
          <p class="text-muted">Your PSA account is created from your profile details. Every item below must be valid.</p>
          <table class="table table-bordered">
            <thead class="thead-light"><tr><th>Profile requirement</th><th style="width:100px">Check</th></tr></thead>
            <tbody>
            <?php foreach ($req as $r): ?>
              <tr>
                <td><?= $h($r[0]) ?></td>
                <td><?= $r[2] ? '<span class="badge badge-success">OK</span>' : '<span class="badge badge-danger">Fix</span>' ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
          <?php if ($ready): ?>
            <form method="post"><button type="submit" name="create_psa" class="btn btn-success"><i class="fa fa-user-plus"></i> Create PSA</button></form>
          <?php else: ?>
            <div class="alert alert-warning">Complete the items marked Fix in your profile, then come back.</div>
            <a href="edit_profile" class="btn btn-primary"><i class="fa fa-user-edit"></i> Edit Profile</a>
          <?php endif; ?>
        </div>
      </div>
      <?php else: ?>
      <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-list"></i> My PSA List</h3></div>
        <div class="card-body table-responsive">
          <table class="table table-bordered">
            <thead class="thead-light"><tr><th>VLE ID</th><th>Reg. Code</th><th>Name</th><th>Mobile</th><th>Created</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($psas as $p): ?>
              <tr>
                <td><?= $h($p['vle_id']) ?></td><td><?= $h($p['registration_code']) ?></td>
                <td><?= $h($p['vle_name']) ?></td><td><?= $h($p['mobile']) ?></td><td><?= $h($p['created_at']) ?></td>
                <td><a class="btn btn-success btn-sm" href="uti_coupon?vle_id=<?= urlencode($p['vle_id']) ?>">Buy Coupon</a></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </main>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>
