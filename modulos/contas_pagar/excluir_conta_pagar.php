<?php
$id = $_POST['id'] ?? null;

if (!$id) {
    echo "ID da conta não fornecido.";
    exit;
}

// Excluir conta
$stmt = $conn->prepare("DELETE FROM contas_pagar WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Conta excluída com sucesso!');window.location='contas_pagar';</script>";
} else {
    echo "Erro ao excluir: " . $stmt->error;
}
?>
