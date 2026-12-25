<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/function.php');
require_once('./includes/digikolkata.php');
require_once('./includes/uti.php');
uti_psa_table($conn);

$h = function ($v) { return htmlspecialchars((string) $v); };
$fee = uti_activation_fee();

// Subscribed users always land on the PSA page.
if (uti_has_subscription($conn, $userdata['id'])) {
    uti_redirect('uti_psa');
}

$msg = '';
if (isset($_POST['activate'])) {
    list($ok, $text) = uti_activate_subscription($conn, $userdata);
    if ($ok) {
        // With a complete profile the PSA is created right away; otherwise the PSA page explains what to fix.
        list($pok, $ptext) = uti_create_psa_from_profile($conn, $userdata);
        $_SESSION['uti_flash'] = $pok
            ? ['success', 'UTI service activated and PSA created.']
            : ['warning', 'UTI service activated. PSA not created yet: ' . $ptext];
        uti_redirect('uti_psa');
    }
    $msg = '<div class="alert alert-danger">' . $h($text) . '</div>';
}
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">
      <?= $msg ?>
      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-power-off"></i> UTI Service Activation</h3></div>
        <div class="card-body">
          <p class="text-muted">Activate the UTI coupon service to create your PSA account and buy coupons.</p>
          <p><b>Activation charge:</b> <?= $fee > 0 ? 'Rs. ' . $h($fee) . ' (debited from your wallet)' : 'Free' ?></p>
          <form method="post">
            <button type="submit" name="activate" class="btn btn-success"
              onclick="return confirm('Activate UTI service?<?= $fee > 0 ? ' Rs. ' . $h($fee) . ' will be debited from your wallet.' : '' ?>')">
              <i class="fa fa-power-off"></i> Activate UTI Service</button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>
