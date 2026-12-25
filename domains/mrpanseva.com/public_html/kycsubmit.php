<?php
set_time_limit(0);
ini_set('max_execution_time',600);
require_once("../includes/function.php");


if(isset($_POST['captcha'])){
$output = array(); 	
$aadhaar = is_valid_aadhaar($_POST['aadhaar']);
if(!empty($aadhaar)){
$requestHeaders = apache_request_headers();
$csrf = $requestHeaders['csrf'];
$login_token = aes_decrypt($csrf,$userdata['user_id']);   
$userData = user_data($login_token);
if($userData['user_id']>0 && $userData['login_token']==$login_token){
	
$aadhaar_captcha = aadhaar_captcha($aadhaar);	
if($aadhaar_captcha['status']==true){
$output['status'] = true;
$output['message'] = "Captcha Generated Successfully";  
$output['results'] = $aadhaar_captcha['results'];    
}else{
$output['status'] = false;
$output['message'] = $aadhaar_captcha['message'];       
}

}else{
$output['status'] = false;
$output['message'] = "Unauthorized Access";     
} 

}else{
$output['status'] = false;
$output['message'] = "Aadhaar Number Not Valid";     
}

header("Content-Type: application/json; charset=UTF-8");
echo json_encode($output);
die; 
}


if(isset($_POST['kycMode'])){
$output = array();     
$kycMode = real_escape_string($_POST['kycMode']);    
$aadhaar = is_valid_aadhaar($_POST['aadhaar']);
$pan = is_valid_pan($_POST['pan']);   
$aadhaar_image = is_base64_image($_POST['aadhaar_image']);   
$pan_image = is_base64_image($_POST['pan_image']);
$captcha_code = real_escape_string($_POST['captcha_code']);  
$iagree = space_remove($_POST['iagree']);   
if(!empty($iagree)){
	
if(!empty($aadhaar) && !empty($pan)){

$requestHeaders = apache_request_headers();
$csrf = $requestHeaders['csrf'];
$authorization = $requestHeaders['Authorization'];
$login_token = aes_decrypt($csrf,$site_data['user_id']);   
$userData = user_data($login_token);
if($userData['user_id']>0 && $userData['login_token']==$login_token){

if(in_array($userData['kyc_status'],['Rejected','Pending'])){
    
if(in_array($kycMode,['DigitalMode','PhysicalMode'])){

if(in_array($kycMode,['DigitalMode'])){

if(!empty($captcha_code) && !empty($authorization) && strlen($captcha_code)==5){
	
$pan_verify = pan_verify($pan,$aadhaar);
if($pan_verify['status']==true){
$request = array(
     "authorization"=>$authorization,
     "aadhaar_number"=>$aadhaar,
     "captcha_code"=>$captcha_code,
);	
$aadhaar_verify = aadhaar_verify($request);
if($aadhaar_verify['status']==true){
$json = json_encode(["aadhaar"=>$aadhaar,"pan"=>$pan,"authorization"=>$aadhaar_verify['results']['authorization']]);    
$results = array("kyc_mode"=>$kycMode,"kyc_token"=>aes_encrypt($json,$userData['login_token']));
$output['status'] = true;
$output['message'] = "OTP Has Been Sent Successfully";  
$output['results'] = $results;   
}else{
$output['status'] = false;
$output['message'] = $aadhaar_verify['message'];       
}
      
}else{
$output['status'] = false;
$output['message'] = $pan_verify['message'];       
} 
  
}else{
$output['status'] = false;
$output['message'] = "Enter Captcha Code";       
}  
  
}else if(in_array($kycMode,['PhysicalMode']) && !empty($aadhaar_image) && !empty($pan_image)){

$data = array("kyc_status"=>"Submitted","kyc_response"=>"Submitted","aadhaar_image"=>$aadhaar_image,"pan_image"=>$pan_image,"aadhaar"=>$aadhaar,"pan"=>strtoupper($pan));  
if(db_update("members", $data, " user_id='".$userData['user_id']."' ")){
$results = array("kyc_mode"=>$kycMode);    
$output['status'] = true;
$output['message'] = "KYC Details Submitted Successfully"; 
$output['results'] = $results;
}else{
$output['status'] = false;
$output['message'] = "Something went wrong Please try again";     
}

}else{
$output['status'] = false;
$output['message'] = "File Size Should be within 1MB and Only PNG/JPEG are allowed";      
}
    
}else{
$output['status'] = false;
$output['message'] = "KYC Mode Not Selected";     
}    
 
}else{
$output['status'] = false;
$output['message'] = "KYC Submitted";     
}  
 
}else{
$output['status'] = false;
$output['message'] = "Unauthorized Access";     
} 
 
}else{
$output['status'] = false;
$output['message'] = "Aadhaar OR PAN Details Not Valid";     
}
   
}else{
$output['status'] = false;
$output['message'] = "You Must Agree to the Application Agreement Terms Before Continuing";     
}
   
header("Content-Type: application/json; charset=UTF-8");
echo json_encode($output);
die;    
}


