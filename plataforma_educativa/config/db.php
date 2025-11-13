<?php
// Configuración básica de conexión MySQL para la Plataforma Educativa
$host = "localhost";
$user = "appuser";
$pass = "AsseRe11.";
$dbname = "plataforma_educativa";

$conn = new mysqli($host, $user, $pass, $dbname);
if($conn->connect_error){
    die("Error de conexión: " . $conn->connect_error);
}
// Recuerda cerrar la conexión al final de cada script con: $conn->close();
