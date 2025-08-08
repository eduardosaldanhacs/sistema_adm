<?php
$id = $_POST['id'] ?? null;

if (!$id) {
    alert("ID não fornecido", "fluxo_caixa");
    exit;
}

$stmt = $conn->prepare("DELETE FROM fluxo_caixa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

alert("Fluxo excluido com sucesso!", "fluxo_caixa");
exit;
