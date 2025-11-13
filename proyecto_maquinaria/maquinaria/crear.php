<?php
require_once("../config/db.php");

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = intval($_POST['ano']);
    $numero_serie = $_POST['numero_serie'];
    $horas_uso = floatval($_POST['horas_uso']);
    $estado = $_POST['estado'];

    $stmt = $conn->prepare("INSERT INTO maquinaria (tipo, marca, modelo, ano, numero_serie, horas_uso, estado) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssisis', $tipo, $marca, $modelo, $ano, $numero_serie, $horas_uso, $estado);

    if($stmt->execute()){
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al guardar. Intente de nuevo.";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agregar Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-4">Agregar Maquinaria</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?php echo $mensaje; ?></div>
    <?php endif; ?>
    <form method="POST" class="mb-3">
        <div class="mb-2">
            <label>Tipo:</label>
            <input type="text" name="tipo" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Marca:</label>
            <input type="text" name="marca" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Modelo:</label>
            <input type="text" name="modelo" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Año:</label>
            <input type="number" name="ano" required class="form-control">
        </div>
        <div class="mb-2">
            <label>N° Serie:</label>
            <input type="text" name="numero_serie" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Horas Uso:</label>
            <input type="number" name="horas_uso" value="0" min="0" step="0.1" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Estado:</label>
            <input type="text" name="estado" required class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>