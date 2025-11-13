<?php
session_start();
require_once("../config/db.php");
$producto_id = $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

// Verificar stock
$producto = $conn->query("SELECT stock FROM productos WHERE id=$producto_id")->fetch_assoc();
if($producto['stock'] <= 0) {
    die("Producto sin stock");
}

// Verificar si ya existe en carrito
$existe = $conn->query("SELECT id, cantidad FROM carrito WHERE usuario_id=$usuario_id AND producto_id=$producto_id")->fetch_assoc();
if($existe) {
    if($existe['cantidad'] < $producto['stock']) {
        $conn->query("UPDATE carrito SET cantidad=cantidad+1 WHERE id=".$existe['id']);
    }
} else {
    $conn->query("INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES ($usuario_id, $producto_id, 1)");
}
header("Location: index.php");
