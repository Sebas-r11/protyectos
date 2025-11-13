<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$where = "WHERE activo=1";

// Filtros
if (isset($_GET['especie']) && $_GET['especie'] != '') {
    $where .= " AND especie='".$_GET['especie']."'";
}
if (isset($_GET['sexo']) && $_GET['sexo'] != '') {
    $where .= " AND sexo='".$_GET['sexo']."'";
}
if (isset($_GET['edad_min']) && $_GET['edad_min'] != '') {
    $fecha_max = date('Y-m-d', strtotime('-'.$_GET['edad_min'].' years'));
    $where .= " AND fecha_nacimiento <= '$fecha_max'";
}
if (isset($_GET['edad_max']) && $_GET['edad_max'] != '') {
    $fecha_min = date('Y-m-d', strtotime('-'.$_GET['edad_max'].' years'));
    $where .= " AND fecha_nacimiento >= '$fecha_min'";
}

$result = $conn->query("SELECT * FROM animales $where ORDER BY fecha_nacimiento DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Búsqueda Avanzada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">📊 Búsqueda Avanzada de Animales</h2>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5>Filtros de Búsqueda</h5>
            <form method="GET">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Especie</label>
                        <select name="especie" class="form-control">
                            <option value="">Todas</option>
                            <option value="Bovino" <?= isset($_GET['especie']) && $_GET['especie']=='Bovino' ? 'selected' : '' ?>>Bovino</option>
                            <option value="Porcino" <?= isset($_GET['especie']) && $_GET['especie']=='Porcino' ? 'selected' : '' ?>>Porcino</option>
                            <option value="Ovino" <?= isset($_GET['especie']) && $_GET['especie']=='Ovino' ? 'selected' : '' ?>>Ovino</option>
                            <option value="Caprino" <?= isset($_GET['especie']) && $_GET['especie']=='Caprino' ? 'selected' : '' ?>>Caprino</option>
                            <option value="Equino" <?= isset($_GET['especie']) && $_GET['especie']=='Equino' ? 'selected' : '' ?>>Equino</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Sexo</label>
                        <select name="sexo" class="form-control">
                            <option value="">Todos</option>
                            <option value="Macho" <?= isset($_GET['sexo']) && $_GET['sexo']=='Macho' ? 'selected' : '' ?>>Macho</option>
                            <option value="Hembra" <?= isset($_GET['sexo']) && $_GET['sexo']=='Hembra' ? 'selected' : '' ?>>Hembra</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Edad Mínima (años)</label>
                        <input type="number" name="edad_min" class="form-control" value="<?= $_GET['edad_min'] ?? '' ?>">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Edad Máxima (años)</label>
                        <input type="number" name="edad_max" class="form-control" value="<?= $_GET['edad_max'] ?? '' ?>">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary w-100">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="alert alert-info">
        <b>Resultados:</b> <?= $result->num_rows ?> animales encontrados
    </div>
    
    <table class="table table-striped">
        <tr>
            <th>Arete</th>
            <th>Especie</th>
            <th>Raza</th>
            <th>Sexo</th>
            <th>Fecha Nac.</th>
            <th>Edad</th>
            <th>Peso</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): 
            $fecha_nac = new DateTime($row['fecha_nacimiento']);
            $hoy = new DateTime();
            $edad = $hoy->diff($fecha_nac);
            $edad_texto = $edad->y . "a " . $edad->m . "m";
        ?>
        <tr>
            <td><a href="../animales/ver.php?id=<?= $row['id'] ?>"><b><?= $row['arete'] ?></b></a></td>
            <td><?= $row['especie'] ?></td>
            <td><?= $row['raza'] ?></td>
            <td><?= $row['sexo'] ?></td>
            <td><?= date('d/m/Y', strtotime($row['fecha_nacimiento'])) ?></td>
            <td><?= $edad_texto ?></td>
            <td><?= $row['peso_actual'] ?> kg</td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="busqueda.php" class="btn btn-secondary">Limpiar Filtros</a>
    <a href="busqueda_excel.php?<?= http_build_query($_GET) ?>" class="btn btn-success">Exportar a Excel</a>
</body>
</html>
