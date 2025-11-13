<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $depto = $_POST['departamento'];
    $muni = $_POST['municipio'];
    $tipo = $_POST['tipo_agricultor'];
    
    $conn->query("INSERT INTO usuarios (nombre, email, telefono, departamento, municipio, tipo_agricultor) VALUES ('$nombre', '$email', '$telefono', '$depto', '$muni', '$tipo')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Registrar Nuevo Agricultor</h2>
    
    <form method="POST" class="col-md-6">
        <div class="mb-3">
            <label>Nombre Completo *</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Teléfono *</label>
            <input type="text" name="telefono" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Departamento *</label>
            <input type="text" name="departamento" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Municipio *</label>
            <input type="text" name="municipio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tipo de Agricultor *</label>
            <select name="tipo_agricultor" class="form-control" required>
                <option value="pequeño">Pequeño</option>
                <option value="mediano">Mediano</option>
                <option value="grande">Grande</option>
            </select>
        </div>
        <button class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
