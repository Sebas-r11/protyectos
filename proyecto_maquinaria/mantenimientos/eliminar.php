<?php
require_once("../config/db.php");
if(!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    header("Location: ../maquinaria/index.php");
    exit;
}
$id = intval($_GET['id']);
$maquinaria_id = intval($_GET['maquinaria_id']);

$stmt = $conn->prepare("DELETE FROM mantenimientos WHERE id=? AND maquinaria_id=?");
$stmt->bind_param("ii", $id, $maquinaria_id);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: index.php?maquinaria_id=$maquinaria_id");
exit;