<?php
$LICENSE_KEY = "0B1C4232F7EF2C8EB10C0E00002BF46D";

$client_domain = $_SERVER['HTTP_HOST'];
$client_domain = preg_replace('/^www\./', '', strtolower($client_domain));

$url = "https://licence.scriptvia.shop/api/license_check.php?"
     . "license=" . urlencode($LICENSE_KEY)
     . "&domain=" . urlencode($client_domain);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => false
]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (!is_array($data) || $data['status'] !== 'valid') {
    die("<h2 style='color:red;text-align:center;margin-top:50px'>
         ❌ License Invalid or Not Activated
         </h2>");
}

// ✅ LICENSE OK → WEBSITE LOAD CONTINUE
?>
