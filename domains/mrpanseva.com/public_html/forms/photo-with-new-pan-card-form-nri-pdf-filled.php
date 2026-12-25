<?php include('includes/header.php'); ?>

<body class="app sidebar-mini rtl">
<div class="wrapper">

<?php include('includes/nav.php'); ?>
<?php include('includes/sidebar.php'); ?>


<div class="content-wrapper">
<main class="app-content">

<style>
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
    color: white;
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
 <div class="container" data-aos="fade-up">
   
   <div class="row grid-margin">
      <div class="col-12 grid-margin">
         <div class="page-subheading">
            <h1>Photo and Signature with New PAN Card PDF Form Online Fill Tools <a href="form/panformnri.pdf" target="_blank" style="margin:0px;padding:0px;color:black;"> Download Form</a></h1>
         </div>
         <div class="card">
            <div class="card-body">
          <form role="form" class="form-horizontal" method="POST" target="_blank" action="https://eform.vleclub.in/photo-with-new-pan-card-form-nri-pdf-filled-donwloads.php" enctype="multipart/form-data" id="formid" name="formid" novalidate="novalidate">	
    		
			<fieldset>    
			<div class="row col-md-12 col-sm-12 col-xs-12">
			<div class="col-md-3" style="">
<div class="form-group">
<div class="form-check form-check-flat">
<label class="form-check-label" style="font-weight:bold;">
<input type="color" name="textcolor" value="#00008B">Font Color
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
<i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
</div>
</div> 
</div>			
	</div>			
	<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Abbreviations of the above name, as you would like it, to be printed on the PAN card : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">

					   <div class="col-md-12 col-sm-3 col-xs-6">
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" name="printname" id="printname" placeholder="Enter Full Name of Applicant">
                        </div> 
                      </div>
					  
					  
			</div>
				<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Applicant's Detail  : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">


					   <div class="col-md-3 col-sm-2 col-xs-22">
                        <label class="label">Title : </label>
                        <div class="form-group">
                        <select class="form-control1" name="title"  id="title" style="padding:0px;margin:0px;">
                            <option selected disabled>Select</option>
                           <option value="Shri">Shri</option>
                           <option value="Smt">Smt.</option>
						   <option value="Kumari">Kumari</option>
						   <option value="Ms">M/s</option>
                        </select> 
                        </div> 
                      </div>

                     
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label">First Name : </label>
                        <div class="form-group">              
                          <input type="text" autocomplete="off" class="form-control" maxlength="25" name="fname" onkeyup="set_printname()" id="fname" placeholder="FIRST NAME">
                        </div> 
                      </div>
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label">Middle Name : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" maxlength="25" name="mname" onkeyup="set_printname()" id="mname" placeholder="Middle Name">
                        </div> 
                      </div>
					 <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label">Last Name : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" maxlength="25" name="lname" onkeyup="set_printname()" id="lname" placeholder="Last Name">
                        </div> 
                      </div>
					<div class="col-md-3 col-sm-2 col-xs-22">
                        <label class="label">Gender : </label>
                        <div class="form-group">
                        <select class="form-control" name="gender" id="gender" style="padding:0px;margin:0px;">
                           <option selected disabled>Select</option>
                           <option value="Male">Male</option>
                           <option value="Female">Female</option>
						  <option value="Transgender">Transgender</option>
                        </select> 
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-2 col-xs-22">
                        <label class="label">Date of Birth/DOB : </label>
                        <div class="form-group">              
                      
						 <input type="text" name="dob" id="dob_date" onchange="calculate_age()" class="form-control datepick " value="" autocomplete="off" placeholder="dd/mm/yyyy">
						  	
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-2 col-xs-22">
                        <label class="label">Age  : </label>
                        <div class="form-group">              
							<input type="text" class="form-control" readonly="" id="age" name="age" placeholder="" style="background-color:#dedede">
							
                        </div> 
                      </div>
                      
                       <div class="col-md-3 col-sm-2 col-xs-22">
                        <label class="label">Applicant Capacity  : </label>
                        <div class="form-group">              
							<select name="capacity" class="form-control" style="padding:0px;margin:0px;">
