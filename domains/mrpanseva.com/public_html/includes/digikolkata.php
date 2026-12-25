<?php
require_once __DIR__ . '/apikeys.php';
// DigiKolkata partner API (NSDL Server 2). Fill both values from the API dashboard.
const DK_API_BASE   = 'https://api.digikolkata.com/api/';
const DK_API_KEY    = '57ae1a9fdf3ff54e95781b0000034328';
const DK_API_SECRET = '148521a4f407a224b970a3b9e3e61123bff9b8c93324799bcb7a10d41c472be7';

function dk_encrypt($payload) {
    $key = hash('sha256', app_key('DK_API_SECRET', DK_API_SECRET), true);
    $b64 = openssl_encrypt(json_encode($payload), 'aes-256-cbc', $key, 0, str_repeat('0', 16));
    return strtr($b64, '+/', '-_');
}

function dk_decrypt($data) {
    $key = hash('sha256', app_key('DK_API_SECRET', DK_API_SECRET), true);
    $json = openssl_decrypt(strtr($data, '-_', '+/'), 'aes-256-cbc', $key, 0, str_repeat('0', 16));
    return json_decode($json, true);
}

// Returns [http_code, decoded_json_or_null]
function dk_call($endpoint, $payload) {
    $ch = curl_init(DK_API_BASE . $endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode(['api_key' => app_key('DK_API_KEY', DK_API_KEY), 'data' => dk_encrypt($payload)]),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 60,
    ]);
    $res  = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, $res === false ? null : json_decode($res, true)];
}

// Starts an NSDL PAN application and normalises the reply for the form page.
function dk_pan_apply($payload) {
    list($code, $res) = dk_call('pan_apply.php', $payload);
    if ($code === 200 && isset($res['status']) && $res['status'] === 'success' && !empty($res['action_url'])) {
        return [
            'status'   => true,
            'message'  => 'Form Generated Successfully',
            'url'      => $res['action_url'],
            'enc_data' => $res['form_data']['data'] ?? '',
        ];
    }
    $msg = $res['error'] ?? $res['message'] ?? 'API Error (HTTP ' . $code . ')';
    return ['status' => false, 'message' => $msg];
}
