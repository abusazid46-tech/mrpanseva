<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/function.php');
require_once('./includes/digikolkata.php');
require_once('./includes/uti.php');
uti_psa_table($conn);
uti_require_psa($conn, $userdata);

$h = function ($v) { return htmlspecialchars((string) $v); };
$isAdmin = strtolower($userdata['usertype']) === 'mainadmin';

$msg = '';
if (isset($_POST['buy'])) {
    list($ok, $text) = uti_buy($conn, $userdata, trim($_POST['vle_id'] ?? ''), (int) ($_POST['qty'] ?? 0), (int) ($_POST['type'] ?? 0));
    $msg = '<div class="alert alert-' . ($ok ? 'success' : 'danger') . '">' . $h($text) . '</div>';
    $b = $conn->prepare("SELECT balance FROM loginusers WHERE id = ?");
    $b->execute([$userdata['id']]);
    $userdata['balance'] = $b->fetchColumn();
}

// Admin only: act on an order left pending after a provider timeout or error.
if ($isAdmin && isset($_POST['pending_action'])) {
    $oid = (int) ($_POST['oid'] ?? 0);
    list($ok, $text) = $_POST['pending_action'] === 'buy' ? uti_admin_buy_pending($conn, $oid) : uti_admin_reject_pending($conn, $oid);
    $msg = '<div class="alert alert-' . ($ok ? 'success' : 'danger') . '">' . $h($text) . '</div>';
}

$ps = $conn->prepare("SELECT vle_id, vle_name FROM uti_psa WHERE user_id = ? ORDER BY id DESC");
$ps->execute([$userdata['id']]);
$psas = $ps->fetchAll(PDO::FETCH_ASSOC);
$sel = $_POST['vle_id'] ?? $_GET['vle_id'] ?? '';

$fromdate = date('Y-m-d', strtotime($_POST['fromdate'] ?? 'today'));
$todate   = date('Y-m-d', strtotime($_POST['todate'] ?? 'today'));
$sql = "SELECT * FROM couponreq WHERE " . ($isAdmin ? '' : 'user = :u AND ') . "datetime BETWEEN :f AND :t ORDER BY id DESC";
$q = $conn->prepare($sql);
$params = [':f' => $fromdate . ' 00:00:00', ':t' => $todate . ' 23:59:59'];
if (!$isAdmin) {
    $params[':u'] = $userdata['username'];
}
$q->execute($params);
$orders = $q->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">
      <?= $msg ?>

      <div class="card card-primary mb-4">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-ticket"></i> Buy UTI Coupon</h3></div>
        <div class="card-body">
          <?php if (!$psas): ?>
            <div class="alert alert-warning">No PSA found. <a href="uti_psa">Create your PSA</a> first.</div>
          <?php else: ?>
          <form method="post" class="form-row" id="buyForm">
            <div class="form-group col-md-4">
              <label>PSA</label>
              <select name="vle_id" class="form-control" required>
                <?php foreach ($psas as $p): ?>
                  <option value="<?= $h($p['vle_id']) ?>" <?= $sel === $p['vle_id'] ? 'selected' : '' ?>><?= $h($p['vle_id'] . ' - ' . $p['vle_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-3">
              <label>Coupon Type</label>
              <select name="type" id="ctype" class="form-control">
                <?php foreach (uti_types() as $k => $name): ?>
                  <option value="<?= $k ?>" data-rate="<?= uti_rate($k, $userdata) ?>"><?= $h($name) ?> (Rs. <?= uti_rate($k, $userdata) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group col-md-2">
              <label>Qty (min <?= UTI_MIN_QTY ?>)</label>
              <input type="number" name="qty" id="cqty" class="form-control" min="<?= UTI_MIN_QTY ?>" value="<?= UTI_MIN_QTY ?>" required>
            </div>
            <div class="form-group col-md-3">
              <label>Total</label>
              <input type="text" id="ctotal" class="form-control" readonly>
            </div>
            <div class="col-12">
              <button type="submit" name="buy" class="btn btn-primary" onclick="return confirm('Buy coupons? The amount is debited from your wallet.')">Buy Coupon</button>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-list"></i> Coupon Orders</h3></div>
        <div class="card-body">
          <form method="post" class="form-inline mb-3">
            <input type="date" name="fromdate" value="<?= $h($fromdate) ?>" class="form-control mr-2">
            <input type="date" name="todate" value="<?= $h($todate) ?>" class="form-control mr-2">
            <button type="submit" name="filter" class="btn btn-primary">Search</button>
          </form>
          <div class="table-responsive">
            <table class="table table-bordered" id="couponTable">
              <thead class="thead-light"><tr><th>Order ID</th><th>User</th><th>PSA</th><th>Type</th><th>Qty</th><th>Amount</th><th>Balance</th><th>Date</th><th>Remark</th><th>Status</th></tr></thead>
              <tbody>
              <?php foreach ($orders as $o): $st = strtolower($o['status']); ?>
                <tr>
                  <td><?= $h($o['order_id']) ?></td>
                  <td><?= $h($o['user']) ?></td>
                  <td><?= $h($o['vle_id']) ?><div class="small text-muted"><?= $h($o['vle_name']) ?></div></td>
                  <td><?= $h($o['type']) ?></td>
                  <td><?= $h($o['qty']) ?></td>
                  <td>Rs. <?= number_format((float) $o['amount'], 2) ?></td>
                  <td>Old: <?= number_format((float) $o['old_bal'], 2) ?><br>New: <?= number_format((float) $o['new_bal'], 2) ?></td>
                  <td><?= $h($o['datetime']) ?></td>
                  <td class="remark"><?= $h($o['remark']) ?></td>
                  <td class="text-center">
                    <span class="badge badge-<?= $st === 'approved' ? 'success' : ($st === 'failed' ? 'danger' : 'warning') ?>"><?= strtoupper($h($o['status'])) ?></span>
                    <?php if ($st !== 'failed'): ?>
                      <br><button type="button" class="btn btn-outline-primary btn-sm mt-1 check-order" data-order="<?= $h($o['order_id']) ?>"><i class="fa fa-sync"></i> Check</button>
                    <?php endif; ?>
                    <?php if ($isAdmin && $st === 'pending'): ?>
                      <form method="post" style="display:inline">
                        <input type="hidden" name="oid" value="<?= (int) $o['id'] ?>">
                        <button type="submit" name="pending_action" value="buy" class="btn btn-success btn-sm" onclick="return confirm('Buy these coupons now at the provider? Check the status first if unsure.')">Buy</button>
                        <button type="submit" name="pending_action" value="reject" class="btn btn-danger btn-sm" onclick="return confirm('Reject this order and refund the user?')">Reject</button>
                      </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
<?php include('includes/footer.php'); ?>
<script>
  function calcTotal() {
    var rate = parseFloat($('#ctype option:selected').data('rate')) || 0;
    $('#ctotal').val('Rs. ' + (rate * (parseInt($('#cqty').val(), 10) || 0)).toFixed(2));
  }
  $('#ctype, #cqty').on('input change', calcTotal);
  calcTotal();

  $(document).on('click', '.check-order', function () {
    var $b = $(this), $r = $b.closest('tr');
    $b.prop('disabled', true);
    $.post('uti_check.php', { check_order: $b.data('order') }, null, 'json').done(function (r) {
      $r.find('.remark').text(r.status ? r.response : r.message);
    }).always(function () { $b.prop('disabled', false); });
  });
</script>
</body>
</html>
