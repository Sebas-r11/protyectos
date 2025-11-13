<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$animal = $conn->query("SELECT * FROM animales WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $arete = $_POST['arete'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $sexo = $_POST['sexo'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    $peso = $_POST['peso_actual'];
    $foto = $_POST['foto'];
    
    $conn->query("UPDATE animales SET arete='$arete', especie='$especie', raza='$raza', sexo='$sexo', fecha_nacimiento='$fecha_nac', peso_actual=$peso, foto='$foto' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Animal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Animal</h2>
    
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Arete *</label>
                <input type="text" name="arete" class="form-control" value="<?= $animal['arete'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Especie *</label>
                <select name="especie" class="form-control" required>
                    <option value="Bovino" <?= $animal['especie']=='Bovino' ? 'selected' : '' ?>>Bovino</option>
                    <option value="Porcino" <?= $animal['especie']=='Porcino' ? 'selected' : '' ?>>Porcino</option>
                    <option value="Ovino" <?= $animal['especie']=='Ovino' ? 'selected' : '' ?>>Ovino</option>
                    <option value="Caprino" <?= $animal['especie']=='Caprino' ? 'selected' : '' ?>>Caprino</option>
                    <option value="Equino" <?= $animal['especie']=='Equino' ? 'selected' : '' ?>>Equino</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Raza *</label>
                <input type="text" name="raza" class="form-control" value="<?= $animal['raza'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Sexo *</label>
                <select name="sexo" class="form-control" required>
                    <option value="Macho" <?= $animal['sexo']=='Macho' ? 'selected' : '' ?>>Macho</option>
                    <option value="Hembra" <?= $animal['sexo']=='Hembra' ? 'selected' : '' ?>>Hembra</option>
                </select>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Fecha de Nacimiento *</label>
                <input type="date" name="fecha_nacimiento" class="form-control" value="<?= $animal['fecha_nacimiento'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Peso Actual (kg) *</label>
                <input type="number" step="0.01" name="peso_actual" class="form-control" value="<?= $animal['peso_actual'] ?>" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label>URL Foto</label>
            <input type="text" name="foto" class="form-control" value="<?= $animal['foto'] ?>">
        </div>
        
        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
