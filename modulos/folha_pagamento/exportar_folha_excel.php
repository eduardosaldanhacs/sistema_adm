<?php
require_once ('../../includes/connect.php');

// Recebe os filtros via GET
$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';
$nome = $_GET['nome'] ?? '';
$status = $_GET['status'] ?? '';

// Monta a query com base nos filtros
$sql = "SELECT * FROM folha_pagamento WHERE 1=1";

if (!empty($data_inicio) && !empty($data_fim)) {
    $sql .= " AND data_cadastro BETWEEN '$data_inicio' AND '$data_fim'";
}
if (!empty($nome)) {
    $nome = $conn->real_escape_string($nome);
    $sql .= " AND nome_funcionario LIKE '%$nome%'";
}
if (!empty($status)) {
    $sql .= " AND status = '$status'";
}

$sql .= " ORDER BY data_cadastro DESC";
$result = $conn->query($sql);

// Define cabeçalhos para forçar download do Excel
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=folha_pagamento_" . date("Y-m-d_H-i-s") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF"; // BOM para UTF-8

// Gera a tabela
echo "<table border='1'>";
echo "<tr>
        <th>Data</th>
        <th>Funcionário</th>
        <th>CPF</th>
        <th>Função</th>
        <th>Salário</th>
        <th>Status</th>
      </tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . date("d/m/Y", strtotime($row['data_cadastro'])) . "</td>";
    echo "<td>" . htmlspecialchars($row['nome_funcionario']) . "</td>";
    echo "<td>" . htmlspecialchars($row['cpf']) . "</td>";
    echo "<td>" . htmlspecialchars($row['funcao']) . "</td>";
    echo "<td>R$ " . number_format($row['salario'], 2, ',', '.') . "</td>";
    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
    echo "</tr>";
}

echo "</table>";
exit;
?>
