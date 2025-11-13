<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $depto = $_POST['departamento'];
    $muni = $_POST['municipio'];
    $tipo = $_POST['tipo_agricultor'];
    
    $conn->query("UPDATE usuarios SET nombre='$nombre', email='$email', telefono='$telefono', departamento='$depto', municipio='$muni', tipo_agricultor='$tipo' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM usuarios WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Agricultor</h2>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Nombre Completo *</label>
            <input type="text" name="nombre" class="form-control" value="<?= $row['nombre'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" value="<?= $row['email'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Teléfono *</label>
            <input type="text" name="telefono" class="form-control" value="<?= $row['telefono'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Departamento *</label>
            <input type="text" name="departamento" class="form-control" value="<?= $row['departamento'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Municipio *</label>
            <input type="text" name="municipio" class="form-control" value="<?= $row['municipio'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Tipo de Agricultor *</label>
            <select name="tipo_agricultor" class="form-control" required>
                <option value="pequeño" <?= $row['tipo_agricultor']=='pequeño' ? 'selected' : '' ?>>Pequeño</option>
                <option value="mediano" <?= $row['tipo_agricultor']=='mediano' ? 'selected' : '' ?>>Mediano</option>
                <option value="grande" <?= $row['tipo_agricultor']=='grande' ? 'selected' : '' ?>>Grande</option>
            </select>
        </div>
        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
