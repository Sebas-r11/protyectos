<?php
require_once("../config/db.php");

// Consulta lista de maquinaria
$sql = "SELECT * FROM maquinaria ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

        <h1 class="mt-4">Listado de Maquinaria</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Total Maquinaria</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Registrada</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Mantenimientos</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Totales</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Consumo Combustible</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Litros</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Operadores</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Asignados</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Crear maquinaria</a>
            <a href="index.php" class="btn btn-info">Ver maquinaria</a>
        </div>
        <table class="table table-bordered">
                <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>Año</th>
                        <th>N° Serie</th>
                        <th>Horas Uso</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                </tr>
                <?php
                if ($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                                echo '<tr>';
                                echo '<td>' . htmlentities($row['id']) . '</td>';
                                echo '<td>' . htmlentities($row['tipo']) . '</td>';
                                echo '<td>' . htmlentities($row['marca']) . '</td>';
                                echo '<td>' . htmlentities($row['modelo']) . '</td>';
                                echo '<td>' . htmlentities($row['ano']) . '</td>';
                                echo '<td>' . htmlentities($row['numero_serie']) . '</td>';
                                echo '<td>' . htmlentities($row['horas_uso']) . '</td>';
                                echo '<td>' . htmlentities($row['estado']) . '</td>';
                                echo '<td>';
                                echo '<a href="ver.php?id=' . $row['id'] . '" class="btn btn-info btn-sm">Ver</a> ';
                                echo '<a href="editar.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Editar</a> ';
                                echo '<a href="eliminar.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Eliminar maquinaria?\');">Eliminar</a> ';
                                echo '<a href="../mantenimientos/index.php?maquinaria_id=' . $row['id'] . '" class="btn btn-warning btn-sm">Mantenimientos</a> ';
                                echo '<a href="../combustible/index.php?maquinaria_id=' . $row['id'] . '" class="btn btn-dark btn-sm">Combustible</a>';
                                echo '</td>';
                                echo '</tr>';
                        }
                } else {
                        echo "<tr><td colspan='9'>No hay maquinaria registrada.</td></tr>";
                }
                $conn->close();
                ?>
        </table>
</body>
</html>