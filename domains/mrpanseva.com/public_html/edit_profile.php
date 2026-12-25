
<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        

        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-edit"></i> Edit Profile</h3>
                            </div>
<?php
    $stmt = $conn->prepare("SELECT * FROM loginusers WHERE id = :id");
    $stmt->bindParam(':id', $userdata['id'], PDO::PARAM_INT);
    $stmt->execute();
    $usrrow = $stmt->fetch(PDO::FETCH_ASSOC);
switch ($usrrow['state']) {
        case "1":
        $StateName= "Andaman And Nicobar Islands";
        break; 
        case "2":
        $StateName= "Andhra Pradesh";
        break;
        case "3":
        $StateName= "Arunachal Pradesh";
        break;
        case "4":
        $StateName= "Assam";
        break;
        case "5":
        $StateName= "Bihar";
        break;
        case "6":
        $StateName= "Chandigarh";
        break;
        case "33":
        $StateName= "Chhattisgarh";
        break;
        case "7":
        $StateName= "Dadra and Nagar Haveli";
        break;
        case "8":
        $StateName= "Daman and Diu";
        break;
        case "9":
        $StateName= "Delhi";
        break;
        case "10":
        $StateName= "Goa";
        break;
        case "11":
        $StateName= "Gujarat";
        break;
        case "12":
        $StateName= "Haryana";
        break;
        case "13":
        $StateName= "Himachal Pradesh";
        break;
        case "14":
        $StateName= "Jammu and Kashmir";
        break;
        case "35":
        $StateName= "Jharkhand";
        break;
        case "15":
        $StateName= "Karnataka";
        break;
        case "16":
        $StateName= "Kerala";
        break;
        case "18":
        $StateName= "Madhya Pradesh";
        break;
        case "19":
        $StateName= "Maharashtra";
        break;
        case "20":
        $StateName= "Manipur";
        break;
        case "21":
        $StateName= "Meghalaya";
        break;
        case "22":
        $StateName= "Mizoram";
        break;
        case "23":
        $StateName= "Nagaland";
        break;
        case "24":
        $StateName= "Orissa";
        break;
        case "25":
        $StateName= "Puducherry";
        break;
        case "26":
        $StateName= "Punjab";
        break;
        case "27":
        $StateName= "Rajasthan";
        break;
        case "28":
        $StateName= "Sikkim";
        break;
        case "29":
        $StateName= "Tamil Nadu";
        break;
        case "30":
        $StateName= "Tripura";
        break;
        case "36":
        $StateName= "Telangana";
        break;
        case "31":
        $StateName= "Uttar Pradesh";
        break;
        case "34":
        $StateName= "Uttarakhand";
        break;
        case "17":
        $StateName= "Lakshadweep";
        break;
        case "32":
        $StateName= "West Bengal";
        break;
        default:
        $StateName= $usrrow['state'];
		break;
}	


