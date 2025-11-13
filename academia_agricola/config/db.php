<?php
$host = "localhost";
$user = "appuser";
$pass = "AsseRe11.";
$db = "academia_agricola";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