<option value="">Select Capacity</option>
<option value="AUTHORIZED SIGNATUREE">AUTHORIZED SIGNATUREE</option>
<option value="DIRECTOR">DIRECTOR</option>
<option value="HIMSELF/HERSELF" selected="selected">HIMSELF/HERSELF</option>
<option value="KARTA">KARTA</option>
<option value="PARTNER">PARTNER</option>
<option value="REPRESENTATIVE ASSESSEE">REPRESENTATIVE ASSESSEE</option>
<option value="TRUSTEE">TRUSTEE</option>
</select>
							
                        </div> 
                      </div>
				</div>
			
		 
			
			<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
				
				<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Details of Parents  : </b></u> </h2>
				</div>
					<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
			<div class="table-responsive" style="overflow-x:scroll;">
			<table class="table table-striped">
				<thead>
				  <tr>
					<th></th>
					<th style="text-align:center">FIRST NAME</th>
					<th style="text-align:center">MIDDLE NAME</th>
					<th style="text-align:center">LAST NAME</th>
					
					
				  </tr>
				</thead>
				<tbody>
				  <tr>
					<td><b>FATHER'S DETAIL :</b> </td>
					<td><input type="text" class="form-control" autocomplete="off" maxlength="25" name="f_fname" placeholder="FATHER'S FIRST NAME"></td>
					<td><input type="text" class="form-control" autocomplete="off" maxlength="25" name="f_mname" placeholder="FATHER'S MIDDLE NAME"></td>
					<td><input type="text" class="form-control" autocomplete="off" maxlength="25" name="f_lname" placeholder="FATHER'S LAST NAME"></td>
					
				  </tr>
				  <tr>
					<td><b>MOTHER'S DETAIL :</b></td>
					<td><input type="text" class="form-control" autocomplete="off" maxlength="25" name="m_fname" placeholder="MOTHERS'S FIRST NAME"></td>
					<td><input type="text" class="form-control" autocomplete="off" maxlength="25" name="m_mname" placeholder="MOTHERS'S MIDDLE NAME"></td>
					<td><input type="text" class="form-control" autocomplete="off" maxlength="25" name="m_lname" placeholder="MOTHERS'S LAST NAME"></td>
					
				 
				</tr></tbody>
			  </table>
			</div>		
			
			
			
			<div class="row col-md-12 col-sm-12 col-xs-12" style="margin-top:10px;">
					<h2><u><b>Residence Address  : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">


					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Flat / Room / Door / Block No : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="flat" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Name of Premises / Building / Village : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="building" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Road / Street / Lane / Post Office  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="street" placeholder=""></textarea>
                        </div> 
                      </div>
					
					
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Area / Locality / Taluka / Sub- Division  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="area" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					    <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Town / City / District  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="town" placeholder=""></textarea>
                        </div> 
                      </div>
						 
					<div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">State / Union Territory   : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off"  name="state" placeholder="">
                        </div> 
                      </div>	
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Pincode   : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" name="pincode" placeholder="">
                        </div> 
                      </div>
					  

			</div>
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Office Address  : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">

					   <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Name of Office : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="office_name" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Flat / Room / Door / Block No : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="office_flat" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Name of Premises / Building / Village : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="office_building" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Road / Street / Lane / Post Office  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="office_street" placeholder=""></textarea>
                        </div> 
                      </div>
					
					
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Area / Locality / Taluka / Sub- Division  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="office_area" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					    <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Town / City / District  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="office_town" placeholder=""></textarea>
                        </div> 
                      </div>
						 
					<div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">State / Union Territory   : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" name="office_state" placeholder="">
                        </div> 
                      </div>	
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Pincode   : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" name="office_pincode" placeholder="">
                        </div> 
                      </div>
					  

			</div>
			<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
			 <div class="row col-md-12 col-sm-12 col-xs-12">

			   <div class="col-md-3 col-sm-3 col-xs-6">
				<label class="label" style="">Address for Communication : </label>
				<div class="form-group">              
					<select class="form-control" name="address_comm" style="padding:0px;margin:0px;">
                           <option value="Residence">Residence</option>
                           <option value="Office">Office</option>
						  
                        </select>
				</div> 
			  </div>
			  
			   <div class="col-md-3 col-sm-3 col-xs-6">
				<label class="label" style="">Mobile Number : </label>
				<div class="form-group">              
				  <input type="text" rows="3" class="form-control" autocomplete="off" name="mobile" maxlength="10" placeholder="Mobile Number">
				</div> 
			  </div>
			  
			   <div class="col-md-3 col-sm-3 col-xs-6">
				<label class="label" style="">Email Id : </label>
				<div class="form-group">              
				  <input type="text" rows="3" class="form-control" autocomplete="off" name="email" placeholder="Email Id">
				</div> 
			  </div>
			  
			  <div class="col-md-3 col-sm-3 col-xs-6">
				<label class="label" style="">Issue Pan Card with Father or Mother Name  : </label>
				<div class="form-group">              
				  <select class="form-control" name="printmf" style="padding:0px;margin:0px;">
                           <option value="Father">Father name</option>
                           <option value="Mother">Mother Name</option>
						  
                        </select>
				</div> 
			  </div>
			  
			  <div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Assessing officer (AO code) : <a href="https://aocodefind.go24.info/" target="_blank" style="color:blue;">Ao Code Find Click</a></b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">

					   <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Area code : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" name="areacode" maxlength="3" placeholder="">
                        </div> 
                      </div>
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">AO type : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" name="aotype" maxlength="2" placeholder="">
                        </div> 
                      </div>
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Range code : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" name="rangecode" maxlength="3" placeholder="">
                        </div> 
                      </div>
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">AO No. : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" name="aono" maxlength="2" placeholder="">
                        </div> 
                      </div>
					  
			</div>
			
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Status of applicant : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">
					 <div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_govt">
                              Government
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					 <div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" checked class="form-check-input" name="st_ind">
                              Individual
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_huf">
                              Hindu undivided family
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_comp">
                              Company
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_pf">
                              Partnership Firm
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_aop">
                              Association of Persons
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_trust">
                              Trusts
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_boi">
                              Body of Individuals
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_la">
                              Local Authority
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_ajp">
                              Artificial Juridical Persons
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="st_llp">
                              Limited Liability Partnership
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="text" rows="3" class="form-control" autocomplete="off" name="reg_number" minlength="30" placeholder="Enter Registration Number">
                              Registration Number (For company,firms,LLPS etc.)
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					
					  
					  
			</div>
			
			<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Aadhar number or the Enrolment ID of Aadhar application form as per section 139 AA : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">
					 <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Please mention your AADHAAR NUMBER <br>(if allotted) : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" name="aadhaarno" maxlength="12" placeholder="">
                        </div> 
                      </div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">If AADHAAR number is not allotted, please mention the enrolment ID of Aadhaar application form : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" maxlength="28" name="eid" placeholder="">
                        </div> 
                      </div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Name as per AADHAAR letter or card or as per the Enrolment ID of Aadhaar application form : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" name="aadhaarname" id="aadhaarname" placeholder="">
                        </div> 
                      </div>
			</div>
			
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Source of Income : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">
					 <div class="col-md-1" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="soi_salary">
                              Salary
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="soi_ifbp">
                              Income from Business / Profession
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
						  
						  <div class="form-group">              
							 <input type="text" class="form-control" name="bus_profcode" maxlength="2" placeholder="Business/Profession code">
							</div> 
					</div>
					
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="incomehouse">
                              Income from House Property
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					
					<div class="col-md-2" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="soi_cg">
                              Capital Gains
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-3" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" checked class="form-check-input" name="soi_ifos">
                              Income from Other sources
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					<div class="col-md-2" style="">
							<div class="form-check form-check-flat">
                            <label class="form-check-label">
                              <input type="checkbox" class="form-check-input" name="soi_noinc">
                              No income
                            <i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i><i class="input-helper"></i></label>
                          </div>
					</div>
					
					  
			</div>
			
									<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
				
				<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Representative Assessee (RA)  : </b></u> </h2>
					<p>Full Name (Full expanded name : initials are not permitted)</p>
				</div>
					<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
			<div class="row col-md-12 col-sm-12 col-xs-12">


					   <div class="col-md-3 col-sm-2 col-xs-22">
                        <label class="label">Title : </label>
                        <div class="form-group">
                        <select class="form-control1" name="gtitle" style="padding:0px;margin:0px;">
                           <option value="Shri">Shri</option>
                           <option value="Smt">Smt.</option>
						   <option value="Kumari">Kumari</option>
						   <option value="Ms">M/s</option>
                        </select> 
                        </div> 
                      </div>

                     
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label">Guardian First Name : </label>
                        <div class="form-group">              
                          <input type="text" autocomplete="off" class="form-control" maxlength="25" name="gfname" onkeyup="set_printname()" id="gfname" placeholder="FIRST NAME">
                        </div> 
                      </div>
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label">Guardian Middle Name : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" maxlength="25" name="gmname" onkeyup="set_printname()" id="gmname" placeholder="Middle Name">
                        </div> 
                      </div>
					 <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label">Guardian Last Name : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" maxlength="25" name="glname" onkeyup="set_printname()" id="glname" placeholder="Last Name">
                        </div> 
                      </div>
					  
				</div>		
			
			
			
			<div class="row col-md-12 col-sm-12 col-xs-12" style="margin-top:10px;">
					<h2><u><b>Guardian Address  : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">


					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Flat / Room / Door / Block No : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="gflat" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;font-weight:bold;">Name of Premises / Building / Village : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="gbuilding" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Road / Street / Lane / Post Office  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="gstreet" placeholder=""></textarea>
                        </div> 
                      </div>
					
					
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Area / Locality / Taluka / Sub- Division  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="garea" placeholder=""></textarea>
                        </div> 
                      </div>
					  
					    <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Town / City / District  : </label>
                        <div class="form-group">              
                          <textarea type="text" rows="3" class="form-control" autocomplete="off" maxlength="25" name="gtown" placeholder=""></textarea>
                        </div> 
                      </div>
						 
					<div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">State / Union Territory   : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off"  name="gstate" placeholder="">
                        </div> 
                      </div>	
					  
					  <div class="col-md-3 col-sm-3 col-xs-6">
                       <label class="label" style="font-size:13px;font-weight:bold;">Pincode   : </label>
                        <div class="form-group">              
                          <input type="text" class="form-control" autocomplete="off" name="gpincode" placeholder="">
                        </div> 
                      </div>
					  

			</div>
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Documents submitted as Proof of Identity (POI), Proof of Address (POA) and Proof of Date of Birth (POB)  : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">
					 <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Proof of Identity : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="AADHAR CARD" name="poi" placeholder="Enter Document Name">
                        </div> 
                      </div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Proof of Address : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="AADHAR CARD" name="poa" placeholder="Enter Document Name">
                        </div> 
                      </div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Proof of Date of Birth : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="AADHAR CARD" name="pob" placeholder="Enter Document Name">
                        </div> 
                      </div>
			</div>
			
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b>Applicant Photo And Signature  : </b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">
					 <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Upload Photo <small>Single Color Background</small>: </label>
                        <div class="form-group">              
                        <div class="form-group">
