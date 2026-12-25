<?php
// Session shuru karna (Agar pehle se nahi hai)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// PHP 8.1+ makes mysqli throw exceptions by default; keep the PHP 7.4 behaviour (queries return false)
mysqli_report(MYSQLI_REPORT_OFF);
require('database.php');
// Fetch Website Settings Data
$host = $_SERVER['SERVER_NAME'];
$dir = dirname($_SERVER['SCRIPT_NAME']);
date_default_timezone_set("Asia/Kolkata");
$webres = mysqli_query($ak47_conn, "SELECT * FROM settings WHERE id=1");

$webdata = mysqli_fetch_assoc($webres);
// Check If User Is Logged In or Not
$flexsecureapiurl = base64_decode('d2ViYXBpLmluLm5ldA==');
$flexsecure_key = $webdata['api_key']; 

// Default API provider: APICentre (key is managed in Dashboard > Settings)
define('APICENTRE_URL', 'https://www.apicentre.in');
$apicentre_key = $webdata['apicentre_key'] ?? '';
$websiteName = $webdata['webname'];
$websiteUrl = $webdata['weburl'];

function checkSession() {
    global $ak47_conn;
    
    // Check if session exists
    if (!isset($_SESSION['id']) || !isset($_SESSION['token'])) {
        header('Location: ../login.php');
        exit();
    }

   
}

if (isset($_SESSION['phone'])) {
    $udata = mysqli_fetch_assoc(mysqli_query($ak47_conn, "SELECT * FROM users WHERE phone='" . $_SESSION['phone'] . "'"));

    // Stale session (user no longer exists): force a fresh login
    if (!$udata) {
        session_unset();
        session_destroy();
        header('Location: ' . (basename($_SERVER['SCRIPT_NAME']) === 'login.php' ? 'login.php' : '../dashboard/login.php'));
        exit();
    }

    //  Check admin Here 
    function checkadmin($usertype)
    {
        if ($usertype == "admin") {
            return true;
        } else {
            return false;
        }
    }
   

    // if admin 
    $nutype = $udata['type'];
    function ifadmin()
    {
        global $nutype;
        if ($nutype == 'admin') {
            return true;
        } else {
            return false;
        }
    }

    // get All users List
    $allusersforadmin = Rows("SELECT * FROM users");
   

}
/* ================== ALL FUNCTIONS ================== */

function Query($sql) {
    global $ak47_conn;
    return mysqli_query($ak47_conn, $sql);
}

function Rows($sql) {
    global $ak47_conn;
    $query = Query($sql);
    return ($query) ? mysqli_num_rows($query) : 0;
}

function fetchRow($sql) {
    $res = Query($sql);
    return $res ? mysqli_fetch_assoc($res) : null;
}

function web($columnName) {
    $res = fetchRow("SELECT $columnName FROM settings WHERE id=1");
    echo htmlspecialchars($res[$columnName] ?? '');
}

function getColumn($tableName, $columnName, $Identity) {
    $sql = "SELECT $columnName FROM $tableName WHERE $Identity";
    $res = fetchRow($sql);
    return ($res) ? $res[$columnName] : "Data not Found";
}

function getSafe($value) {
    global $ak47_conn;
    return mysqli_real_escape_string($ak47_conn, $value);
}

function Redirect($url = '', $time = 1000) {
    echo "<script>setTimeout(() => { window.location = '$url'; }, $time);</script>";
}

function showAlert($fmsg = '', $smsg = '', $type = 'success') {
    echo "<script>Swal.fire('$fmsg', '$smsg', '$type');</script>";
}

function loginAsadmin() {
    if (isset($_SESSION['adminasuser']) && $_SESSION['adminusername']) {
        $_SESSION['phone'] = $_SESSION['adminusername'];
        unset($_SESSION['adminasuser'], $_SESSION['adminusername']);
        Redirect('index.php', 1200);
    }
}
?>