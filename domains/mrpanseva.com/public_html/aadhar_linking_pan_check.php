<?php
include('includes/header.php');
include('includes/nav.php');
include('includes/sidebar.php');

if($userdata['usertype']=="mainadmin"){
    $txn_amount = 20;
}elseif($userdata['usertype']=="supdistributor"){
    $txn_amount = 20;
}elseif($userdata['usertype']=="distributor"){
    $txn_amount = 20;
}else{
    $txn_amount = 20;
}
?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<div class="content-wrapper">
<main class="app-content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">

<div class="card card-primary">

  <div class="card-header">
    <h3 class="card-title">
      <i class="fa fa-id-card"></i> PAN Find Through UID
    </h3>
  </div>

  <div class="card-body">
    <div class="row">

      <div class="col-md-6">
      <?php

      if(isset($_POST['search_pan'])){

          $uidNumber = trim($_POST['uidNumber']);
          $userid    = $userdata['username'];

          if(!preg_match('/^[0-9]{12}$/', $uidNumber)){

              echo '<div class="alert alert-danger">
                      <i class="fa fa-times-circle"></i> Invalid Aadhaar Number. 12 digits hone chahiye.
                    </div>';

          }elseif($userdata['balance'] < $txn_amount){

              echo '<div class="alert alert-danger">
                      <i class="fa fa-exclamation-circle"></i>
                      Insufficient Balance. Required: <strong>&#8377;'.$txn_amount.'</strong>
                    </div>';

          }else{

              // Corrected Endpoint & Parameters according to the API log schema
              $apiKey    = "57eb9e7fb70142dd4205ebbbc07418988e1870d333709dfc118bf01d72c3";
              $url       = "https://www.apicentre.in/api/aadhaar_to_pan"
                         . "?api_key=" . urlencode($apiKey)
                         . "&aadhaar_no=" . urlencode($uidNumber);

              $ch = curl_init();
              curl_setopt_array($ch, [
                  CURLOPT_URL            => $url,
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_TIMEOUT        => 60,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_SSL_VERIFYPEER => false,
                  CURLOPT_SSL_VERIFYHOST => false,
              ]);
              $response   = curl_exec($ch);
              $curl_error = curl_error($ch);
              curl_close($ch);

              if(!empty($curl_error)){

                  echo '<div class="alert alert-danger">
                          <i class="fa fa-wifi"></i> Connection Error: '.htmlspecialchars($curl_error).'
                        </div>';

              }else{

                  $result = json_decode($response, true);

                  if(json_last_error() !== JSON_ERROR_NONE){

                      echo '<div class="alert alert-danger">
                              <i class="fa fa-times-circle"></i> Invalid API response format.
                            </div>';

                  }elseif(isset($result['message']) && stripos($result['message'], 'API Balance Low') !== false){

                      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                              <h4 class="alert-heading"><i class="fa fa-exclamation-circle"></i> API Balance Low</h4>
                              <hr>
                              <p class="mb-0">Service account ka balance khatam ho gaya hai.</p>
                              <p class="mb-0 mt-2"><strong>Message:</strong> '.htmlspecialchars($result['message']).'</p>
                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>';

                  }else{

                      $isSuccess = false;
                      
                      // API checks based strictly on the provided status field
                      if(isset($result['status']) && (string)$result['status'] === '200'){
                          $isSuccess = true;
                      }

                      if($isSuccess){

                          $stmt = $conn->prepare("
                              UPDATE loginusers
                              SET balance = balance - :amount
                              WHERE username = :userid
                          ");
                          $stmt->execute([
                              ':amount' => $txn_amount,
                              ':userid' => $userid,
                          ]);

                          $newBalance = $userdata['balance'] - $txn_amount;
                          $reference  = "PAN" . time() . rand(1000, 9999);

                          $txn = $conn->prepare("
                              INSERT INTO paymentreq
                              (date_time, user, bank, mode, type, amount, balance, reference, remark, status)
                              VALUES
                              (:date_time, :user, :bank, :mode, :type, :amount, :balance, :reference, :remark, :status)
                          ");
                          $txn->execute([
                              ':date_time' => date('Y-m-d H:i:s'),
                              ':user'      => $userid,
                              ':bank'      => 'e-Wallet',
                              ':mode'      => 'PAN_FIND_UID',
                              ':type'      => 'debit',
                              ':amount'    => $txn_amount,
                              ':balance'   => $newBalance,
                              ':reference' => $reference,
                              ':remark'    => 'PAN Find Through UID Verification Processed',
                              ':status'    => 'success',
                          ]);

                          /* ===== CORRECTED DATA EXTRACTION ===== */
                          $panNumber  = $result['pan_no'] ?? 'N/A';
                          $aadhaarOut = $result['aadhaar'] ?? $uidNumber;
                          $orderOut   = $result['application_no'] ?? $reference;
                          ?>

                          <div class="alert alert-success">
                            <i class="fa fa-check-circle"></i> PAN Number Successfully Fetched!
                          </div>

                          <table class="table table-bordered table-sm">
                            <tr class="table-success">
                              <th width="40%">Status</th>
                              <td><span class="badge badge-success">Success</span></td>
                            </tr>
                            <tr>
                              <th>PAN Number</th>
                              <td><strong><?php echo htmlspecialchars($panNumber); ?></strong></td>
                            </tr>
                            <tr>
                              <th>Aadhaar Number</th>
                              <td>[Aadhaar Redacted]</td>
                            </tr>
                            <tr>
                              <th>Application No</th>
                              <td><?php echo htmlspecialchars($orderOut); ?></td>
                            </tr>
                            <tr>
                              <th>Amount Deducted</th>
                              <td>&#8377;<?php echo $txn_amount; ?></td>
                            </tr>
                            <tr>
                              <th>Closing Balance</th>
                              <td>&#8377;<?php echo number_format($newBalance, 2); ?></td>
                            </tr>
                          </table>

                          <?php

                      }else{

                          $errMsg = $result['message'] ?? 'Given UID no not linked with any PAN';

                          echo '<div class="alert alert-danger">
                                  <i class="fa fa-times-circle"></i> ' . htmlspecialchars($errMsg) . '
                                </div>';
                      }
                  }
              }
          }
      }
      ?>
      </div>
      <div class="col-md-6">

        <form method="post">

          <div class="form-group">
            <label><i class="fa fa-id-card"></i> Aadhaar Number</label>
            <input
              type="text"
              name="uidNumber"
              class="form-control"
              maxlength="12"
              minlength="12"
              pattern="[0-9]{12}"
              placeholder="Enter 12 Digit Aadhaar Number"
              value="<?php echo isset($_POST['uidNumber']) ? htmlspecialchars($_POST['uidNumber']) : ''; ?>"
              required>
            <small class="form-text text-muted">Sirf 12 digit Aadhaar number dalein</small>
          </div>

          <div class="form-group mt-3">
            <button
              type="submit"
              name="search_pan"
              class="btn btn-primary btn-block">
              <i class="fa fa-search"></i> Find PAN
            </button>
          </div>

        </form>

        <div class="alert alert-warning mt-3">
          <i class="fa fa-info-circle"></i>
          <strong>Charges:</strong> &#8377;<?php echo $txn_amount; ?> per request
        </div>

        <div class="alert alert-info mt-2">
          <i class="fa fa-wallet"></i>
          <strong>Current Balance:</strong> &#8377;<?php echo number_format($userdata['balance'], 2); ?>
        </div>

      </div>
      </div>
  </div>
</div>

</div>
</div>
</div>
</main>
</div>

<?php include('includes/footer.php'); ?>

</div>
</body>
</html>