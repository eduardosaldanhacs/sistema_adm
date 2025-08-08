<?php
require_once ('../../includes/connect.php');

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=fluxo_caixa.xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF"; // BOM para UTF-8

$result = $conn->query("SELECT * FROM fluxo_caixa ORDER BY data DESC");

echo "<table border='1'>";
echo "<tr><th>Data</th><th>Tipo</th><th>Categoria</th><th>Valor</th><th>Descrição</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".date('d/m/Y', strtotime($row['data']))."</td>";
    echo "<td>".htmlspecialchars($row['tipo'])."</td>";
    echo "<td>".htmlspecialchars($row['origem'])."</td>";
    echo "<td>R$ ".number_format($row['valor'], 2, ',', '.')."</td>";
    echo "<td>".htmlspecialchars($row['descricao'])."</td>";
    echo "</tr>";
}
echo "</table>";
?>
