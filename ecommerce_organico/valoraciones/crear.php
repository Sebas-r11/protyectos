<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$producto_id = $_GET['producto_id'];
$producto = $conn->query("SELECT p.*, u.nombre as agricultor, u.id as agricultor_id FROM productos p JOIN usuarios u ON p.agricultor_id=u.id WHERE p.id=$producto_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Valorar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .stars { font-size: 30px; }
        .stars input[type=radio] { display: none; }
        .stars label { color: #ddd; cursor: pointer; }
        .stars input[type=radio]:checked ~ label { color: #ffc107; }
        .stars label:hover, .stars label:hover ~ label { color: #ffc107; }
    </style>
</head>
<body class="container">
    <h2 class="mt-4">Valorar: <?= $producto['nombre'] ?></h2>
    <p>Agricultor: <?= $producto['agricultor'] ?></p>
    
    <form method="POST" action="guardar.php">
        <input type="hidden" name="producto_id" value="<?= $producto_id ?>">
        <input type="hidden" name="agricultor_id" value="<?= $producto['agricultor_id'] ?>">
        
        <div class="mb-3">
            <label>Calificación del Producto (1-5 estrellas)</label>
            <div class="stars">
                <input type="radio" name="calificacion_producto" value="5" id="p5" required>
                <label for="p5">★</label>
                <input type="radio" name="calificacion_producto" value="4" id="p4">
                <label for="p4">★</label>
                <input type="radio" name="calificacion_producto" value="3" id="p3">
                <label for="p3">★</label>
                <input type="radio" name="calificacion_producto" value="2" id="p2">
                <label for="p2">★</label>
                <input type="radio" name="calificacion_producto" value="1" id="p1">
                <label for="p1">★</label>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Calificación del Agricultor (1-5 estrellas)</label>
            <div class="stars">
                <input type="radio" name="calificacion_agricultor" value="5" id="a5" required>
                <label for="a5">★</label>
                <input type="radio" name="calificacion_agricultor" value="4" id="a4">
                <label for="a4">★</label>
                <input type="radio" name="calificacion_agricultor" value="3" id="a3">
                <label for="a3">★</label>
                <input type="radio" name="calificacion_agricultor" value="2" id="a2">
                <label for="a2">★</label>
                <input type="radio" name="calificacion_agricultor" value="1" id="a1">
                <label for="a1">★</label>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Comentario</label>
            <textarea name="comentario" class="form-control" rows="4"></textarea>
        </div>
        
        <button class="btn btn-success">Enviar Valoración</button>
        <a href="../productos/ver.php?id=<?= $producto_id ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
