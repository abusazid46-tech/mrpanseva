             
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <link href="<?=$webdata['weblogo']?>" rel="shortcut icon">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> Passport Size Photo -<?=$webdata['webname']?></title>
    <!-- Main CSS-->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../includes/dashboard/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
     <style>
    /* Define the glow animation */
    @keyframes glowing {
      0% { text-shadow: 0 0 5px #fff; }
      50% { text-shadow: 0 0 20px #ff0, 0 0 30px #ff0, 0 0 40px #ff0; }
      100% { text-shadow: 0 0 5px #fff; }
    }

    /* Apply the animation to the <h6> element */
    h7 {
        color: white;
      animation: glowing 5s infinite;
    }
    .layout-footer-fixed .wrapper .main-footer {
    bottom: 0;
    left: 0;
    position: fixed;
    right: 0;
}
.main-footer {
    background: #fff;
    border-top: 1px solid #dee2e6;
    color: #869099;
    padding: 1rem;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    border: 1px solid #ffad00 !important;
    background-color: #ffad00 !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover{
    border: 1px solid #ffad00 !important;
    background-color: #ffad00 !important;
    background: #ffad00 !important;
}
.app-header, .app-header__logo{
    background-color: #ffffff;
}
.card-footer {
    padding: 7px 17px 46px 29px;
    background-color: rgba(136, 23, 34, 0.97);
    border-top: 1px solid rgba(0, 0, 0, 0.125);
}
  </style>
  </head>
<body class="app sidebar-mini rtl">
<div class="wrapper">
    <style>

.app-header__logo {
     font-family: fangsong;
     font-size:20px;
}
</style>

 <div class="content-wrapper">
        <main class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                  <style>
                                .card-header {
    color: #fff;
    padding: 10px;
    font-size: 17px;
    font-weight: none;
    background: linear-gradient(270deg, #ff0057, #ff7b00, #00c6ff, #8e2de2, #ff0057);
    background-size: 600% 600%;
    animation: gradientAnimation 15s ease-in-out infinite;
    border-radius: 8px;
}

@keyframes gradientAnimation {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>

    <h1 class="card-title">Passport Size Photo Maker </h1>
        </div>
        </div>
    <div class="card-body">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Devanagari:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Noto Serif Devanagari', serif;
            text-align: center;
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 20px;
            background-color: #fff;
            border: 2px solid #000;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
        }
        .photo-item {
            position: relative;
            border: none;
            background-color: #fff;
            box-sizing: border-box;
            margin: 0;
        }
        .photo-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border: 1px solid #000;
        }
        .date-label {
            position: absolute;
            bottom: 5px;
            left: 5px;
            right: 5px;
            color: #000;
            font-size: 10px;
            border: none;
            text-align: left;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Noto Serif Devanagari', serif;
        }
        .company-name {
            font-weight: bold;
        }

        /* यहाँ बटन की स्टाइल को अपडेट किया गया है */
        .btn {
            background-color: #007bff; /* नीला रंग */
            color: #fff;
            border: none;
            padding: 12px 24px; /* पैडिंग बढ़ाई गई है */
            cursor: pointer;
            border-radius: 8px; /* किनारों को और गोल किया गया है */
            margin-top: 10px;
            font-family: 'Noto Serif Devanagari', serif;
            font-size: 16px; /* फ़ॉन्ट साइज बढ़ाया गया है */
            font-weight: 700; /* फ़ॉन्ट मोटा किया गया है */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* हल्का बॉक्स शैडो जोड़ा गया है */
            transition: all 0.3s ease; /* होवर इफ़ेक्ट के लिए ट्रांज़िशन जोड़ा गया है */
        }
        .btn:hover { 
            background-color: #0056b3; /* होवर पर गहरा नीला रंग */
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15); /* होवर पर ज़्यादा शैडो */
            transform: translateY(-2px); /* होवर पर हल्का ऊपर उठे */
        }

        .controls {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .control-group {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .controls input[type="text"], .controls select {
             font-family: 'Noto Serif Devanagari', serif;
        }

        /* Crop Modal Styles */
        .crop-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.8);
        }
        .crop-modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 600px;
            position: relative;
        }
        .crop-container {
            width: 100%;
            height: 400px;
            overflow: hidden;
            background-color: #f0f0f0;
        }
        #cropImage {
            max-width: 100%;
            display: block;
        }
        .crop-button-group {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Passport Size Photo Maker</h1>
        <p>Upload your photo, adjust settings, and download.</p>

        <input type="file" id="imageInput" accept="image/*">

        <div class="controls">
            <div class="control-group">
                <label for="companyNameInput">Company Name:</label>
                <input type="text" id="companyNameInput" value="Digital Seva">
            </div>
            <div class="control-group">
                <label for="dateInput">Date:</label>
                <input type="text" id="dateInput">
            </div>
            <div class="control-group">
                <label for="pageSize">Paper Size:</label>
                <select id="pageSize">
                    <option value="4x6">4x6 inches (8 photos)</option>
                    <option value="5x7">5x7 inches (12 photos)</option>
                    <option value="A4">A4 (16 photos)</option>
                </select>
            </div>
            <div class="control-group">
                <label>Brightness:</label>
                <input type="range" id="brightness" min="0.5" max="2" step="0.1" value="1" oninput="adjustImage()">
            </div>
            <div class="control-group">
                <label>Contrast:</label>
                <input type="range" id="contrast" min="0.5" max="2" step="0.1" value="1" oninput="adjustImage()">
            </div>
            <div class="control-group">
                <label>Sharpness (Filter):</label>
                <input type="range" id="sharpen" min="0" max="10" step="0.5" value="0" oninput="adjustImage()">
            </div>
            <div class="control-group">
                <label>Show Name And Date:</label>
                <input type="checkbox" id="showLabel" checked>
            </div>
        </div>

        <div class="photo-grid" id="photoGrid"></div>

        <button class="btn" onclick="generatePhotos()">Make A Photo</button>
        <button class="btn" onclick="downloadPhotos()">Download JPG</button>
    </div>

    <div id="cropModal" class="crop-modal">
        <div class="crop-modal-content">
            <h2>photo crop</h2>
            <div class="crop-container">
                <img id="cropImage" src="#" alt="Image to be cropped">
            </div>
            <div class="crop-button-group">
                <button class="btn" onclick="cropAndProcess()">Crop</button>
                <button class="btn" onclick="closeCropModal()">Canceled</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        let cropper;
        let originalImageSrc = '';
        let croppedImageSrc = '';

        document.addEventListener('DOMContentLoaded', () => {
            const today = new Date();
            const day = String(today.getDate()).padStart(2, '0');
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const year = today.getFullYear();
            document.getElementById('dateInput').value = `${day}-${month}-${year}`;
        });

        document.getElementById('imageInput').addEventListener('change', (e) => {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    originalImageSrc = event.target.result;
                    openCropModal(originalImageSrc);
                };
                reader.readAsDataURL(files[0]);
            }
        });

        function openCropModal(imageUrl) {
            const cropModal = document.getElementById('cropModal');
            const cropImage = document.getElementById('cropImage');
            
            cropImage.src = imageUrl;
            cropModal.style.display = 'block';

            if (cropper) {
                cropper.destroy();
            }

            cropper = new Cropper(cropImage, {
                aspectRatio: 3 / 4,
                viewMode: 1,
            });
        }

        function closeCropModal() {
            document.getElementById('cropModal').style.display = 'none';
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        function cropAndProcess() {
            if (!cropper) {
                return;
            }
            
            const croppedCanvas = cropper.getCroppedCanvas({
                width: 150 * 5,
                height: 200 * 5,
            });

            croppedImageSrc = croppedCanvas.toDataURL('image/jpeg', 1.0);
            
            closeCropModal();
            
            generatePhotosFromCropped(croppedImageSrc);
        }

        function generatePhotosFromCropped(imageUrl) {
            const photoGrid = document.getElementById('photoGrid');
            photoGrid.innerHTML = '';
            
            const companyName = document.getElementById('companyNameInput').value;
            const dateText = document.getElementById('dateInput').value;
            const showLabel = document.getElementById('showLabel').checked;
            const pageSize = document.getElementById('pageSize').value;
            
            let photoCount;
            let gridColumns;
            
            switch(pageSize) {
                case '4x6':
                    photoCount = 8;
                    gridColumns = 4;
                    break;
                case '5x7':
                    photoCount = 12;
                    gridColumns = 4;
                    break;
                case 'A4':
                    photoCount = 16;
                    gridColumns = 4;
                    break;
                default:
                    photoCount = 8;
                    gridColumns = 4;
            }
            
            photoGrid.style.gridTemplateColumns = `repeat(${gridColumns}, 1fr)`;

            for (let i = 0; i < photoCount; i++) {
                const photoItem = document.createElement('div');
                photoItem.className = 'photo-item';

                const img = document.createElement('img');
                img.id = `photo_${i}`;
                img.src = imageUrl;
                img.style.objectFit = 'contain';

                photoItem.appendChild(img);

                if (showLabel) {
                    const dateLabel = document.createElement('div');
                    dateLabel.className = 'date-label';
                    
                    const nameSpan = document.createElement('span');
                    nameSpan.className = 'company-name';
                    nameSpan.textContent = companyName;

                    const dateSpan = document.createElement('span');
                    dateSpan.textContent = dateText;
                    
                    dateLabel.appendChild(nameSpan);
                    dateLabel.appendChild(dateSpan);
                    photoItem.appendChild(dateLabel);
                }

                photoGrid.appendChild(photoItem);
            }
            
            adjustImage();
        }

        function generatePhotos() {
            const input = document.getElementById('imageInput');
            if (input.files && input.files[0] || croppedImageSrc) {
                // यदि croppedImageSrc मौजूद है, तो सीधे फ़ोटो बनाएं
                if (croppedImageSrc) {
                    generatePhotosFromCropped(croppedImageSrc);
                } else {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        originalImageSrc = event.target.result;
                        openCropModal(originalImageSrc);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            } else {
                alert("कृपया पहले एक फोटो चुनें");
            }
        }

        async function adjustImage() {
            const brightness = document.getElementById('brightness').value;
            const contrast = document.getElementById('contrast').value;
            const sharpen = document.getElementById('sharpen').value;
            const images = document.querySelectorAll('.photo-item img');

            images.forEach(img => {
                img.style.filter = `brightness(${brightness}) contrast(${contrast})`;
            });

            if (sharpen > 0 && croppedImageSrc) {
                for (const img of images) {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    
                    const tempImg = new Image();
                    tempImg.onload = () => {
                        canvas.width = tempImg.width;
                        canvas.height = tempImg.height;
                        ctx.drawImage(tempImg, 0, 0);

                        const sharpenedDataUrl = applySharpenFilter(canvas, sharpen);
                        
                        img.src = sharpenedDataUrl;
                    };
                    tempImg.src = croppedImageSrc;
                }
            } else if (croppedImageSrc) {
                 images.forEach(img => {
                    img.src = croppedImageSrc;
                });
            }
        }

        function applySharpenFilter(canvas, amount) {
            const ctx = canvas.getContext('2d');
            const width = canvas.width;
            const height = canvas.height;
            const imageData = ctx.getImageData(0, 0, width, height);
            const data = imageData.data;
            const matrix = [
                0, -1, 0,
                -1, 5, -1,
                0, -1, 0
            ];
            
            const side = Math.round(Math.sqrt(matrix.length));
            const halfSide = Math.floor(side / 2);
            
            const src = data;
            const canvasData = ctx.getImageData(0, 0, width, height);
            const dst = canvasData.data;

            for (let y = 0; y < height; y++) {
                for (let x = 0; x < width; x++) {
                    const i = (y * width + x) * 4;
                    let r = 0, g = 0, b = 0;

                    for (let cy = 0; cy < side; cy++) {
                        for (let cx = 0; cx < side; cx++) {
                            const scx = x + cx - halfSide;
                            const scy = y + cy - halfSide;

                            if (scx >= 0 && scx < width && scy >= 0 && scy < height) {
                                const sc_i = (scy * width + scx) * 4;
                                const weight = matrix[cy * side + cx];
                                r += src[sc_i] * weight;
                                g += src[sc_i + 1] * weight;
                                b += src[sc_i + 2] * weight;
                            }
                        }
                    }
                    
                    dst[i] = Math.min(255, Math.max(0, data[i] + (r - data[i]) * amount/10));
                    dst[i+1] = Math.min(255, Math.max(0, data[i+1] + (g - data[i+1]) * amount/10));
                    dst[i+2] = Math.min(255, Math.max(0, data[i+2] + (b - data[i+2]) * amount/10));
                }
            }
            
            ctx.putImageData(canvasData, 0, 0);
            return canvas.toDataURL('image/jpeg', 1.0);
        }

        function downloadPhotos() {
            const photoGrid = document.getElementById('photoGrid');
            
            if (photoGrid.innerHTML === '') {
                alert("कृपया पहले 'फोटो बनाएं' पर क्लिक करें");
                return;
            }

            html2canvas(photoGrid, {
                scale: 5,
                useCORS: true,
                allowTaint: true,
                backgroundColor: '#fff'
            }).then(canvas => {
                const link = document.createElement('a');
                link.download = 'passport_photos_alifdigitalindia.jpg';
                link.href = canvas.toDataURL('image/jpeg', 1.0);
                link.click();
            });
        }
    </script>
    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- The javascript plugin to display page loading on top-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js"></script>
<!-- Page specific javascripts-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>


<script src="../includes/dashboard/main.js.download"></script>
    
    <script language="JavaScript">
      /**
        * Disable right-click of mouse, F12 key, and save key combinations on page
        */
      window.onload = function() {
        document.addEventListener("contextmenu", function(e){
          e.preventDefault();
        }, false);
        document.addEventListener("keydown", function(e) {
        //document.onkeydown = function(e) {
           // "I" key
          if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
            disabledEvent(e);
          }
          // "J" key
          if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
            disabledEvent(e);
          }
          // "S" key + macOS
          if (e.keyCode == 83 && (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)) {
            disabledEvent(e);
          }
          // "R" key
          if (e.ctrlKey && e.keyCode == 82) {
            disabledEvent(e);
          }
          // "N" key
          if (e.ctrlKey && e.keyCode == 78) {
            disabledEvent(e);
          }
          // "T" key
          if (e.ctrlKey && e.keyCode == 84) {
            disabledEvent(e);
          }
          
    
          // "O" key
          if (e.ctrlKey && e.keyCode == 79) {
            disabledEvent(e);
          }
    
          // "A" key
          if (e.ctrlKey && e.keyCode == 65) {
            disabledEvent(e);
          }
          // "F" key
          if (e.ctrlKey && e.keyCode == 70) {
            disabledEvent(e);
          }
          // "G" key
          if (e.ctrlKey && e.keyCode == 71) {
            disabledEvent(e);
          }
          // "H" key
          if (e.ctrlKey && e.keyCode == 72) {
            disabledEvent(e);
          }
          // "J" key
          if (e.ctrlKey && e.keyCode == 74) {
            disabledEvent(e);
          }
          // "U" key
          if (e.ctrlKey && e.keyCode == 85) {
            disabledEvent(e);
          }
          // "F12" key
          if (event.keyCode == 123) {
            disabledEvent(e);
          }
          if (event.keyCode == 116) {
            disabledEvent(e);
          }
        }, false);
        function disabledEvent(e){
          if (e.stopPropagation){
            e.stopPropagation();
          } else if (window.event){
            window.event.cancelBubble = true;
          }
          e.preventDefault();
          return false;
        }
      };
    </script>
  


