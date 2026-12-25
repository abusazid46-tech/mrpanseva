<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        
<?php
if (isset($_POST['form_submit'])) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $file = $_FILES['upload_image']['tmp_name'];
    $filetype = $_FILES['upload_image']['type'];

    // Validate file type
    if (!in_array($filetype, $allowed_types)) {
        echo "Please select only jpg, png, or gif images.";
        exit();
    }

    // Get original dimensions
    list($width, $height) = getimagesize($file);

    // Check if it's a photo or signature based on a POST parameter
    if ($_POST['imagetype'] === 'photo') {
       $nwidth = $_POST['width'];
    $nheight = $_POST['height'];
    $dpi = $_POST['dpi'];
    } elseif ($_POST['imagetype'] === 'signature') {
        $nwidth = $_POST['width'];
    $nheight = $_POST['height'];
    $dpi = $_POST['dpi'];
    } else {
        echo "Invalid type specified.";
        exit();
    }

    // Create a new true color image
    $newimage = imagecreatetruecolor($nwidth, $nheight);

    // Load the source image based on the file type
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

    // Resize the source image to the new dimensions
    imagecopyresampled($newimage, $source, 0, 0, 0, 0, $nwidth, $nheight, $width, $height);

    // Set the DPI if supported
    if (function_exists('imageresolution')) {
        imageresolution($newimage, $dpi, $dpi);
    }

    $target_filesize = 50 * 1024; // 50KB target size
    $quality = 90; // Start with 90% quality for compression
    $min_quality = 10; // Minimum quality threshold
    $filesize = 0;

    do {
        ob_start();
        // Always output as JPEG
        imagejpeg($newimage, null, $quality);
        $dpidata = ob_get_contents();
        $filesize = strlen($dpidata); // Get the file size in bytes
        ob_end_clean();

        // Decrease quality if filesize is still larger than 50KB
        $quality -= 5;

    } while ($filesize > $target_filesize && $quality >= $min_quality);

    // Output the final image as a JPEG
    header('Content-Type: image/jpeg');
    $cropimage = "data:image/jpg;base64,".base64_encode($dpidata);

    echo '<script>setTimeout(function(){ window.location.href=window.location.href; }, 3000);</script>';
}
?>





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
            background-color: #ffad104a;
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
    </style>

    <main class="app-content">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-crop"></i> NSDL e-Sign Photo & Signature Resize Tools</h3>
            </div>
            <div class="card-body">
                <div class="form-section">
                    <!-- Photo Resize Section -->
                    <div class="form-box">
                        <h4>Photo Resize</h4>
                        <form target="" method="post" action="" enctype="multipart/form-data">
                            <label>Upload Photo <small>(JPEG, PNG, GIF)</small></label>
                            <input type="file" name="upload_image" id="upload_image" accept="image/*" required>

                            <label>Required Width in Centimeter</label>
                            <input type="hidden" name="width" value="197">
                            <input type="hidden" name="imagetype" value="photo">
                            <input type="text" id="photo_width" value="2.5" oninput="photo_result()" required>

                            <label>Required Height in Centimeter</label>
                            <input type="hidden" name="height" value="276">
                            <input type="text" id="photo_height" value="3.5" oninput="photo_result()" required>

                            <label>Required DPI Value</label>
                            <input type="text" id="photo_dpi" name="dpi" value="200" oninput="photo_result()" required>

                            <div class="result-properties">
                                <b>Result Properties : JPEG,PNG,GIF</b>
                                <a><strong>Width (cm):</strong> <span id="p_width_result">2.5</span></a>
                                <a><strong>Height (cm):</strong> <span id="p_height_result">3.5</span></a>
                                <a><strong>Resolution (dpi):</strong> <span id="p_dpi_result">200</span></a>
                                <a><strong>Max File size :</strong> <span id="p_dpi_result">50kb</span></a>
                            </div>
                            
                            <input type="submit" name="form_submit" value="Download Photo">
                        </form>
                    </div>

                    <!-- Signature Resize Section -->
                    <div class="form-box">
                        <h4>Signature Resize</h4>
                        <form target="" method="post" action="" enctype="multipart/form-data">
                            <label>Upload Signature <small>(JPEG, PNG, GIF)</small></label>
                            <input type="file" name="upload_image" id="upload_image"  accept="image/*"  required>

                            <label>Required Width in Centimeter</label>
                            <input type="hidden" name="width" value="354">
                            <input type="hidden" name="imagetype" value="signature">
                            <input type="text" id="sign_width" value="4.5" oninput="sign_result()" required>

                            <label>Required Height in Centimeter</label>
                            <input type="hidden" name="height" value="157">
                            <input type="text" id="sign_height" value="2" oninput="sign_result()" required>

                            <label>Required DPI Value</label>
                            <input type="text" id="sign_dpi" name="dpi" value="200" oninput="sign_result()" required>

                            <div class="result-properties">
                                <b>Result Properties : JPEG,PNG,GIF</b>
                                <a><strong>Width (cm):</strong> <span id="s_width_result">4.5</span></a>
                                <a><strong>Height (cm):</strong> <span id="s_height_result">2</span></a>
                                <a><strong>Resolution (dpi):</strong> <span id="s_dpi_result">200</span></a>
                                <a><strong>Max File size :</strong> <span id="s_dpi_result"> 50kb</span></a>
                            </div>

                            <input type="submit" name="form_submit" value="Download Signature">
                        </form>
                    </div>
                </div>

                <?php
if (isset($_POST['form_submit'])) {
    // Your existing image processing logic here, resulting in the variable $cropimage being a Base64 encoded JPEG image

    // Ensure the file is always saved as .jpg
    $filename = pathinfo($_FILES['upload_image']['name'], PATHINFO_FILENAME);
    $filename = htmlspecialchars($_POST['imagetype']) . $filename . '.jpg';

    // Generate a data URL for the JPEG image
    $cropimage = "data:image/jpg;base64," . base64_encode($dpidata);
    ?>
    
    <!-- The download link with .jpg extension -->
    <a href="<?php echo $cropimage; ?>" id="down123" download="<?php echo $filename; ?>"></a>
    
    <script>
        // Automatically trigger the download
        document.getElementById('down123').click();
    </script>
    
    <?php
}
?>
            </div>
        </div>
    </main>
        
    </div>

<?php include('includes/footer.php');?>


</body>
<!-- Visit codeastro.com for more projects -->
</html>
