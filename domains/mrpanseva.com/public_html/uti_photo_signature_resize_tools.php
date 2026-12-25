<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">

<?php
if(isset($_POST['form_submit'])){
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $file = $_FILES['upload_image']['tmp_name'];
    $filename = pathinfo($_FILES['upload_image']['name'], PATHINFO_FILENAME);
    $filetype = $_FILES['upload_image']['type'];
    if($_POST['imagetype']=="photo"){
      $imagetypesize = "30";
    }else  if($_POST['imagetype']=="signature"){
      $imagetypesize = "60";
    }

    // Validate file type
    if (!in_array($filetype, $allowed_types)) {
        echo "Please select only jpg, png, or gif images.";
        exit();
    }

    list($width, $height) = getimagesize($file);
    $nwidth = $_POST['width'];
    $nheight = $_POST['height'];
    $dpi = $_POST['dpi'];

    $newimage = imagecreatetruecolor($nwidth, $nheight);

    // Image processing based on the file type
    switch ($filetype) {
        case 'image/jpeg':
            $source = imagecreatefromjpeg($file);
            break;
        case 'image/png':
            $source = imagecreatefrompng($file);
            imagealphablending($newimage, false);
            imagesavealpha($newimage, true);
            break;
        case 'image/gif':
            $source = imagecreatefromgif($file);
            break;
    }

    imagecopyresized($newimage, $source, 0, 0, 0, 0, $nwidth, $nheight, $width, $height);

    // If PHP supports imageresolution, set the DPI
    if (function_exists('imageresolution')) {
        imageresolution($newimage, $dpi, $dpi);
    }

    ob_start();
    $quality = 100; // Start with 100% quality
    do {
        ob_clean(); // Clear the output buffer
        switch ($filetype) {
            case 'image/jpeg':
                imagejpeg($newimage, null, $quality);
                break;
            case 'image/png':
                imagepng($newimage, null, (int)(9 - ($quality / 10))); // PNG quality is 0-9, where 9 is the lowest quality
                break;
            case 'image/gif':
                imagegif($newimage);
                break;
        }
        $dpidata = ob_get_contents();
        $filesize = strlen($dpidata); // Get the file size in bytes
        $quality -= 5; // Decrease quality by 5%
    } while ($filesize > $imagetypesize * 1024 && $quality > 10); // Continue until the size is under limit or quality is too low

    // Output the final image
    header('Content-Type: '.$filetype);
   $cropimage = "data:image/jpg;base64,".base64_encode($dpidata);
    ob_end_clean(); // Clean the buffer to avoid accidental output
   echo '<script>setTimeout(function(){ window.location.href=window.location.href; }, 3000);</script>';
}
?>

