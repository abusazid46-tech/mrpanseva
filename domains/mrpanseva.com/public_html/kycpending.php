

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php if($userdata['usertype']=="mainadmin"){?>    
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  

    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">List Of Wallet</h3>
    </div>

    <div class="card-body">
        
<?php
if(isset($_POST['kyc_completed']) && $user_data['user_id']>0){
$user_id = real_escape_string($_POST['user_id']);
if(!empty($user_id)){
$userData = db_fetch_array("members"," user_id='".$user_id."' AND kyc_status='Submitted'  ");
if($userData['user_id']>0){

if(db_update("members", ["kyc_status"=>'Completed',"kyc_response"=>"Physical KYC Verified"], " user_id='".$userData['user_id']."' ")){
awal_alert_msg("KYC Completed Successfully!",'success');
}else{
awal_alert_msg("Server Error!",'error');
}

}else{
awal_alert_msg("User Not Found!",'error');
}

}else{
awal_alert_msg("UserID Not Valid!",'error');
}
}
?>


<?php
if(isset($_POST['kyc_rejected']) && $user_data['user_id']>0){
$user_id = real_escape_string($_POST['user_id']);
if(!empty($user_id)){
$userData = db_fetch_array("members"," user_id='".$user_id."' AND kyc_status='Submitted'  ");
if($userData['user_id']>0){

if(db_update("members", ["kyc_status"=>'Rejected',"kyc_response"=>"Physical KYC Rejected"], " user_id='".$userData['user_id']."' ")){
awal_alert_msg("KYC Rejected Successfully!",'success');
}else{
awal_alert_msg("Server Error!",'error');
}

}else{
awal_alert_msg("User Not Found!",'error');
}

}else{
awal_alert_msg("UserID Not Valid!",'error');
}
}
?>

  <div class="col-lg-12 col-md-12 col-12 mb-4 hand">
    <div class="card pmd-card hand">
      <div class="card-header bg-primary text-white py-2">
        <div class="d-flex align-items-center">
          <span class="mr-auto"><?=file_name()?></span>
        </div>
      </div>
      <div class="card-body p-0">
       <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                     <th style='display:none;'>SL No.</th>
                      <th>USER DETAILS</th>
                      <th>BANK DETAILS</th>
                      <th>REFERENCE</th>
                      <th>AMOUNT</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
<?php
$response = db_fetch_all("members", " kyc_status='Submitted' ORDER BY user_id DESC");
$sl=1;
foreach ($response as $key => $value) {
$value['aadhaar_image'] = empty($value['aadhaar_image']) ? "../layouts/members/assets/images/no-image.png" : $value['aadhaar_image'];	
$value['pan_image'] = empty($value['pan_image']) ? "../layouts/members/assets/images/no-image.png" : $value['pan_image'];		
?>

            <tr>
              <td class="d-none"><?=$sl?></td>
              <td><?=$value['username']?></td>
              <td><?=$value['usertype']?></td>
              <td><?=$value['name']?></td>
              <td><?=$value['mobile']?></td>
              <td><?=$value['email']?></td>
              <td><span class="badge badge-danger" onclick="image_popup('<?=$value['aadhaar_image']?>')"><?=$value['aadhaar']?></span></td>
              <td><span class="badge badge-danger" onclick="image_popup('<?=$value['pan_image']?>')"><?=$value['pan']?></span></td>
              <td>
                 <button type="button" class="btn btn-success btn-sm mb-2" onclick="kyc_completed(<?=$value['user_id']?>)">Completed</button>
                 <button type="button" class="btn btn-danger btn-sm mb-2" onclick="kyc_rejected(<?=$value['user_id']?>)">Rejected</button>
              </td>
            </tr>
<?php
$sl++;}
?>            
            
          </tbody>
        </table>
       </div>
      </div>
    </div>
  </div>
  
<!-- Transfer Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" method="POST" action="">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">KYC Documents</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body row py-3">
          <img src="<?=$userdata['logo']?>" width="600" height="100%" id="image_link" class="w-100">
      </div>
    </div>
  </div>
</div>  
  
<script type="text/javascript">

function image_popup(url){
$("#documentModal").modal("show");
$("#image_link").attr("src",url);
}


function kyc_completed(user_id){
if(confirm("Are you sure you want to completed?")){
my_form=document.createElement('form');
my_form.method='POST';
my_form.action=location.href;
my_input=document.createElement('input');
my_input.type='hidden';
my_input.name='kyc_completed';
my_input.value=true
my_form.appendChild(my_input);
my_input=document.createElement('input');
my_input.type='hidden';
my_input.name='user_id';
my_input.value=user_id;
my_form.appendChild(my_input);
document.body.appendChild(my_form);
my_form.submit();
}
}  


function kyc_rejected(user_id){
if(confirm("Are you sure you want to rejected?")){
my_form=document.createElement('form');
my_form.method='POST';
my_form.action=location.href;
my_input=document.createElement('input');
my_input.type='hidden';
my_input.name='kyc_rejected';
my_input.value=true
my_form.appendChild(my_input);
my_input=document.createElement('input');
my_input.type='hidden';
my_input.name='user_id';
my_input.value=user_id;
my_form.appendChild(my_input);
document.body.appendChild(my_form);
my_form.submit();
}
} 
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}

?> 
    <!-- /.card-body -->
</div>
            <!-- /.card -->
          </div>
          <!-- /.col -->

        </div>
        <!-- /.row -->

        
      </div><!--/. container-fluid -->
    </main>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<?php include('includes/footer.php');?>


</body>
</html>