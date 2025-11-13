<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

// Consulta lista de datos climáticos
$sql = "SELECT * FROM datos_climaticos ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Datos Climáticos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
        <h1 class="mt-4">Listado de Datos Climáticos</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Total Registros</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $result->num_rows ?></h4>
                        <p class="card-text">Datos climáticos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Temperatura</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Promedio</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Humedad</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Promedio</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Viento</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Promedio</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Crear registro</a>
            <a href="index.php" class="btn btn-info">Ver registros</a>
            <a href="../reportes/clima_pdf.php" class="btn btn-danger" target="_blank">Exportar PDF</a>
            <a href="../reportes/clima_csv.php" class="btn btn-secondary">Exportar CSV</a>
            <a href="../index.php" class="btn btn-dark">Volver al dashboard</a>
        </div>
        <table class="table table-bordered">
                <thead>
                <tr>
                        <th>ID</th>
                        <th>Ciudad</th>
                        <th>Temperatura</th>
                        <th>Humedad</th>
                        <th>Viento</th>
                        <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if ($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                                echo '<tr>';
                                echo '<td>' . htmlentities($row['id']) . '</td>';
                                echo '<td>' . htmlentities($row['ciudad']) . '</td>';
                                echo '<td>' . htmlentities($row['temperatura']) . '</td>';
                                echo '<td>' . htmlentities($row['humedad']) . '</td>';
                                echo '<td>' . htmlentities($row['viento']) . '</td>';
                                echo '<td>';
                                echo '<a href="ver.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">Ver</a> ';
                                echo '<a href="editar.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Editar</a> ';
                                echo '<a href="eliminar.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Eliminar registro?\');">Eliminar</a>';
                                echo '</td>';
                                echo '</tr>';
                        }
                } else {
                        echo "<tr><td colspan='6'>No hay datos climáticos registrados.</td></tr>";
                }
                $conn->close();
                ?>
                </tbody>
        </table>
</body>
</html>
