<?php
require_once("../config/db.php");
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);

// Eliminar
$stmt = $conn->prepare("DELETE FROM maquinaria WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
$conn->close();

// Redirigir al index siempre
header("Location: index.php");
exit;