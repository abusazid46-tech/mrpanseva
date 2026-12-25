<?php include('includes/header.php'); ?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php if (strtoupper($mw_data['pantype'])==="NSDL E-KYC SERVICE" || strtoupper($mw_data['pantype'])==="BOTH SERVICE ACTIVE") {
    // allowed
} else {
    header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}
?>
<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">

      <style>
        .card.shadow { box-shadow: 0 10px 24px rgba(0,0,0,.06) !important; }
        .card-header { background: linear-gradient(90deg,#1f6feb,#4a90e2); color:#fff; }
        .card-header .m-0 { color:#fff !important; }
        .filter-row .form-control { height: 42px; }
        .filter-row .btn { height: 42px; }
        .table thead th { white-space: nowrap; font-size: .9rem; }
        .table td { vertical-align: middle; font-size: .92rem; }
        .meta { font-size:.8rem; color:#6c757d; }
        .amount, .balance { text-align:right; font-variant-numeric: tabular-nums; }
        .badge-status { font-size:.75rem; padding:.45rem .6rem; }
        @media (max-width: 767.98px){
          .stack-sm { display:block; margin-top:.25rem; }
        }
      </style>

      <!-- DataTales Example -->
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold">NSDL e-KYC PAN History (Server 2)</h6>
          <span class="badge badge-light text-dark">Server 2</span>
        </div>

        <div class="card-body">

          <!-- Filters -->
          <form class="row filter-row g-2 mb-3" method="post" action="">
            <div class="col-md-4 mb-2">
              <input type="date" name="fromdate" value="<?= htmlspecialchars(date('Y-m-d')) ?>" class="form-control" required>
            </div>
            <div class="col-md-4 mb-2">
              <input type="date" name="todate" value="<?= htmlspecialchars(date('Y-m-d')) ?>" class="form-control" required>
            </div>
            <div class="col-md-4 mb-2">
              <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
                <input type="text" name="search_input" placeholder="Order ID / Ack Number / Username / Ref ID / Name" class="form-control">
              </div>
            </div>
            <div class="col-md-12 mb-2 d-flex gap-2">
              <button type="submit" name="search" class="btn btn-primary"><i class="fa fa-filter"></i> Search</button>
             
            </div>
          </form>

          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead class="thead-light">
                <tr>
                  <th style="display:none;">SL No.</th>
                  <th class="text-primary">ORDER ID</th>
                  <th class="text-primary">USER DETAILS</th>
                  <th class="text-primary">APPLICATION</th>
                  <th class="text-primary">ACK DETAILS</th>
                  <th class="text-primary amount">BALANCE</th>
                  <th class="text-primary">RESPONSE</th>
                  <th class="text-primary">STATUS</th>
                </tr>
              </thead>
              <tbody>
<?php
$fromdate = date('Y-m-d');
$todate   = date('Y-m-d');
$search_input = '';

if (isset($_POST['search'])) {
  $fromdate = date('Y-m-d', strtotime($_POST['fromdate'] ?? date('Y-m-d')));
  $todate   = date('Y-m-d', strtotime($_POST['todate'] ?? date('Y-m-d')));
  $search_input = trim($_POST['search_input'] ?? '');
}

$search_qury = '';
if ($search_input !== '') {
  $safe = str_replace(['%', '_'], ['\\%','\\_'], $search_input);
  $search_qury = "CONCAT(`username`,`order_id`,`ref_id`,`name`,`ack_no`) LIKE :search AND ";
}

if ($userdata['usertype'] === 'mainadmin') {

  $sql = "SELECT * FROM ekycpancard 
          WHERE server = 2 AND {$search_qury} date_time BETWEEN :fromdt AND :todt 
          ORDER BY id DESC";
  $stmt = $conn->prepare($sql);
  $params = [
    ':fromdt' => $fromdate . ' 00:00:00',
    ':todt'   => $todate . ' 23:59:59'
  ];
  if ($search_input !== '') {
    $params[':search'] = "%{$safe}%";
  }
  $stmt->execute($params);

} else {
  $sql = "SELECT * FROM ekycpancard 
          WHERE server = 2 AND {$search_qury} user_id = :uid 
            AND date_time BETWEEN :fromdt AND :todt 
          ORDER BY id DESC";
  $stmt = $conn->prepare($sql);
  $params = [
    ':uid'    => $userdata['id'],
    ':fromdt' => $fromdate . ' 00:00:00',
    ':todt'   => $todate . ' 23:59:59'
  ];
  if ($search_input !== '') {
    $params[':search'] = "%{$safe}%";
  }
  $stmt->execute($params);
}

$sl = 1;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $typeLabel = ($row['type'] === 'P') ? 'Physical PAN' : 'Electronic PAN';
  $status    = strtoupper($row['status']) ?: 'PENDING'; // blank enum value means not finalised yet
  $statusClass = 'badge-secondary';
  if ($status === 'SUCCESS') $statusClass = 'badge-success';
  elseif ($status === 'FAILED') $statusClass = 'badge-danger';
  elseif ($status === 'PENDING') $statusClass = 'badge-warning';

  $invoiceBtn = '';
  if (strtoupper($row['status']) === 'SUCCESS') {
    $invoiceBtn = '<a class="btn btn-success btn-sm mt-2" href="nsdlekycpan?encrypted_data='.htmlspecialchars($row['encrypted_data']).'" target="_blank">View</a>';
  }

  echo '<tr data-order="'. htmlspecialchars($row['order_id']) .'" data-status="'. $status .'">' .
       '<td style="display:none;">'. $sl .'</td>' .
       '<td class="text-primary">'. htmlspecialchars($row['order_id']) .
         '<div class="meta">'. strtoupper($typeLabel) .'<br>'. date('d-M-Y h:i:s A', strtotime($row['date_time'])) .'</div></td>' .
       '<td class="text-primary" style="font-size:13px">'. strtoupper(htmlspecialchars($row['username'])) .
         '<div class="meta">'. strtoupper(htmlspecialchars($row['mobile'])) .'<br>'. strtoupper(htmlspecialchars($row['email'])) .'</div></td>' .
       '<td class="text-primary" style="font-size:13px">'. strtoupper(htmlspecialchars($row['name'])) .
         '<div class="meta">'. strtoupper(htmlspecialchars($row['dob'])) .' - '. strtoupper(htmlspecialchars($row['gender'])) .'</div></td>' .
       '<td><b class="text-primary" style="font-size:13px">Ref ID: '. strtoupper(htmlspecialchars($row['ref_id'])) .'<br>Ack No. '. strtoupper(htmlspecialchars($row['ack_no'])) .'</b></td>' .
       '<td class="amount text-primary">Old Bal: Rs. '. number_format((float)$row['old_balance'],2) .'<br>New Bal: Rs. '. number_format((float)$row['new_balance'],2) .'</td>' .
       '<td class="text-primary" style="font-size:13px">'. ucwords(htmlspecialchars($row['remark'])) .'</td>' .
       '<td class="text-center">' .
         '<span class="badge badge-status '. $statusClass .'">'. $status .'</span><br>' .
         ($status === 'PENDING' ? '<button type="button" class="btn btn-outline-primary btn-sm mt-2 check-status" data-order="'. htmlspecialchars($row['order_id']) .'"><i class="fa fa-sync"></i> Check Status</button>' : '') .
       
       '</td>' .
     '</tr>';
  $sl++;
}
?>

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
  $(function () {
    $('#dataTable').DataTable({
      responsive: true,
      autoWidth: false,
      order: [[0, 'asc']],
      columnDefs: [
        { targets: 0, visible: false },
        { targets: 5, className: 'text-right' }
      ]
    });
  });
</script>

<script>
  // Check one order, then refresh its row (status badge, ack, remark, button).
  function checkStatus($btn, silent) {
    var $row = $btn.closest('tr');
    $btn.prop('disabled', true).html('<i class="fa fa-sync fa-spin"></i> Checking');
    return $.post('nsdl2_check_status.php', { order_id: $btn.data('order') }, null, 'json').done(function (r) {
      if (!r.status) { if (!silent) alert(r.message); return; }
      var st = String(r.order_status).toUpperCase();
      var cls = st === 'SUCCESS' ? 'badge-success' : (st === 'FAILED' ? 'badge-danger' : 'badge-warning');
      $row.find('.badge-status').attr('class', 'badge badge-status ' + cls).text(st);
      $row.find('td').eq(6).text(r.remark || '');
      if (st !== 'PENDING') { $btn.remove(); return; }
      $btn.prop('disabled', false).html('<i class="fa fa-sync"></i> Check Status');
    }).fail(function () {
      $btn.prop('disabled', false).html('<i class="fa fa-sync"></i> Check Status');
    });
  }
  $(document).on('click', '.check-status', function () { checkStatus($(this), false); });

  // Auto check: first 10 pending orders on load, then every 60 seconds.
  function autoCheck() {
    $('.check-status:not(:disabled)').slice(0, 10).each(function (i) {
      var $b = $(this);
      setTimeout(function () { checkStatus($b, true); }, i * 400);
    });
  }
  $(function () { autoCheck(); setInterval(autoCheck, 60000); });
</script>
