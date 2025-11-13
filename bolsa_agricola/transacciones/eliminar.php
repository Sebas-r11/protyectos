<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM transacciones WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: index.php");
    exit;
} else {
    echo "Error al eliminar la transacción.";
}
$stmt->close();
$conn->close();
