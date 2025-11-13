<?php
require_once("../config/db.php");
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-4">Usuarios</h1>
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="card text-bg-success mb-3">
          <div class="card-header">Usuarios Registrados</div>
          <div class="card-body">
            <h4 class="card-title">--</h4>
            <p class="card-text">Totales</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-bg-info mb-3">
          <div class="card-header">Administradores</div>
          <div class="card-body">
            <h4 class="card-title">--</h4>
            <p class="card-text">Con rol admin</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-bg-warning mb-3">
          <div class="card-header">Usuarios Pendientes</div>
          <div class="card-body">
            <h4 class="card-title">--</h4>
            <p class="card-text">Por activar</p>
          </div>
        </div>
      </div>
    </div>
    <div class="mb-3">
      <a href="registro.php" class="btn btn-success">Registrar usuario</a>
      <a href="index.php" class="btn btn-info">Ver usuarios</a>
    </div>
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlentities($row['id']) ?></td>
            <td><?= htmlentities($row['nombre']) ?></td>
            <td><?= htmlentities($row['email']) ?></td>
            <td><?= htmlentities($row['rol']) ?></td>
            <td>
                <a href="editar.php?id=<?= $row['id']?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="eliminar.php?id=<?= $row['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar usuario?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php $conn->close(); ?>
</body>
</html>
