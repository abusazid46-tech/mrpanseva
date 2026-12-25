<?php
// Admin-managed API keys stored in the `app_keys` table; the constants in the integration files are the fallback.
function app_keys_table($conn) {
    $conn->exec("CREATE TABLE IF NOT EXISTS `app_keys` (
        `k` VARCHAR(50) NOT NULL PRIMARY KEY,
        `v` TEXT NOT NULL,
        `updated_at` DATETIME NOT NULL
    )");
}

function app_key($name, $default = '') {
    global $conn;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            app_keys_table($conn);
            foreach ($conn->query("SELECT k, v FROM app_keys") as $r) {
                $cache[$r['k']] = $r['v'];
            }
        } catch (Exception $e) {
        }
    }
    return (isset($cache[$name]) && $cache[$name] !== '') ? $cache[$name] : $default;
}

function app_key_set($conn, $name, $value) {
    app_keys_table($conn);
    $conn->prepare("INSERT INTO app_keys (k, v, updated_at) VALUES (?, ?, NOW())
        ON DUPLICATE KEY UPDATE v = VALUES(v), updated_at = NOW()")->execute([$name, $value]);
}
