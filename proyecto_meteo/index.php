<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistema Meteorológico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-info">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Sistema Meteorológico</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Mostrar menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="clima/index.php">Datos Climáticos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="alertas/index.php">Alertas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="calendario/index.php">Calendario</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="maquinaria/index.php">Maquinaria</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="combustible/index.php">Combustible</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="mantenimientos/index.php">Mantenimientos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Cerrar Sesión</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<br>
<div class="container">
<?php
require_once("config/db.php");

// Total datos climáticos
$res1 = $conn->query("SELECT COUNT(*) AS total FROM datos_climaticos");
$total_clima = $res1->fetch_assoc()['total'];

// Total alertas
$res2 = $conn->query("SELECT COUNT(*) AS total FROM alertas");
$total_alertas = $res2->fetch_assoc()['total'];

// Total eventos calendario
$res3 = $conn->query("SELECT COUNT(*) AS total FROM calendario");
$total_eventos = $res3->fetch_assoc()['total'];

// Total maquinaria
$res4 = $conn->query("SELECT COUNT(*) AS total FROM maquinaria");
$total_maquinaria = $res4->fetch_assoc()['total'];

$conn->close();
?>
        <h1 class="mt-4">Dashboard Meteorológico</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Datos Climáticos</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_clima ?></h4>
                        <p class="card-text">registrados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Alertas</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_alertas ?></h4>
                        <p class="card-text">activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Eventos</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_eventos ?></h4>
                        <p class="card-text">en calendario</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Maquinaria</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_maquinaria ?></h4>
                        <p class="card-text">registrada</p>
                    </div>
                </div>
            </div>
        </div>
</div>
</body>
</html>
