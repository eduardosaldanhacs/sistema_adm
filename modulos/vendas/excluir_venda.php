<?php


if (!isset($_POST['id'])) {
    echo "ID da venda não informado.";
    exit;
}

$id = intval($_POST['id']);

// Verifica se a venda existe
$sql = "SELECT id FROM vendas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Venda não encontrada.";
    exit;
}

// Executa a exclusão
$sqlDelete = "DELETE FROM vendas WHERE id = ?";
$stmtDelete = $conn->prepare($sqlDelete);
$stmtDelete->bind_param("i", $id);

if ($stmtDelete->execute()) {
    alert("Venda excluida com sucesso!", "listar_vendas");
    exit;
} else {
    alert("Erro ao excluir a venda!", "listar_vendas");
}
?>


