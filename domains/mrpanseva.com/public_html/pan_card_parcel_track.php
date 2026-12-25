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
                                <h3 class="card-title"><i class="nav-icon fa fa-map"></i> &nbsp;PAN Card Delivery or Dispatch Status Check</h3>
                            </div>

                            <div class="card-body">
                                <div class='row'>
                                    <div class='col-md-6 mb-5'>
                                        <img src="dist/img/pancarddispatch.PNG" style="width:80%;" class="img-fluid" alt="Responsive image">
                                    </div> 
                                    <div class='col-md-6'>
                                        <form class="user" id="panStatusForm" method="POST" enctype="multipart/form-data" target="_blank">
                                            <div class="form-group row">
                                                <div class="col-sm-12 mb-3 mb-sm-3">
                                                    <label>Parcel Tracking Number</label> 
                                                    <input type="text" class="form-control" required="required" autocomplete="off" minlength="10" name="trackingno" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" placeholder="Enter Parcel Tracking Number">
                                                </div>
                                                <div class="col-sm-12 mb-3 mt-4 mb-5">
                                                    <input required="required" type="submit" name="submit" class="btn btn-success bg-success btn-block" value="Track PAN Dispatch Status">
                                                </div>
                                            </div>
                                            <img id="loadingImage" src="dist/img/icongif.gif" style="width: 30%; display: none;" class="img-fluid" alt="Loading image">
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

<script>
document.getElementById('panStatusForm').addEventListener('submit', function(event) {
    event.preventDefault();
    var trackingno = document.querySelector('input[name="trackingno"]').value;
    document.getElementById('loadingImage').style.display = 'block';

    setTimeout(function() {
        var link = document.createElement('a');
        link.href = "https://parceltrack.in/?trackingno=" + trackingno;
        link.target = '_blank';
        link.click();
        document.getElementById('loadingImage').style.display = 'none'; // Hide the loader
    }, 1000); // Adjust the delay as needed
});
</script>

</body>
</html>
