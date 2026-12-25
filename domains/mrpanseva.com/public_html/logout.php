<?php
include('includes/config.php');

$_SESSION = array();
session_start();
session_destroy();

header("Location: login");
exit();
?>