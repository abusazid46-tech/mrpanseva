<?php
include('../includes/session.php');
include('../includes/config.php');


if(checkAdmin($udata['type']) == false){
    ?>
    <script>
        window.location='index.php';
    </script>
    <?php
    die();
}


include('header.php');

$error_message = '';
$success_message = '';

// 1. फॉर्म सबमिशन होने पर डेटा अपडेट करें
if (isset($_POST['update_settings'])) {
    // कनेक्शन ऑब्जेक्ट को आपके प्रोजेक्ट के अनुसार $ak47_conn पर सिंक किया गया है
    $webname  = mysqli_real_escape_string($ak47_conn, $_POST['webname'] ?? '');
    $weburl   = mysqli_real_escape_string($ak47_conn, $_POST['weburl'] ?? '');
    $channel   = mysqli_real_escape_string($ak47_conn, $_POST['channel'] ?? '');
    $phone    = mysqli_real_escape_string($ak47_conn, $_POST['phone'] ?? '');
    $email    = mysqli_real_escape_string($ak47_conn, $_POST['email'] ?? '');
    $api_key  = mysqli_real_escape_string($ak47_conn, $_POST['api_key'] ?? '');
    $upi_key  = mysqli_real_escape_string($ak47_conn, $_POST['upi_key'] ?? '');
    $upi_id   = mysqli_real_escape_string($ak47_conn, $_POST['upi_id'] ?? '');
    $salt   = mysqli_real_escape_string($ak47_conn, $_POST['salt'] ?? '');
    $pg_url   = mysqli_real_escape_string($ak47_conn, $_POST['pg_url'] ?? '');
    $pg_token = mysqli_real_escape_string($ak47_conn, $_POST['pg_token'] ?? '');
    $apicentre_key = mysqli_real_escape_string($ak47_conn, $_POST['apicentre_key'] ?? '');
    $popap    = mysqli_real_escape_string($ak47_conn, $_POST['popap'] ?? '');

    $update_query = "UPDATE settings SET
                        webname  = '$webname',
                        weburl   = '$weburl',
                        channel   = '$channel',
                        phone    = '$phone',
                        email    = '$email',
                        api_key  = '$api_key',
                        upi_key  = '$upi_key',
                           salt  = '$salt',
                        pg_url   = '$pg_url',
                        pg_token = '$pg_token',
                        apicentre_key = '$apicentre_key',
                        popap    = '$popap',
                        upi_id   = '$upi_id'
                     WHERE id='1'";

    $update = mysqli_query($ak47_conn, $update_query);

    if ($update) {
        $success_message = "Settings Updated Successfully!";
    } else {
        $error_message = "Update Failed: " . mysqli_error($ak47_conn);
    }
}

// 2. डेटाबेस से वर्तमान सेटिंग्स को फ़ैच करें ताकि वे इनपुट फ़ील्ड्स में दिखाई दें
$settings_query = mysqli_query($ak47_conn, "SELECT * FROM settings WHERE id='1' LIMIT 1");
$settings = mysqli_fetch_assoc($settings_query);
?>

