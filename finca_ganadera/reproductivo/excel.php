<?php
require_once("../config/db.php");
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="eventos_reproductivos.xls"');

$result = $conn->query("SELECT e.*, a.arete, a.especie FROM eventos_reproductivos e JOIN animales a ON e.animal_id=a.id ORDER BY e.fecha_evento DESC");

echo "<table border='1'>";
echo "<tr><th>Fecha Evento</th><th>Arete</th><th>Especie</th><th>Tipo Evento</th><th>Fecha Parto Estimada</th><th>Observaciones</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".date('d/m/Y', strtotime($row['fecha_evento']))."</td>";
    echo "<td>".$row['arete']."</td>";
    echo "<td>".$row['especie']."</td>";
    echo "<td>".$row['tipo_evento']."</td>";
    echo "<td>".($row['fecha_parto_estimada'] ? date('d/m/Y', strtotime($row['fecha_parto_estimada'])) : '-')."</td>";
    echo "<td>".$row['observaciones']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
