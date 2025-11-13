<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $desc = $_POST['descripcion'];
    $cat = $_POST['categoria'];
    $inst = $_POST['instructor'];
    $dur = $_POST['duracion'];
    $nivel = $_POST['nivel'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];
    
    $conn->query("UPDATE cursos SET titulo='$titulo', descripcion='$desc', categoria='$cat', instructor='$inst', duracion=$dur, nivel='$nivel', precio=$precio, imagen='$imagen' WHERE id=$id");
    header("Location: index.php");
    exit;
}

$result = $conn->query("SELECT * FROM cursos WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Curso</h2>
    
    <form method="POST" class="col-md-8">
        <div class="mb-3">
            <label>Título del Curso *</label>
            <input type="text" name="titulo" class="form-control" value="<?= $row['titulo'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Descripción *</label>
            <textarea name="descripcion" class="form-control" rows="4" required><?= $row['descripcion'] ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Categoría *</label>
                <select name="categoria" class="form-control" required>
                    <option value="agricultura" <?= $row['categoria']=='agricultura' ? 'selected' : '' ?>>Agricultura</option>
                    <option value="ganadería" <?= $row['categoria']=='ganadería' ? 'selected' : '' ?>>Ganadería</option>
                    <option value="riego" <?= $row['categoria']=='riego' ? 'selected' : '' ?>>Riego</option>
                    <option value="mercadeo" <?= $row['categoria']=='mercadeo' ? 'selected' : '' ?>>Mercadeo</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Nivel *</label>
                <select name="nivel" class="form-control" required>
                    <option value="básico" <?= $row['nivel']=='básico' ? 'selected' : '' ?>>Básico</option>
                    <option value="intermedio" <?= $row['nivel']=='intermedio' ? 'selected' : '' ?>>Intermedio</option>
                    <option value="avanzado" <?= $row['nivel']=='avanzado' ? 'selected' : '' ?>>Avanzado</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Instructor *</label>
                <input type="text" name="instructor" class="form-control" value="<?= $row['instructor'] ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Duración (horas) *</label>
                <input type="number" name="duracion" class="form-control" value="<?= $row['duracion'] ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Precio (COP) *</label>
                <input type="number" name="precio" class="form-control" value="<?= $row['precio'] ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label>URL Imagen</label>
            <input type="text" name="imagen" class="form-control" value="<?= $row['imagen'] ?>">
        </div>
        <button class="btn btn-success">Actualizar Curso</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
