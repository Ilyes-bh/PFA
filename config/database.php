<?php
$db_server = "localhost";
$db_username = "root";
$db_psd = "";
$db_name = "pfa";
$cnx = new PDO("mysql:host=" . $db_server . ";dbname=" . $db_name, $db_username, $db_psd);
?>