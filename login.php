<?php
session_start();
require_once("includes/connect.php");

$erro = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $usuario_db = $result->fetch_assoc();
        if (password_verify($senha, $usuario_db['senha'])) {
            // Exemplo dentro do login.php, após verificar usuário e senha:
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];
            $_SESSION['tipo'] = $usuario['tipo']; // ESSENCIAL
            
            $buscar_permissao = $conn->prepare("SELECT paginas FROM tipos_usuarios WHERE nome = ?");
            $buscar_permissao->bind_param("i", $usuario['tipo']);
            $buscar_permissao->execute();
            $permissao = $buscar_permissao->get_result()->fetch_assoc();
            $_SESSION['paginas'] = $permissao['permissao'];
            
            header("Location: index.php");
            exit;
        }
    }

    // Se chegou aqui, houve erro
    $_SESSION['erro_login'] = "Usuário ou senha inválidos!";
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Lavanderia</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 300px;
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 20px;
        }

        input[type="text"], input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            padding: 10px 20px;
            margin: 10px 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
        }

        .btn-login {
            background-color: #007bff;
        }

        .btn-clear {
            background-color: #6c757d;
        }
    </style>
</head>
<body>
    <div style="display: flex; flex-direction: column; align-items: center;">
        <div style="margin-bottom: 20px;">
            <img src="icons/logotipo.png" alt="Logo" style="width: 200px; display: block; margin: 0 auto;">
        </div>
        <div class="login-box">
            <h2>Login</h2>
        <?php if (!empty($_SESSION['erro_login'])): ?>
            <script>alert("<?= $_SESSION['erro_login'] ?>");</script>
            <?php unset($_SESSION['erro_login']); ?>
        <?php endif; ?>
        <form action="autenticar.php" method="post">
            <label>Usuário:</label>
            <input type="text" name="usuario" placeholder="Usuário" required><br><br>
        
            <label>Senha:</label>
            <input type="password" name="senha" placeholder="Senha" required><br><br>
        
            <button type="submit" class="btn btn-login">Enviar</button>
            <button type="reset" class="btn btn-clear">Limpar</button>
        </form>
    </div>
</body>
</html>