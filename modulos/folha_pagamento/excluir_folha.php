<?php
$id = $_POST['id'] ?? null;
if (!$id) {
    echo "ID inválido.";
    exit;
}

$stmt = $conn->prepare("DELETE FROM folha_pagamento WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Folha excluída com sucesso!'); window.location.href='listar_folha_pagamento';</script>";
} else {
    alert("Erro ao excluir a folha.", "listar_folha_pagamento");
}
?>
