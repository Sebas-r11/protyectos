<?php
session_start();
require_once("../config/db.php");
$row = $conn->query("SELECT * FROM evaluaciones WHERE id=".$_GET['id'])->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Ver</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Detalle Evaluación</h2>
<p><b>ID:</b> <?= $row['id'] ?></p>
<p><b>Título:</b> <?= $row['titulo'] ?></p>
<p><b>Lección ID:</b> <?= $row['leccion_id'] ?></p>
<a href="index.php" class="btn btn-secondary">Volver</a>
</body>
</html>
