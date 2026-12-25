
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php if($userdata['usertype']=="mainadmin"){?>
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        

        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-wallet"></i> &nbsp;Add Payment Option</h3>
                            </div>
<?php
if (isset($_POST['add_bank']) && 
    !empty($_POST['ac_name']) && 
    !empty($_POST['ac_no']) && 
    !empty($_POST['bank_ifsc']) && 
    !empty($_POST['bank_name']) && 
    !empty($_POST['remark'])) {

    // Sanitize inputs
    $ac_name = filter_var($_POST['ac_name'], FILTER_SANITIZE_STRING);
    $ac_no = filter_var($_POST['ac_no'], FILTER_SANITIZE_STRING);
    $bank_ifsc = filter_var($_POST['bank_ifsc'], FILTER_SANITIZE_STRING);
    $bank_name = filter_var($_POST['bank_name'], FILTER_SANITIZE_STRING);
    $remark = filter_var($_POST['remark'], FILTER_SANITIZE_STRING);
  if($_POST['vpa']==true){
    $bank_ifsc = "QR";  
  }
    $sql = "INSERT INTO banklist (user, ac_name, ac_no, bank_ifsc, bank_name, remark) 
            VALUES (:user, :ac_name, :ac_no, :bank_ifsc, :bank_name, :remark)";
    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bindParam(":user", $userdata['username'], PDO::PARAM_STR);
    $stmt->bindParam(":ac_name", $ac_name, PDO::PARAM_STR);
    $stmt->bindParam(":ac_no", $ac_no, PDO::PARAM_STR);
    $stmt->bindParam(":bank_ifsc", $bank_ifsc, PDO::PARAM_STR);
    $stmt->bindParam(":bank_name", $bank_name, PDO::PARAM_STR);
    $stmt->bindParam(":remark", $remark, PDO::PARAM_STR);

    // Execute and check the result
    if ($stmt->execute()) {
        echo '<div class="alert alert-success" role="alert">
                <strong>Bank!</strong> Account added successfully!
              </div>';
        echo '<script>setTimeout(function(){window.location.href="list_pay_option";},3000)</script>';      
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Failed to add bank account.
              </div>';
    }
} 
?>
<script>
        function updateForm() {
            var payType = document.getElementById("paytpe").value;
            var accountNumberField = document.getElementById("account-number-field");
            var ifscField = document.getElementById("ifsc-field");
            var bankNameField = document.getElementById("bank-name-field");
            var vpaField = document.getElementById("vpa-field");

            if (payType === "qr_pay") {
                accountNumberField.style.display = "none";
                ifscField.style.display = "none";
                bankNameField.style.display = "none";
                vpaField.style.display = "block";
                document.getElementById("account-number-label").innerText = "UPI VPA ID";

                // Set default values for hidden fields
                document.querySelector('input[name="bank_ifsc"]').value = "UPI";
                document.querySelector('input[name="bank_name"]').value = "UPI";
            } else {
                accountNumberField.style.display = "block";
                ifscField.style.display = "block";
                bankNameField.style.display = "block";
                vpaField.style.display = "none";
                document.getElementById("account-number-label").innerText = "Account Number";

                // Clear values when showing bank fields
                document.querySelector('input[name="bank_ifsc"]').value = "";
                document.querySelector('input[name="bank_name"]').value = "";
            }
        }

        function copyVpaToAccountNumber() {
            var vpaValue = document.querySelector('input[name="vpa"]').value;
            document.querySelector('input[name="ac_no"]').value = vpaValue.toUpperCase();
        }

        window.onload = function() {
            updateForm(); // Update form on initial load

            // Attach event listener to vpa field to copy value to ac_no
            document.querySelector('input[name="vpa"]').addEventListener('input', copyVpaToAccountNumber);
        };
    </script>

                                <div class="card-body">
               <form class="user" action="" method="POST">
            <div class="form-group row">
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label>Pay Type</label> 
                    <select required="required" class="form-control" name="paytpe" id="paytpe" onchange="updateForm()">
                        <option value=""> --Select--</option>    
                        <option value="bank_ac">By Bank Account</option>
                        <option value="qr_pay">BY UPI QR CODE</option>
                    </select>
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label>Holder Name</label> 
                    <input required="required" type="text" class="form-control" placeholder="Holder Name" name="ac_name" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0" id="account-number-field">
                    <label id="account-number-label">Account Number</label> 
                    <input required="required" type="text" class="form-control" placeholder="Account Number" name="ac_no" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0" id="ifsc-field">
                    <label for="bank_ifsc">Bank IFSC</label> 
                    <input required="required" type="text" class="form-control" placeholder="Bank IFSC" name="bank_ifsc" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0" id="bank-name-field">
                    <label for="bank_name">Bank Name</label> 
                    <input required="required" type="text" class="form-control" placeholder="Bank Name" name="bank_name" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0" id="vpa-field" style="display:none;">
                    <label for="vpa">UPI VPA ID</label> 
                    <input  type="text" class="form-control" placeholder="UPI VPA ID" name="vpa" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="remark">Remark</label> 
                    <input required="required" type="text" class="form-control" placeholder="Remark" name="remark" value="" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-sm-6 mb-3 mb-sm-0">
                    <label for="remark">Update Pay Option</label> 
                    <input required="required" type="submit" name="add_bank" class="btn btn-primary btn-block" value="Submit">
                </div>
            </div> 
        </form>  
                                </div>
                          

                        </div>
                    </div>
                </div>
            </div>
        </main>
<?php }else{
   header("Location:../dashboard");
    echo '<script>window.location = "../dashboard"</script>';
}

?> 
    </div>

<?php include('includes/footer.php');?>


</body>
</html>
