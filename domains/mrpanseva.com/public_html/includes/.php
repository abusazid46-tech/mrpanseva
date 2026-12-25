<?php
// ❌ DEBUG OFF FOR LIVE
error_reporting(0);

// 🌐 CURRENT DOMAIN
$domain = $_SERVER['HTTP_HOST'] ?? '';
$domain = strtolower($domain);
$domain = preg_replace('/^www\./', '', $domain);

// ❌ DOMAIN NOT DETECTED
if (!$domain) {
    show_block_page("Domain not detected");
}

// 🌍 LICENSE SERVER
$api_url = "https://licence.scriptseller.in/license_check.php?domain=" . urlencode($domain);

// CURL REQUEST
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $api_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => false,
]);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ❌ SERVER ERROR
if ($http_code != 200 || !$response) {
    show_block_page("License server not responding");
}

// 🧾 JSON PARSE
$data = json_decode($response, true);
if (!is_array($data) || !isset($data['status']) || $data['status'] !== 'active') {
    show_block_page("License Not Active – Contact Administrator");
}

// ✅ DOMAIN ACTIVE → WEBSITE LIVE

function show_block_page($reason = '') {
    // Optional website link
    $website_link = "https://scriptseller.in";

    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Website Lock Domain</title>
        <style>
            * { margin:0; padding:0; box-sizing:border-box; font-family: sans-serif; }
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background: #f5f5f5;
                color: #333;
                font-size: 14px;
            }
            .card {
                background: #fff;
                padding: 25px 20px;
                border-radius: 8px;
                text-align: center;
                border: 1px solid #ddd;
                max-width: 300px;
                width: 90%;
            }
            .card h1 {
                font-size: 18px;
                color: #d32f2f;
                margin-bottom: 10px;
            }
            .card p {
                margin-bottom: 15px;
                color: #555;
                font-size: 14px;
            }
            .card a.button {
                display: inline-block;
                padding: 10px 20px;
                background: #25D366;
                color: #fff;
                text-decoration: none;
                font-weight: 500;
                border-radius: 5px;
                font-size: 14px;
                margin-bottom: 8px;
            }
            .card a.button:hover {
                background: #128c7e;
            }
            .card a.website-link {
                display: block;
                font-size: 13px;
                color: #555;
                text-decoration: underline;
                margin-top: 5px;
            }
            .card a.website-link:hover {
                color: #000;
            }
        </style>
    </head>
    <script>
// Right click disable
document.addEventListener('contextmenu', event => event.preventDefault());

// Keyboard shortcuts disable
document.onkeydown = function(e) {
    if (
        e.ctrlKey && (e.key === 'c' || e.key === 'u' || e.key === 's' || e.key === 'a') ||
        e.key === 'F12'
    ) {
        return false;
    }
};
</script>
    <body>
        <div class='card'>
            <h1>🚫 License Inactive – Domain Not Authorized</h1>
            <p>$reason</p>
            <a class='button' href='https://wa.me/918877332212' target='_blank'>💬 Contact Admin</a>
            <a class='website-link' href='$website_link' target='_blank'>Visit Website</a>
        </div>
    </body>
    </html>
    ";
    exit;
}
?>
