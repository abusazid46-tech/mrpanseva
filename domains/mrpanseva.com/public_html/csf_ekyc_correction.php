
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        
        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="nav-icon fa fa-file-invoice"></i> &nbsp;Paperless e-KYC/e-SIGN PAN CSF Application</h3>
                            </div>

                                <div class="card-body">
                <div class='row'>
			
			<div class='col-md-6 mb-5'>	 
			<?php if($serverbal==true){ ?>
			<div class="alert alert-warning">
  <strong>Warning!</strong> <?php echo $serverbal; ?>
</div><?php } ?>
				<img src="dist/img/nsdl-vector.png" style="width:100%;" class="img-fluid" alt="Responsive image">
				<style>
blockquote{
font-size: 11px;    
}
.mybutton {
    display: inline-block;
    font-weight: 400;
    color: #212529;
    text-align: center;
    vertical-align: middle;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    background-color: transparent;
    border: 1px solid transparent;
    padding: .375rem .75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: .25rem;
    transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}
</style>
				<blockquote>
<p>1. Using <b>e-KYC mode</b>, the system will automatically fetch the details from Aadhaar, then the photo with Aadhaar card will appear on the PAN card, the signature will not appear, a white strip will appear in its place, you can sign with marker pen after receiving the physical PAN card. it will be considered valid
</p>
</blockquote>
<blockquote>
<p>2. <b>Card Type</b> – You need to specify whether you want only e-PAN Card PDF on email ID or you want PVC or physical PAN card at home and e-PAN Card PDF on email. For only ePAN PDF select "Only e-PAN Card pdf on Email ID" and for both ePAN & Physical select "Both Physical PVC PAN Card & e-PAN PDF"
</p>
</blockquote>
<blockquote>
<p>3. Before generating PAN Card Slip, if you are not able to apply for complete PAN card due to any reason, then the deducted <b>payment</b> will automatically be <b>refunded</b> within few hours, you just have to check the status in "List of PAN Card" option.
</p>
</blockquote>
 <!-- Copy Button -->
 <div class="col-sm-3 mb-3 mb-sm-3">
       <button class="mybutton btn-info bg-info btn-block"  onclick="if (confirm('Are you sure ?')) { window.location.href='extension/ekycpanautofillextension.zip'; }">
           <i class="nav-icon fa fa-download"></i> Extension</button></button>
           </div>
   <div class="col-sm-3 mb-3 mb-sm-3">
       <button id="copyJsonButton" style="display: none;" class="btn btn-primary btn-block" style="">
           <i class="nav-icon fa fa-copy"></i> Copy</button>
           </div>
				 </div> 
			<div class='col-md-6'>                    
        <form class="user" action="ekyc_pan_redirect" method="POST" enctype="multipart/form-data" target="_blank">

                <div class="form-group row">
                     <div class="col-sm-6 mb-3 mb-sm-3">
    <label>Application Mode</label>
    <select name="panmode" id="panmode" class="form-control" required>
        <option value="EKYC"> e-KYC PAN CSF Application</option>
        <option value="ESIGN"> e-SIGN PAN CSF Application</option>
    </select>
</div> 
                    <div class="col-sm-6 mb-3 mb-sm-3">
    <label>Card Type</label>
    <select name="cardtype" id="cardtype" class="form-control" required onchange="checkBalance()">
        <option value="Y" data-amount="<?php echo $userdata['pnsdlekyc']; ?>">
            Both Physical PVC PAN Card & e-PAN PDF
        </option>
        <option value="N" data-amount="<?php echo $userdata['ensdlekyc']; ?>">
            Only e-PAN Card pdf on Email ID
        </option>
    </select>
</div>   
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">PAN Number</h6> 
                    <input type="text" id="pan1" oninput="this.value = this.value.toUpperCase()" class="form-control" required="required" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Enter Full PAN Number" autocomplete="off"  maxlength="10" name="panno" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" placeholder="Enter your Pan Number">
                    <span id="error_app_pan1" style="font-size: 11px;color: red;"></span>
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">Full Name (As per Aadhar Card)</h6> 
                    <input type="text" oninput="this.value = this.value.toUpperCase()" name="fullname" placeholder="Enter Full Name of Applicant"  autocomplete="off" class="form-control" required>
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <label>Gender Type</label> 
                    <select type="text"  name="gender" class="form-control" required>
                    <option value=''>Select Gender</option> 
					<option value='M'>Male</option>
					<option value='F'>Female</option>
					<option value='T'>Transgender</option>
					</select>
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">Date of Birth</h6> 
                    <input type="text" class="form-control" autocomplete="off" placeholder="dd/MM/yyyy" name="dob" id="dob" value="" onclick=" var v = this.value; if (v.match(/^\d{2}$/) !== null) { this.value = v + '/'; } else if (v.match(/^\d{2}\/\d{2}$/) !== null) { this.value = v + '/'; }" onkeyup=" var v = this.value; if (v.match(/^\d{2}$/) !== null) { this.value = v + '/'; } else if (v.match(/^\d{2}\/\d{2}$/) !== null) { this.value = v + '/'; }" maxlength="10" required="">
                  </div>

                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">Mobile Number</h6> 
                    <input type="text"  name="mobileno" placeholder="Applicant Mobile Number" pattern="[0-9]{10}" title="Please Enter 10 Digit Mobile Number" minlength="10" maxlength="10" autocomplete="off" class="form-control" required>
                  </div>
                  
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">Email Address</h6> 
                    <input type="email"  name="emailid" placeholder="Applicant Email Address" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$"  title="Please Enter Valid Email Address" autocomplete="off" class="form-control" required>
                  </div>
                  
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">Aadhar Card Number</h6> 
                    <input type="text"  name="uidno" id="aadhaarNo" placeholder="Applicant Aadhar Card Number" pattern="[0-9]{12}"  title="Please Enter 12 Digit Valid Aadhar Number" minlength="12" maxlength="12" autocomplete="off" class="form-control" required>
                    <span id="error_app_aadhaar" style="font-size: 11px;color: red;"></span>
                  </div>
                  
                  <div class="col-sm-6 mb-3 mb-sm-3">
				    <btn-primary6 class="m-0 font-weight-bold sorting_1">Father Name</h6> 
                    <input type="text" oninput="this.value = this.value.toUpperCase()" name="fathername" placeholder="Father name of applicant" autocomplete="off" class="form-control" required>
                  </div>
                  
                  <div class="col-sm-12 mb-12 mb-sm-12">
        <small><b>
            <input type="checkbox" name="agree" value="Y" class="form-check-input" required="">&nbsp;
             I (Consumer ) hereby state that I have no objection in authenticating myself with Aadhaar based UID/VID authentication system and provide my consent for the same.
        </b></small>
    </div>
                  <input type="hidden" name="pantype" value="CR">
                  <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'];?>">
                  <div class="col-sm-12 mb-3 mt-4 mb-5">
    <input type="submit" name="submit" id="submitButton" class="btn btn-success bg-success btn-block" value="Proceed Now">
