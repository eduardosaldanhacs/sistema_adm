<?php
// Verifica sessão
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    //exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = strtoupper(trim($_POST['nome']));
    $usuario = trim($_POST['usuario']);
    $senha = trim($_POST['senha']);
    $tipo = $_POST['tipo'];

    if (empty($nome) || empty($usuario) || empty($senha) || empty($tipo)) {
        echo "<script>alert('Todos os campos são obrigatórios!');</script>";
    } else {
        // Verifica se o usuário já existe
       $check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $check->bind_param("s", $usuario);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "<script>alert('Usuário já cadastrado! Escolha outro nome de usuário.');</script>";
        } else {


            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO usuarios (nome, usuario, senha, tipo) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nome, $usuario, $senha_hash, $tipo);

            if ($stmt->execute()) {
                echo "<script>alert('Usuário cadastrado com sucesso!'); window.location='cadastro_usuario';</script>";
                exit;
            } else {
                echo "<script>alert('Erro ao cadastrar usuário!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    
    <style>
    .menu-item {
    margin: 0 15px;
    text-align: center;
    color: black;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
}

.menu-item:hover {
    opacity: 0.7;
}


        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background:rgb(251, 250, 250);
        }

        .menu {
            display: flex;
            justify-content: center;
            background-color:rgb(248, 245, 245);
            padding: 10px;
        }

        .menu-item {
            margin: 0 15px;
            text-align: center;
            color: black;
            font-size: 14px;
            cursor: pointer;
        }

        .menu-item img {
            width: 40px;
            height: 40px;
            display: block;
            margin: 0 auto 5px auto;
        }

        .menu-item:hover {
            opacity: 0.7;
        }


        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Cadastro de Novo Usuário</h2>
    <form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" required style="text-transform: uppercase;">

    <label>Usuário:</label>
    <input type="text" name="usuario" value="" autocomplete="off" required>

    <label>Senha:</label>
    <input type="password" name="senha" value="" autocomplete="new-password" required>

    <label>Tipo de Acesso:</label>
    <select name="tipo" required>
        <option value="">Selecione</option>
        <? $query = "SELECT * FROM tipos_usuarios"; 
        $result = mysqli_query($conn, $query);
        while ($dados = mysqli_fetch_array($result)) { ?>
            <option value="<?= $dados['nome']?>"><?= $dados['nome'] ?></option>;
       <? }
        ?>
    </select>

    <button type="submit">Cadastrar</button>
</form>

</body>
</html>
