<?php
$servername = "localhost";
$username = "u773980124_nsdl";
$password = "#2kn8IKd";
$dbname = "u773980124_nsdl";
$driver = "mysql";
$socket = "https://";



function get_safe($value){
	
        $search = array("\\",  "\x00", "\n",  "\r",  "'",  '"', "\x1a", "-","+","=");
        $replace = array("\\\\","\\0","\\n", "\\r", "\'", '\"', "\\Z", "","","");

        return strip_tags(str_replace($search, $replace, $value));
}

$datetime =date('Y-m-d h:i:s A', time());
?>