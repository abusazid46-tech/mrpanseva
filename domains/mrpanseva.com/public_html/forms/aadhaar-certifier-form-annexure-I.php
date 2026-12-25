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
        <h1>Aadhaar Certifier Form Annexure I</h1>
        <a href="annexure_i_aadhar_form.pdf" target="_blank" class="download-btn">Download PDF Form</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="https://eform.vleclub.in/download-aadhaar-certifier-form-annexure-i.php" method="POST" target="_blank" enctype="multipart/form-data">
                
                <!-- Resident Settings Section -->
                <div class="row">
                    <div class="col-md-3">
                        <h4 class="section-title">Resident's Details</h4>
                    </div>
                    <div class="col-md-3">
                        <div class="form-check">
                            <input type="checkbox" id="bold_font" name="bold_font" class="form-check-input" checked value="bold">
                            <label for="bold_font" style="margin-bottom:0;">Bold Font</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="color-picker-wrapper">
                            <input type="color" id="textcolor" name="textcolor" value="#3d64ff">
                            <label for="textcolor" style="margin-bottom:0;">Font Color</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="enroll_date">Enrollment Date:</label>
                            <input type="text" name="enroll_date" id="enroll_date" class="form-control" value="05/01/2026" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                </div>

                <!-- Resident Information Section -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="res_nri">Resident Type:</label>
                            <select name="res_nri" id="res_nri" class="form-control">
                                <option value="Resident">Resident</option>
                                <option value="Non-Resident Indian (NRI)">Non-Resident Indian (NRI)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="new_update">Enrollment Type:</label>
                            <select name="new_update" id="new_update" class="form-control">
                                <option value="New Enrolment">New Enrolment</option>
                                <option value="Update Request">Update Request</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="aadhaar_no">Aadhaar Number:</label>
                            <input type="text" name="aadhaar_no" id="aadhaar_no" maxlength="12" class="form-control" placeholder="12 Digit Number">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="fname">Full Name:</label>
                            <input type="text" name="fname" id="fname" class="form-control" placeholder="Enter Full Name">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="gender">Select Gender:</label>
                            <select name="gender" id="gender" class="form-control">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Transgender">Transgender</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="careoff">C/O (Care of):</label>
                            <input type="text" name="careoff" id="careoff" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="houseno">House No./ Bldg./ Apt:</label>
                            <textarea name="houseno" id="houseno" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="street">Street/ Road/ Lane:</label>
                            <textarea name="street" id="street" class="form-control"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="landmark">Landmark:</label>
                            <textarea name="landmark" id="landmark" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="village">Village/ Town/ City:</label>
                            <input type="text" name="village" id="village" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="postoffice">Post Office:</label>
                            <input type="text" name="postoffice" id="postoffice" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="district">District:</label>
                            <input type="text" name="district" id="district" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="state">State:</label>
                            <select id="state" name="state" class="form-control">
                                <option value="" disabled selected>Select State</option>
                                <option>Andhra Pradesh</option>
                                <option>Bihar</option>
                                <option>Delhi</option>
                                <option>Gujarat</option>
                                <option>Maharashtra</option>
                                <option>Uttar Pradesh</option>
                                <option>West Bengal</option>
                                <!-- Add other states as needed -->
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="pincode">PIN Code:</label>
                            <input type="text" name="pincode" id="pincode" maxlength="6" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="dob">Date of Birth:</label>
                            <input type="text" name="dob" id="dob" class="form-control" placeholder="dd/mm/yyyy">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="mobile_no">Mobile No:</label>
                            <input type="text" name="mobile_no" id="mobile_no" maxlength="10" class="form-control">
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Certifier Details Section -->
                <h4 class="section-title">Certifier's Details</h4>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="certi_name">Name of Certifier:</label>
                            <input type="text" name="certi_name" id="certi_name" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="designation">Designation:</label>
                            <input type="text" name="designation" id="designation" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="contact_no">Contact Number:</label>
                            <input type="text" name="contact_no" id="contact_no" maxlength="12" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="officer_type">Officer Type:</label>
                            <select name="officer_type" id="officer_type" class="form-control">
                                <option value="" disabled selected>Select Type</option>
                                <option value="grp_a">Gazetted Officer - Group A</option>
                                <option value="vphm">Village Panchayat Head/Mukhiya</option>
                                <option value="teh">Tehsildar</option>
                                <option value="hrei">Head of Recognized Institution</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ofc_address1">Office Address Line 1:</label>
                            <textarea name="ofc_address1" id="ofc_address1" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ofc_address2">Office Address Line 2:</label>
                            <textarea name="ofc_address2" id="ofc_address2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Footer/Submit Section -->
                <div class="row" style="margin-top: 30px;">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label style="display: flex; align-items: center; font-weight: normal;">
                                <input type="checkbox" required style="width: 18px; height: 18px; margin-right: 10px;">
                                I agree to the <a href="privacy-policy" style="margin: 0 5px;">Privacy Policy</a> and <a href="terms-and-conditions" style="margin: 0 5px;">Terms & Conditions</a>.
                            </label>
                        </div>
                        <button type="submit" class="btn-primary" id="sbmtbtn">DOWNLOAD FORM</button>
                    </div>
                </div>

            </form>
        </div>
    </div>

  <script>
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