<?php
session_start();
require_once("../config/db.php");

$cliente_id = $_SESSION['usuario_id'];
$producto_id = $_POST['producto_id'];
$agricultor_id = $_POST['agricultor_id'];
$calif_producto = $_POST['calificacion_producto'];
$calif_agricultor = $_POST['calificacion_agricultor'];
$comentario = $_POST['comentario'];

$conn->query("INSERT INTO valoraciones (cliente_id, producto_id, agricultor_id, calificacion_producto, calificacion_agricultor, comentario, fecha) VALUES ($cliente_id, $producto_id, $agricultor_id, $calif_producto, $calif_agricultor, '$comentario', NOW())");

header("Location: ../productos/ver.php?id=$producto_id");
