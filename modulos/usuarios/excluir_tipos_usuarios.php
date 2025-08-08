<?php
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM tipos_usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo "<script>
    alert('Tipo de usuário excluido com sucesso!');
    window.location.href = 'listar_tipos_usuarios';
    </script>";
    exit;
}

header("Location: usuarios");
exit;
