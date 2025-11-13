<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $arete = $_POST['arete'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $sexo = $_POST['sexo'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    $peso = $_POST['peso_actual'];
    $foto = $_POST['foto'];
    
    $conn->query("INSERT INTO animales (arete, especie, raza, sexo, fecha_nacimiento, peso_actual, foto) VALUES ('$arete', '$especie', '$raza', '$sexo', '$fecha_nac', $peso, '$foto')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Animal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Registrar Nuevo Animal</h2>
    
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Arete *</label>
                <input type="text" name="arete" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Especie *</label>
                <select name="especie" class="form-control" required>
                    <option value="">Seleccionar</option>
                    <option value="Bovino">Bovino</option>
                    <option value="Porcino">Porcino</option>
                    <option value="Ovino">Ovino</option>
                    <option value="Caprino">Caprino</option>
                    <option value="Equino">Equino</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Raza *</label>
                <input type="text" name="raza" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Sexo *</label>
                <select name="sexo" class="form-control" required>
                    <option value="Macho">Macho</option>
                    <option value="Hembra">Hembra</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Fecha de Nacimiento *</label>
                <input type="date" name="fecha_nacimiento" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Peso Actual (kg) *</label>
                <input type="number" step="0.01" name="peso_actual" class="form-control" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label>URL Foto</label>
            <input type="text" name="foto" class="form-control" placeholder="https://...">
        </div>
        
        <button class="btn btn-success">Guardar Animal</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