<!-- Cropper.js (crop + zoom, same idea NSDL PAN portal uses) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<style>

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Card Style */
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            padding: 20px;
        }

        .card-header {
            background-color: #007bff;
            color: #fff;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 20px;
            text-align: center;
        }

        .card-header h3 {
            font-size: 1.5rem;
            margin: 0;
        }

        .card-body {
            padding: 20px;
        }

        .form-section {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-box {
            flex: 1;
            background-color: #d8f3ff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .form-box h4 {
            font-size: 1.25rem;
    margin-bottom: 20px;
    color: #ff531d;
    background: white;
    padding: 10px;
    font-weight: 600;
        }

        .form-box label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            text-align: left;
        }

        .form-box input[type="file"],
        .form-box input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-box input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
            width: 100%;
        }

        .form-box input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .form-box input[type="submit"]:disabled {
            background-color: #9bb8d6;
            cursor: not-allowed;
        }

        .crop-status {
            font-size: 0.85rem;
            margin: -8px 0 12px;
            color: #ff531d;
            font-weight: 600;
            text-align: left;
        }

        .result-properties {
            margin-top: 20px;
            text-align: left;
        }

        .result-properties b {
            display: block;
            margin-bottom: 5px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-section {
                flex-direction: column;
            }
        }

        /* ---- Crop & Zoom Modal (NSDL PAN portal style) ---- */
        .crop-modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.65);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .crop-modal-overlay.active {
            display: flex;
        }

        .crop-modal-box {
            background: #fff;
            border-radius: 10px;
            width: 95%;
            max-width: 520px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .crop-modal-box h4 {
            margin: 0 0 15px;
            color: #ff531d;
            text-align: center;
        }

        .crop-image-wrap {
            width: 100%;
            height: 320px;
            background: #333;
            overflow: hidden;
        }

        .crop-image-wrap img {
            display: block;
            max-width: 100%;
        }

        .crop-zoom-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }

        .crop-zoom-row label {
            font-weight: bold;
            white-space: nowrap;
            font-size: 0.9rem;
        }

        .crop-zoom-row input[type="range"] {
            flex: 1;
        }

        .crop-modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .crop-modal-actions button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
        }

        .crop-btn-confirm {
            background-color: #28a745;
            color: #fff;
        }

        .crop-btn-confirm:hover { background-color: #1e7e34; }

        .crop-btn-cancel {
            background-color: #6c757d;
            color: #fff;
        }

        .crop-btn-cancel:hover { background-color: #545b62; }
    </style>

    <main class="app-content">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-crop"></i> UTI Photo & Signature Resize Tools</h3>
            </div>
            <div class="card-body">
                <div class="form-section">
                    <!-- Photo Resize Section -->
                    <div class="form-box">
                        <h4>Photo Resize</h4>
                        <form target="" method="post" action="" enctype="multipart/form-data" id="photoForm">
                            <label>Upload Photo <small>(JPEG, PNG, GIF)</small></label>
                            <input type="file" name="upload_image" id="upload_image_photo" accept="image/*" data-target="photo" required>

                            <div class="crop-status" id="photo_crop_status">Photo select karne ke baad crop &amp; zoom window khulegi.</div>

                            <label>Required Width in Pixels</label>
                            <input type="hidden" name="imagetype" value="photo">
                            <input type="text" id="photo_width" name="width" value="213" oninput="photo_result()" required>

                            <label>Required Height in Pixels</label>
                            <input type="text" id="photo_height" value="213" name="height" oninput="photo_result()" required>

                            <label>Required DPI Value</label>
                            <input type="text" id="photo_dpi" name="dpi" value="300" oninput="photo_result()" required>

                            <div class="result-properties">
                                <b>Result Properties</b>
                                <a><strong>Width (px):</strong> <span id="p_width_result">213</span></a>
                                <a><strong>Height (px):</strong> <span id="p_height_result">213</span></a>
                                <a><strong>Resolution (dpi):</strong> <span id="p_dpi_result">300</span></a>
                                <a><strong>Size :</strong> <span id="s_dpi_result">30KB</span></a>
                            </div>

                            <input type="submit" name="form_submit" value="Download Photo" id="photo_submit_btn" disabled>
                        </form>
                    </div>

                    <!-- Signature Resize Section -->
                    <div class="form-box">
                        <h4>Signature Resize</h4>
                        <form target="" method="post" action="" enctype="multipart/form-data" id="signatureForm">
                            <label>Upload Signature <small>(JPEG, PNG, GIF)</small></label>
                            <input type="file" name="upload_image" id="upload_image_signature" accept="image/*" data-target="signature" required>

                            <div class="crop-status" id="signature_crop_status">Signature select karne ke baad crop &amp; zoom window khulegi.</div>

                            <label>Required Width in Pixels</label>
                            <input type="hidden" name="imagetype" value="signature">
                            <input type="text" id="sign_width" name="width" value="400" oninput="sign_result()" required>

                            <label>Required Height in Pixels</label>
                            <input type="text" id="sign_height" name="height" value="200" oninput="sign_result()" required>

                            <label>Required DPI Value</label>
                            <input type="text" id="sign_dpi" name="dpi" value="600" oninput="sign_result()" required>

                            <div class="result-properties">
                                <b>Result Properties</b>
                                <a><strong>Width (px):</strong> <span id="s_width_result">400</span></a>
                                <a><strong>Height (px):</strong> <span id="s_height_result">200</span></a>
                                <a><strong>Resolution (dpi):</strong> <span id="s_dpi_result">600</span></a>
                                <a><strong>Size :</strong> <span id="s_dpi_result">60KB</span></a>
                            </div>

                            <input type="submit" name="form_submit" value="Download Signature" id="signature_submit_btn" disabled>
                        </form>
                    </div>
                </div>

                <?php if($_POST['form_submit']){?>
                <a href="<?php echo $cropimage; ?>" id="down123" download="<?php echo htmlspecialchars($_POST['imagetype']).$_FILES['upload_image']['name']; ?>"></a>
                <?php }?>
                <script>
                    document.getElementById('down123').click();
                </script>
            </div>
        </div>
    </main>

    <!-- Crop & Zoom Modal (same UX pattern as NSDL PAN portal) -->
    <div class="crop-modal-overlay" id="cropModalOverlay">
        <div class="crop-modal-box">
            <h4 id="cropModalTitle">Adjust &amp; Zoom Image</h4>
            <div class="crop-image-wrap">
                <img id="cropTargetImage" src="" alt="crop preview">
            </div>
            <div class="crop-zoom-row">
                <label for="cropZoomRange">Zoom</label>
                <input type="range" id="cropZoomRange" min="0" max="3" step="0.01" value="0">
            </div>
            <div class="crop-modal-actions">
                <button type="button" class="crop-btn-cancel" id="cropCancelBtn">Cancel</button>
                <button type="button" class="crop-btn-confirm" id="cropConfirmBtn">Crop &amp; Continue</button>
            </div>
        </div>
    </div>

    </div>

<?php include('includes/footer.php');?>

<script>
    function photo_result() {
        document.getElementById('p_width_result').innerText = document.getElementById('photo_width').value;
        document.getElementById('p_height_result').innerText = document.getElementById('photo_height').value;
        document.getElementById('p_dpi_result').innerText = document.getElementById('photo_dpi').value;
    }

    function sign_result() {
        document.getElementById('s_width_result').innerText = document.getElementById('sign_width').value;
        document.getElementById('s_height_result').innerText = document.getElementById('sign_height').value;
        document.getElementById('s_dpi_result').innerText = document.getElementById('sign_dpi').value;
    }

    // ---------------------------------------------------------------
    // Crop & Zoom logic (NSDL PAN portal style)
    // ---------------------------------------------------------------
    (function () {
        var overlay = document.getElementById('cropModalOverlay');
        var cropImg = document.getElementById('cropTargetImage');
        var zoomRange = document.getElementById('cropZoomRange');
        var confirmBtn = document.getElementById('cropConfirmBtn');
        var cancelBtn = document.getElementById('cropCancelBtn');
        var modalTitle = document.getElementById('cropModalTitle');

        var cropper = null;
        var activeTarget = null; // 'photo' | 'signature'
        var activeInput = null;  // the <input type="file"> currently being cropped
        var activeOriginalFile = null;

        function getAspectRatio(target) {
            if (target === 'photo') {
                var w = parseFloat(document.getElementById('photo_width').value) || 213;
                var h = parseFloat(document.getElementById('photo_height').value) || 213;
                return w / h;
            } else {
                var w2 = parseFloat(document.getElementById('sign_width').value) || 400;
                var h2 = parseFloat(document.getElementById('sign_height').value) || 200;
                return w2 / h2;
            }
        }

        function openCropModal(target, file, inputEl) {
            activeTarget = target;
            activeInput = inputEl;
            activeOriginalFile = file;

            modalTitle.innerText = (target === 'photo' ? 'Adjust Photo' : 'Adjust Signature') + ' \u2013 Zoom & Position';

            var reader = new FileReader();
            reader.onload = function (e) {
                cropImg.src = e.target.result;
                overlay.classList.add('active');

                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                cropper = new Cropper(cropImg, {
                    aspectRatio: getAspectRatio(target),
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    background: false,
                    zoomOnWheel: true,
                    ready: function () {
                        zoomRange.value = 0;
                    }
                });
            };
            reader.readAsDataURL(file);
        }

        function closeCropModal() {
            overlay.classList.remove('active');
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        zoomRange.addEventListener('input', function () {
            if (!cropper) return;
            // slider 0 -> 3 mapped to zoom ratio increments
            cropper.zoomTo(parseFloat(zoomRange.value));
        });

        cancelBtn.addEventListener('click', function () {
            // reset the file input since user cancelled
            if (activeInput) {
                activeInput.value = '';
                toggleSubmit(activeTarget, false);
                setStatus(activeTarget, 'Crop cancel ho gaya. Photo/signature dobara select karein.');
            }
            closeCropModal();
        });

        confirmBtn.addEventListener('click', function () {
            if (!cropper || !activeInput || !activeOriginalFile) return;

            var target = activeTarget;
            var reqWidth = target === 'photo'
                ? parseInt(document.getElementById('photo_width').value, 10)
                : parseInt(document.getElementById('sign_width').value, 10);
            var reqHeight = target === 'photo'
                ? parseInt(document.getElementById('photo_height').value, 10)
                : parseInt(document.getElementById('sign_height').value, 10);

            var canvas = cropper.getCroppedCanvas({
                width: reqWidth,
                height: reqHeight,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high'
            });

            var mimeType = activeOriginalFile.type || 'image/jpeg';

            canvas.toBlob(function (blob) {
                if (!blob) {
                    setStatus(target, 'Crop me error aayi, dobara try karein.');
                    return;
                }

                var croppedFile = new File([blob], activeOriginalFile.name, { type: mimeType });

                var dt = new DataTransfer();
                dt.items.add(croppedFile);
                activeInput.files = dt.files;

                setStatus(target, '\u2713 Crop ho gaya. Ab "Download" button dabayen.');
                toggleSubmit(target, true);
                closeCropModal();
            }, mimeType, 1);
        });

        function toggleSubmit(target, enabled) {
            var btnId = target === 'photo' ? 'photo_submit_btn' : 'signature_submit_btn';
            document.getElementById(btnId).disabled = !enabled;
        }

        function setStatus(target, msg) {
            var elId = target === 'photo' ? 'photo_crop_status' : 'signature_crop_status';
            document.getElementById(elId).innerText = msg;
        }

        function wireFileInput(inputId, target) {
            var inputEl = document.getElementById(inputId);
            inputEl.addEventListener('change', function () {
                if (inputEl.files && inputEl.files[0]) {
                    toggleSubmit(target, false);
                    openCropModal(target, inputEl.files[0], inputEl);
                }
            });
        }

        wireFileInput('upload_image_photo', 'photo');
        wireFileInput('upload_image_signature', 'signature');

        // re-crop if user changes required width/height after already cropping
        ['photo_width', 'photo_height'].forEach(function (id) {
            document.getElementById(id).addEventListener('change', function () {
                toggleSubmit('photo', false);
                setStatus('photo', 'Size change hui hai \u2013 photo dobara upload/crop karein.');
            });
        });
        ['sign_width', 'sign_height'].forEach(function (id) {
            document.getElementById(id).addEventListener('change', function () {
                toggleSubmit('signature', false);
                setStatus('signature', 'Size change hui hai \u2013 signature dobara upload/crop karein.');
            });
        });
    })();
</script>

</body>
<!-- Visit codeastro.com for more projects -->
</html>