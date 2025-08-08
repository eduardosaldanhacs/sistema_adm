<?php
require '../../includes/connect.php'; // ajuste conforme necessário

if (isset($_POST['id'], $_POST['valor'])) {
    $id = intval($_POST['id']);
    $valor = floatval($_POST['valor']); // já vem como 1234.56

    $stmt = $conn->prepare("UPDATE itens_venda SET desconto = ? WHERE id = ?");
    $stmt->bind_param("di", $valor, $id);

    if ($stmt->execute()) {
        echo "OK";
    } else {
        http_response_code(500);
        echo "Erro ao atualizar.";
    }
} else {
    http_response_code(400);
    echo "Dados incompletos.";
}
