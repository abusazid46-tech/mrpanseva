<?php include('includes/header.php');?>

<body class="app sidebar-mini rtl">
<div class="wrapper">
    <?php include('includes/nav.php');?>
    <?php include('includes/sidebar.php');?>

    <div class="content-wrapper">
        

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

/* Header */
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

/* Body */
.card-body {
    padding: 20px;
}

/* Form Section */
.form-section {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 20px;
}

/* Responsive Video */
.video-container {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 aspect ratio */
    background: #000;
    border-radius: 10px;
    overflow: hidden;
}

.video-container video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

/* Button Style */
.mybutton {
    display: inline-block;
    font-weight: 400;
    color: #212529;
    text-align: center;
    vertical-align: middle;
    cursor: pointer;
    background-color: transparent;
    border: 1px solid transparent;
    padding: .375rem .75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: .25rem;
    transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}

.mybutton.btn-info {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: #fff;
}

.mybutton.btn-info:hover {
    background-color: #138496;
    border-color: #117a8b;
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
                    <h3><i class="fa fa-plug"></i> NSDL e-Sign/e-KYC Auto Fill Extension Download</h3>
                </div>
                <div class="card-body">
                    <div class="form-section">
                                              <div id="status">Checking extension status...</div>
    <div id="installPrompt" class="hidden">
        <p>The extension is not installed. Please install the <a  href="extension/ekycpanautofillextension.zip" download>Assisted eGov NSDL eKYC Extension</a> to continue.</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const statusElement = document.getElementById('status');
            const installPromptElement = document.getElementById('installPrompt');

            // Handle cases where the status element is not found
            if (!statusElement) {
                console.error('Status element not found');
                return;
            }

            // Listen for the custom event dispatched by content.js
            document.addEventListener('extensionekycStatus', (event) => {
                if (event.detail.installed) {
                    statusElement.textContent = 'The extension is installed.';
                } else {
                    statusElement.textContent = 'The extension is not installed.';
                    installPromptElement.classList.remove('hidden');
                }
            });

            // Optionally, add a timeout to handle cases where the extension does not respond
            setTimeout(() => {
                if (statusElement.textContent === 'Checking extension status...') {
                    statusElement.textContent = 'Assisted eGov NSDL eKYC Extension is off or disabled / Not Install, please turn it on or enabled / Installed.';
                    installPromptElement.classList.remove('hidden');
                }
            }, 5000); // Adjust the timeout as needed
        });
    </script>
                        <div class="col-sm-4 mb-4 mb-sm-4">
                            <button class="mybutton btn-info bg-info btn-block" onclick="if (confirm('Are you sure ?')) { window.location.href='extension/ekycpanautofillextension.zip'; }">
                                <i class="nav-icon fa fa-download"></i> Extension Download
                            </button>
                        </div>
                        <div class="video-container">
                            <video controls>
                                <source src="uploads/20240828_230400.mp4" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                        <div class="col-sm-4 mb-4 mb-sm-4">
                            <button class="mybutton btn-info bg-info btn-block" onclick="if (confirm('Are you sure ?')) { window.location.href='extension/ekycpanautofillextension.zip'; }">
                                <i class="nav-icon fa fa-download"></i> Extension Download
                            </button>
                        </div>
  
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include('includes/footer.php');?>
</div>

</body>
</html>