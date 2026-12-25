<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>NSDL PAN Photo & Signature Crop Tool</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" rel="stylesheet"/>

<style>

body{
background:#f5f5f5;
}

.container-box{
background:#fff;
padding:20px;
margin-top:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.1);
}

img{
max-width:100%;
}

.preview{
width:200px;
height:230px;
border:1px solid #ccc;
overflow:hidden;
margin:auto;
}

.btn{
margin-top:10px;
}

canvas{
display:none;
}

</style>

</head>

<body>

<div class="container">

<div class="container-box">

<h3 class="text-center mb-4">
NSDL PAN Photo & Signature Crop Tool
</h3>

<div class="row">

<div class="col-md-6">

<h5>Upload Photo</h5>

<input type="file"
id="photoInput"
class="form-control"
accept="image/*">

<br>

<img id="photoImage">

<div class="text-center">

<button
class="btn btn-primary"
id="cropPhoto">
Crop Photo
</button>

</div>

</div>

<div class="col-md-6">

<h5>Preview</h5>

<div class="preview">

<img id="photoPreview">

</div>

<br>

<a
id="downloadPhoto"
class="btn btn-success w-100"
download="PAN_PHOTO.jpg">
Download Photo
</a>

</div>

</div>

<hr>

<div class="row">

<div class="col-md-6">

<h5>Upload Signature</h5>

<input type="file"
id="signInput"
class="form-control"
accept="image/*">

<br>

<img id="signImage">

<div class="text-center">

<button
class="btn btn-danger"
id="cropSign">
Crop Signature
</button>

</div>

</div>

<div class="col-md-6">

<h5>Preview</h5>

<div class="preview">

<img id="signPreview">

</div>

<br>

<a
id="downloadSign"
class="btn btn-success w-100"
download="PAN_SIGNATURE.jpg">
Download Signature
</a>

</div>

</div>

</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script src="script.js"></script>

</body>
</html>