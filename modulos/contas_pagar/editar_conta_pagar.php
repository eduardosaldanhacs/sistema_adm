<?php
$id = $_GET['id'] ?? null;
if (!$id) {
    alert("ID da conta não fornecido.", 'contas_pagar');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM contas_pagar WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$conta = $stmt->get_result()->fetch_assoc();

if (!$conta) {
    alert("Conta nao encontrada!", 'contas_pagar');

    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empresa = strtoupper($_POST['empresa']);
    $forma_pagamento = $_POST['forma_pagamento'];
    $categoria = strtoupper($_POST['categoria']);
    $data_lancamento = $_POST['data_lancamento'];
    $data_pagamento = $_POST['data_pagamento'] ?: null;
    $vencimento = $_POST['vencimento'];
    $parcela = $_POST['parcela'];
    $valor = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor']);
    $status = $_POST['status'];


    $stmt = $conn->prepare("UPDATE contas_pagar SET empresa=?, forma_pagamento=?, categoria=?, data_lancamento=?, data_pagamento=?, vencimento=?, parcela=?, valor=?, status=? WHERE id=?");
    $stmt->bind_param("sssssssssi", $empresa, $forma_pagamento, $categoria, $data_lancamento, $data_pagamento, $vencimento, $parcela, $valor, $status, $id);

    if ($stmt->execute()) {
        alert("Conta atualizada com sucesso!", 'contas_pagar');
        exit;
    } else {
        alert("Erro ao atualizar a venda.", "editar_conta_pagar");
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Conta a Pagar</title>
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



        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 10px; width: 500px; margin: auto; }
        label { display: block; margin-top: 10px; }
        input, select { width: 100%; padding: 6px; }
        button { margin-top: 15px; padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        input.uppercase { text-transform: uppercase; }
    </style>
    <script>
        // Máscara de valor em reais
        function formatarMoeda(input) {
            let valor = input.value.replace(/\D/g, '');
            valor = (valor / 100).toFixed(2) + '';
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            input.value = "R$ " + valor;
        }

        window.onload = () => {
            const valorInput = document.getElementById('valor');
            formatarMoeda(valorInput);
            valorInput.addEventListener('input', () => formatarMoeda(valorInput));
        }
    </script>
</head>
<body>

<h2 style="text-align:center;">Editar Conta a Pagar</h2>
<form method="POST">
    <label>Empresa:
        <input type="text" name="empresa" class="uppercase" value="<?= htmlspecialchars($conta['empresa']) ?>" required>
    </label>

    <label>Forma de Pagamento:
        <select name="forma_pagamento" required>
            <option value="Crédito" <?= $conta['forma_pagamento'] == 'Crédito' ? 'selected' : '' ?>>Cartão de Crédito</option>
            <option value="PIX" <?= $conta['forma_pagamento'] == 'PIX' ? 'selected' : '' ?>>PIX</option>
            <option value="Boleto" <?= $conta['forma_pagamento'] == 'Boleto' ? 'selected' : '' ?>>Boleto</option>
        </select>
    </label>

    <label>Categoria:
        <input type="text" name="categoria" class="uppercase" value="<?= htmlspecialchars($conta['categoria']) ?>" required>
    </label>

    <label>Data de Lançamento:
        <input type="date" name="data_lancamento" value="<?= $conta['data_lancamento'] ?>" required>
    </label>

    <label>Data de Pagamento:
        <input type="date" name="data_pagamento" value="<?= $conta['data_pagamento'] ?>">
    </label>

    <label>Vencimento:
        <input type="date" name="vencimento" value="<?= $conta['vencimento'] ?>" required>
    </label>

    <label>Parcela:
        <input type="text" name="parcela" value="<?= $conta['parcela'] ?>">
    </label>

    <label>Valor:
        <input type="text" name="valor" id="valor" value="<?= number_format($conta['valor'], 2, ',', '.') ?>" required>
    </label>

    <label>Status:
        <select name="status" required>
            <option <?= $conta['status'] == 'Pago' ? 'selected' : '' ?>>Pago</option>
            <option <?= $conta['status'] == 'Não Pago' ? 'selected' : '' ?>>Não Pago</option>
            <option <?= $conta['status'] == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
        </select>
    </label>

    <button type="submit">Salvar Alterações</button>
</form>

</body>
</html>
