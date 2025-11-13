<?php
// Configuración básica de conexión MySQL
$host = "localhost";
$user = "appuser";
$pass = "AsseRe11.";
$dbname = "maquinaria_agricola";

// Crea conexión
$conn = new mysqli($host, $user, $pass, $dbname);

// Verifica conexión
if($conn->connect_error){
    die("Error de conexión: " . $conn->connect_error);
}

//  cerrar la conexión al final de scripts con: $conn->close();
?>