<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center p-3">
                <div class="col-sm-auto d-flex align-items-center">
                    <div class="avatar avatar-xl me-3 bg-200 rounded-circle text-center d-flex align-items-center justify-content-center">
                        <span class="fas fa-cogs text-primary fs-2"></span>
                    </div>
                    <div>
                        <h4 class="text-primary fw-bold mb-0">System Settings Portal</h4>
                        <p class="mb-0 fs-11 text-muted">Configure your website names, API Gateway keys, and contact info securely.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card h-100 shadow-none border border-top border-4 border-primary">
            <div class="card-header bg-light border-bottom py-3">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-sliders-h me-2"></i>Global Configurations</h5>
            </div>
            <div class="card-body bg-white p-4">
                <form method="POST" class="row g-3" autocomplete="off">
                    
                    <!-- वेबसाइट विवरण -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Website Name</label>
                        <input type="text" class="form-control shadow-none border-200" name="webname" value="<?= htmlspecialchars($settings['webname'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Website URL</label>
                        <input type="url" class="form-control shadow-none border-200" name="weburl" value="<?= htmlspecialchars($settings['weburl'] ?? ''); ?>" required>
                    </div>

                    <!-- कांटेक्ट इन्फो -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Support Phone</label>
                        <input type="text" class="form-control shadow-none border-200" name="phone" value="<?= htmlspecialchars($settings['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Support Email</label>
                        <input type="email" class="form-control shadow-none border-200" name="email" value="<?= htmlspecialchars($settings['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label fw-bold text-900">WhatsApp Channel</label>
                        <input type="text" class="form-control shadow-none border-200 text-monospace" name="channel" value="<?= htmlspecialchars($settings['channel'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label fw-bold text-900">Dashboard Notice (popup &amp; marquee)</label>
                        <textarea class="form-control shadow-none border-200" name="popap" rows="2"><?= htmlspecialchars($settings['popap'] ?? ''); ?></textarea>
                    </div>

                    <hr class="my-4 border-200" />
                    <h5 class="text-info fw-bold mb-1"><i class="fas fa-key me-2"></i>API & Payment Credentials</h5>
                    <p class="fs-12 text-muted mb-3">Keep these keys confidential. Do not share them with anyone.</p>

                    <!-- API और गेटवे चाबियाँ -->
                    <div class="col-12">
                        <label class="form-label fw-bold text-900"> API Key</label>
                        <input type="text" class="form-control shadow-none border-200 text-monospace" name="api_key" value="<?= htmlspecialchars($settings['api_key'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label fw-bold text-900">APICentre API Key (Aadhaar to PAN)</label>
                        <input type="text" class="form-control shadow-none border-200 text-monospace" name="apicentre_key" value="<?= htmlspecialchars($settings['apicentre_key'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Payment Gateway Domain</label>
                        <input type="text" class="form-control shadow-none border-200" name="pg_url" value="<?= htmlspecialchars($settings['pg_url'] ?? ''); ?>" placeholder="gateway-domain.com">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Payment Gateway user_token</label>
                        <input type="text" class="form-control shadow-none border-200 text-monospace" name="pg_token" value="<?= htmlspecialchars($settings['pg_token'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">UPI Gateway Api Token</label>
                        <input type="text" class="form-control shadow-none border-200" name="upi_key" value="<?= htmlspecialchars($settings['upi_key'] ?? ''); ?>">
                    </div>
                    
                     <div class="col-md-6">
                        <label class="form-label fw-bold text-900">UPI Gateway Secret Key</label>
                        <input type="text" class="form-control shadow-none border-200" name="salt" value="<?= htmlspecialchars($settings['salt'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-900">Merchant UPI ID</label>
                        <input type="text" class="form-control shadow-none border-200 text-danger fw-medium" name="upi_id" value="<?= htmlspecialchars($settings['upi_id'] ?? ''); ?>" placeholder="example@ybl">
                    </div>

                    <!-- सबमिट बटन -->
                    <div class="col-12 mt-4 pt-2">
                        <button class="btn btn-primary px-5 py-2 fw-bold shadow-none float-end" name="update_settings" type="submit">
                            <span class="fas fa-save me-2"></span>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 नोटिफिकेशन्स प्लगइन -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if(!empty($error_message)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Update Failed',
            text: '<?= addslashes($error_message); ?>',
            confirmButtonText: 'OK'
        });
    <?php endif; ?>

    <?php if(!empty($success_message)): ?>
        Swal.fire({
            icon: 'success',
            title: '<?= addslashes($success_message); ?>',
            showConfirmButton: false,
            timer: 1500
        }).then(() => { 
            window.location.href = window.location.pathname; // पेज रीफ्रेश करके नए डेटा को तुरंत रिफ्लेक्ट करेगा
        });
    <?php endif; ?>
</script>

<style>
    .form-control { padding: 0.7rem 1rem; border-radius: 0.4rem; }
    .card { border-radius: 0.75rem; overflow: hidden; }
    .text-monospace { font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
</style>

<?php include('footer.php'); ?>