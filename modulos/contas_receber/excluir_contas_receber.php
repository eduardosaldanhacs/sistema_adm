<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;

    if (!$id) {
        alert("ID inválido.", "contas_receber");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM vendas WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    alert("Conta excluida com sucesso!", "contas_receber");
    header("Location: contas_receber");
    exit;
} else {
    echo "Requisição inválida.";
}
