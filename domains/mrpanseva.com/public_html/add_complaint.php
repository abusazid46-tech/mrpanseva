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
                                <h3 class="card-title"><i class="fa fa-box"></i> &nbsp;Add New Complaint</h3>
                            </div>
                            
                            <?php
                            // Function to sanitize input
                            function sanitizeInput($data, $type) {
                                switch ($type) {
                                    case 'string':
                                        return filter_var($data, FILTER_SANITIZE_STRING);
                                    case 'url':
                                        return filter_var($data, FILTER_SANITIZE_URL);
                                    default:
                                        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
                                }
                            }

                            // Initialize error messages
                            $errorMessages = [];
                            if (isset($_POST['send_now'])) {
                                $subject = sanitizeInput($_POST['subject'], 'string');
                                $linkurl = sanitizeInput($_POST['linkurl'], 'url');
                                $details = sanitizeInput($_POST['details'], 'string');
                                $base64img = sanitizeInput($_POST['base64img'], 'string');

                                if (empty($subject)) {
                                    $errorMessages[] = "Subject Name is required.";
                                }
                                if (empty($linkurl)) {
                                    $errorMessages[] = "Affected Website Link is required.";
                                }
                                if (empty($details)) {
                                    $errorMessages[] = "Complaint Details are required.";
                                }
                                if (empty($base64img)) {
                                    $errorMessages[] = "Image upload is required.";
                                }

                                if (empty($errorMessages)) {
                                    // SQL query with prepared statement
                                    $sql = "INSERT INTO `complaints` (`date_time`,`userid`,`subject`, `linkurl`, `details`, `base64img`, `status`) VALUES (:date_time, :userid, :subject, :linkurl, :details, :base64img, :status)";
                                    $stmt = $conn->prepare($sql);

                                    $status = "In-Progress";
                                    $date_time = date('Y-m-d H:i:s');

                                    // Bind parameters
                                    $stmt->bindParam(":date_time", $date_time, PDO::PARAM_STR);
                                    $stmt->bindParam(":userid", $userdata['id'], PDO::PARAM_STR);
                                    $stmt->bindParam(":subject", $subject, PDO::PARAM_STR);
                                    $stmt->bindParam(":linkurl", $linkurl, PDO::PARAM_STR);
                                    $stmt->bindParam(":details", $details, PDO::PARAM_STR);
                                    $stmt->bindParam(":base64img", $base64img, PDO::PARAM_STR);
                                    $stmt->bindParam(":status", $status, PDO::PARAM_STR);

                                    // Execute and check the result
                                    if ($stmt->execute()) {
                                        echo '<div class="alert alert-success" role="alert">
                                                <strong>Success!</strong> Your complaint has been submitted successfully.
                                              </div>';
                                        echo '<script>setTimeout(function(){window.location.href="list_of_complaint";},3000)</script>';      
                                    } else {
                                        echo '<div class="alert alert-danger" role="alert">
                                                <strong>Error!</strong> Failed to add complaint.
                                              </div>';
                                    }
                                } else {
                                    foreach ($errorMessages as $errorMessage) {
                                        echo '<div class="alert alert-danger" role="alert">' . $errorMessage . '</div>';
                                    }
                                }
                            }
                            ?>             
                            <div class="card-body">
 
                                <style>
                                    .mainform {
                                        padding: 2rem;
                                        background-color: white;
                                        display: flex;
                                        flex-direction: column;
                                    }

                                    .header {
                                        font-size: 17px;
                                        font-family: candara;
                                        text-align: center;
                                    }

                                    input[type=text], input[type=url], textarea {
                                        width: 100%;
                                        padding: 12px;
                                        border: 1px solid #ccc;
                                        border-radius: 4px;
                                        box-sizing: border-box;
                                        margin-top: 6px;
                                        margin-bottom: 16px;
                                        resize: vertical;
                                    }

                                    .drag-drop-area {
                                        border: 2px dashed #000000;
                                        border-radius: 4px;
                                        padding: 20px;
                                        text-align: center;
                                        cursor: pointer;
                                        margin-bottom: 16px;
                                        position: relative;
                                        margin-top: 25px;
                                        background: #b0e6ff;
                                        color: #000000;
                                        font-size: 20px;
                                    }

                                    .drag-drop-area.hover {
                                        border-color: #333;
                                        background-color: #f9f9f9;
                                    }

                                    .drag-drop-area img {
                                        max-width: 100%;
                                        height: auto;
                                        margin-top: 10px;
                                        display: none;
                                    }

                                    @media screen and (max-width: 680px) {
                                        .header, .mainform, input[type=submit] {
                                            margin: 0;
                                        }
                                    }
                                </style>

                                <script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
                                <div class="mainform">
                                    <form id="complaintForm" action="" method="post">
                                        <!-- Header -->
                                        <div class="header">
                                            <h1><b>Complaint Form</b></h1>
                                            <p>Please send us details about the incident you would like to report. Our Complaint Center will analyze your complaint and take the appropriate measures 
                                            in order that the reported situation will not occur at any other time in the future.</p>
                                            <hr />
                                        </div>

                                        <!-- Name -->
                                        <div class="form-group row">
                                            <div class="col-sm-6 mb-3 mb-sm-0">
                                                <label for="subject"><b>Subject Name:</b><span style="color:red;">*</span></label>
                                                <input type="text" required class="form-control" id="subject" placeholder="Enter Subject Name" name="subject">
                                            </div>
                                            <br>
                                            <div class="col-sm-6 mb-3 mb-sm-0">
                                                <label for="linkurl"><b>Affected Website Link:</b><span style="color:red;">*</span></label>
                                                <input type="url" required class="form-control" id="linkurl" placeholder="Enter Affected Website Link" name="linkurl">
                                            </div>
                                            <br>
                                        </div>

                                        <!-- Complaint Details -->
                                        <label for="editor"><b>Complaint Details:</b><span style="color:red;">*</span></label>
                                        <textarea id="editor" required name="details" placeholder="Enter your complaint details......." style="height:200px"></textarea>

                                       <!-- Drag and Drop Image Upload -->
