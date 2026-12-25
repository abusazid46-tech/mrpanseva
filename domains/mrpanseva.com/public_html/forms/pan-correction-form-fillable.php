<?php include('includes/header.php'); ?>

<body class="app sidebar-mini rtl">
<div class="wrapper">

<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>


<div class="content-wrapper">
<main class="app-content">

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
}

/* Page Heading Style */
.page-subheading {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    padding: 40px 20px;
    text-align: center;
    color: white;
    margin-bottom: -50px;
    padding-bottom: 80px;
}

.page-subheading h1 {
    font-weight: 700;
    font-size: 24px;
    margin: 0;
}

.page-subheading a {
    display: inline-block;
    background: #ffffff;
    color: var(--primary-color) !important;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 14px;
    text-decoration: none;
    margin-left: 15px !important;
    transition: all 0.3s ease;
    font-weight: 600;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.page-subheading a:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

/* Main Card Container */
.card {
    max-width: 1100px;
    margin: 0 auto 50px auto;
    background: var(--card-bg);
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    border: none;
    overflow: hidden;
}

.card-body {
    padding: 40px;
}

/* Section Headings */
h3 {
    color: var(--primary-color);
    font-size: 18px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 30px;
    margin-bottom: 15px;
    border-left: 4px solid var(--primary-color);
    padding-left: 15px;
}

h3 u, b {
    text-decoration: none !important;
}

hr {
    border: 0;
    border-top: 1px solid var(--border-color);
    margin: 20px 0;
}

/* Form Controls */
.form-group {
    margin-bottom: 20px;
}

.label, label {
    font-weight: 600 !important;
    font-size: 13px;
    color: var(--text-main);
    margin-bottom: 8px;
    display: block;
}

.form-control, .form-control1, select.form-control, textarea.form-control {
    width: 100%;
    padding: 12px 15px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background-color: #ffffff;
    font-size: 14px;
    transition: all 0.2s ease;
    color: var(--text-main);
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

textarea.form-control {
    resize: vertical;
    min-height: 80px;
}

/* Table Styling */
.table-responsive {
    border-radius: 8px;
    border: 1px solid var(--border-color);
    margin: 20px 0;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background-color: #f1f5f9;
    border-bottom: 2px solid var(--border-color);
    color: var(--secondary-color);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    padding: 12px;
}

.table tbody td {
    vertical-align: middle;
    padding: 12px;
    border-bottom: 1px solid var(--border-color);
}

/* Checkbox and Color Picker Styling */
.form-check {
    padding-left: 0;
    margin-bottom: 10px;
}

.form-check-label {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-weight: 500 !important;
}

input[type="checkbox"] {
    width: 18px;
    height: 18px;
    margin-right: 10px;
    cursor: pointer;
}

input[type="color"] {
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 4px;
    margin-right: 10px;
    cursor: pointer;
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
    margin-top: 20px;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
    filter: brightness(1.1);
}

/* Responsive Grid Tweaks */
@media (max-width: 768px) {
    .card-body {
        padding: 20px;
    }
    .col-md-3, .col-md-4 {
        margin-bottom: 10px;
    }
}

/* UI Helper hidden */
.input-helper {
    display: none;
}
</style>

<div class="container mt-4">
    <div class="page-subheading">
        <h1>PAN Card Correction Form Auto Fill Tools</h1>
        <a href="form/form-for-changes-in-pan.pdf" target="_blank" class="download-btn">
            <i class="fa fa-download"></i> Download Blank Form
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form role="form" class="form-horizontal" method="POST" target="_blank" action="https://eform.vleclub.in/pan-correction-form-fillable-downloads.php" enctype="multipart/form-data" id="formid">
                <fieldset>

                    <!-- Settings Section -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-check-label">
                                <input type="color" name="textcolor" value="#3d64ff"> <strong>Font Color</strong>
                            </label>
                        </div>
                        <div class="col-md-3">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" checked value="bold" name="bold_font">
                                <strong>Bold Font</strong>
                            </label>
                        </div>
                    </div>

                    <h2>Applicant's Details</h2>
                    <div class="row mt-3">
                        <div class="col-md-3 mb-3">
                            <label class="label">PAN Card Number</label>
                            <input type="text" class="form-control" maxlength="10" name="pan_no" placeholder="ABCDE1234F">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Title</label>
                            <select class="form-control" name="title">
                                <option value="Shri">Shri</option>
                                <option value="Smt">Smt.</option>
                                <option value="Kumari">Kumari</option>
                                <option value="Ms">M/s</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">First Name</label>
                            <input type="text" class="form-control" name="fname" id="fname" placeholder="First Name">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Middle Name</label>
                            <input type="text" class="form-control" name="mname" id="mname" placeholder="Middle Name">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Last Name</label>
                            <input type="text" class="form-control" name="lname" id="lname" placeholder="Last Name">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Gender</label>
                            <select class="form-control" name="gender">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Transgender">Transgender</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Date of Birth</label>
                            <input type="text" name="dob" id="dob_date" class="form-control datepick" placeholder="dd/mm/yyyy">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Calculated Age</label>
                            <input type="text" class="form-control" readonly id="age" name="age" style="background-color:#f1f1f1">
                        </div>
                    </div>

                    <h2>Name to be Printed on Card</h2>
                    <div class="row mt-3">
                        <div class="col-md-12 mb-3">
                            <input type="text" class="form-control" name="printname" id="printname" placeholder="Enter name exactly as you want it on the PAN card">
                        </div>
                    </div>

                    <h2>Parents Details</h2>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="20%">Relation</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Last Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Father</strong></td>
                                    <td><input type="text" class="form-control" name="f_fname" placeholder="First Name"></td>
                                    <td><input type="text" class="form-control" name="f_mname" placeholder="Middle Name"></td>
                                    <td><input type="text" class="form-control" name="f_lname" placeholder="Last Name"></td>
                                </tr>
                                <tr>
                                    <td><strong>Mother</strong></td>
                                    <td><input type="text" class="form-control" name="m_fname" placeholder="First Name"></td>
                                    <td><input type="text" class="form-control" name="m_mname" placeholder="Middle Name"></td>
                                    <td><input type="text" class="form-control" name="m_lname" placeholder="Last Name"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h2>Address & Communication</h2>
                    <div class="row mt-3">
                        <div class="col-md-12 mb-3">
                            <label class="label">Office / Business Name (Optional)</label>
                            <input type="text" class="form-control" name="office_name" placeholder="Name of Office">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Flat/Door/Block</label>
                            <input type="text" class="form-control" name="office_flat">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Building/Village</label>
                            <input type="text" class="form-control" name="office_building">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Road/Street</label>
                            <input type="text" class="form-control" name="office_street">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="label">Area/Locality</label>
                            <input type="text" class="form-control" name="office_area">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="label">Town/City/District</label>
                            <input type="text" class="form-control" name="office_town">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="label">State / UT</label>
                            <input type="text" class="form-control" name="office_state">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="label">Pincode</label>
                            <input type="text" class="form-control" name="office_pincode">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="label">Mobile Number</label>
                            <input type="text" class="form-control" name="mobile" maxlength="10" placeholder="10 Digit Mobile">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="label">Email ID</label>
                            <input type="email" class="form-control" name="email" placeholder="email@example.com">
                        </div>
                    </div>

                    <h2>Identity Details (Aadhaar)</h2>
                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <label class="label">Aadhaar Number</label>
                            <input type="text" class="form-control" name="aadhaarno" maxlength="12" placeholder="12 Digit Aadhaar No">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="label">Name as per Aadhaar</label>
                            <input type="text" class="form-control" name="aadhaarname" placeholder="Full Name on Aadhaar Card">
                        </div>
                    </div>

                    <h2>Tick Items to be Corrected</h2>
                    <div class="row mt-3 bg-light p-3 rounded">
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="fullname" value="Y"> Full Name</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="father_name" value="Y"> Father's Name</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="date_brith" value="Y"> Date of Birth</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="gender_c" value="Y"> Gender</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="address" value="Y"> Address</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="phonemail" value="Y"> Phone & Email</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="photo_mismatch" value="Y"> Photo Mismatch</label></div>
                        <div class="col-md-3 mb-2"><label class="form-check-label"><input type="checkbox" name="sign_mismatch" value="Y"> Sign Mismatch</label></div>
                    </div>

                    <div class="col-md-12 mt-4 text-center">
                        <div class="form-group">
                            <label style="font-size: 13px;">
                                <input type="checkbox" required> I agree to the <a href="privacy-policy">Privacy Policy</a> and <a href="terms-and-conditions">Terms & Conditions</a>.
                            </label>
                            <br>
                            <button class="btn btn-primary btn-lg px-5" type="submit" id="sbmtbtn">GENERATE & DOWNLOAD FORM</button>
                        </div>
                    </div>

                </fieldset>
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