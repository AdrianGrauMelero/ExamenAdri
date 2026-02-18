<?php
include 'config.php';

$result = $conn->query("SELECT * FROM coches");

echo "<h1>Listado de Coches - Examen</h1>";
echo "<table border='1'><tr><th>ID</th><th>Marca</th><th>Modelo</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr><td>" . $row['id'] . "</td><td>" . $row['marca'] . "</td><td>" . $row['modelo'] . "</td></tr>";
}
echo "</table>";
?>
