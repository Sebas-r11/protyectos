<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $desc = $_POST['descripcion'];
    $cat = $_POST['categoria'];
    $inst = $_POST['instructor'];
    $dur = $_POST['duracion'];
    $nivel = $_POST['nivel'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];
    
    $conn->query("INSERT INTO cursos (titulo, descripcion, categoria, instructor, duracion, nivel, precio, imagen) VALUES ('$titulo', '$desc', '$cat', '$inst', $dur, '$nivel', $precio, '$imagen')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Crear Nuevo Curso</h2>
    
    <form method="POST" class="col-md-8">
        <div class="mb-3">
            <label>Título del Curso *</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descripción *</label>
            <textarea name="descripcion" class="form-control" rows="4" required></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Categoría *</label>
                <select name="categoria" class="form-control" required>
                    <option value="agricultura">Agricultura</option>
                    <option value="ganadería">Ganadería</option>
                    <option value="riego">Riego</option>
                    <option value="mercadeo">Mercadeo</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Nivel *</label>
                <select name="nivel" class="form-control" required>
                    <option value="básico">Básico</option>
                    <option value="intermedio">Intermedio</option>
                    <option value="avanzado">Avanzado</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Instructor *</label>
                <input type="text" name="instructor" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Duración (horas) *</label>
                <input type="number" name="duracion" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Precio (COP) *</label>
                <input type="number" name="precio" class="form-control" value="0" required>
            </div>
        </div>
        <div class="mb-3">
            <label>URL Imagen</label>
            <input type="text" name="imagen" class="form-control" placeholder="https://...">
        </div>
        <button class="btn btn-success">Guardar Curso</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
