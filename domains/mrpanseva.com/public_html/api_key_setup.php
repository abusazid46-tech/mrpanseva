<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/digikolkata.php');
require_once('./includes/digikolkata_pay.php');

if (strtolower($userdata['usertype']) !== 'mainadmin') {
    header("Location:dashboard");
    exit();
}

// name => [label, fallback constant, secret?]
$fields = [
    'DK_API_KEY'    => ['NSDL API Key (DigiKolkata)', DK_API_KEY, false],
    'DK_API_SECRET' => ['NSDL API Secret (DigiKolkata)', DK_API_SECRET, true],
    'DKP_TOKEN'     => ['Payment Gateway User Token (DigiKolkata)', DKP_TOKEN, true],
    'AADHAAR_API_BASE' => ['Aadhaar Mobile Link API Base URL (ends with /api/v1)', 'http://localhost/root/aadhaar_workflow/api/v1', false],
    'AADHAAR_API_KEY'  => ['Aadhaar Mobile Link API Key (retailer key)', '', true],
    'AADHAAR_LINK_RATE' => ['Aadhaar Mobile Link Charge (Rs. per request)', '0', false],
    'UTI_ACTIVATION_FEE' => ['UTI PSA Activation Charge (Rs.)', '0', false],
    'UTI_RATE_1'    => ['UTI Physical Coupon Rate (Rs. per coupon)', '107', false],
    'UTI_RATE_2'    => ['UTI E-Coupon Rate (Rs. per coupon)', '107', false],
];

$msg = '';
if (isset($_POST['save_keys'])) {
    foreach ($fields as $name => $f) {
        $val = trim($_POST[$name] ?? '');
        if ($val !== '') { // blank keeps the current value
            app_key_set($conn, $name, $val);
        }
    }
    $msg = '<div class="alert alert-success">Keys saved.</div>';
    $_POST = [];
}

function mask_key($v) {
    if ((is_numeric($v) && strlen($v) <= 6) || preg_match('#^https?://#', $v)) { // rates and URLs are not secret
        return $v;
    }
    return strlen($v) > 8 ? substr($v, 0, 4) . str_repeat('•', 8) . substr($v, -4) : str_repeat('•', strlen($v));
}
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-key"></i> API Key Setup</h3></div>
        <div class="card-body">
          <?= $msg ?>
          <p class="text-muted">Saved keys override the defaults in the code. Leave a field blank to keep its current value.</p>
          <form method="post" autocomplete="off">
            <?php foreach ($fields as $name => $f):
                $current = app_key($name, $f[1]);
                $src = app_key($name, '') !== '' ? 'saved here' : 'default from code';
            ?>
            <div class="form-group">
              <label><?= htmlspecialchars($f[0]) ?></label>
              <input type="text" name="<?= $name ?>" class="form-control" autocomplete="off"
                     placeholder="<?= htmlspecialchars($current === '' ? 'Not set' : mask_key($current)) ?>">
              <small class="text-muted">Current: <?= $current === '' ? 'not set' : htmlspecialchars(mask_key($current)) . ' (' . $src . ')' ?></small>
            </div>
            <?php endforeach; ?>
            <button type="submit" name="save_keys" class="btn btn-primary">Save Keys</button>
          </form>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include('includes/footer.php'); ?>
</body>
</html>
