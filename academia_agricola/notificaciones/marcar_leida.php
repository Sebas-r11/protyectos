<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
$conn->query("UPDATE notificaciones SET leida=1 WHERE id=$id");
header("Location: index.php");
exit;
?>