<center><input type="file" class="form-control" required="required" name="picfile"></center>
</div>
                        </div> 
                      </div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Upload Signature <small><a style="color:blue;" href="image-background-remover.php" target="_blnak">Without Background</a></small> : </label>
                        <div class="form-group">              
                         <div class="form-group">
<center><input type="file" class="form-control" required="required" name="sigfile"></center>
</div>
                        </div> 
                      </div>
                      
                      <div class="col-md-3" style="">
<div class="form-group">
<label for="fullname"> Apply Date:</label>
<input type="text" name="apply_date" id="apply_date" class="form-control datepick " value="01/01/2026" autocomplete="off" placeholder="dd/mm/yyyy" maxlength="10">
</div>
</div>
			</div>
			
			
			<div class="row col-md-12 col-sm-12 col-xs-12">
					<h2><u><b><br>KYC details* [To be filled in by Foreign Institutional Investor or a Qualified Foreign Investor, as prescribed under the regulations issued by
the Securities and Exchange Board of India (SEBI)]  : <br></b></u> </h2>
				</div>
				<hr style="border-color:#dedede;border-style:dashed;margin-top:5px;margin-bottom:5px;">
             <div class="row col-md-12 col-sm-12 col-xs-12">
					 <div class="col-md-3" style="">
<div class="form-group">
<label for="fullname">Marital Status: </label>
<select name="marital" class="js-example-basic-single1 form-control valid" style="padding:0px;height:28px" id="marital" aria-invalid="false">
<option selected disabled>Select Marriage</option>
<option value="Single">Single </option>
<option value="Married">Married</option>
<option value="Divorced">Divorced</option>
<option value="WidowWidower">Widow/Widower</option>
</select>
</div>
</div>

