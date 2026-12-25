

<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>
<style>
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgb(255 255 255 / 5%);
}
</style>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <style>
  /* Default hover effect for all buttons */
  button:hover {
    background-color: #0056b3; /* Change hover color */
    color: white;
  }

  /* Style for clicked buttons */
  .clicked-btn {
    background-color: #003366 !important; /* Darker color for clicked button */
    color: white !important; /* Make text white for better contrast */
  }
</style>
    
  
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf-lib/1.17.1/pdf-lib.min.js"></script>
    <!-- Main content -->
    <main class="app-content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">Pan Card History</h3>
    </div>
<?php if($userdata['usertype']=="mainadmin"){?>

<?php
// Check if the 'datakey' and 'keypass' GET parameters are set and not empty
if (isset($_GET['datakey']) && !empty($_GET['keypass'])) {
    // Decode the parameters
    $data_id = base64_decode($_GET['datakey']);
    $hard_copy = base64_decode($_GET['keypass']);

    // Validate decoded values (basic validation as per your context)
    if (filter_var($data_id, FILTER_VALIDATE_INT) === false) {
        echo '<div class="alert alert-danger" role="alert">
        <strong>Error!</strong> Invalid Data ID!</div>';
        exit;
    }

    // Prepare and execute the SQL statement
    $nsdlsql = "UPDATE nsdlpancard SET hard_copy=:hard_copy WHERE id=:id";
    $nsdl = $conn->prepare($nsdlsql);
    $nsdl->bindParam(":hard_copy", $hard_copy, PDO::PARAM_STR);
    $nsdl->bindParam(":id", $data_id, PDO::PARAM_INT);

    if ($nsdl->execute()) {
        echo '<div class="alert alert-success" role="alert">
        <strong>Application!</strong> Update Successfully!</div>
        <script>
        window.close();
        setTimeout(function(){
            window.location = "pan_card_history";
        }, 1000);
        </script>';
    } else {
        echo '<div class="alert alert-danger" role="alert">
        <strong>Invalid!</strong> Data Not Updated!</div>';
    }
}
?>

<?php
// Check if the 'data_del' GET parameter is set
if (isset($_GET['data_del'])) {
    // Decode the parameter
    $data_id = base64_decode($_GET['data_del']);

    // Validate decoded value
    if (filter_var($data_id, FILTER_VALIDATE_INT) === false) {
        echo '<div class="alert alert-danger" role="alert">
        <strong>Error!</strong> Invalid Data ID!</div>';
        exit;
    }

    // Prepare and execute the SQL statement to select the record
    $stmt = $conn->prepare("SELECT form_pdf, ack_pdf FROM nsdlpancard WHERE id = ?");
    $stmt->execute([$data_id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Remove the files if they exist
        $form_pdf_path = '../pan_doc/' . basename($row['form_pdf']);
        $ack_pdf_path = '../pan_doc/' . basename($row['ack_pdf']);
        if (file_exists($form_pdf_path)) {
            unlink($form_pdf_path);
        }
        if (file_exists($ack_pdf_path)) {
            unlink($ack_pdf_path);
        }

        // Prepare and execute the SQL statement to delete the record
        $nsdlsql = "DELETE FROM nsdlpancard WHERE id = :id";
        $nsdl = $conn->prepare($nsdlsql);
        $nsdl->bindParam(":id", $data_id, PDO::PARAM_INT);

        if ($nsdl->execute()) {
            echo '<div class="alert alert-success" role="alert">
            <strong>Application!</strong> Delete Successfully!</div>
            <script>
            
            setTimeout(function(){
                window.location = "pan_card_history";
            }, 1000);
            </script>';
        } else {
            echo '<div class="alert alert-danger" role="alert">
            <strong>Invalid!</strong> Data Not Deleted!</div>';
        }
    } else {
        echo '<div class="alert alert-danger" role="alert">
        <strong>Error!</strong> Record Not Found!</div>';
    }
}
?>



    <div class="card-body">
              <div class="table-responsive">
		  <form class="row mb-3" method="post" action="">
	
	 <div class="col-md-3 mb-2">
		<input type="text" placeholder="From Date" id="typea" onclick="dateaFunction()" name="fromdate"  value="<?php echo $date; ?>" class="form-control" />			 
		
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="text" placeholder="To Date" id="typeb"  onclick="datebFunction()" name="todate" value="<?php echo $date; ?>" class="form-control"  />			
	</div>
	 <div class="col-md-3 mb-2">
	    <input type="submit" name="search" class='btn btn-primary' value="Search" >			
	</div>
	<div class="col-md-3 mb-2">
	    <button id="clearLocalStorage" class="btn btn-danger btn-sm mb-2">Clear mixPDF Data</button>
	    
	</div>
	
</form>
<script>
function dateaFunction() {
  document.getElementById("typea").type = 'date';
}
function datebFunction() {
  document.getElementById("typeb").type = 'date';
}
</script>
<table id="example1" class="table table-bordered table-striped">
  <thead>
                    <tr>
                      <th style='display:none;'>SL No.</th>
                      <th>USER DETAILS</th>
                      <th>PAN DETAILS</th>
                      <th>DOCS DETAILS</th>
                      <th>Amt+Bal</th>
                      <th>ACK DETAILS</th>
                      <th>RESPONSE</th>
                      <th>STATUS</th>
                      <th>ACTION</th>
                      <th>HARD COPY</th>
                    </tr>
                  </thead>
                  <tbody>
                      <script>
function copyToClipboard(element) {
  var $temp = $("<input>");
  $("body").append($temp);
  $temp.val($(element).text()).select();
  document.execCommand("copy");
  //alert("Successfully Copy to Clipboard!");
  $temp.remove();
}   
</script>
<?php
if(isset($_POST['search'])){
$fromdate = date("Y-m-d", strtotime($_POST['fromdate'])); 
$todate = date("Y-m-d", strtotime($_POST['todate'])); 	
}else{
$fromdate = $date_time; 
$todate = $date_time; 	
}
$stmt = $conn->prepare("select * from nsdlpancard WHERE date_time between '".$fromdate."' AND '".$todate."' ORDER BY `id` DESC");
$stmt->execute();
$sl=1;
while($row=$stmt->fetch()) {

$usql = $conn->prepare("select * from loginusers WHERE id = ?");
$usql->execute([$row['user_id']]);
$usr_d=$usql->fetch();

if(strtoupper($row['type'])=="NEWPAN"){
$type = 'NEW PAN';	
$pan_number = '';
}else{
$type = 'CSF PAN';		
$pan_number = $row['pan_number'];
}

if(strtoupper($row['ack_no'])==""){
$ack = 'T-'.$row['order_id'];	
}else{
$ack = "<a onclick='GetimageUrl(this.href); return false;' href='".$row['ack_pdf']."' data-toggle='modal' data-target='#imgModal'>
    <b>".$row['ack_no']."</b>
</a><br><a href='https://tin.tin.proteantech.in/pantan/StatusTrack.html?ST_ACK_NUM=".$row['ack_no']."' target='_blank'>Track Status</a>";		
}

if($row['hard_copy']==1){
$hard_copy = '<span style="color:green;">Hard copy yet received</span>';	
}else{
$hard_copy = '<span style="color:red;">Hard copy not yet received</span>';	
}


$str = $row['ack_no'];
preg_match_all("/.{3}$/i",$str, $arrays); $newack = $arrays[0][0];
$arr = new stdClass();
$arr->canno3 = $newack;
$arr->vip15 = $row['address1'];
$arr->vip16 = $row['address2'];
$arr->vip17 = $row['address3'];
$arr->vip18 = "AREA"." ".$row['address4'];
$arr->vip19 = $row['address5'];
$arr->vip20 = $row['pincode'];
$arr->vip21 = $row['user_state'];
$arr->vip38 = 'No Income';
$arr->vip43 = $row['address5'];
$arr->vip48 = $row['rl_name'];
$arr->vip46 = $row['rf_name'];
$arr->vip47 = $row['rm_name'];
$arr->vip49 = $row['r_address1'];
$arr->vip50 = $row['r_address2'];
$arr->vip51 = $row['r_address3'];
$arr->vip52 = $row['r_address4'];
$arr->vip53 = $row['r_address5'];
$arr->vip54 = $row['r_state'];
$arr->vip55 = $row['r_pincode'];
$arr->vip42 = $row['name_card'];
$arr->r_title = $row['r_title'];
$arr->gender = $row['gender'];
$arr->dob = $row['dob'];
$arr->sourceincome = $row['sourceincome'];
$arr->changes = json_decode($row['changes']);
$copy_value = json_encode($arr); 
		      echo "<tr id='row-".$row['order_id']."'>
                      <td style='display:none;'>".$sl."</td>
					  <td>".strtoupper($usr_d['username'])."<br>".strtoupper($row['date_time'])."<br>#".strtoupper($row['order_id'])."<br>".$type."</td>
                      <td><b>".strtoupper($row['name_card'])."</b><br>".strtoupper($row['faf_name'])." ".strtoupper($row['fam_name'])." ".strtoupper($row['fal_name'])."<br>".strtoupper($row['dob'])."<br>".strtoupper($row['gender'])."</td>
					  <td>".strtoupper($row['email_id'])."<br>".strtoupper($row['mob_num'])."<br><a onclick='GetimageUrl(this.href); return false;' href='".$row['form_pdf']."' data-toggle='modal' data-target='#imgModal'>".strtoupper($row['aadhaar_num'])."</a><br>".strtoupper($pan_number)."</td> 
					  <td><b>Rs.".strtoupper($row['amount'])."</b><br><b>Rs.".strtoupper($row['balance'])."</b></td> 
					  <td>".$ack."</td> 
					  <td>".strtoupper($row['remark'])."<br>".strtoupper($hard_copy)."</td> 
                      <td class='merge-status'><b>".strtoupper($row['status'])."</b></td>
                      <td>
					  <form action='panupdate' target='_blank' method='post'>
					  <input type='hidden' name='datakey' value='".base64_encode($row['id'])."'>
					  <input type='hidden' name='keypass' value='".base64_encode($row['order_id'])."'>
					  <button name='pdf_merge' onclick='markAsClicked(this)' class='btn btn-primary btn-sm mb-2'>Update</button>
					  </form>
					  <form action='pdfmerge.php' target='_blank' method='post'>
					  <input type='hidden' name='order_id' value='".$row['order_id']."'>
					  <button name='pdf_merge' onclick='markAsClicked(this)' class='btn btn-info btn-sm mb-2'>Merge</button>
					  </form>
					  <form action='pdfmerge2' target='_blank' method='post' class='pdf-form' data-status='".strtoupper($row['status'])."'>
					  <input type='hidden' name='order_id' value='".$row['order_id']."'>
					  <button name='pdf_merge' onclick='markAsClicked(this)' class='btn btn-info btn-sm mb-2'>mixPDF</button>
					  </form>
					  <a href='?data_del=".base64_encode($row['id'])."' onclick=\"return confirm('Are you sure Delete?')\" class='btn btn-danger btn-sm'>Delete</a></td>
					  </td>
					  <td style='font-size:12px'>
					  <a href='?datakey=".base64_encode($row['id'])."&keypass=".base64_encode('1')."' target='_blank' id='yesButton' class='btn btn-success btn-sm mb-2'>YES</a>
					  <a href='?datakey=".base64_encode($row['id'])."&keypass=".base64_encode('0')."' target='_blank' class='btn btn-warning btn-sm'>NO</a><br><br>
					  <p id='".$sl."' style='display:none;'>".$copy_value."</p>
					  <button class='btn btn-primary btn-sm mb-2' onclick=\"copyToClipboard('#$sl');this.enabled=true;\">Copy</button>
					  </td>
                    </tr>";
$sl++;
}						
?>	

                  </tbody>
</table>
 <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Select all rows with IDs starting with "row-"
        const rows = document.querySelectorAll('tr[id^="row-"]');
        
        rows.forEach(row => {
            const orderId = row.id.split('-')[1];
            const storedData = localStorage.getItem(`row-${orderId}`);

            if (storedData) {
                const data = JSON.parse(storedData);
                const button = row.querySelector('button[name="pdf_merge"]');

                if (data.status === 'Success') {
                    // Change the background color of the row
                    row.style.backgroundColor = '#e3ffe3';
                } else if (data.status === 'Pending') {
                    // Change the background color of the row
                    row.style.backgroundColor = '#ffe3e3';
                    
                }
            }
        });
    });
