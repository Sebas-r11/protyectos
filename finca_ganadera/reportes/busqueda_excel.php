<?php
require_once("../config/db.php");

$where = "WHERE activo=1";

// Aplicar mismos filtros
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

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="busqueda_avanzada.xls"');

echo "<table border='1'>";
echo "<tr><th>Arete</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Fecha Nacimiento</th><th>Peso (kg)</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['arete']."</td>";
    echo "<td>".$row['especie']."</td>";
    echo "<td>".$row['raza']."</td>";
    echo "<td>".$row['sexo']."</td>";
    echo "<td>".date('d/m/Y', strtotime($row['fecha_nacimiento']))."</td>";
    echo "<td>".$row['peso_actual']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
