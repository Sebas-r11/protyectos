<?php
require_once("../config/db.php");
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="historial_veterinario.xls"');

$result = $conn->query("SELECT h.*, a.arete, a.especie FROM historial_veterinario h JOIN animales a ON h.animal_id=a.id ORDER BY h.fecha DESC");

echo "<table border='1'>";
echo "<tr><th>Fecha</th><th>Arete</th><th>Especie</th><th>Tipo</th><th>Producto</th><th>Dosis</th><th>Veterinario</th><th>Observaciones</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".date('d/m/Y', strtotime($row['fecha']))."</td>";
    echo "<td>".$row['arete']."</td>";
    echo "<td>".$row['especie']."</td>";
    echo "<td>".$row['tipo']."</td>";
    echo "<td>".$row['producto']."</td>";
    echo "<td>".$row['dosis']."</td>";
    echo "<td>".$row['veterinario']."</td>";
    echo "<td>".$row['observaciones']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
