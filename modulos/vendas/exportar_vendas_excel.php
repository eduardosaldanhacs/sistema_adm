<?php
require_once('../../includes/connect.php');

// Cabeçalhos para forçar o download do Excel
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=vendas_" . date("Y-m-d_H-i-s") . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF"; // BOM para UTF-8
// Filtros (iguais aos da listagem)
$nome = $_GET['nome'] ?? '';
$produto = $_GET['produto'] ?? '';
$valor = $_GET['valor'] ?? '';
$data = $_GET['data'] ?? '';

$sql = "
    SELECT
	v.id,
	c.nome AS cliente,
	v.kg,
	v.quantidade,
	v.valor,
	v.tipo_pagamento,
	v.status,
	v.descricao,
	v.data_cadastro
FROM
	vendas v
	JOIN clientes c ON v.cliente_id = c.id
WHERE
	1 =1
";

$params = [];
$tipos = "";

if (!empty($nome)) {
    $sql .= " AND c.nome LIKE ?";
    $params[] = "%" . $nome . "%";
    $tipos .= "s";
}
if (!empty($produto)) {
    $sql .= " AND p.nome LIKE ?";
    $params[] = "%" . $produto . "%";
    $tipos .= "s";
}
if (!empty($valor)) {
    $sql .= " AND v.valor = ?";
    $params[] = (float) $valor;
    $tipos .= "d";
}
if (!empty($data)) {
    $sql .= " AND DATE(v.data_cadastro) = ?";
    $params[] = $data;
    $tipos .= "s";
}

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($tipos, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Cabeçalho da tabela
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Produto</th>
        <th>KG</th>
        <th>Quantidade</th>
        <th>Valor</th>
        <th>Descrição</th>
        <th>Data de Cadastro</th>
      </tr>";

// Dados da tabela
while ($row = $result->fetch_assoc()) {


    $buscar_produtos = $conn->prepare("SELECT p.nome, iv.kg, iv.quantidade, iv.valor 
                        FROM itens_venda iv 
                        INNER JOIN produtos p ON p.id = iv.produto_id 
                        WHERE iv.vendas_id = ?");
    $buscar_produtos->bind_param("i", $row['id']);
    $buscar_produtos->execute();
    $result_produtos = $buscar_produtos->get_result();
    $produtos = $result_produtos->fetch_all(MYSQLI_ASSOC);

    $nomes = $kgs = $quantidades = $valores = [];

    foreach ($produtos as $produto) {
        $nomes[] = htmlspecialchars($produto['nome']);
        $kgs[] = number_format($produto['kg'], 2, ',', '.');
        $quantidades[] = htmlspecialchars($produto['quantidade']);
        $valores[] = number_format($produto['valor'], 2, ',', '.');
    }

    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>" . htmlspecialchars($row['cliente']) . "</td>";


    echo "<td>" . implode('<br>', $nomes) . "</td>";
    echo "<td>" . implode('<br>', $kgs) . "</td>";
    echo "<td>" . implode('<br>', $quantidades) . "</td>";
    echo "<td>" . implode('<br>', array_map(fn($v) => 'R$ ' . $v, $valores)) . "</td>";

    echo "<td>" . htmlspecialchars($row['descricao']) . "</td>";
    echo "<td>" . date('d/m/Y H:i', strtotime($row['data_cadastro'])) . "</td>";
    echo "</tr>";
}

echo "</table>";
