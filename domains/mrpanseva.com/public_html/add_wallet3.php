<?php include('includes/header.php'); ?>
<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
<?php
if (!in_array($userdata['usertype'], ["retailer","distributor","supdistributor","mainadmin"])) {
    header("Location:../");
    exit;
}
?>

<main class="app-content">
<div class="container-fluid">

<div class="card card-primary">
  <div class="card-header"><h3 class="card-title"><i class="fas fa-qrcode"></i> Add Wallet (QR Pay)</h3></div>
  <div class="card-body">
    <div class="row mb-3">
      <?php foreach ([500, 1000, 2000, 3000, 5000] as $a): ?>
      <div class="col"><button type="button" class="btn btn-outline-primary btn-block" onclick="setAmount(<?= $a ?>)">₹<?= $a ?></button></div>
      <?php endforeach; ?>
    </div>
    <div class="form-group row">
      <div class="col-sm-6">
        <label>Enter Amount</label>
        <input type="number" id="amount" class="form-control" placeholder="Enter Amount" min="1" max="5000" required>
      </div>
      <div class="col-sm-6">
        <label>Action</label>
        <button type="button" id="payBtn" class="btn btn-primary btn-block">Generate QR</button>
      </div>
    </div>
  </div>
</div>

<div class="card card-primary">
  <div class="card-header"><h3 class="card-title"><i class="fas fa-list"></i> Pay History</h3></div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">
      <thead><tr><th>Date</th><th>Amount</th><th>Order ID</th><th>UTR</th><th>Status</th></tr></thead>
      <tbody>
<?php
$stmt = $conn->prepare("SELECT * FROM online_pay WHERE customer_name = :u ORDER BY date DESC LIMIT 20");
$stmt->execute([':u' => $userdata['username']]);
foreach ($stmt->fetchAll() as $row) {
    $pending = strtolower($row['status']) === 'pending';
    echo '<tr data-order="' . htmlspecialchars($row['reference']) . '">' .
         '<td>' . htmlspecialchars($row['date']) . '</td>' .
         '<td>₹' . htmlspecialchars($row['amt']) . '</td>' .
         '<td>' . htmlspecialchars($row['orderid']) . '</td>' .
         '<td>' . htmlspecialchars((string) $row['utrno']) . '</td>' .
         '<td><b class="st">' . htmlspecialchars($row['status']) . '</b> ' .
         ($pending ? '<button type="button" class="btn btn-outline-primary btn-sm ml-2 check-row"><i class="fa fa-sync"></i> Check</button>' : '') .
         '</td></tr>';
}
?>
      </tbody>
    </table>
  </div>
</div>

</div>
</main>

<!-- QR modal -->
<div class="modal fade" id="qrModal" tabindex="-1" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-dialog-centered" style="max-width:380px">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Scan &amp; Pay ₹<span id="qrAmount"></span></h5>
        <button type="button" class="close" id="qrClose">&times;</button>
      </div>
      <div class="modal-body text-center">
        <div id="qrBox">
          <img id="qrImg" alt="QR" style="width:240px;height:240px;image-rendering:pixelated">
          <p class="mt-2 mb-1 text-muted small">Order: <span id="qrOrder"></span></p>
          <a id="qrLink" href="#" target="_blank" class="btn btn-outline-success btn-sm mb-2">Open payment page</a>
          <div>Expires in <b id="qrTimer" class="text-danger">05:00</b></div>
          <div class="text-muted small mt-1"><i class="fa fa-sync fa-spin"></i> Waiting for payment…</div>
        </div>
        <div id="qrResult" class="d-none"></div>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
</div>

<script>
function setAmount(v) { document.getElementById("amount").value = v; }

var QR_SECONDS = 300, orderId = null, pollTimer = null, tickTimer = null, remaining = 0;
var CLOSE_BTN = '<button class="btn btn-secondary btn-sm" onclick="location.reload()">Close</button>';

function stopTimers() { clearInterval(pollTimer); clearInterval(tickTimer); }

function showResult(html, reload) {
  stopTimers();
  $('#qrBox').addClass('d-none');
  $('#qrResult').removeClass('d-none').html(html);
  if (reload) setTimeout(function () { location.reload(); }, 2500);
}

function pollStatus() {
  $.post('wallet_qr_api.php', { action: 'status', order_id: orderId }, null, 'json').done(function (r) {
    if (!r.status) return;
    var s = String(r.order_status).toLowerCase();
    if (s === 'success') showResult('<h2 class="text-success">✅</h2><h5>Payment Successful</h5><p>Wallet credited.</p>', true);
    else if (s === 'failed') showResult('<h2 class="text-danger">❌</h2><h5>Payment Failed</h5>' + CLOSE_BTN);
    else if (s !== 'pending') showResult('<h2 class="text-warning">⚠️</h2><h5>' + $('<i>').text(r.order_status).html() + '</h5><p>Contact support with order ' + orderId + '.</p>' + CLOSE_BTN);
  });
}

function tick() {
  remaining--;
  var m = String(Math.floor(remaining / 60)).padStart(2, '0'), s = String(remaining % 60).padStart(2, '0');
  $('#qrTimer').text(m + ':' + s);
  if (remaining <= 0) {
    clearInterval(tickTimer);
    clearInterval(pollTimer);
    pollStatus(); // one last check in case the payment just landed
    setTimeout(function () {
      if (!$('#qrResult').hasClass('d-none')) return;
      showResult('<h2 class="text-warning">⏱</h2><h5>QR Expired</h5><p>If you already paid, use Check in Pay History.</p>' + CLOSE_BTN);
    }, 3000);
  }
}

$('#payBtn').on('click', function () {
  var $b = $(this), amt = $('#amount').val();
  if (!amt || amt < 1 || amt > 5000) { alert('Min ₹1 - Max ₹5000 allowed'); return; }
  $b.prop('disabled', true).text('Creating…');
  $.post('wallet_qr_api.php', { action: 'create', amount: amt }, null, 'json').done(function (r) {
    if (!r.status) { alert(r.message); return; }
    orderId = r.order_id;
    $('#qrAmount').text(r.amount);
    $('#qrOrder').text(r.order_id);
    $('#qrImg').attr('src', 'data:image/png;base64,' + r.qr);
    $('#qrLink').attr('href', r.payment_url || '#').toggle(!!r.payment_url);
    $('#qrBox').removeClass('d-none');
    $('#qrResult').addClass('d-none').empty();
    remaining = QR_SECONDS;
    $('#qrTimer').text('05:00');
    $('#qrModal').modal('show');
    pollTimer = setInterval(pollStatus, 5000);
    tickTimer = setInterval(tick, 1000);
  }).fail(function () { alert('Connection error'); })
    .always(function () { $b.prop('disabled', false).text('Generate QR'); });
});

$('#qrClose').on('click', function () {
  if (confirm('Close? If you already paid, the wallet is credited once the payment is confirmed.')) {
    stopTimers();
    location.reload();
  }
});

$(document).on('click', '.check-row', function () {
  var $btn = $(this), $tr = $btn.closest('tr');
  $btn.prop('disabled', true);
  $.post('wallet_qr_api.php', { action: 'status', order_id: $tr.data('order') }, null, 'json').done(function (r) {
    if (!r.status) { alert(r.message); $btn.prop('disabled', false); return; }
    var s = String(r.order_status).toLowerCase();
    $tr.find('.st').text(r.order_status);
    if (s === 'success') { $btn.remove(); setTimeout(function () { location.reload(); }, 1000); }
    else if (s !== 'pending') $btn.remove();
    else $btn.prop('disabled', false);
  });
});
</script>
</body>
</html>
