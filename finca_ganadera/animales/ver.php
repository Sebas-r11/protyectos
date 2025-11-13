<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$animal = $conn->query("SELECT * FROM animales WHERE id=$id")->fetch_assoc();

// Calcular edad
$fecha_nac = new DateTime($animal['fecha_nacimiento']);
$hoy = new DateTime();
$edad = $hoy->diff($fecha_nac);
$edad_texto = $edad->y . " años, " . $edad->m . " meses";

// Historial veterinario
$veterinario = $conn->query("SELECT * FROM historial_veterinario WHERE animal_id=$id ORDER BY fecha DESC LIMIT 5");

// Eventos reproductivos
$reproductivo = $conn->query("SELECT * FROM eventos_reproductivos WHERE animal_id=$id ORDER BY fecha_evento DESC LIMIT 5");

// Transacciones
$transacciones = $conn->query("SELECT * FROM transacciones WHERE animal_id=$id ORDER BY fecha_transaccion DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle Animal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Ficha del Animal: <?= $animal['arete'] ?></h2>
    
    <div class="row">
        <div class="col-md-3">
            <?php if($animal['foto']): ?>
            <img src="<?= $animal['foto'] ?>" class="img-fluid rounded" style="max-height:200px">
            <?php else: ?>
            <div class="bg-secondary text-white p-5 text-center rounded">Sin foto</div>
            <?php endif; ?>
        </div>
        <div class="col-md-9">
            <table class="table">
                <tr><th>Arete:</th><td><b><?= $animal['arete'] ?></b></td></tr>
                <tr><th>Especie:</th><td><?= $animal['especie'] ?></td></tr>
                <tr><th>Raza:</th><td><?= $animal['raza'] ?></td></tr>
                <tr><th>Sexo:</th><td><?= $animal['sexo'] ?></td></tr>
                <tr><th>Fecha Nacimiento:</th><td><?= date('d/m/Y', strtotime($animal['fecha_nacimiento'])) ?></td></tr>
                <tr><th>Edad:</th><td><?= $edad_texto ?></td></tr>
                <tr><th>Peso Actual:</th><td><?= $animal['peso_actual'] ?> kg</td></tr>
                <tr><th>Estado:</th><td><?= $animal['activo'] ? 'Activo' : 'Inactivo' ?></td></tr>
            </table>
        </div>
    </div>
    
    <hr>
    
    <h4>Historial Veterinario Reciente</h4>
    <table class="table table-sm">
        <tr><th>Fecha</th><th>Tipo</th><th>Producto</th><th>Dosis</th><th>Veterinario</th></tr>
        <?php while($v = $veterinario->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($v['fecha'])) ?></td>
            <td><?= $v['tipo'] ?></td>
            <td><?= $v['producto'] ?></td>
            <td><?= $v['dosis'] ?></td>
            <td><?= $v['veterinario'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <h4>Eventos Reproductivos Recientes</h4>
    <table class="table table-sm">
        <tr><th>Fecha</th><th>Tipo Evento</th><th>Fecha Parto Estimada</th><th>Observaciones</th></tr>
        <?php while($r = $reproductivo->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($r['fecha_evento'])) ?></td>
            <td><?= $r['tipo_evento'] ?></td>
            <td><?= $r['fecha_parto_estimada'] ? date('d/m/Y', strtotime($r['fecha_parto_estimada'])) : '-' ?></td>
            <td><?= substr($r['observaciones'], 0, 50) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <h4>Transacciones</h4>
    <table class="table table-sm">
        <tr><th>Fecha</th><th>Tipo</th><th>Tercero</th><th>Precio</th></tr>
        <?php while($t = $transacciones->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($t['fecha_transaccion'])) ?></td>
            <td><span class="badge bg-<?= $t['tipo']=='Compra' ? 'success' : 'danger' ?>"><?= $t['tipo'] ?></span></td>
            <td><?= $t['nombre_tercero'] ?></td>
            <td>$<?= number_format($t['precio'], 2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="index.php" class="btn btn-dark">Volver</a>
    <a href="editar.php?id=<?= $id ?>" class="btn btn-primary">Editar Animal</a>
</body>
</html>
