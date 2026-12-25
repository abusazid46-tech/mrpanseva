<?php
// Cron: sync Server 2 orders still Pending after 5 minutes. Run every few minutes, e.g.
//   php C:\xampp\htdocs\root\mrpanseva\nsdl2_cron.php   or   https://yourdomain/nsdl2_cron.php?key=<DK_API_KEY>
require_once(__DIR__ . '/includes/config.php');
require_once(__DIR__ . '/includes/function.php');
require_once(__DIR__ . '/includes/digikolkata.php');
require_once(__DIR__ . '/includes/nsdl2.php');

if (PHP_SAPI !== 'cli' && !hash_equals(app_key('DK_API_KEY', DK_API_KEY), (string) ($_GET['key'] ?? ''))) {
    http_response_code(403);
    exit('Forbidden');
}

$rows = $conn->query("SELECT order_id FROM ekycpancard WHERE server = 2 AND status IN ('Pending', '')
    AND date_time <= NOW() - INTERVAL 5 MINUTE ORDER BY id LIMIT 20")->fetchAll(PDO::FETCH_COLUMN);
foreach ($rows as $order_id) {
    $r = nsdl2_check_status($conn, $order_id);
    echo $order_id . ' => ' . $r['status'] . "\n";
}
