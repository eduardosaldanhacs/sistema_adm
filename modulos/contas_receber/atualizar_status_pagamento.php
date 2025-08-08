<?php
require_once("../../includes/connect.php");

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['id'], $data['status'], $data['tipo_pagamento'])) {
    echo json_encode(['success' => false, 'message' => 'Dados incompletos']);
    exit;
}

$id = $data['id'];
$novo_status = $data['status'];
$tipo_pagamento = $data['tipo_pagamento'];

// Buscar status e valor atual da venda
$sqlSelect = "SELECT status, valor FROM vendas WHERE id = ?";
$stmtSelect = $conn->prepare($sqlSelect);
$stmtSelect->bind_param("i", $id);
$stmtSelect->execute();
$result = $stmtSelect->get_result();
$venda = $result->fetch_assoc();

if (!$venda) {
    echo json_encode(['success' => false, 'message' => 'Venda não encontrada']);
    exit;
}

$status_antigo = $venda['status'];
$valor = $venda['valor'];

// Atualizar status e tipo de pagamento
$sqlUpdate = "UPDATE vendas SET status = ?, tipo_pagamento = ? WHERE id = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("ssi", $novo_status, $tipo_pagamento, $id);

if ($stmtUpdate->execute()) {
    echo json_encode([
        'success' => true,
        'valor' => $valor,
        'status_antigo' => $status_antigo,
        'status_novo' => $novo_status
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar']);
}
?>
