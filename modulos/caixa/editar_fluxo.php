<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    alert("Por favor, efetue o login.", "login");
    exit;
}

$id = $_GET['id'] ?? null;

if (!$id) {
    alert("ID inválido!", "editar_fluxo");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST['data'] ?? date('Y-m-d');
    $tipo = $_POST['tipo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $valor = floatval(str_replace(',', '.', str_replace('.', '', $_POST['valor'] ?? '0')));
    $origem = $_POST['origem'] ?? 'outro';

    if ($data && $tipo && $valor > 0) {
        $stmt = $conn->prepare("UPDATE fluxo_caixa SET data = ?, tipo = ?, descricao = ?, valor = ?, origem = ? WHERE id = ?");
        $stmt->bind_param("sssdsi", $data, $tipo, $descricao, $valor, $origem, $id);
        $stmt->execute();
        alert("Fluxo atualizado com sucesso!", "fluxo_caixa");
        exit;
    } else {
        $mensagem = "Preencha todos os campos corretamente.";
    }
} else {
    $stmt = $conn->prepare("SELECT * FROM fluxo_caixa WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $dados = $resultado->fetch_assoc();

    if (!$dados) {
        alert("Registro nao encontrado!", "editar_fluxo");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Movimento</title>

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
            padding: 20px;
        }

        .menu {
            display: flex;
            justify-content: center;
            background-color: rgb(248, 245, 245);
            padding: 10px;
        }

        .menu-item img {
            width: 40px;
            height: 40px;
            display: block;
            margin: 0 auto 5px auto;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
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
            margin-top: 10px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .mensagem {
            text-align: center;
            color: green;
            margin-top: 20px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Editar Movimento</h2>
    <form method="POST">
        <label>Data: <input type="date" name="data" value="<?= $dados['data'] ?>" required></label><br><br>
        <label>Tipo:
            <select name="tipo" required>
                <option value="entrada" <?= $dados['tipo'] === 'entrada' ? 'selected' : '' ?>>Entrada</option>
                <option value="saida" <?= $dados['tipo'] === 'saida' ? 'selected' : '' ?>>Saída</option>
            </select>
        </label><br><br>
        <label>Origem:
            <select name="origem">
                <option value="outro" <?= $dados['origem'] === 'outro' ? 'selected' : '' ?>>Outro</option>
                <option value="venda" <?= $dados['origem'] === 'venda' ? 'selected' : '' ?>>Venda</option>
                <option value="conta_receber" <?= $dados['origem'] === 'conta_receber' ? 'selected' : '' ?>>Conta a Receber</option>
                <option value="conta_pagar" <?= $dados['origem'] === 'conta_pagar' ? 'selected' : '' ?>>Conta a Pagar</option>
                <option value="folha_pagamento" <?= $dados['origem'] === 'folha_pagamento' ? 'selected' : '' ?>>Folha Pagamento</option>
            </select>
        </label><br><br>
        <label>Descrição: <textarea name="descricao" required><?= $dados['descricao'] ?></textarea></label><br><br>
        <label>Valor (R$):
            <input type="text" name="valor" id="valor" value="<?= number_format($dados['valor'], 2, ',', '.') ?>" required>
        </label><br><br>

        <button type="submit">Salvar Alterações</button>
        <!--<a href="fluxo_caixa.php">Cancelar</a>-->
    </form>

    <script>
        document.getElementById('valor').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = (parseInt(value, 10) / 100).toFixed(2) + '';
            value = value.replace(".", ",");
            value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            e.target.value = value;
        });
    </script>

</body>

</html>