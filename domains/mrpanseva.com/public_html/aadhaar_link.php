<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
require_once('./includes/function.php');
require_once('./includes/aadhaar_link.php');
al_table($conn);

$h = function ($v) { return htmlspecialchars((string) $v); };
$isAdmin = strtolower($userdata['usertype']) === 'mainadmin';
$rate = al_rate();

$msg = '';
if (isset($_POST['submit_link'])) {
    list($ok, $text) = al_submit($conn, $userdata, $_POST['name'] ?? '', $_POST['aadhaar'] ?? '', $_POST['mobile'] ?? '');
    $msg = '<div class="alert alert-' . ($ok ? 'success' : 'danger') . '">' . $h($text) . '</div>';
    $b = $conn->prepare("SELECT balance FROM loginusers WHERE id = ?");
    $b->execute([$userdata['id']]);
    $userdata['balance'] = $b->fetchColumn();
}

$fromdate = date('Y-m-d', strtotime($_POST['fromdate'] ?? '-7 days'));
$todate   = date('Y-m-d', strtotime($_POST['todate'] ?? 'today'));
$q = $conn->prepare("SELECT * FROM aadhaar_link_orders WHERE " . ($isAdmin ? '' : 'user_id = :u AND ') . "created_at BETWEEN :f AND :t ORDER BY id DESC");
$params = [':f' => $fromdate . ' 00:00:00', ':t' => $todate . ' 23:59:59'];
if (!$isAdmin) {
    $params[':u'] = $userdata['id'];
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
        <div class="card-header"><h3 class="card-title"><i class="fa fa-link"></i> Aadhaar Mobile Link</h3></div>
        <div class="card-body">
          <p class="text-muted">Submit the customer's Aadhaar and the mobile number to be linked. <b>Charge:</b> <?= $rate > 0 ? 'Rs. ' . $h($rate) : 'Free' ?>
            (refunded automatically if the request is rejected). Only get the customer's consent before submitting.</p>
          <form method="post" class="form-row" autocomplete="off">
            <div class="form-group col-md-4"><label>Customer Name</label><input name="name" class="form-control" required></div>
            <div class="form-group col-md-4"><label>Aadhaar Number</label><input name="aadhaar" class="form-control" maxlength="12" inputmode="numeric" pattern="[0-9]{12}" required></div>
            <div class="form-group col-md-4"><label>Mobile Number</label><input name="mobile" class="form-control" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" required></div>
            <div class="col-12">
              <button type="submit" name="submit_link" class="btn btn-primary" onclick="return confirm('Submit this request?<?= $rate > 0 ? ' Rs. ' . $h($rate) . ' will be debited from your wallet.' : '' ?>')">Submit</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-header"><h3 class="card-title"><i class="fa fa-list"></i> Requests</h3></div>
        <div class="card-body">
          <form method="post" class="form-inline mb-3">
            <input type="date" name="fromdate" value="<?= $h($fromdate) ?>" class="form-control mr-2">
            <input type="date" name="todate" value="<?= $h($todate) ?>" class="form-control mr-2">
            <button type="submit" name="filter" class="btn btn-primary">Search</button>
          </form>
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="thead-light"><tr><th>Order ID</th><?= $isAdmin ? '<th>User</th>' : '' ?><th>Customer</th><th>Aadhaar</th><th>Mobile</th><th>Amount</th><th>Date</th><th>Remark / SRN</th><th>Status</th></tr></thead>
              <tbody>
              <?php foreach ($orders as $o): $st = $o['status']; ?>
                <tr data-order="<?= $h($o['order_id']) ?>">
                  <td><?= $h($o['order_id']) ?><div class="small text-muted"><?= $h($o['application_no']) ?></div></td>
                  <?= $isAdmin ? '<td>' . $h($o['username']) . '</td>' : '' ?>
                  <td><?= $h($o['customer_name']) ?></td>
                  <td>XXXX-XXXX-<?= $h($o['aadhaar_last4']) ?></td>
                  <td><?= $h($o['mobile']) ?></td>
                  <td>Rs. <?= number_format((float) $o['amount'], 2) ?></td>
                  <td><?= $h($o['created_at']) ?></td>
                  <td class="remark"><?= $h($o['srn_number'] ? 'SRN: ' . $o['srn_number'] : $o['remark']) ?></td>
                  <td class="text-center">
                    <span class="badge badge-status badge-<?= $st === 'Success' ? 'success' : ($st === 'Failed' ? 'danger' : 'warning') ?>"><?= strtoupper($h($st)) ?></span>
                    <?php if ($st === 'Pending' && $o['application_no']): ?>
                      <br><button type="button" class="btn btn-outline-primary btn-sm mt-1 check-link" data-order="<?= $h($o['order_id']) ?>"><i class="fa fa-sync"></i> Check</button>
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
  function checkLink($btn) {
    var $row = $btn.closest('tr');
    $btn.prop('disabled', true);
    return $.post('aadhaar_link_check.php', { order_id: $btn.data('order') }, null, 'json').done(function (r) {
      if (!r.status) { return; }
      var cls = r.order_status === 'Success' ? 'badge-success' : (r.order_status === 'Failed' ? 'badge-danger' : 'badge-warning');
      $row.find('.badge-status').attr('class', 'badge badge-status ' + cls).text(r.order_status.toUpperCase());
      $row.find('.remark').text(r.srn_number ? 'SRN: ' + r.srn_number : (r.remark || ''));
      if (r.order_status !== 'Pending') { $btn.remove(); }
    }).always(function () { $btn.prop('disabled', false); });
  }
  $(document).on('click', '.check-link', function () { checkLink($(this)); });

  // Auto check: first 10 pending requests on load, then every 2 minutes.
  function autoCheckLinks() {
    $('.check-link:not(:disabled)').slice(0, 10).each(function (i) {
      var $b = $(this);
      setTimeout(function () { checkLink($b); }, i * 400);
    });
  }
  $(function () { autoCheckLinks(); setInterval(autoCheckLinks, 120000); });
</script>
</body>
</html>
