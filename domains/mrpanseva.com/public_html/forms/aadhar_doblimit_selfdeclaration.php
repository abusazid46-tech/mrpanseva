<?php
require_once("../layouts/members/head.php");
?>
    <style>
        /* Modern Global Resets */
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #22c55e;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--text-main);
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        /* Page Heading Style */
        .page-subheading {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            padding: 60px 20px;
            text-align: center;
            color: white;
            margin-bottom: -50px;
        }

        .page-subheading h1 {
            font-weight: 700;
            font-size: 28px;
            margin: 0;
        }

        .page-subheading .download-btn {
            display: inline-block;
            background: #ffffff;
            color: var(--primary-color) !important;
            padding: 10px 24px;
            border-radius: 50px;
            font-size: 14px;
            text-decoration: none;
            margin-top: 15px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .page-subheading .download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        /* Main Card Container */
        .card {
            max-width: 1100px;
            margin: 0 auto 50px auto;
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: none;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .card-body {
            padding: 40px;
        }

        /* Section Headings */
        .section-title {
            color: var(--primary-color);
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 30px;
            margin-bottom: 20px;
            border-left: 4px solid var(--primary-color);
            padding-left: 15px;
            font-weight: bold;
        }

        hr {
            border: 0;
            border-top: 1px solid var(--border-color);
            margin: 30px 0;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            font-size: 13px;
            color: var(--text-main);
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background-color: #ffffff;
            font-size: 14px;
            transition: all 0.2s ease;
            color: var(--text-main);
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        select.form-control {
            height: 45px;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }

        /* Layout Grid */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }

        .col-md-3 {
            flex: 0 0 25%;
            max-width: 25%;
            padding: 0 15px;
            box-sizing: border-box;
        }

        .col-md-12 {
            flex: 0 0 100%;
            max-width: 100%;
            padding: 0 15px;
        }

        /* Checkbox and Color Picker Styling */
        .form-check {
            display: flex;
            align-items: center;
            margin-top: 30px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            cursor: pointer;
        }

        .color-picker-wrapper {
            display: flex;
            align-items: center;
            margin-top: 25px;
        }

        input[type="color"] {
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 4px;
            margin-right: 10px;
            cursor: pointer;
            padding: 0;
            background: none;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            padding: 15px 30px;
            font-weight: 700;
            letter-spacing: 1px;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
            filter: brightness(1.1);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .col-md-3 {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        @media (max-width: 768px) {
            .card-body { padding: 20px; }
            .col-md-3 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            .page-subheading h1 { font-size: 20px; }
        }
    </style>
         <div class="page-subheading">
            <h1>Aadhar dob limit cross self declaration form pdf English UID
 <a href="form/doblimitform2024new.pdf" target="_blank" style="margin:0px;padding:0px;color:black;"> English Format</a> or 
 <a href="form/doblimithindi.pdf" target="_blank" style="margin:0px;padding:0px;color:black;"> Hindi Format</a></h1>
         </div>
         <div class="card">
            <div class="card-body">
               <div class="row">
                  <div class="col-12">
                     <form role="form" class="form-horizontal" method="POST"  target="_blank" action="download_aadhar_doblimit_selfdeclaration.php" enctype="multipart/form-data" id="formid" name="formid" novalidate="novalidate">
                        <fieldset>
                      
		<div id="row_repeat">	
			<div class="row" style="border:0px red dashed;padding:5px;margin:3px;">
                      
				
					  <div class="col-md-3" style="">
<div class="form-group">
<div class="form-check form-check-flat">
<label class="form-check-label" style="font-weight:bold;">
<input type="color" name="textcolor" value="#3d64ff">Font Color
<i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
</div>
</div>
</div>
					  <div class="col-md-3" style="">
						<div class="form-group">
							
							<div class="form-check form-check-flat">
                            <label class="form-check-label" style="font-weight:bold;">
                              <input type="checkbox" class="form-check-input" checked="" value="bold" name="bold_font">
								Bold Font
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
						  
							
						</div>
					  </div>
					  
					  
					 
					
					 <div class="col-md-3" style="">
							<div class="form-group">
							<label for="aadhaar_no">Aadhaar Number: </label>
							<input type="text" name="aadhaar_no" maxlength="12" autocomplete="off" value="" id="aadhaar_no" class="form-control valid" style="" placeholder="Enter Aadhaar Number">
							</div>
                      </div>
					  
					  
					  <div class="col-md-3" style="">
							<div class="form-group">
							<label for="fullname">Full Name (as in Aadhaar): </label>
							
							<input type="text" name="fullname" autocomplete="off" value="" id="fullname" class="form-control" style="" placeholder="Enter Full Name">
							</div>
                      </div>
					  
					  <div class="col-md-3" style="">
							<div class="form-group">
							<label for="carename">S/D/W/ Name (as in Aadhaar): </label>
							
							<input type="text" name="carename" autocomplete="off" value="" id="carename" class="form-control" style="" placeholder="Enter Care of Name">
							</div>
                      </div>
					  <div class="col-md-3" style="">
<div class="form-group">
<label for="fullname"> Correct Date of Birth:</label>
<input type="text" name="correctdob"  class="form-control datepick " value="" autocomplete="off" placeholder="dd/mm/yyyy" maxlength="10">
</div>
</div> 

	  <div class="col-md-3" style="">
<div class="form-group">
<label for="fullname"> Wrong Date of Birth:</label>
<input type="text" name="wrongdob"  class="form-control datepick " value="" autocomplete="off" placeholder="dd/mm/yyyy" maxlength="10">
</div>
</div>

<div class="col-md-3" style="">
							<div class="form-group">
							<label for="carename">Date of Birth Proof: </label>
							
							<input type="text" name="dobproof" autocomplete="off" value="" id="dobproof" class="form-control" style="" placeholder="Enter Date of Birth Proof">
							</div>
                      </div>
					   
				</div>
				
				<hr>
					  
				<div class="row" style="border:0px red dashed;padding:5px;margin:3px;">	


                      
                        <div class="col-md-3" style="">
							<div class="form-group">
							<label for="fullname">Village/Town/City Name: </label>
							
							<input type="text" name="cityname" autocomplete="off" value="" id="cityname" class="form-control" style="" placeholder="Enter Vill/City Name">
							</div>
                      </div>
                      
                       <div class="col-md-3" style="">
							<div class="form-group">
							<label for="fullname">District Name: </label>
							
							<input type="text" name="districtname" autocomplete="off" value="" id="districtname" class="form-control" style="" placeholder="Enter District Name">
							</div>
                      </div>
                      
                       <div class="col-md-3" style="">
							<div class="form-group">
							<label for="fullname">PIN Code: </label>
							
							<input type="text" name="pincode" autocomplete="off" value="" id="pincode" class="form-control" style="" placeholder="Enter PIN Code">
							</div>
                      </div>
					  
					   <div class="col-md-3" style="">
<div class="form-group">
<label for="fullname"> Today Date:</label>
<input type="text" name="todaydate" class="form-control datepick " value="05/01/2026" autocomplete="off" placeholder="dd/mm/yyyy">
</div>
</div>
					  <div class="col-md-3" style="">
<label class="label" style="font-size:13px;">Applicant Signature Choose <small><a style="color:blue;" href="image-background-remover.php" target="_blnak">Without Background</a></small> : </label>
<div class="form-group">
<div class="form-group">
<center><input type="file" class="form-control" required="required" name="sigfile"></center>
</div>
</div>
</div>
	
	<div class="col-md-3" style="">
<div class="form-group">
<label for="fullname">Kindly select whichever are applicable : </label>
<select name="select_doblimit" class="js-example-basic-single1 form-control valid" style="padding:0px;height:28px" id="grp_name" aria-invalid="false">
<option value="2">Current DoB update request is second (or greater) request for
DoB
</option>
<option value="1">Current DoB update request is the 1st request for DoB update</option>
<option value="3">Date of birth mentioned in the Aadhaar Card at the time of
Aadhaar Enrolment was declared/ approximate and was not verified
</option>
<option value="4">Date of birth mentioned in the Aadhaar Card at the time of
Aadhaar Enrolment was Veriﬁed and was not declared/ approximate
</option>

<option value="2">प्रस्तुत जन्मतिथि अपडेशन अनुरोध द्वितीय (अथवाअधिक) बार है।
</option>
<option value="1">प्रस्तुत जन्म तिथि अपडेशन अनुरोध प्रथम बार है।</option>
<option value="3">आधार में दर्ज वर्तमान जन्मतिथि स्वघोषित / अनुमानित थी, जो सत्यापित नहीं थी|
</option>
<option value="4">आधार में दर्ज वर्तमान जन्मतिथि सत्यापित थी, जो स्वघोषित / अनुमानित नहीं थी|
</option>
</select>
</div>
</div>					
	
	<div class="col-md-3" style="">
<div class="form-group">
<label for="letterformat">Letter Writing Language: </label>
<select name="letterformat" class="js-example-basic-single1 form-control valid" style="padding:0px;height:28px" id="grp_name" aria-invalid="false">
<option value="" disabled>Select Letter Type</option>
<option value="english">English Format</option>
<option value="hindi">Hindi Format</option>
</select>
</div>
</div>					
				  </div>
		

			
			
			<div class="col-md-12">
  <div class="form-group">
    <input type="checkbox" required> I agree to the <a href="privacy-policy">Privacy Policy</a> and <a href="terms-and-conditions">Terms & Conditions</a>.
    <label for="fullname"> &nbsp; </label><br>
    <input class="btn btn-primary col-md-12" type="submit" value="DOWNLOAD" id="sbmtbtn">
  </div>
</div>	
			
				  </div>
                      
                    </fieldset>
                     </form>
                  </div>
               </div>
            </div>
         </div>
<script type="text/javascript">
   /*// just for the demos, avoids form submit
   jQuery.validator.setDefaults({
     debug: true,
     success: "valid"
   });
   */
   
   /*
   $( "#Roform" ).validate({
     rules: {
       field: {
         : true,
         step: 10
       },
   	gst_in: {
         maxlength:15,
   	  minlength:15
       },
     }
   });*/
   /*// just for the demos, avoids form submit
   jQuery.validator.setDefaults({
     debug: true,
     success: "valid"
   });
   */
   $( "#formid" ).validate({
   	submitHandler: function(form) {
   		document.getElementById('sbmtbtn').disabled=true; 
   		document.getElementById('sbmtbtn').value='Downloading , please wait...';
   		
   		setTimeout(function(){
   				document.getElementById("sbmtbtn").disabled = false;
   				document.getElementById('sbmtbtn').value='DOWNLOAD';
   		},2000);
   		form.submit();
       }
   });
</script>
<script type="text/javascript">
   // CODE FOR COLOR CHANGE FROM HEADER
   $('#textcolor').on('input',function(e){
   	$("#textcolorform").submit();
   });	
   			
   $(document).ready(function(){
     $('[data-toggle="tooltip"]').tooltip();   
   });
   	
        $(document).ready(function() {
   	  
   	 $('.datepick').datepicker({
   	format: 'dd/mm/yyyy',
   	});
   	  
          $('#contentform').submit(function ()
   		{
   			var value;
   			
   			value = jQuery('.note-editable').html();
   			
   			jQuery("#content_desc").val(value);				
   		});
   		
   		$('.datepick').datepicker({
   			format: 'dd-mm-yyyy',
   		});
   		
   		
   		$('.multidate').datepicker({
   			multidate: true,
   			format: 'dd-mm-yyyy',
   		});
        });
      
</script>  <script>
		      /**
 * PAN Card Form 49A - Logic Handler
 * Current Date: January 2026
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. ELEMENT SELECTORS ---
    const form = document.getElementById('formid');
    const fname = document.getElementById('fname');
    const mname = document.getElementById('mname');
    const lname = document.getElementById('lname');
    const printname = document.getElementById('printname');
    const dobInput = document.getElementById('dob_date');
    const ageInput = document.getElementById('age');
    const capacitySelect = document.getElementsByName('capacity')[0];
    
    // Aadhaar & Mobile fields
    const aadhaarInput = document.getElementsByName('aadhaarno')[0];
    const mobileInput = document.getElementsByName('mobile')[0];
    const pincodeInputs = [document.getElementsByName('pincode')[0], document.getElementsByName('office_pincode')[0], document.getElementsByName('gpincode')[0]];

    // --- 2. AUTOMATIC NAME FORMATTING ---
    // Combines First, Middle, and Last name into the "Name to be Printed" field
    const updatePrintName = () => {
        let full = [fname.value, mname.value, lname.value]
            .filter(part => part.trim() !== "")
            .join(' ');
        printname.value = full.toUpperCase();
    };

    [fname, mname, lname].forEach(el => {
        el.addEventListener('keyup', updatePrintName);
        el.addEventListener('blur', () => el.value = el.value.toUpperCase());
    });

    // --- 3. AGE CALCULATION & MINOR LOGIC ---
    const calculateAge = () => {
        const dateStr = dobInput.value; // Expected format: dd/mm/yyyy
        if (!dateStr || dateStr.length < 10) return;

        const parts = dateStr.split("/");
        const day = parseInt(parts[0], 10);
        const month = parseInt(parts[1], 10) - 1;
        const year = parseInt(parts[2], 10);
        
        const birthDate = new Date(year, month, day);
        const today = new Date(); // Current system date (2026)
        
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        ageInput.value = age;

        // Logic: If Minor (Under 18), update Capacity and warn user
        if (age < 18 && age >= 0) {
            capacitySelect.value = "REPRESENTATIVE ASSESSEE";
            // Highlight Guardian section
            document.querySelector('[name="gfname"]').style.backgroundColor = "#fff3cd";
        } else {
            capacitySelect.value = "HIMSELF/HERSELF";
            document.querySelector('[name="gfname"]').style.backgroundColor = "";
        }
    };

    dobInput.addEventListener('blur', calculateAge);
    
    // Auto-format DOB while typing (adds slashes)
    dobInput.addEventListener('input', function(e) {
        let v = this.value.replace(/\D/g, '').slice(0, 8);
        if (v.length >= 5) {
            this.value = `${v.slice(0,2)}/${v.slice(2,4)}/${v.slice(4,8)}`;
        } else if (v.length >= 3) {
            this.value = `${v.slice(0,2)}/${v.slice(2,4)}`;
        }
    });

    // --- 4. NUMERIC RESTRICTIONS ---
    const forceNumeric = (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    };

    aadhaarInput.addEventListener('input', forceNumeric);
    mobileInput.addEventListener('input', forceNumeric);
    pincodeInputs.forEach(p => p.addEventListener('input', forceNumeric));

    // --- 5. SMART CHECKBOXES ---
    // If "Individual" is checked, uncheck other statuses
    const individualCheckbox = document.getElementsByName('st_ind')[0];
    const otherCheckboxes = document.querySelectorAll('input[name^="st_"]:not([name="st_ind"])');

    individualCheckbox.addEventListener('change', function() {
        if(this.checked) {
            otherCheckboxes.forEach(cb => cb.checked = false);
        }
    });

    // --- 6. FINAL FORM VALIDATION ---
    form.addEventListener('submit', function(e) {
        let errors = [];

        // Validate Aadhaar (12 digits)
        if (aadhaarInput.value.length > 0 && aadhaarInput.value.length !== 12) {
            errors.push("Aadhaar Number must be exactly 12 digits.");
        }

        // Validate Mobile (10 digits)
        if (mobileInput.value.length !== 10) {
            errors.push("Please enter a valid 10-digit Mobile Number.");
        }

        // Validate Mandatory Name
        if (lname.value.trim() === "") {
            errors.push("Last Name is mandatory.");
        }

        // Validate DOB
        if (dobInput.value.length < 10) {
            errors.push("Please enter Date of Birth in dd/mm/yyyy format.");
        }

        if (errors.length > 0) {
            e.preventDefault(); // Stop form submission
            alert("Please fix the following errors:\n\n- " + errors.join("\n- "));
        }
    });

    // Initialize Apply Date to Today if empty
    const applyDateInput = document.getElementById('apply_date');
    if(applyDateInput && applyDateInput.value === "01/01/2026") {
        const today = new Date();
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const yyyy = today.getFullYear();
        applyDateInput.value = dd + '/' + mm + '/' + yyyy;
    }
});
		  </script>
		  <?php
require_once("../layouts/members/foot.php");
?>