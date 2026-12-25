

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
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
        <h3 class="card-title">New Objection Request</h3>
    </div>
<?php if($userdata['usertype']=="mainadmin"){?>
    <div class="card-body">

              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                 <thead>
                    <tr>
                      <th style='display:none;'>SL No.</th>
                      <th>USER DETAILS</th>
                      <th>PAN DETAILS</th>
                      <th>DOCS DETAILS</th>
                      <th>AMT+BAL</th>
                      <th>ACK DETAILS</th>
                      <th>RESPONSE</th>
                      <th>STATUS</th>
                      <th>ACTION</th>
                    </tr>
                  </thead>
                  <tbody>
<?php

$stmt = $conn->prepare("select * from nsdlpancard WHERE type = ? AND status = ? ORDER BY `id` DESC");
$stmt->execute(['newpan','objectionprocess']);
$sl=1;
while($row=$stmt->fetch()) {


$usql = $conn->prepare("select * from loginusers WHERE id = ?");
$usql->execute([$row['user_id']]);
$usr_d=$usql->fetch();

if(strtoupper($row['pan_number'])=="NEWPAN"){
$type = 'NEW PAN';	
$pan_number = '';
}else{
$type = 'CSF PAN';		
$pan_number = $row['pan_number'];
}

if(strtoupper($row['ack_no'])==""){
$ack = 'T-'.$row['order_id'];	
}else{
$ack = "<a onclick='GetimageUrl(this.target)' target='".$row['ack_pdf']."' data-toggle='modal' data-target='#imgModal' href='#'><b>".$row['ack_no']."</b></a>";		
}

if($row['hard_copy']==1){
$hard_copy = '<span style="color:green;">Hard copy yet received</span>';	
}else{
$hard_copy = '<span style="color:red;">Hard copy not yet received</span>';	
}
		      echo "<tr>
                      <td style='display:none;'>".$sl."</td>
					  <td>".strtoupper($usr_d['username'])."<br>".strtoupper($row['date_time'])."<br>#".strtoupper($row['order_id'])."<br>".$type."</td>
                      <td>".strtoupper($row['name_card'])."<br>".strtoupper($row['f_name'])." ".strtoupper($row['m_name'])." ".strtoupper($row['l_name'])."<br>".strtoupper($row['dob'])."<br>".strtoupper($row['gender'])."</td>
					  <td>".strtoupper($row['email_id'])."<br>".strtoupper($row['mob_num'])."<br><a onclick='GetimageUrl(this.target)' target='".$row['form_pdf']."' data-toggle='modal' data-target='#imgModal' href='#'>".strtoupper($row['aadhaar_num'])."</a><br>".strtoupper($pan_number)."</td> 
					  <td><b>Rs.".strtoupper($row['amount'])."</b><br><b>Bal.".strtoupper($row['balance'])."</b></td>
					  <td>".$ack."</td> 
					  <td>".strtoupper($row['remark'])."<br>".strtoupper($hard_copy)."</td> 
                      <td><b>".strtoupper($row['status'])."</b></td>
                      <td><form action='panupdate' target='_blank' method='post'>
					  <input type='hidden' name='datakey' value='".base64_encode($row['id'])."'>
					  <input type='hidden' name='keypass' value='".base64_encode($row['order_id'])."'>
					  <button name='pdf_merge' class='btn btn-primary btn-sm mb-2'>Update</button>
					  </form></td>
                    </tr>";
$sl++;
}						
?>				
                  </tbody>
                </table>
              </div>
</div>

<!-- Modal for displaying images -->
<div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content"> 
            <div class="embed-responsive embed-responsive-16by9">
                <iframe class="embed-responsive-item" id="getImgUrl" src="" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript to update iframe source -->
<script>
function GetimageUrl(url) {
    console.log('Updating iframe src to:', url); // Debugging line
    document.getElementById("getImgUrl").src = url;
}
</script>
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
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>

</body>
</html>