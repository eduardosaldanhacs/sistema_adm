<?php
require ('../../includes/connect.php');

// Define cabeçalhos para download do Excel


header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=produtos_" . date("Y-m-d_H-i-s") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF"; // BOM para UTF-8


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=produtos_" . date("Y-m-d_H-i-s") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Consulta os produtos
$sql = "SELECT nome, tipo, valor FROM produtos ORDER BY nome ASC";
$result = $conn->query($sql);

echo "<table border='1'>";
echo "<tr>
        <th>Nome</th><th>Tipo</th><th>Valor</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['nome']}</td>
        <td>{$row['tipo']}</td>
        <td>" . number_format($row['valor'], 2, ',', '.') . "</td>
    </tr>";
}
echo "</table>";
?>


