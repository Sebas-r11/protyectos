<?php
$host = "localhost";
$user = "appuser";
$pass = "AsseRe11.";
$db = "finca_ganadera";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
