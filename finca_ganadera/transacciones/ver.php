<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$transaccion = $conn->query("SELECT t.*, a.arete, a.especie, a.raza FROM transacciones t JOIN animales a ON t.animal_id=a.id WHERE t.id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle Transacción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Detalle de Transacción</h2>
    
    <div class="card">
        <div class="card-header bg-<?= $transaccion['tipo']=='Compra' ? 'success' : 'danger' ?> text-white">
            <h4><?= $transaccion['tipo'] ?> de Animal</h4>
        </div>
        <div class="card-body">
            <h5>Animal</h5>
            <p><b>Arete:</b> <?= $transaccion['arete'] ?></p>
            <p><b>Especie:</b> <?= $transaccion['especie'] ?> - <?= $transaccion['raza'] ?></p>
            
            <hr>
            
            <h5><?= $transaccion['tipo']=='Compra' ? 'Vendedor' : 'Comprador' ?></h5>
            <p><b>Nombre:</b> <?= $transaccion['nombre_tercero'] ?></p>
            <p><b>Documento:</b> <?= $transaccion['documento'] ?></p>
            <p><b>Teléfono:</b> <?= $transaccion['telefono'] ?></p>
            <p><b>Dirección:</b> <?= $transaccion['direccion'] ?></p>
            
            <hr>
            
            <h5>Detalles Económicos</h5>
            <p><b>Precio:</b> <span class="h3 text-success">$<?= number_format($transaccion['precio'], 2) ?></span></p>
            <p><b>Método de Pago:</b> <?= $transaccion['metodo_pago'] ?></p>
            <p><b>Fecha:</b> <?= date('d/m/Y', strtotime($transaccion['fecha_transaccion'])) ?></p>
            
            <hr>
            
            <p><b>Observaciones:</b> <?= $transaccion['observaciones'] ?></p>
            <p><b>Registrado:</b> <?= date('d/m/Y H:i', strtotime($transaccion['fecha_registro'])) ?></p>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="index.php" class="btn btn-dark">Volver</a>
        <a href="editar.php?id=<?= $id ?>" class="btn btn-primary">Editar</a>
    </div>
</body>
</html>
