<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    alert("Por favor, efetue o login.", "login");
    exit;
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST['data'] ?? date('Y-m-d');
    $tipo = $_POST['tipo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $valor = floatval(str_replace(',', '.', str_replace('.', '', $_POST['valor'] ?? '0')));
    $origem = $_POST['origem'] ?? 'outro';

    if ($data && $tipo && $valor > 0) {
        $stmt = $conn->prepare("INSERT INTO fluxo_caixa (data, tipo, descricao, valor, origem) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $data, $tipo, $descricao, $valor, $origem);
        $stmt->execute();

        echo "<script>
    alert('Movimento registrado com sucesso!');
    window.location.href = 'fluxo_caixa';
    </script>";
exit;

    } else {
        $mensagem = "Preencha todos os campos corretamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Inserir Movimento Manual</title>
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

        body { font-family: Arial, sans-serif; background: #f8f8f8; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc; }
        button { margin-top: 20px; background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .mensagem { text-align: center; color: green; margin-top: 20px; }
        a { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #007bff; }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
  $(document).ready(function(){
    $('#valor').mask('R$ 000.000.000,00', {reverse: true});
  });
</script>

</head>
<body>
    <form method="POST">
        <h2>Inserir Movimento Manual</h2>

        <label for="data">Data</label>
        <input type="date" name="data" value="<?= date('Y-m-d') ?>" required>

        <label for="tipo">Tipo</label>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <option value="entrada">Entrada</option>
            <option value="saida">Saída</option>
        </select>

        <label for="origem">Origem</label>
        <select name="origem">
            <option value="outro">Outro</option>
            <option value="venda">Venda</option>
            <option value="conta_receber">Conta a Receber</option>
            <option value="conta_pagar">Conta a Pagar</option>
            <option value="folha_pagamento">Folha Pagamento</option>
        </select>

        <label for="descricao">Descrição</label>
        <textarea name="descricao" rows="3" required></textarea>

        <label for="valor">Valor (R$)</label>
       <input type="text" id="valor" name="valor" required>


        <button type="submit">Salvar Movimento</button>

        <?php if ($mensagem): ?>
            <div class="mensagem"><?= $mensagem ?></div>
        <?php endif; ?>

        <!--<a href="fluxo_caixa.php">← Voltar para Fluxo de Caixa</a>-->
    </form>

</body>
</html>
