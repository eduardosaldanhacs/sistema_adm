<?php
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    alert("Usuário excluido com sucesso!", "usuarios");
    exit;
}
alert("Erro ao excluir o usuário!", "usuarios");
exit;