</script>

      <script>
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('clearLocalStorage').addEventListener('click', () => {
            // Get all keys from local storage
            const allKeys = Object.keys(localStorage);

            // Iterate over all keys
            allKeys.forEach(key => {
                // Check if the key starts with 'row-' which signifies saved row data
                if (key.startsWith('row-')) {
                    localStorage.removeItem(key);
                }
            });

            // Optionally, refresh the page to reflect changes
            location.reload();
        });
    });
</script>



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
<script>
    $(document).keydown(function(e) {
        // Check if Ctrl key and Z key are pressed
        if (e.ctrlKey && e.key === 'z') {
            // Prevent the default action of the key combination (e.g., undo in some browsers)
            e.preventDefault();
            
            // Focus on the search input
            $('input[type=search]').focus();
        }
    });
</script>

<script>
    $(document).keydown(function(e) {
        // Check if Ctrl + Shift + Z is pressed
        if (e.ctrlKey && e.shiftKey && e.key === 'Z') {
            // Prevent the default action of the key combination
            e.preventDefault();

            // Open the link in a new tab
            openLinkInNewTab();
        }
    });

    // Attach a click event listener to the "YES" button
    $('#yesButton').click(function(e) {
        // Check if Ctrl + Shift are pressed
        if (e.ctrlKey && e.shiftKey) {
            // Prevent the default action of the click
            e.preventDefault();

            // Open the link in a new tab
            openLinkInNewTab();
        }
    });

    function openLinkInNewTab() {
        // Get the URL of the link
        var linkUrl = $('#yesButton').attr('href');

        // Open the link in a new tab
        window.open(linkUrl);
    }
</script>




              </div>
</div>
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
<script>
  function markAsClicked(button) {
    // Remove clicked class from all buttons
    document.querySelectorAll('button').forEach(btn => btn.classList.remove('clicked-btn'));
    
    // Add clicked class to the clicked button
    button.classList.add('clicked-btn');
  }
</script>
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