</div>
				  </div> 
				 </form>  
                      </div>
                      </div>
                          

                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
<script>
    function checkBalance() {
        var cardTypeSelect = document.getElementById('cardtype');
        var selectedOption = cardTypeSelect.options[cardTypeSelect.selectedIndex];
        var amount = parseFloat(selectedOption.getAttribute('data-amount'));
        var balance = <?php echo json_encode($userdata['balance']); ?>;

        var submitButton = document.getElementById('submitButton');

        if (amount > balance) {
            submitButton.disabled = true;
            submitButton.value = 'Your Balance is Low';
            submitButton.onclick = function() {
                alert('Your Balance is Low');
                return false;
            };
        } else {
            submitButton.disabled = false;
            submitButton.value = 'Proceed Now';
            submitButton.onclick = function() {
                return confirmRefund(event);
            };
        }
    }

    // Delay the initial check by 3 seconds
    setTimeout(checkBalance, 3000);

    // Also ensure checkBalance runs on change
    document.getElementById('cardtype').addEventListener('change', checkBalance);
</script>    
    <script>
function confirmRefund(event) {
    var confirmed = confirm('Are you sure?');
    return confirmed;
}
</script>  
<script>
// Function to split the full name into firstname, middlename, lastname
function splitName(fullname) {
    let nameParts = fullname.trim().split(' ');

    let firstname = nameParts[0] || '';
    let middlename = nameParts.length > 2 ? nameParts.slice(1, -1).join(' ') : '';  // Join middle parts if present
    let lastname = nameParts.length > 1 ? nameParts[nameParts.length - 1] : '';  // Last part as lastname if present

    return { firstname, middlename, lastname };
}

document.addEventListener('DOMContentLoaded', function() {
    // Handle checkbox change event
    document.querySelector('input[name="agree"]').addEventListener('change', function(event) {
        if (event.target.checked) {
            // Get and split full name
            let fullname = document.querySelector('input[name="fullname"]').value;
            let nameParts = splitName(fullname);

            // Get and split father's name
            let fathername = document.querySelector('input[name="fathername"]').value;
            let fatherNameParts = splitName(fathername);

            // Create the JSON object
            var formData = {
                "uidno": document.querySelector('input[name="uidno"]').value,
                "panno": document.querySelector('input[name="panno"]').value,
                "firstname": nameParts.firstname,
                "middlename": nameParts.middlename,
                "lastname": nameParts.lastname,
                "ffirstname": fatherNameParts.firstname,
                "fmiddlename": fatherNameParts.middlename,
                "flastname": fatherNameParts.lastname,
                "gender": document.querySelector('select[name="gender"]').value,
                "dob": document.querySelector('input[name="dob"]').value,
                "mobile": document.querySelector('input[name="mobileno"]').value,
                "email": document.querySelector('input[name="emailid"]').value
            };

            // Convert the JSON object to a string
            var jsonString = JSON.stringify(formData, null, 2);

            // Save JSON string to local storage
            localStorage.setItem('panFormData', jsonString);

            // Copy JSON to clipboard
            navigator.clipboard.writeText(jsonString).then(function() {
                alert("Data Copied Successfully!");
            }).catch(function(err) {
                console.error("Failed to copy JSON to clipboard:", err);
                alert("Failed to copy JSON to clipboard.");
            });

            // Display the copy button (if needed)
            document.getElementById('copyJsonButton').style.display = 'block';
        }
    });

    // When the "Copy JSON" button is clicked
    document.getElementById('copyJsonButton').addEventListener('click', function() {
        // Retrieve JSON from local storage
        var storedJson = localStorage.getItem('panFormData');

        if (storedJson) {
            // Copy JSON string to clipboard
            navigator.clipboard.writeText(storedJson).then(function() {
                alert("Data Copied Successfully!");
            }).catch(function(err) {
                alert("Could not copy JSON to clipboard");
            });
        }
    });
});
</script>
<?php include('includes/footer.php');?>


</body>
</html>