if(isset($_POST['aadhaar_otp_verify'])){
$output = array();     
$kyc_token = strip_tags($_POST['kyc_token']);    
$otp = is_valid_pincode($_POST['otp']);
if(!empty($kyc_token) && !empty($otp)){

$requestHeaders = apache_request_headers();
$csrf = $requestHeaders['csrf'];
$login_token = aes_decrypt($csrf,$userdata['user_id']);   
$userData = user_data($login_token);
if($userData['user_id']>0 && $userData['login_token']==$login_token){
$kyc_data = json_decode(aes_decrypt($kyc_token,$userData['login_token']),true);
if(!empty($kyc_data['aadhaar']) && !empty($kyc_data['pan']) && !empty($kyc_data['authorization'])){
$request = array(
     "authorization"=>$kyc_data['authorization'],
     "aadhaar_number"=>$kyc_data['aadhaar'],
     "otp"=>$otp,
);   
$aadhaar_otp_verify = aadhaar_otp_verify($request);
if($aadhaar_otp_verify['status']==true){
    
$name = strtoupper($aadhaar_otp_verify['results']['name']);
if($name==strtoupper(trim($userData['name']))){

$address = implode(", ",array_filter($aadhaar_otp_verify['results']['address']));
$address = "{$aadhaar_otp_verify['results']['care']}, $address";

$data = array(
    "kyc_status"=>"Completed",
    "kyc_response"=>json_encode($aadhaar_otp_verify),
    "aadhaar_mobile"=>$aadhaar_otp_verify['results']['mobile'],
    "aadhaar"=>$kyc_data['aadhaar'],
    "pan"=>strtoupper($kyc_data['pan']),
    "address"=>$address,
    "pin"=>$aadhaar_otp_verify['results']['address']['pincode'],
    "aadhaar_image"=>$aadhaar_otp_verify['results']['image'],
    "aadhaar"=>$kyc_data['aadhaar'],
); 

if(db_update("members", $data, " user_id='".$userData['user_id']."' ")){ 
$output['status'] = true;
$output['message'] = "Congratulations KYC Verified Successfully"; 
}else{
$output['status'] = false;
$output['message'] = "Something went wrong Please try again";     
}

}else{
$output['status'] = false;
$output['message'] = "Name Mismatch as Per Aadhaar Deatils - $name";       
}

}else{
$output['status'] = false;
$output['message'] = $aadhaar_otp_verify['message'];      
}
 
}else{
$output['status'] = false;
$output['message'] = "Unauthorized KYC Token";     
} 
 
}else{
$output['status'] = false;
$output['message'] = "Unauthorized Access";     
}
   
}else{
$output['status'] = false;
$output['message'] = "OTP Not Valid";     
} 


header("Content-Type: application/json; charset=UTF-8");
echo json_encode($output);
die;    
}