<div class="col-md-3" style="">
<div class="form-group">
<label for="fullname">Occupation details: </label>
<select name="occupation" class="js-example-basic-single1 form-control valid" style="padding:0px;height:28px" id="occupation" aria-invalid="false">
<option selected disabled>Select</option>
<option value="Private sector service">Private sector service</option>
<option value="Public sector">Public sector/Govt. service</option>
<option value="Business">Business</option>
<option value="Professional">Professional</option>
<option value="Agriculturist">Agriculturist</option>
<option value="Retired">Retired</option>
<option value="Housewife">Housewife</option>
<option value="Student">Student</option>
<option value="Others">Others</option>
</select>
</div>
</div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Gross Annual Income - INR : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="" name="annualincome" placeholder="Enter Gross Annual Income - INR">
                        </div> 
                      </div>
					  
					  <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Networth (Assets less liabilities) in INR : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="" name="networth" placeholder="Enter Networth (Assets less liabilities) in INR">
                        </div> 
                      </div>
                      
                      <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">Country of citizenship : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="" name="citizenship" placeholder="Enter Country of citizenship">
                        </div> 
                      </div>
                      
                      
                      <div class="col-md-4 col-sm-3 col-xs-6">
                        <label class="label" style="font-size:13px;">ISD Code of Country of Citizenship : </label>
                        <div class="form-group">              
                         <input type="text" class="form-control" value="" name="isdcitizenship" placeholder="Enter ISD code of country of citizenship">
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
</script>
<?php include('includes/footer.php');?>


</body>
</html>