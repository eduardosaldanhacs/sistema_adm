<?php
include('../../includes/connect.php');

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=clientes_" . date("Y-m-d_H-i-s") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF"; // BOM para UTF-8

$result = $conn->query("SELECT * FROM clientes");

echo "<table border='1'>";
echo "<tr>
        <th>Nome</th><th>Status</th><th>Tipo</th><th>Documento</th>
        <th>Data Registro</th><th>Telefone</th><th>Email</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['nome']}</td>
        <td>{$row['status']}</td>
        <td>{$row['tipo_pessoa']}</td>
        <td>{$row['documento']}</td>
        <td>" . date('d/m/Y', strtotime($row['data_registro'])) . "</td>
        <td>{$row['telefone']}</td>
        <td>{$row['email']}</td>
    </tr>";
}
echo "</table>";
?>
