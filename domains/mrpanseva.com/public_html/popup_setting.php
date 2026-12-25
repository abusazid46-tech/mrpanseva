<?php include('includes/header.php'); ?>

<body class="app sidebar-mini rtl">
<div class="wrapper">

<?php if($userdata['usertype']=="mainadmin" || $userdata['usertype']=="wluser"){?>  

<?php include('includes/nav.php');?>
<?php include('includes/sidebar.php');?>

<div class="content-wrapper">
<main class="app-content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">

<div class="card card-primary">
<div class="card-header">
<h3 class="card-title"><i class="fa fa-plus"></i> Popup Setting</h3>
</div>

<?php
// ================= FETCH =================
$stmt = $conn->prepare("SELECT * FROM settings LIMIT 1");
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// ================= SAVE =================
if(isset($_POST['save_popup'])){

    $title = $_POST['popup_title'];
    $subtitle = $_POST['popup_subtitle'];
    $price = $_POST['popup_price'];
    $desc = $_POST['popup_desc'];
    $msg = $_POST['popup_message'];
    $status = $_POST['popup_status'];

    $update = $conn->prepare("
        UPDATE settings SET 
        popup_title=?, 
        popup_subtitle=?, 
        popup_price=?, 
        popup_desc=?, 
        popup_message=?, 
        popup_status=? 
        WHERE id=1
    ");

    $update->execute([$title,$subtitle,$price,$desc,$msg,$status]);

    echo '<div class="alert alert-success">Popup Updated Successfully</div>';
}
?>

<div class="card-body">

<h3>🔔 Popup Setting</h3>

<form method="post">

<label>Title</label>
<input type="text" name="popup_title" value="<?php echo $data['popup_title'] ?? ''; ?>" class="form-control">

<br>

<label>Subtitle</label>
<input type="text" name="popup_subtitle" value="<?php echo $data['popup_subtitle'] ?? ''; ?>" class="form-control">

<br>

<label>Price Text</label>
<input type="text" name="popup_price" value="<?php echo $data['popup_price'] ?? ''; ?>" class="form-control">

<br>

<label>Description</label>
<textarea name="popup_desc" rows="3" class="form-control"><?php echo $data['popup_desc'] ?? ''; ?></textarea>


<br>

<label>Status</label>
<select name="popup_status" class="form-control">
<option value="on" <?php if(($data['popup_status'] ?? '')=='on') echo 'selected'; ?>>ON</option>
<option value="off" <?php if(($data['popup_status'] ?? '')=='off') echo 'selected'; ?>>OFF</option>
</select>

<br><br>

<button type="submit" name="save_popup" class="btn btn-success">Save Popup</button>

</form>

</div>
</div>

</div>
</div>
</div>
</main>
</div>

<?php }else{
header("Location:../dashboard");
echo '<script>window.location = "../dashboard"</script>';
} ?>

<?php include('includes/footer.php');?>
</body>
</html>