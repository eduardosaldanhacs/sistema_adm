<?php
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = strtoupper(trim($_POST['nome']));

    $usuario_nome = $_POST['usuario'];
    $tipo = $_POST['tipo'];

    if (!empty($_POST['senha'])) {
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE usuarios SET nome=?, usuario=?, senha=?, tipo=? WHERE id=?");
        $update->bind_param("ssssi", $nome, $usuario_nome, $senha, $tipo, $id);
    } else {
        $update = $conn->prepare("UPDATE usuarios SET nome=?, usuario=?, tipo=? WHERE id=?");
        $update->bind_param("sssi", $nome, $usuario_nome, $tipo, $id);
    }
    $buscar_permissao = $conn->prepare("SELECT paginas FROM tipos_usuarios WHERE nome = ?");
    $buscar_permissao->bind_param("s", $tipo);
    $buscar_permissao->execute();
    $permissao = $buscar_permissao->get_result()->fetch_assoc();
    $_SESSION['paginas'] = $permissao['paginas'];
    if ($update->execute()) {
        alert("Usuário atualizado com sucesso!", "usuarios");
        exit;
    } else {
        alert("Erro ao atualizar usuário.", "usuarios");
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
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
            background: rgb(251, 250, 250);
        }

        .menu {
            display: flex;
            justify-content: center;
            background-color: rgb(248, 245, 245);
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
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        select {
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
    <h2 style="text-align: center;">Editar Usuário</h2>
    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required style="text-transform: uppercase;">


        <label>Usuário:</label>
        <input type="text" name="usuario" value="<?= htmlspecialchars($usuario['usuario']) ?>" required>

        <label>Nova Senha (opcional):</label>
        <input type="password" name="senha">

        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <? $query = "SELECT * FROM tipos_usuarios";
            $result = mysqli_query($conn, $query);
            while ($dados = mysqli_fetch_array($result)) { ?>
                <option value="<?= $dados['nome'] ?>" <?= $usuario['tipo'] == $dados['nome'] ? 'selected' : '' ?>><?= $dados['nome'] ?></option>;
            <? }
            ?>
        </select>

        <button type="submit">Atualizar</button>
    </form>
</body>

</html>