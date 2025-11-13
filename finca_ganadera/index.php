<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
require_once("config/db.php");

// Estadísticas
$total_animales = $conn->query("SELECT COUNT(*) as total FROM animales WHERE activo=1")->fetch_assoc()['total'];
$nacimientos_mes = $conn->query("SELECT COUNT(*) as total FROM animales WHERE MONTH(fecha_nacimiento)=MONTH(CURRENT_DATE) AND YEAR(fecha_nacimiento)=YEAR(CURRENT_DATE)")->fetch_assoc()['total'];
$partos_proximos = $conn->query("SELECT COUNT(*) as total FROM eventos_reproductivos WHERE fecha_parto_estimada BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY)")->fetch_assoc()['total'];
$tratamientos_hoy = $conn->query("SELECT COUNT(*) as total FROM historial_veterinario WHERE fecha=CURRENT_DATE")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Finca Ganadera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">🐄 Finca Ganadera</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-white me-3"><?= $_SESSION['usuario_nombre'] ?> (<?= $_SESSION['usuario_tipo'] ?>)</span>
                <a href="logout.php" class="btn btn-light btn-sm">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Dashboard</h2>
        
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h3><?= $total_animales ?></h3>
                        <p>Animales Activos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?= $nacimientos_mes ?></h3>
                        <p>Nacimientos Este Mes</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h3><?= $partos_proximos ?></h3>
                        <p>Partos Próximos (30 días)</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?= $tratamientos_hoy ?></h3>
                        <p>Tratamientos Hoy</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <h4>Módulos del Sistema</h4>
                <div class="list-group">
                    <a href="animales/index.php" class="list-group-item list-group-item-action">
                        <h5>🐄 Gestión de Animales</h5>
                        <p class="mb-0">Registrar, editar, consultar y buscar animales por arete/especie/raza</p>
                    </a>
                    <a href="veterinario/index.php" class="list-group-item list-group-item-action">
                        <h5>💉 Historial Veterinario</h5>
                        <p class="mb-0">Tratamientos, vacunas, alertas de vacunaciones pendientes</p>
                    </a>
                    <a href="reproductivo/index.php" class="list-group-item list-group-item-action">
                        <h5>🍼 Control Reproductivo</h5>
                        <p class="mb-0">Eventos reproductivos, cálculo de partos, alertas</p>
                    </a>
                    <a href="transacciones/index.php" class="list-group-item list-group-item-action">
                        <h5>💰 Ventas y Compras</h5>
                        <p class="mb-0">Registrar compras y ventas de animales</p>
                    </a>
                    <a href="reportes/busqueda.php" class="list-group-item list-group-item-action">
                        <h5>📊 Búsqueda Avanzada</h5>
                        <p class="mb-0">Filtros por especie, sexo, edad - Exportar a Excel</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
