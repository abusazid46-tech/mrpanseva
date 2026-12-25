<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php
if (
  strtoupper($mw_data['pantype']) !== strtoupper("NSDL e-KYC Service") &&
  strtoupper($mw_data['pantype']) !== strtoupper("Both Service Active")
){
   header("Location:../dashboard");
   echo '<script>window.location = "../dashboard"</script>';
   exit();
}
?>
<?php include('includes/nav.php');?>
<?php include('includes/sidebar.php');?>

<div class="content-wrapper">
  <main class="app-content">
    <div class="container-fluid">

      <style>
        .card.card-primary { border:0; box-shadow:0 10px 24px rgba(0,0,0,.06); }
        .card.card-primary .card-header { background:linear-gradient(90deg,#1f6feb,#4a90e2); color:#fff; }
        .required::after { content:" *"; color:#dc3545; }
        .help { font-size:.8125rem; color:#6c757d; }
        .btn-block-sm{ width:100%; }
        @media (min-width:768px){ .btn-block-sm{ width:auto; } }
      </style>

<div class="row">
  <div class="col-12">
    <div class="card card-primary">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0">
          <i class="nav-icon fa fa-file-invoice"></i>&nbsp; eKYC - Instant PAN Card (Server 2)
        </h3>
        <span class="badge badge-light text-primary">NSDL Server 2</span>
      </div>

      <div class="card-body">
        <!-- FULL-WIDTH FORM -->
        <form id="nsdlForm2" action="nsdlpancardprocess_2.php" method="post" novalidate>
          <div class="row">

            <div class="col-md-4 mb-3">
              <label class="required">Application Mode</label>
              <select class="form-control" name="app_mode" required>
                <option value="">Select Application Type</option>
                <option value="EKYC">EKYC - Instant PAN (Aadhaar Photo)</option>
                <option value="ESIGN">ESIGN - Scan Based PAN (Upload Photo & Signature)</option>
              </select>
              <div class="help">Choose how the application will be completed.</div>
            </div>

            <div class="col-md-4 mb-3">
              <label class="required">Application Type</label>
              <select class="form-control" name="app_type" required>
                <option value="">Select Type</option>
                <option value="49A">New PAN (Form 49A)</option>
                <option value="CSF">Correction PAN (Form CSF)</option>
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label class="required">PAN Card Type</label>
              <select class="form-control" name="pan_type" required>
                <option value="">Select Type</option>
                <option value="P" data-amount="<?php echo isset($userdata['pnsdlekyc_2']) ? $userdata['pnsdlekyc_2'] : 107; ?>">Physical / E-PAN both</option>
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <label class="required">First Name</label>
              <input type="text" name="first_name" placeholder="Enter First Name" class="form-control" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()" required>
            </div>

            <div class="col-md-4 mb-3">
              <label>Middle Name</label>
              <input type="text" name="middle_name" placeholder="Enter Middle Name" class="form-control" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
            </div>

            <div class="col-md-4 mb-3">
              <label class="required">Last Name</label>
              <input type="text" name="last_name" placeholder="Enter Last Name" class="form-control" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="required">Date of Birth</label>
              <div class="input-group">
                <input class="form-control" placeholder="dd/mm/yyyy" name="dob" maxlength="10" autocomplete="off" required>
                <div class="input-group-append"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
              </div>
              <div class="help">Format: DD/MM/YYYY</div>
            </div>

            <div class="col-md-6 mb-3">
              <label class="required">Gender</label>
              <select class="form-control" name="gender" required>
                <option value="">Select</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
                <option value="T">Transgender</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="required">Mobile Number</label>
              <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text">+91</span></div>
                <input type="tel" name="mobile" placeholder="10-digit mobile" pattern="[0-9]{10}" maxlength="10" class="form-control" required>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <label class="required">Email Address</label>
              <input type="email" name="email" placeholder="name@example.com" class="form-control" required>
            </div>

            <div class="col-12 mb-3">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" name="agree" value="Y" id="agree" class="custom-control-input" required>
                <label class="custom-control-label" for="agree">
                  I (Consumer) hereby state that I have no objection in authenticating myself with Aadhaar based UID/VID authentication system and provide my consent for the same.
                </label>
              </div>
            </div>

            <div class="col-12">
              <div class="alert alert-primary mb-3">Application charge is as per your wallet/slab.</div>
            </div>

            <div class="col-12 d-flex align-items-center gap-2">
              <button type="submit" name="submit" id="submitbtn" class="btn btn-dark btn-block-sm">
                <i class="fa fa-paper-plane"></i> Application Submit
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

    </div>
  </main>
</div>

<script>
  (function(){
    var dob = document.querySelector('input[name="dob"]');
    if(!dob) return;
    dob.addEventListener('input', function(){
      var v = this.value.replace(/[^0-9]/g, '').slice(0,8);
      if(v.length >= 5) this.value = v.slice(0,2) + '/' + v.slice(2,4) + '/' + v.slice(4);
      else if(v.length >= 3) this.value = v.slice(0,2) + '/' + v.slice(2);
      else this.value = v;
    });
  })();
</script>

<script>
$(document).ready(function () {
  $("#nsdlForm2").submit(function(e){
    e.preventDefault();
    if(confirm("Are you sure to proceed this?")){
      $.ajax({
        type: 'POST',
        url: $('#nsdlForm2').attr('action'),
        data: new FormData(this),
        dataType: 'json',
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
          $("#submitbtn").html('Processing...').attr("disabled", true);
        },
        success: function(response){
          if(response.status==true){
            $('#nsdlForm2').trigger("reset");
            $("#submitbtn").html('Redirecting to NSDL');

            let my_form = document.createElement('form');
            my_form.method = 'POST';
            my_form.action = response.url;
            my_form.target = "_blank";

            let my_input = document.createElement('input');
            my_input.type = 'hidden';
            my_input.name = 'data';
            my_input.value = response.enc_data;
            my_form.appendChild(my_input);

            document.body.appendChild(my_form);
            my_form.submit();

            setTimeout(function(){
              $("#submitbtn").html('Application Submit').attr("disabled", false);
            }, 5000);
          } else {
            alert(response.message);
            $("#submitbtn").html('Application Submit').attr("disabled", false);
          }
        },
        error: function() {
          alert("Connection Error");
          $("#submitbtn").html('Application Submit').attr("disabled", false);
        }
      });
    }
  });
});
</script>

<?php include('includes/footer.php');?>
</body>
</html>