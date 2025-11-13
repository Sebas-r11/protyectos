<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$animales = $conn->query("SELECT id, arete, especie FROM animales WHERE activo=1 ORDER BY arete");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal_id = $_POST['animal_id'];
    $tipo = $_POST['tipo'];
    $producto = $_POST['producto'];
    $dosis = $_POST['dosis'];
    $fecha = $_POST['fecha'];
    $veterinario = $_POST['veterinario'];
    $observaciones = $_POST['observaciones'];
    
    $conn->query("INSERT INTO historial_veterinario (animal_id, tipo, producto, dosis, fecha, veterinario, observaciones) VALUES ($animal_id, '$tipo', '$producto', '$dosis', '$fecha', '$veterinario', '$observaciones')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Tratamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Registrar Tratamiento/Vacuna</h2>
    
    <form method="POST">
        <div class="mb-3">
            <label>Animal *</label>
            <select name="animal_id" class="form-control" required>
                <option value="">Seleccionar</option>
                <?php while($a = $animales->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>"><?= $a['arete'] ?> - <?= $a['especie'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipo *</label>
                <select name="tipo" class="form-control" required>
                    <option value="Vacuna">Vacuna</option>
                    <option value="Desparasitación">Desparasitación</option>
                    <option value="Tratamiento">Tratamiento</option>
                    <option value="Cirugía">Cirugía</option>
                    <option value="Revisión">Revisión</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha *</label>
                <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Producto *</label>
                <input type="text" name="producto" class="form-control" placeholder="Nombre del medicamento/vacuna" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Dosis *</label>
                <input type="text" name="dosis" class="form-control" placeholder="Ej: 5ml, 2 tabletas" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Veterinario *</label>
            <input type="text" name="veterinario" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"></textarea>
        </div>
        
        <button class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
