<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Gestión de Maquinaria Agrícola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Maquinaria SENA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Mostrar menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="maquinaria/index.php">Maquinaria</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="reportes/mantenimientos_pendientes.php" target="_blank">Reporte Mantenimientos Pendientes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="reportes/costos_operativos.php" target="_blank">Reporte Costos Operativos</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<br>
<br>
<?php
require_once("config/db.php");

// Total de máquinas
$res1 = $conn->query("SELECT COUNT(*) AS total FROM maquinaria");
$total_maquinas = $res1->fetch_assoc()['total'];

// Total mantenimientos
$res2 = $conn->query("SELECT COUNT(*) AS total FROM mantenimientos");
$total_mant = $res2->fetch_assoc()['total'];

// Mantenimientos futuros/proximos
$res3 = $conn->query("SELECT COUNT(*) AS total FROM mantenimientos WHERE proxima_revision >= CURDATE()");
$total_mant_pend = $res3->fetch_assoc()['total'];

// Total de registros de combustible
$res4 = $conn->query("SELECT COUNT(*) AS total FROM combustible");
$total_comb = $res4->fetch_assoc()['total'];

// Total litros de combustible
$res5 = $conn->query("SELECT IFNULL(SUM(litros),0) AS total FROM combustible");
$total_litros = $res5->fetch_assoc()['total'];

// Cierre de conexión
$conn->close();
?>
<div class="row mb-4">
    <div class="col-md-2">
      <div class="card text-bg-success mb-3">
        <div class="card-header">Maquinaria</div>
        <div class="card-body">
          <h4 class="card-title"><?= $total_maquinas ?></h4>
          <p class="card-text">registradas</p>
        </div>
      </div>
    </div>
    <div class="col-md-2">
      <div class="card text-bg-primary mb-3">
        <div class="card-header">Mantenimientos</div>
        <div class="card-body">
          <h4 class="card-title"><?= $total_mant ?></h4>
          <p class="card-text">totales</p>
        </div>
      </div>
    </div>
    <div class="col-md-2">
      <div class="card text-bg-warning mb-3">
        <div class="card-header">Pendientes</div>
        <div class="card-body">
          <h4 class="card-title"><?= $total_mant_pend ?></h4>
          <p class="card-text">próximos</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-dark mb-3">
        <div class="card-header">Consumos</div>
        <div class="card-body">
          <h4 class="card-title"><?= $total_comb ?></h4>
          <p class="card-text">registros de combustible</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-info mb-3">
        <div class="card-header">Litros Totales</div>
        <div class="card-body">
          <h4 class="card-title"><?= number_format($total_litros,2) ?></h4>
          <p class="card-text">consumidos</p>
        </div>
      </div>
    </div>
</div>


<div class="container mt-4">
    <div class="jumbotron">
        <h1 class="display-4">Bienvenido</h1>
        <p class="lead">Sistema básico de gestión y reportes de maquinaria agrícola SENA</p>
        <hr>
        <p>Utiliza el menú superior para ingresar módulos o descargar reportes PDF.</p>
        <ul>
            <li><b>Maquinaria:</b> Cargar, editar y consultar máquinas agrícolas.</li>
            <li><b>CRUD modular</b> de mantenimientos y combustible desde cada máquina.</li>
            <li><b>Reportes PDF</b> de mantenimientos pendientes y costos operativos.</li>
        </ul>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>