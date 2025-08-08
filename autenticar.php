<?php
session_start();
require_once('includes/connect.php');

$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';


// Consulta no banco
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $usuario_db = $result->fetch_assoc();

    if (password_verify($senha, $usuario_db['senha'])) {
        $_SESSION['usuario'] = $usuario;
        $_SESSION['nome'] = $usuario_db['nome'];
        $buscar_permissao = $conn->prepare("SELECT paginas FROM tipos_usuarios WHERE nome = ?");
        $buscar_permissao->bind_param("s", $usuario_db['tipo']); // ou "i" se tipo for número
        $buscar_permissao->execute();
        $permissao = $buscar_permissao->get_result()->fetch_assoc();
        $_SESSION['paginas'] = $permissao['paginas'];
        header("Location: index");
        exit;
    }
} 

    alert("Usuário ou senha incorretos!", "login");
    exit;
