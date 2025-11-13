<?php
session_start();
require_once("../config/db.php");

$codigo = 'PED-'.date('YmdHis').'-'.rand(100,999);
$cliente_id = $_SESSION['usuario_id'];
$direccion = $_POST['direccion_entrega'];
$metodo = $_POST['metodo_pago'];
$total = $_POST['total'];

// Crear pedido
$conn->query("INSERT INTO pedidos (codigo, cliente_id, direccion_entrega, metodo_pago, total, estado, fecha) VALUES ('$codigo', $cliente_id, '$direccion', '$metodo', $total, 'pendiente', NOW())");
$pedido_id = $conn->insert_id;

// Obtener carrito y crear detalle
$carrito = $conn->query("SELECT * FROM carrito WHERE usuario_id=$cliente_id");
while($item = $carrito->fetch_assoc()) {
    $producto = $conn->query("SELECT precio, stock FROM productos WHERE id=".$item['producto_id'])->fetch_assoc();
    
    // Insertar detalle
    $conn->query("INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES ($pedido_id, ".$item['producto_id'].", ".$item['cantidad'].", ".$producto['precio'].")");
    
    // Actualizar stock
    $nuevo_stock = $producto['stock'] - $item['cantidad'];
    $conn->query("UPDATE productos SET stock=$nuevo_stock WHERE id=".$item['producto_id']);
}

// Vaciar carrito
$conn->query("DELETE FROM carrito WHERE usuario_id=$cliente_id");

header("Location: ../pedidos/index.php?success=1");
