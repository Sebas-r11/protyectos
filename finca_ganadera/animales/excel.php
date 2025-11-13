<?php
require_once("../config/db.php");
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="animales.xls"');

$result = $conn->query("SELECT * FROM animales WHERE activo=1 ORDER BY id DESC");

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
