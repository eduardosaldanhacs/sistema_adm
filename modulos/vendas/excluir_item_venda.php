<?php
require '../../includes/connect.php'; // ajuste seu path

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("DELETE FROM itens_venda WHERE produto_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "Item removido com sucesso.";
    } else {
        echo "Erro ao remover item.";
    }
    $stmt->close();
} else {
    echo "ID não informado.";
}
?>