if(isset($_REQUEST['token'])){
$token = real_escape_string($_REQUEST['token']);
if(!empty($token)){
$login_token = aes_decrypt($token,$userdata['user_id']);	
$userData = user_data($login_token);
if($userData['user_id']>0 && $userData['login_token']==$login_token){

if(in_array($userData['kyc_status'],['Rejected','Pending'])){
bootstrap(4,$userdata['logo']);
title("KYC Verification - {$userdata['brand']}");
?>
<div class="container">
  <div class="row d-flex justify-content-center py-2">
    <div class="col-md-12 mb-2 text-center">
      <img src="<?=$userdata['logo']?>" class="logo" alt="<?=$userdata['brand']?>" style="max-width:200px; height:auto">
    </div>
    <div class="col-md-12"> 
     <div class="card">
	 
<?php
if(in_array($userData['kyc_status'],['Rejected'])){
?>	 
	  <div class="card-header bg-danger text-white py-2"> 
		<div class="text-center"> 
			<b class="mr-auto text-center">Your KYC Rejected</b>
			<br>
			<small>Name Mismatch | Unclear Images | Incorrect Document ID | Invalid Documents | Duplicate Document Image</small> 
		</div> 
	  </div>
<?php
}else{
?>   

      <div class="card-header bg-success text-white py-2">
        <div class="text-center">
          <b class="mr-auto text-center">KYC Verification</b>
        </div>
      </div>
<?php
}
?>   
		
      <div class="p-3">
      <form class="row text-dark" method="POST" action="" onsubmit="return false" id="kycForm">
        <div class="col-md-12 mb-3 text-center">          
        <div class="form-check">
          <input class="form-check-input" type="radio" name="kycMode" id="DigitalMode" value="DigitalMode" onclick="modeChange('DigitalMode')" checked>
          <label class="form-check-label" for="DigitalMode">
            <b>Digital Mode</b> : <span>(Aadhaar OTP Based and Instant Activation)</span>
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="kycMode" id="PhysicalMode" value="PhysicalMode" onclick="modeChange('PhysicalMode')">
          <label class="form-check-label" for="PhysicalMode">
            <b>Physical Mode</b> : <span>(Scanned Self Attested Documents)</span>
          </label>
        </div>
        </div>

        <div class="col-md-12 mb-4">
          <label><b>Enter PAN Details of <span class="text-primary"><?=strtoupper($userData['name'])?></span></b></label>
          <input type="text" class="form-control" placeholder="Enter PAN Number" name="pan" onkeypress="if(this.value.length==10) return false;" required>
          <div class="PhysicalDiv" style="display:none">
          <small class="text-danger"><b>File Size Should be within 1MB (Only PNG/JPEG are allowed)</b></small>
          <input type="file" class="form-control-file mt-2"  onchange="file_get_base64(this,'#pan_image')" accept="image/png, image/jpg, image/jpeg" >
          <input type="hidden" name="pan_image" id="pan_image">
          </div>
        </div>
        
        <div class="col-md-12 mb-4">
          <label><b>Enter Aadhaar Details of <span class="text-primary"><?=strtoupper($userData['name'])?></span></b></label>
          <input type="number" class="form-control" placeholder="Enter Aadhaar Number" name="aadhaar" id="aadhaar" onkeyup="get_captcha(this.value)" onkeypress="if(this.value.length==12) return false;" required>
          <div class="PhysicalDiv" style="display:none">
          <small class="text-danger"><b>File Size Should be within 1MB (Only PNG/JPEG are allowed)</b></small>
          <input type="file" class="form-control-file mt-2" onchange="file_get_base64(this,'#aadhaar_image')" accept="image/png, image/jpg, image/jpeg" >
          <input type="hidden" name="aadhaar_image" id="aadhaar_image">
          </div>
        </div>
        
        <div class="col-md-12 mb-4 CaptchaDiv" style="display:none">
          <div class="input-group mb-3">
		  <div class="input-group-prepend">
			<img class="input-group-text p-0" src="" id="captcha_image" style="max-height:38px">
		  </div>
		  <input type="text" class="form-control" name="captcha_code" placeholder="Enter Captcha" onkeypress="if(this.value.length==5) return false;">
		  <div class="input-group-append">
			<button type="button" class="input-group-text" onclick="get_captcha($('#aadhaar').val())"><i class="fa fa-refresh"></i></button>
		  </div>
		  </div>
        </div>
		
        <div class="col-md-12 mb-3">
          <div class="form-group form-check">
           <input type="checkbox" class="form-check-input" id="iagree" name="iagree" value="1" required>
           <label class="form-check-label" for="iagree">I Agree <a href="../terms" target="_blank">Terms & Coditions</a></label>
          </div>
          <button type="submit" class="btn btn-primary btn-block" id="submitBtn" disabled>Proceed</button>
        </div>
        
        
        <div class="col-md-12 mb-0 otpDiv" style="display:none">
          <label><b>Enter Aadhaar OTP</b></label>
          <input type="number" class="form-control" placeholder="Enter Aadhaar OTP" id="otp" onkeypress="if(this.value.length==6) return false;">
          <b class="text-danger" id="message"></b>
          </div>
        </div>
        
        <div class="col-md-12 mb-3 otpDiv" style="display:none">
          <input type="hidden" id="kyc_token"> 
          <button type="button" class="btn btn-primary btn-block" onclick="aadhaar_otp_verify($('#kyc_token').val(),$('#otp').val())" id="verifyBtn">Verify</button>
       </div>
        
        <input type="hidden" name="csrf" value="<?=$token?>"> 
        <input type="hidden" id="authorization" value=""> 
      </form>
      </div>
<script src="//code.jquery.com/jquery-3.4.1.min.js"></script>
<script>
function modeChange(mode){
$(".otpDiv").hide();
$("#submitBtn").html('Proceed').attr("disabled", false);
$('input[name="pan"]').val(""); 
$('input[name="aadhaar"]').val(""); 
if(mode=='DigitalMode'){
$(".PhysicalDiv").hide(); 
//$(".CaptchaDiv").show();  
}else if(mode=='PhysicalMode'){
$(".PhysicalDiv").show();  
$(".CaptchaDiv").hide();  
}else{
$(".PhysicalDiv").hide();
$(".CaptchaDiv").show();  
}
}  

function get_captcha(aadhaar){
if(aadhaar.length==12 && $('input[id="DigitalMode"]').is(':checked')){	
$.ajax({
    url: location.href,
    type: 'POST',
    headers: {csrf:$('input[name="csrf"]').val()},
    data: {captcha:true,aadhaar:aadhaar},
    beforeSend: function() {
        $("#submitBtn").html('<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span> Processing...').attr("disabled", true);
        $('input[name="captcha_code"]').val("");
	},
    success: function(response) {
        
    if(response.status==true){
     $('input[id="authorization"]').val(response.results.authorization);
	 $("#captcha_image").attr("src",response.results.captcha_image);	
     $(".CaptchaDiv").show(); 
	 $("#submitBtn").text("Proceed").attr("disabled", false);
    }else{
     alert(response.message);	
     //get_captcha(aadhaar);	  
     $("#otp").val(''); 
     $(".CaptchaDiv").hide();
	 $("#submitBtn").text("Proceed").attr("disabled", false);
	 $('input[id="authorization"]').val("");
    }
    
    },
    error: function(xhr) {
    //get_captcha(aadhaar);
    alert("Connection Error");
    $(".CaptchaDiv").hide();  
	$('input[id="authorization"]').val(""); 
  }
});
}
}


function file_get_base64(data,id){
    $(id).val('');
    var file = data['files'][0];
    if(file['size']<=1048576 && file.type.match('image/jpeg|image/jpg|image/png')){
    var reader = new FileReader();
    var baseString;
    reader.onloadend = function () {
        baseString = reader.result;
        $(id).val(baseString);
        //console.log(baseString); 
    };
    reader.readAsDataURL(file);
    }else{
     alert("File Size Should be within 1MB and Only PNG/JPEG are allowed");   
    }
}


$(document).ready(function () {
    
$("#kycForm").submit(function() {
$.ajax({
    url: location.href,
    type: 'POST',
    headers: {csrf:$('input[name="csrf"]').val(),authorization:$('input[id="authorization"]').val()},
    data: $(this).serializeArray(),
    beforeSend: function() {
        $("#submitBtn").html('<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span> Loading...').attr("disabled", true);
        $(".otpDiv").hide(); 
    },
    success: function(response) {
        
    if(response.status==true){
    if(response.results.kyc_mode=="PhysicalMode"){
      alert(response.message); 
      setTimeout(function() { location.href=''; }, 2000);
    }else if(response.results.kyc_mode=="DigitalMode"){
     $(".otpDiv").show(); 
     $("#kyc_token").val(response.results.kyc_token); 
	 $('input[id="authorization"]').val(response.results.authorization);
     $("#message").html(response.message); 
     $("#submitBtn").html('Submit').attr("disabled", true).html("Wait 60 Second");
     setTimeout(function() { $("#submitBtn").html('Submit').attr("disabled", false).html("Resend"); }, 60000);
    } 
        
        
    }else{
     get_captcha($('input[name="aadhaar"]').val());
     alert(response.message); 
     $("#submitBtn").html('Submit').attr("disabled", false);  
    }
    
    },
    error: function(xhr) {
    get_captcha($('input[name="aadhaar"]').val());
    alert("Connection Error");
    $("#submitBtn").html('Submit').attr("disabled", false);
  }
});
});
    
});  


function aadhaar_otp_verify(kyc_token,otp) {
if(confirm("Are you sure?")){
$.ajax({
    url: location.href,
    type: 'POST',
    headers: {csrf:$('input[name="csrf"]').val()},
    data: {aadhaar_otp_verify:true,kyc_token:kyc_token,otp:otp},
    beforeSend: function() {
        $("#verifyBtn").html('<span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span> Verifying...').attr("disabled", true);
        $("#submitBtn").attr("disabled", true);
    },
    success: function(response) {
        
    if(response.status==true){
      alert(response.message); 
      setTimeout(function() { location.href='dashboard'; }, 2000);    
    }else{
     alert(response.message); 
     $("#otp").val(''); 
     $("#verifyBtn").html('Verify').attr("disabled", false);  
     $("#submitBtn").html('Resend').attr("disabled", false);  
    }
    
    },
    error: function(xhr) {
    alert("Connection Error");
    $("#verifyBtn").html('Verify').attr("disabled", false);
     $("#submitBtn").html('Resend').attr("disabled", false);  
  }
});
}
}
</script>


    </div>
  </div>
</div>
</div>
<?php
}else if(in_array($userData['kyc_status'],['Submitted'])){
bootstrap(4,$userdata['logo']);
title("KYC Verification - {$userdata['brand']}");
?>
<div class="container">
  <div class="row d-flex justify-content-center py-2">
    <div class="col-md-12 mb-2 text-center">
      <img src="<?=$userdata['logo']?>" class="logo" alt="<?=$userdata['brand']?>" style="max-width:250px; height:auto">
    </div>
    <div class="col-md-12"> 
     <div class="card">
      <div class="card-header bg-success text-white py-2">
        <div class="text-center">
          <b class="mr-auto text-center">Status Of KYC Verification</b>
        </div>
      </div>
      
      <div class="p-3">
         <ul class="list-group">
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <b>KYC Details Submitted</b>
            <span class="btn bg-success text-white badge-pill">Completed</span>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <b>Verification Status</b>
            <span class="btn bg-primary text-white badge-pill">Processing</span>
          </li>
          <li class="list-group-item text-center bg-primary text-white">
            <b>Can take up to 4-5 days</b>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
</div>
<?php
}else if(in_array($userData['kyc_status'],['Completed'])){
awal_alert_msg("Congratulations KYC Verified<br>Login and Continue our Services!",'success','login');    
}else{
awal_alert_msg("Something went wrong Please try again!",'error','login');
}

}else{
awal_alert_msg("Account Not Found!",'error','logout');
}

}else{
awal_alert_msg("Unauthorized Token!",'error','logout');
}


}else{
awal_alert_msg("Unauthorized Access!",'error','logout');    
redirect("logout",0); 
die();
}