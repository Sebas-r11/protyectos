<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$buscar = $_GET['buscar'] ?? '';
$tipo = $_GET['tipo'] ?? 'cursos';

// Filtros
$categoria = $_GET['categoria'] ?? '';
$nivel = $_GET['nivel'] ?? '';
$depto = $_GET['depto'] ?? '';
$municipio = $_GET['municipio'] ?? '';
$tipo_agri = $_GET['tipo_agri'] ?? '';

$resultados = [];
if ($buscar != '' || $categoria != '' || $nivel != '' || $depto != '' || $municipio != '' || $tipo_agri != '') {
    if ($tipo == 'cursos') {
        $where = "WHERE 1=1";
        if ($buscar) $where .= " AND (titulo LIKE '%$buscar%' OR descripcion LIKE '%$buscar%')";
        if ($categoria) $where .= " AND categoria='$categoria'";
        if ($nivel) $where .= " AND nivel='$nivel'";
        
        $result = $conn->query("SELECT * FROM cursos $where ORDER BY id DESC LIMIT 50");
        while($row = $result->fetch_assoc()) {
            $resultados[] = $row;
        }
    } elseif ($tipo == 'usuarios') {
        $where = "WHERE 1=1";
        if ($buscar) $where .= " AND (nombre LIKE '%$buscar%' OR email LIKE '%$buscar%')";
        if ($depto) $where .= " AND departamento LIKE '%$depto%'";
        if ($municipio) $where .= " AND municipio LIKE '%$municipio%'";
        if ($tipo_agri) $where .= " AND tipo_agricultor='$tipo_agri'";
        
        $result = $conn->query("SELECT * FROM usuarios $where ORDER BY id DESC LIMIT 50");
        while($row = $result->fetch_assoc()) {
            $resultados[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Búsqueda Avanzada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">🔍 Búsqueda Avanzada</h2>
    
    <form method="GET" class="card p-4 mb-4">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Buscar en:</label>
                <select name="tipo" class="form-control" onchange="toggleFiltros(this.value)">
                    <option value="cursos" <?= $tipo=='cursos' ? 'selected' : '' ?>>Cursos</option>
                    <option value="usuarios" <?= $tipo=='usuarios' ? 'selected' : '' ?>>Usuarios/Agricultores</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Texto de búsqueda:</label>
                <input type="text" name="buscar" class="form-control" value="<?= $buscar ?>" placeholder="Escriba para buscar...">
            </div>
        </div>
        
        <div id="filtros_cursos" style="<?= $tipo=='cursos' ? '' : 'display:none' ?>">
            <h5>Filtros para Cursos</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Categoría:</label>
                    <select name="categoria" class="form-control">
                        <option value="">Todas</option>
                        <option value="agricultura" <?= $categoria=='agricultura' ? 'selected' : '' ?>>Agricultura</option>
                        <option value="ganadería" <?= $categoria=='ganadería' ? 'selected' : '' ?>>Ganadería</option>
                        <option value="riego" <?= $categoria=='riego' ? 'selected' : '' ?>>Riego</option>
                        <option value="mercadeo" <?= $categoria=='mercadeo' ? 'selected' : '' ?>>Mercadeo</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nivel:</label>
                    <select name="nivel" class="form-control">
                        <option value="">Todos</option>
                        <option value="básico" <?= $nivel=='básico' ? 'selected' : '' ?>>Básico</option>
                        <option value="intermedio" <?= $nivel=='intermedio' ? 'selected' : '' ?>>Intermedio</option>
                        <option value="avanzado" <?= $nivel=='avanzado' ? 'selected' : '' ?>>Avanzado</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div id="filtros_usuarios" style="<?= $tipo=='usuarios' ? '' : 'display:none' ?>">
            <h5>Filtros para Usuarios</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Departamento:</label>
                    <input type="text" name="depto" class="form-control" value="<?= $depto ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Municipio:</label>
                    <input type="text" name="municipio" class="form-control" value="<?= $municipio ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Tipo Agricultor:</label>
                    <select name="tipo_agri" class="form-control">
                        <option value="">Todos</option>
                        <option value="pequeño" <?= $tipo_agri=='pequeño' ? 'selected' : '' ?>>Pequeño</option>
                        <option value="mediano" <?= $tipo_agri=='mediano' ? 'selected' : '' ?>>Mediano</option>
                        <option value="grande" <?= $tipo_agri=='grande' ? 'selected' : '' ?>>Grande</option>
                    </select>
                </div>
            </div>
        </div>
        
        <button class="btn btn-primary">Buscar</button>
        <a href="index.php" class="btn btn-secondary">Limpiar</a>
    </form>
    
    <?php if (count($resultados) > 0): ?>
    <h4>Resultados (<?= count($resultados) ?>)</h4>
    
    <?php if ($tipo == 'cursos'): ?>
        <div class="row">
            <?php foreach($resultados as $curso): ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5><?= $curso['titulo'] ?></h5>
                        <p><?= substr($curso['descripcion'], 0, 100) ?>...</p>
                        <p>
                            <span class="badge bg-primary"><?= ucfirst($curso['categoria']) ?></span>
                            <span class="badge bg-secondary"><?= ucfirst($curso['nivel']) ?></span>
                            <span class="badge bg-success">$<?= number_format($curso['precio']) ?></span>
                        </p>
                        <a href="../cursos/ver.php?id=<?= $curso['id'] ?>" class="btn btn-info btn-sm">Ver Detalles</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <table class="table table-striped">
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Departamento</th>
                <th>Municipio</th>
                <th>Tipo</th>
                <th>Acciones</th>
            </tr>
            <?php foreach($resultados as $usuario): ?>
            <tr>
                <td><?= $usuario['nombre'] ?></td>
                <td><?= $usuario['email'] ?></td>
                <td><?= $usuario['departamento'] ?></td>
                <td><?= $usuario['municipio'] ?></td>
                <td><span class="badge bg-info"><?= ucfirst($usuario['tipo_agricultor']) ?></span></td>
                <td><a href="../usuarios/ver.php?id=<?= $usuario['id'] ?>" class="btn btn-info btn-sm">Ver</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    
    <?php elseif ($_SERVER['REQUEST_METHOD'] == 'GET' && ($buscar != '' || $categoria != '' || $nivel != '' || $depto != '' || $municipio != '' || $tipo_agri != '')): ?>
    <div class="alert alert-warning">No se encontraron resultados</div>
    <?php endif; ?>
    
    <a href="../index.php" class="btn btn-dark mt-3">Volver al Dashboard</a>
    
    <script>
    function toggleFiltros(tipo) {
        document.getElementById('filtros_cursos').style.display = tipo === 'cursos' ? 'block' : 'none';
        document.getElementById('filtros_usuarios').style.display = tipo === 'usuarios' ? 'block' : 'none';
    }
    </script>
</body>
</html>
