<?php
require_once("../config/db.php");
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="transacciones.xls"');

$result = $conn->query("SELECT t.*, a.arete, a.especie FROM transacciones t JOIN animales a ON t.animal_id=a.id ORDER BY t.fecha_transaccion DESC");

echo "<table border='1'>";
echo "<tr><th>Fecha</th><th>Tipo</th><th>Arete</th><th>Especie</th><th>Tercero</th><th>Documento</th><th>Teléfono</th><th>Precio</th><th>Método Pago</th><th>Observaciones</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".date('d/m/Y', strtotime($row['fecha_transaccion']))."</td>";
    echo "<td>".$row['tipo']."</td>";
    echo "<td>".$row['arete']."</td>";
    echo "<td>".$row['especie']."</td>";
    echo "<td>".$row['nombre_tercero']."</td>";
    echo "<td>".$row['documento']."</td>";
    echo "<td>".$row['telefono']."</td>";
    echo "<td>$".number_format($row['precio'], 2)."</td>";
    echo "<td>".$row['metodo_pago']."</td>";
    echo "<td>".$row['observaciones']."</td>";
    echo "</tr>";
}
echo "</table>";
?>
