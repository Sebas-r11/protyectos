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
    $nombre = $_POST['nombre_tercero'];
    $documento = $_POST['documento'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $precio = $_POST['precio'];
    $metodo = $_POST['metodo_pago'];
    $fecha = $_POST['fecha_transaccion'];
    $obs = $_POST['observaciones'];
    
    $conn->query("INSERT INTO transacciones (animal_id, tipo, nombre_tercero, documento, telefono, direccion, precio, metodo_pago, fecha_transaccion, observaciones) VALUES ($animal_id, '$tipo', '$nombre', '$documento', '$telefono', '$direccion', $precio, '$metodo', '$fecha', '$obs')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nueva Transacción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Registrar Compra/Venta</h2>
    
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Animal *</label>
                <select name="animal_id" class="form-control" required>
                    <option value="">Seleccionar</option>
                    <?php while($a = $animales->fetch_assoc()): ?>
                    <option value="<?= $a['id'] ?>"><?= $a['arete'] ?> - <?= $a['especie'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Tipo *</label>
                <select name="tipo" class="form-control" required>
                    <option value="Compra">Compra</option>
                    <option value="Venta">Venta</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Fecha *</label>
                <input type="date" name="fecha_transaccion" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>
        
        <h5 class="mt-3">Datos del Comprador/Vendedor</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nombre *</label>
                <input type="text" name="nombre_tercero" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Documento *</label>
                <input type="text" name="documento" class="form-control" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Dirección</label>
                <input type="text" name="direccion" class="form-control">
            </div>
        </div>
        
        <h5 class="mt-3">Detalles Económicos</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Precio *</label>
                <input type="number" step="0.01" name="precio" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Método de Pago *</label>
                <select name="metodo_pago" class="form-control" required>
                    <option value="Efectivo">Efectivo</option>
                    <option value="Transferencia">Transferencia</option>
                    <option value="Cheque">Cheque</option>
                    <option value="Crédito">Crédito</option>
                </select>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"></textarea>
        </div>
        
        <button class="btn btn-success">Guardar Transacción</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
