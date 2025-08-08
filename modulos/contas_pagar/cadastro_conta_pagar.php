<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empresa = strtoupper($_POST['empresa']);
    $forma_pagamento = $_POST['forma_pagamento'];
    $categoria = strtoupper($_POST['categoria']);
    $data_lancamento = $_POST['data_lancamento'];
    $data_pagamento = $_POST['data_pagamento'] ?? null;
    $vencimento = $_POST['vencimento'];
    $parcela = $_POST['parcela'];
    
    // Remover R$, pontos e trocar vírgula por ponto
    $valor = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor']);
    
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO contas_pagar 
        (empresa, forma_pagamento, categoria, data_lancamento, data_pagamento, vencimento, parcela, valor, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $empresa, $forma_pagamento, $categoria, $data_lancamento, $data_pagamento, $vencimento, $parcela, $valor, $status);

    if ($stmt->execute()) {
        echo "<script>
                alert('Conta cadastrada com sucesso!');
                window.location.href='cadastro_conta_pagar';
              </script>";
        exit;
    } else {
        echo "<script>alert('Erro: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Conta a Pagar</title>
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
        form {
            background: white;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background: #28a745;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>



<h2 style="text-align:center;">Cadastrar Conta a Pagar</h2>

<form method="POST" id="formConta">
    <label>Empresa:
        <input type="text" name="empresa" style="text-transform: uppercase;" required>
    </label>

    <label>Forma de Pagamento:
        <select name="forma_pagamento" required>
            <option value="Crédito">Cartão de Crédito</option>
            <option value="PIX">PIX</option>
            <option value="Boleto">Boleto</option>
        </select>
    </label>

    <label>Categoria:
        <input type="text" name="categoria" style="text-transform: uppercase;" required>
    </label>

    <label>Data do Lançamento:
        <input type="date" name="data_lancamento" required>
    </label>

    <label>Data do Pagamento:
        <input type="date" name="data_pagamento">
    </label>

    <label>Vencimento:
        <input type="date" name="vencimento" required>
    </label>

    <label>Parcela:
        <input type="text" name="parcela">
    </label>

    <label>Valor:
        <input type="text" name="valor" id="valor" placeholder="R$ 0,00" required>
    </label>

    <label>Status:
        <select name="status" required>
            <option value="Pago">Pago</option>
            <option value="Não Pago" selected>Não Pago</option>
            <option value="Cancelado">Cancelado</option>
        </select>
    </label>

    <button type="submit">Salvar Conta</button>
</form>

<!-- Máscara de moeda -->
<script>
document.getElementById('valor').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    v = (v / 100).toFixed(2) + '';
    v = v.replace(".", ",");
    v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    e.target.value = 'R$ ' + v;
});
</script>

</body>
</html>
