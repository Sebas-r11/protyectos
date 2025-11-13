<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$registro = $conn->query("SELECT h.*, a.arete, a.especie, a.raza FROM historial_veterinario h JOIN animales a ON h.animal_id=a.id WHERE h.id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle Tratamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Detalle del Tratamiento/Vacuna</h2>
    
    <div class="card">
        <div class="card-body">
            <h4>Animal</h4>
            <p><b>Arete:</b> <?= $registro['arete'] ?></p>
            <p><b>Especie:</b> <?= $registro['especie'] ?> - <?= $registro['raza'] ?></p>
            
            <hr>
            
            <h4>Tratamiento</h4>
            <p><b>Tipo:</b> <span class="badge bg-<?= $registro['tipo']=='Vacuna' ? 'success' : 'info' ?>"><?= $registro['tipo'] ?></span></p>
            <p><b>Producto:</b> <?= $registro['producto'] ?></p>
            <p><b>Dosis:</b> <?= $registro['dosis'] ?></p>
            <p><b>Fecha:</b> <?= date('d/m/Y', strtotime($registro['fecha'])) ?></p>
            <p><b>Veterinario:</b> <?= $registro['veterinario'] ?></p>
            <p><b>Observaciones:</b> <?= $registro['observaciones'] ?></p>
            <p><b>Registrado:</b> <?= date('d/m/Y H:i', strtotime($registro['fecha_registro'])) ?></p>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="index.php" class="btn btn-dark">Volver</a>
        <a href="editar.php?id=<?= $id ?>" class="btn btn-primary">Editar</a>
    </div>
</body>
</html>
