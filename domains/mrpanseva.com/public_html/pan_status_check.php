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
                                <h3 class="card-title"><i class="nav-icon fa fa-check"></i> &nbsp;NSDL PAN Application Track</h3>
                            </div>

                            <div class="card-body">
                                <div class='row'>
                                    <div class='col-md-6 mb-5'>
                                        <img src="dist/img/panstatuscheckimg.PNG" style="width:80%;" class="img-fluid" alt="Responsive image">
                                    </div> 
                                    <div class='col-md-6'>
                                        <form class="user" id="panStatusForm" method="POST" enctype="multipart/form-data" target="_blank">
                                            <div class="form-group row">
                                                <div class="col-sm-12 mb-3 mb-sm-3">
                                                    <label>Acknowledgement Number</label> 
                                                    <input type="text" class="form-control" required="required" pattern="[0-9]{15}" title="Enter 15 Digit Acknowledgement Number" autocomplete="off" maxlength="15" name="ackno" onkeyup="this.value = this.value.toUpperCase();" onblur="this.value = this.value.toUpperCase();" placeholder="Enter Acknowledgement Number">
                                                </div>
                                                <div class="col-sm-12 mb-3 mt-4 mb-5">
                                                    <input required="required" type="submit" name="submit" class="btn btn-success bg-success btn-block" value="Check PAN Status">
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
    var ackNo = document.querySelector('input[name="ackno"]').value;
    document.getElementById('loadingImage').style.display = 'block';

    setTimeout(function() {
        var link = document.createElement('a');
        link.href = "https://pan.errorsolution.net/pan-status-check?ST_ACK_NUM=" + ackNo;
        link.target = '_blank';
        link.click();
        document.getElementById('loadingImage').style.display = 'none'; // Hide the loader
    }, 1000); // Adjust the delay as needed
});
</script>

</body>
</html>
