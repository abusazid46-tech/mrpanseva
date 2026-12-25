<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
<?php if(strtoupper($mw_data['pantype'])==strtoupper("NSDL e-KYC Service") || strtoupper($mw_data['pantype'])==strtoupper("Both Service Active")){

}else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}
?>
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        
        <?php include('includes/pagetitle.php');?>
        <main class="app-content">
 <style>
 table {
    width: 100%; /* Full width */
    max-width: 600px; /* Optional: set a max-width */
    margin: 20px auto; /* Center the table on the page */
    border-collapse: collapse; /* Remove the spacing between table cells */
    background-color: #f9f9f9; /* Light background color */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    font-family: Arial, sans-serif; /* Use a clean, sans-serif font */
}

tbody tr {
    border-bottom: 1px solid #ddd; /* Border between rows */
}

tbody tr:nth-child(odd) {
    background-color: #f2f2f2; /* Alternating row color */
}

tbody tr:hover {
    background-color: #e0e0e0; /* Highlight row on hover */
}

td {
    padding: 12px 15px; /* Padding inside cells */
    text-align: left; /* Align text to the left */
    color: #333; /* Darker text color */
    font-size: 16px; /* Font size */
}

td:first-child {
    font-weight: bold; /* Make the first column bold */
    color: #555; /* Slightly lighter text for the labels */
}
 </style>
            <div class="container-fluid">
                <div class="row">
                    
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="nav-icon fa fa-id-card"></i> &nbsp;NSDL eKYC/eSign PAN Application Track</h3>
                            </div>

                            <div class="card-body">
                                <div class='row'>
                                    <div class='col-md-6 mb-5'>
                                        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['ackno']==true) {
            
                $ackno = filter_var($_POST['ackno'], FILTER_SANITIZE_STRING);
             
                $data = array("token" => $apitoken,"ack" => $ackno);
                $jsonData = json_encode($data);
                $basic = base64_encode($ekycclientid . ':' . $ekycclientsecret);

                $url = "https://rechpay.com/api/nsdl_track";
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
                curl_setopt($curl, CURLOPT_HTTPHEADER, [
                    "Content-Type: application/json"
                ]);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);

               $respre = curl_exec($curl);
                curl_close($curl);
                $respArray = json_decode($respre, true);
            if($respArray['results']['status']==true){  
                echo '<table>';
            echo '<tbody>';
            echo "<tr><td>Ack No</td><td>" . htmlspecialchars($ackno, ENT_QUOTES, 'UTF-8') . "</td></tr>";
            echo "<tr><td>PAN Status</td><td>" . htmlspecialchars($respArray['results']['status']) . "</td></tr>";
            echo "<tr><td>PAN No</td><td>" . htmlspecialchars($respArray['results']['pan']) . "</td></tr>";
            echo '</tbody>';
            echo '</table>';
            }else{
               echo '<script>window.location.href="https://pan.errorsolution.net/pan-status-check?ST_ACK_NUM='.$ackno.'";</script>';
            }
           
        }else{
            echo '<img src="dist/img/panstatusekycnsdl.PNG" style="width:80%;" class="img-fluid" alt="Responsive image">';
        }
        ?>
                                        
                                    
                                    </div> 
                                    <div class='col-md-6'>
                                        <form class="user" action="" method="POST" enctype="multipart/form-data" >
                                            <div class="form-group row">
                                                <div class="col-sm-12 mb-3 mb-sm-3">
                                                    <label>Acknowledgement Number</label> 
                                                    <input type="text" class="form-control" required="required" pattern="[0-9]{15}" title="Enter 15 Digit Acknowledgement Number" autocomplete="off" maxlength="15" name="ackno" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" placeholder="Enter Acknowledgement Number">
                                                </div>
                                                <div class="col-sm-12 mb-3 mt-4 mb-5">
                                                    <input required="required" type="submit" name="submit" class="btn btn-success bg-success btn-block" value="Check PAN Status">
                                                </div>
                                            </div>
                                        </form>  
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
 
<?php include('includes/footer.php');?>


</body>
</html>