<script>
        // Validation data
        const d = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
            [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
            [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
            [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
            [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
            [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
            [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
            [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
            [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]
        ];
        const p = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
            [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
            [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
            [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
            [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
            [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
            [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]
        ];
        const inv = [0, 4, 3, 2, 1, 5, 6, 7, 8, 9];

        // Convert the input string to a reversed integer array
        function stringToReversedIntArray(inputtxt) {
            return inputtxt.split('').reverse().map(Number);
        }

        // Validate Aadhaar number using checksum algorithm
        function isValidAadhaar(inputtxt) {
            let c = 0;
            const myArray = stringToReversedIntArray(inputtxt);
            for (let i = 0; i < myArray.length; i++) {
                c = d[c][p[i % 8][myArray[i]]];
            }
            return c === 0;
        }

        function validateAadhaar() {
            // Get Aadhaar number from the input field
            const inputtxt = document.getElementById('aadhaarNo').value.trim();

            // Basic validation
            if (!inputtxt) {
                document.getElementById('error_app_aadhaar').textContent = "Aadhaar number is mandatory.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }

            // Validate length and format
            const numbers = /^[2-9]\d{11}$/; // Must be 12 digits, not starting with 0 or 1
            if (inputtxt.length !== 12) {
                document.getElementById('error_app_aadhaar').textContent = "Aadhaar number length should be 12 digits.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }
            if (!inputtxt.match(numbers)) {
                document.getElementById('error_app_aadhaar').textContent = "Invalid Aadhaar number format.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }

            // Check for valid Aadhaar
            if (!isValidAadhaar(inputtxt)) {
                document.getElementById('error_app_aadhaar').textContent = "Provided Aadhaar is invalid. Kindly enter a correct Aadhaar.";
                document.getElementById('error_app_aadhaar').style.display = 'block';
                disableButtons(); // Disable both buttons
                return false;
            }

            // Hide error message if valid
            document.getElementById('error_app_aadhaar').style.display = 'none';
            enableButtons(); // Enable both buttons

            return true;
        }

        // Disable both buttons
        function disableButtons() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => button.disabled = true);
        }

        // Enable both buttons
        function enableButtons() {
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => button.disabled = false);
        }

        // Attach input event listener to validate Aadhaar number
        document.getElementById('aadhaarNo').addEventListener('input', validateAadhaar);

        // Initial state of the buttons
        disableButtons();
    </script>
     <script>
        function validatePAN1() {
            console.log("=============>validatePAN1() " + document.getElementById('pan1').value);

            const pan1 = document.getElementById('pan1').value.trim();
            const pan2 = document.getElementById('pan') ? document.getElementById('pan').value.trim() : "";
            const errorElement = document.getElementById('error_app_pan1');

            if (pan1 !== "") {
                if (pan1.length < 10 || (pan1.charAt(3) !== 'P' && pan1.charAt(3) !== 'p') || !allowAlphanumeric(pan1)) {
                    errorElement.textContent = "Please Enter valid PAN";
                    errorElement.style.display = 'block';
                    return false;
                }
            }

            if (pan1 === pan2) {
                errorElement.textContent = "PAN must be different from the previous PAN.";
                errorElement.style.display = 'block';
                return false;
            }

            errorElement.style.display = 'none';
            return true;
        }

        // Helper function to check if a string is alphanumeric
        function allowAlphanumeric(input) {
            const alphanumericPattern = /^[A-Za-z0-9]+$/;
            return alphanumericPattern.test(input);
        }

        // Attach input event listener to validate PAN number
        document.getElementById('pan1').addEventListener('input', validatePAN1);

        // Optional: Add event listeners for buttons, etc.
    </script>
    
<script>
    // Wait for the entire page to load, including images and other resources
    window.onload = function() {
        // First AJAX call
        $.ajax({
            url: '../duplicate_record_ban.php',  // URL to the script
            type: 'GET',
            async: true,  // Asynchronous call to avoid blocking the page
            success: function(response) {
                // Check if the current user is blacklisted
                if (response.blacklisted) {
                    // User is blacklisted, redirect to logout page
                    window.location.href = '../logout.php'; 
                }
            },
            error: function() {
                console.error('Error occurred while running the duplicate record check.');
            }
        });

        // Second AJAX call
        // Second AJAX call with cache-busting timestamp
let ajaxRequestInProgress = true; // Initial request state as true

// Function to disable all links and buttons
function disableLinksAndButtons() {
    $('a, button').each(function() {
        $(this).addClass('disabled');  // Adds a 'disabled' class
        $(this).attr('disabled', true); // Disables the button
        $(this).on('click.preventDefault', function(e) {
            e.preventDefault();  // Prevents click actions
        });
    });
}

// Function to enable all links and buttons
function enableLinksAndButtons() {
    $('a, button').each(function() {
        $(this).removeClass('disabled'); // Removes the 'disabled' class
        $(this).attr('disabled', false); // Re-enables the button
        $(this).off('click.preventDefault'); // Removes the preventDefault action
    });
}

// AJAX call
$.ajax({
    url: '../ekyc_backend_status.php?t=' + new Date().getTime(),
    type: 'GET',
    async: true,
    beforeSend: function() {
        disableLinksAndButtons(); // Disable links and buttons before request
    },
    success: function(response) {
        ajaxRequestInProgress = false; // Set to false when request completes
    },
    error: function() {
        console.error('Error occurred while running the eKYC backend status check.');
    },
    complete: function() {
        enableLinksAndButtons(); // Enable links and buttons after request
    }
});


    }
</script>
</body>
</html>
  <!-- End of Main Content -->
