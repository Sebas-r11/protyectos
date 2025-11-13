<?php
session_start();
require_once("../config/db.php");
$row = $conn->query("SELECT * FROM multimedia WHERE id=".$_GET['id'])->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Ver</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4">Detalle Multimedia</h2>
<p><b>ID:</b> <?= $row['id'] ?></p>
<p><b>Nombre:</b> <?= $row['nombre'] ?></p>
<p><b>Tipo:</b> <?= $row['tipo'] ?></p>
<p><b>URL:</b> <?= $row['url'] ?></p>
<a href="index.php" class="btn btn-secondary">Volver</a>
</body>
</html>