<div class="drag-drop-area" id="dragDropArea">
    <!-- Upload icon (Font Awesome example) -->
    <i class="fa fa-upload upload-icon"></i>
    <p>Drag and drop an image here or click to select one.<span style="color:red;">*</span></p>
    <input type="hidden" required id="base64img" name="base64img">
    <img id="imagePreview" style="width:20%;" alt="Image Preview">
</div>




                                        <!-- Submit Button -->
                                        <button type="submit" name="send_now" class="btn btn-primary btn-block">Send Now</button>
                                    </form>
                                </div>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        const dragDropArea = document.getElementById('dragDropArea');
                                        const base64imgInput = document.getElementById('base64img');
                                        const imagePreview = document.getElementById('imagePreview');
                                        const form = document.getElementById('complaintForm');

                                        dragDropArea.addEventListener('click', function () {
                                            const input = document.createElement('input');
                                            input.setAttribute('type', 'file');
                                            input.setAttribute('accept', 'image/*');
                                            input.addEventListener('change', function (e) {
                                                handleFiles(e.target.files);
                                            });
                                            input.click();
                                        });

                                        dragDropArea.addEventListener('dragover', function (e) {
                                            e.preventDefault();
                                            dragDropArea.classList.add('hover');
                                        });

                                        dragDropArea.addEventListener('dragleave', function () {
                                            dragDropArea.classList.remove('hover');
                                        });

                                        dragDropArea.addEventListener('drop', function (e) {
                                            e.preventDefault();
                                            dragDropArea.classList.remove('hover');
                                            handleFiles(e.dataTransfer.files);
                                        });

                                        function handleFiles(files) {
                                            const file = files[0];
                                            if (file && file.type.startsWith('image/')) {
                                                const reader = new FileReader();
                                                reader.onloadend = function () {
                                                    base64imgInput.value = reader.result;
                                                    imagePreview.src = reader.result;
                                                    imagePreview.style.display = 'block'; // Show the image preview
                                                };
                                                reader.readAsDataURL(file);
                                            } else {
                                                alert('Please drop an image file.');
                                            }
                                        }

                                        // Client-side validation
                                        form.addEventListener('submit', function (e) {
                                            let valid = true;

                                            // Check for empty fields
                                            if (!document.getElementById('subject').value) {
                                                valid = false;
                                                alert('Subject Name is required.');
                                            }
                                            if (!document.getElementById('linkurl').value) {
                                                valid = false;
                                                alert('Affected Website Link is required.');
                                            }
                                            if (!document.getElementById('editor').value) {
                                                valid = false;
                                                alert('Complaint Details are required.');
                                            }
                                            if (!document.getElementById('base64img').value) {
                                                valid = false;
                                                alert('Image upload is required.');
                                            }

                                            if (!valid) {
                                                e.preventDefault(); // Prevent form submission
                                            }
                                        });
                                    });

                                    CKEDITOR.replace('editor');
                                </script>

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
