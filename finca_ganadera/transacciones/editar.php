<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$transaccion = $conn->query("SELECT * FROM transacciones WHERE id=$id")->fetch_assoc();
$animales = $conn->query("SELECT id, arete, especie FROM animales ORDER BY arete");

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
    
    $conn->query("UPDATE transacciones SET animal_id=$animal_id, tipo='$tipo', nombre_tercero='$nombre', documento='$documento', telefono='$telefono', direccion='$direccion', precio=$precio, metodo_pago='$metodo', fecha_transaccion='$fecha', observaciones='$obs' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Transacción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Editar Transacción</h2>
    
    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Animal *</label>
                <select name="animal_id" class="form-control" required>
                    <?php while($a = $animales->fetch_assoc()): ?>
                    <option value="<?= $a['id'] ?>" <?= $a['id']==$transaccion['animal_id'] ? 'selected' : '' ?>><?= $a['arete'] ?> - <?= $a['especie'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Tipo *</label>
                <select name="tipo" class="form-control" required>
                    <option value="Compra" <?= $transaccion['tipo']=='Compra' ? 'selected' : '' ?>>Compra</option>
                    <option value="Venta" <?= $transaccion['tipo']=='Venta' ? 'selected' : '' ?>>Venta</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label>Fecha *</label>
                <input type="date" name="fecha_transaccion" class="form-control" value="<?= $transaccion['fecha_transaccion'] ?>" required>
            </div>
        </div>
        
        <h5 class="mt-3">Datos del Comprador/Vendedor</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Nombre *</label>
                <input type="text" name="nombre_tercero" class="form-control" value="<?= $transaccion['nombre_tercero'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Documento *</label>
                <input type="text" name="documento" class="form-control" value="<?= $transaccion['documento'] ?>" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Teléfono</label>
                <input type="text" name="telefono" class="form-control" value="<?= $transaccion['telefono'] ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label>Dirección</label>
                <input type="text" name="direccion" class="form-control" value="<?= $transaccion['direccion'] ?>">
            </div>
        </div>
        
        <h5 class="mt-3">Detalles Económicos</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Precio *</label>
                <input type="number" step="0.01" name="precio" class="form-control" value="<?= $transaccion['precio'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Método de Pago *</label>
                <select name="metodo_pago" class="form-control" required>
                    <option value="Efectivo" <?= $transaccion['metodo_pago']=='Efectivo' ? 'selected' : '' ?>>Efectivo</option>
                    <option value="Transferencia" <?= $transaccion['metodo_pago']=='Transferencia' ? 'selected' : '' ?>>Transferencia</option>
                    <option value="Cheque" <?= $transaccion['metodo_pago']=='Cheque' ? 'selected' : '' ?>>Cheque</option>
                    <option value="Crédito" <?= $transaccion['metodo_pago']=='Crédito' ? 'selected' : '' ?>>Crédito</option>
                </select>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"><?= $transaccion['observaciones'] ?></textarea>
        </div>
        
        <button class="btn btn-success">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
