<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$registro = $conn->query("SELECT * FROM historial_veterinario WHERE id=$id")->fetch_assoc();
$animales = $conn->query("SELECT id, arete, especie FROM animales WHERE activo=1 ORDER BY arete");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal_id = $_POST['animal_id'];
    $tipo = $_POST['tipo'];
    $producto = $_POST['producto'];
    $dosis = $_POST['dosis'];
    $fecha = $_POST['fecha'];
    $veterinario = $_POST['veterinario'];
    $observaciones = $_POST['observaciones'];
    
    $conn->query("UPDATE historial_veterinario SET animal_id=$animal_id, tipo='$tipo', producto='$producto', dosis='$dosis', fecha='$fecha', veterinario='$veterinario', observaciones='$observaciones' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Tratamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Tratamiento/Vacuna</h2>
    
    <form method="POST">
        <div class="mb-3">
            <label>Animal *</label>
            <select name="animal_id" class="form-control" required>
                <?php while($a = $animales->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>" <?= $a['id']==$registro['animal_id'] ? 'selected' : '' ?>><?= $a['arete'] ?> - <?= $a['especie'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipo *</label>
                <select name="tipo" class="form-control" required>
                    <option value="Vacuna" <?= $registro['tipo']=='Vacuna' ? 'selected' : '' ?>>Vacuna</option>
                    <option value="Desparasitación" <?= $registro['tipo']=='Desparasitación' ? 'selected' : '' ?>>Desparasitación</option>
                    <option value="Tratamiento" <?= $registro['tipo']=='Tratamiento' ? 'selected' : '' ?>>Tratamiento</option>
                    <option value="Cirugía" <?= $registro['tipo']=='Cirugía' ? 'selected' : '' ?>>Cirugía</option>
                    <option value="Revisión" <?= $registro['tipo']=='Revisión' ? 'selected' : '' ?>>Revisión</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha *</label>
                <input type="date" name="fecha" class="form-control" value="<?= $registro['fecha'] ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Producto *</label>
                <input type="text" name="producto" class="form-control" value="<?= $registro['producto'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Dosis *</label>
                <input type="text" name="dosis" class="form-control" value="<?= $registro['dosis'] ?>" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Veterinario *</label>
            <input type="text" name="veterinario" class="form-control" value="<?= $registro['veterinario'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"><?= $registro['observaciones'] ?></textarea>
        </div>
        
        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
