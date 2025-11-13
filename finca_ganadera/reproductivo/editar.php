<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$evento = $conn->query("SELECT * FROM eventos_reproductivos WHERE id=$id")->fetch_assoc();
$animales = $conn->query("SELECT id, arete, especie, sexo FROM animales WHERE activo=1 AND sexo='Hembra' ORDER BY arete");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal_id = $_POST['animal_id'];
    $tipo_evento = $_POST['tipo_evento'];
    $fecha_evento = $_POST['fecha_evento'];
    $observaciones = $_POST['observaciones'];
    
    // Recalcular fecha de parto
    $fecha_parto = null;
    if ($tipo_evento == 'Monta' || $tipo_evento == 'Inseminación') {
        $fecha = new DateTime($fecha_evento);
        $fecha->add(new DateInterval('P283D'));
        $fecha_parto = $fecha->format('Y-m-d');
    }
    
    $conn->query("UPDATE eventos_reproductivos SET animal_id=$animal_id, tipo_evento='$tipo_evento', fecha_evento='$fecha_evento', fecha_parto_estimada=".($fecha_parto ? "'$fecha_parto'" : "NULL").", observaciones='$observaciones' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Evento Reproductivo</h2>
    
    <form method="POST">
        <div class="mb-3">
            <label>Animal (Hembra) *</label>
            <select name="animal_id" class="form-control" required>
                <?php while($a = $animales->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>" <?= $a['id']==$evento['animal_id'] ? 'selected' : '' ?>><?= $a['arete'] ?> - <?= $a['especie'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipo de Evento *</label>
                <select name="tipo_evento" class="form-control" required>
                    <option value="Celo" <?= $evento['tipo_evento']=='Celo' ? 'selected' : '' ?>>Celo</option>
                    <option value="Monta" <?= $evento['tipo_evento']=='Monta' ? 'selected' : '' ?>>Monta</option>
                    <option value="Inseminación" <?= $evento['tipo_evento']=='Inseminación' ? 'selected' : '' ?>>Inseminación</option>
                    <option value="Parto" <?= $evento['tipo_evento']=='Parto' ? 'selected' : '' ?>>Parto</option>
                    <option value="Aborto" <?= $evento['tipo_evento']=='Aborto' ? 'selected' : '' ?>>Aborto</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha del Evento *</label>
                <input type="date" name="fecha_evento" class="form-control" value="<?= $evento['fecha_evento'] ?>" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"><?= $evento['observaciones'] ?></textarea>
        </div>
        
        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