if (isset($_POST['update']) && 
    !empty($_POST['address']) && 
    !empty($_POST['pin_code']) && 
    !empty($_POST['mobile_no']) && 
    !empty($_POST['email_id']) && 
    !empty($_POST['state']) && 
    !empty($_POST['shop_name'])) {

    // Sanitize inputs
    $addres2 = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
    $address = preg_replace('/[^0-9a-zA-Z.@\- ]+/m','',$addres2);
    $pin_code2 = filter_var($_POST['pin_code'], FILTER_SANITIZE_STRING);
    $pin_code = preg_replace('/[^0-9]mi/','',$pin_code2);
    $mobile_no2 = filter_var($_POST['mobile_no'], FILTER_SANITIZE_STRING);
    $mobile_no = preg_replace('/[^0-9]mi/','',$mobile_no2);
    $email_id2 = filter_var($_POST['email_id'], FILTER_SANITIZE_EMAIL);
    $email_id = preg_replace('/[^0-9a-zA-Z.@-]+/m','',$email_id2);
    $state2 = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
    $state = preg_replace('/[^0-9a-zA-Z.@\- ]+/m','',$state2);
    $shop_name2 = filter_var($_POST['shop_name'], FILTER_SANITIZE_STRING);
    $shop_name = preg_replace('/[^0-9a-zA-Z.@\- ]+/m','',$shop_name2);

    // Validate email
    if (!filter_var($email_id, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Invalid email format!
              </div>';
        exit;
    }

    $allowed_extensions = array("jpg","jpeg","png","gif");    
    $logo_ext = strtolower(pathinfo($_FILES['pic']['name'], PATHINFO_EXTENSION));
    $piclogo_encode = '';

    if ($_FILES['pic']['name'] && in_array($logo_ext, $allowed_extensions)) {
        $piclogo_encode = 'data:image/' . $logo_ext . ';base64,' . base64_encode(file_get_contents($_FILES['pic']['tmp_name']));
    }

    if (empty($_FILES['pic']['name'])) {
        $pic = $userdata['pic'];   
    } else {
        $pic = $piclogo_encode;       
    }

    $sql = "UPDATE loginusers SET pic=:pic, shop_name=:shop_name, mobile_no=:mobile_no, email_id=:email_id, address=:address, state=:state, pin_code=:pin_code WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":pic", $pic, PDO::PARAM_STR);
    $stmt->bindParam(":shop_name", $shop_name, PDO::PARAM_STR);
    $stmt->bindParam(":mobile_no", $mobile_no, PDO::PARAM_STR);
    $stmt->bindParam(":email_id", $email_id, PDO::PARAM_STR);
    $stmt->bindParam(":address", $address, PDO::PARAM_STR);
    $stmt->bindParam(":state", $state, PDO::PARAM_STR);
    $stmt->bindParam(":pin_code", $pin_code, PDO::PARAM_STR);
    $stmt->bindParam(":id", $userdata['id'], PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<div class="alert alert-success" role="alert">
                <strong>Success!</strong> Profile updated successfully!
              </div>';
        echo '<script> setTimeout( function(){ window.location = "" },3000); </script>';            
    } else {
        echo '<div class="alert alert-danger" role="alert">
                <strong>Error!</strong> Failed to update profile!
              </div>';
    }
}
?>
                                <div class="card-body">
                                  <form class="user" action="" method="POST" enctype="multipart/form-data">

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-2">
                   <label for="owner_name">Full Name</label>
                    <input required="required" type="text" class="form-control"  placeholder="Name" name="owner_name" value="<?php echo $usrrow['owner_name'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
               

               
                  <div class="col-sm-6 mb-3 mb-sm-2">
                    <label for="address">Full Address</label>
                    <input required="required" type="text" name="address" class="form-control"  placeholder="Full Address " value="<?php echo $usrrow['address'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                    </div>
                  <div class="col-sm-6 mb-3 mb-sm-2">
                    <label for="pin_code">PIN Code</label> 
                    <input required="required" type="text" class="form-control" placeholder="PIN" name="pin_code" value="<?php echo $usrrow['pin_code'];?>" maxlength="6">
                  </div>
               
                

                
                  <div class="col-sm-6 mb-3 mb-sm-2">
                    <label for="mobile_no">Mobile Number</label> 
                      <input required="required" type="text" class="form-control" onkeyup="myUSER(this.value)" value="<?php echo $usrrow['mobile_no'];?>" placeholder="Mobile Number (Should be Unique)" name="mobile_no"  maxlength="10">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-2">
                    <label for="email_id">Email Address</label> 
                      <input required="required" type="email" class="form-control" placeholder="Email Id (Should be Unique)" name="email_id" value="<?php echo $usrrow['email_id'];?>" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();">
                  </div>
               
                           
              
                  <div class="col-sm-6 mb-3 mb-sm-2">
                    <label for="state">State Name</label> 
                                        <select class="form-control select" placeholder="State" name="state" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" required >
                 <option value="<?php echo $usrrow['state'];?>"><?php echo $StateName;?></option>
    <option value="1">ANDAMAN AND NICOBAR ISLANDS</option>
    <option value="2">ANDHRA PRADESH</option>
    <option value="3">ARUNACHAL PRADESH</option>
    <option value="4">ASSAM</option>
    <option value="5">BIHAR</option>
    <option value="6">CHANDIGARH</option>
    <option value="33">CHHATTISGARH</option>
    <option value="7">DADRA AND NAGAR HAVELI</option>
    <option value="8">DAMAN AND DIU</option>
    <option value="9">DELHI</option>
    <option value="10">GOA</option>
    <option value="11">GUJARAT</option>
    <option value="12">HARYANA</option>
    <option value="13">HIMACHAL PRADESH</option>
    <option value="14">JAMMU AND KASHMIR</option>
    <option value="35">JHARKHAND</option>
    <option value="15">KARNATAKA</option>
    <option value="16">KERALA</option>
    <option value="17">LAKSHADWEEP</option>
    <option value="18">MADHYA PRADESH</option>
    <option value="19">MAHARASHTRA</option>
    <option value="20">MANIPUR</option>
    <option value="21">MEGHALAYA</option>
    <option value="22">MIZORAM</option>
    <option value="23">NAGALAND</option>
    <option value="24">ODISHA</option>
    <option value="99">OTHER</option>
    <option value="25">PONDICHERRY</option>
    <option value="26">PUNJAB</option>
    <option value="27">RAJASTHAN</option>
    <option value="28">SIKKIM</option>
    <option value="29">TAMILNADU</option>
    <option value="36">TELANGANA</option>
    <option value="30">TRIPURA</option>
    <option value="31">UTTAR PRADESH</option>
    <option value="34">UTTARAKHAND</option>
    <option value="32">WEST BENGAL</option>


</select>

                  </div>
<div class="col-sm-6 mb-3 mb-sm-2">
 <div class="form-group">
 <label for="shop_name">Centre Name</label> 
         <input required="required" type="text" class="form-control"  placeholder="Enter Centre Name" value="<?php echo $usrrow['shop_name'];?>" name="shop_name" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" >
                    </div>

                  </div>
               
 
               
                  <div class="col-sm-6 mb-3 mb-sm-2">
                    <label for="uid_no">Aadhar Number</label> 
                    <input required="required" type="text" class="form-control" placeholder="UID" value="<?php echo $usrrow['uid_no'];?>" name="uid_no"  maxlength="12">
                  </div>
                  <div class="col-sm-6">
                    <label for="pan_no">PAN Number</label> 
                    <input required="required" type="text" class="form-control"  placeholder="PAN Number (Should be Unique)"  value="<?php echo $usrrow['pan_no'];?>" name="pan_no" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" maxlength="10">
                  </div>
               <div class="col-sm-4">
                    <label for="pic">Profile Photo</label> 
                    <input type="file" class="form-control file" name="pic" >
                  </div>
                
      
       <div class="col-sm-2">
	   <label for="pic">Update Profile</label> 
        <button class="btn btn-primary bg-primary text-white btn-block" name="update" type="submit">Update Now</button>
       </div>
	   </div>
            
     </form>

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
