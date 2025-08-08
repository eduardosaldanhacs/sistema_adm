<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Relatórios</title>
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

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .btn {
            display: inline-block;
            padding: 20px;
            font-size: 16px;
            text-align: center;
            background-color: #007bff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            width: 200px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <h2>Relatórios do Sistema</h2>
    <?php
    $primeiroDia = new DateTime('first day of this month');
    $primeiroDiaFormatado = $primeiroDia->format('Y-m-d');

    // Último dia do mês atual
    $ultimoDia = new DateTime('last day of this month');
    $ultimoDiaFormatado = $ultimoDia->format('Y-m-d');
    ?>

    <div class="container">
        <a href="relatorio_vendas&data_inicial=<?=$primeiroDiaFormatado?>&data_final=<?= $ultimoDiaFormatado?>" class="btn">📊 Relatório de Vendas</a>
        <a href="relatorio_funcionarios" class="btn">👥 Funcionários</a>
        <a href="relatorio_clientes" class="btn">👤 Clientes</a>
        <a href="relatorio_contas_pagar" class="btn">💸 Contas a Pagar</a>
        <a href="relatorio_contas_receber" class="btn">💰 Contas a Receber</a>
        <a href="relatorio_produtos" class="btn">📦 Produtos</a>
    </div>

</body>

</html>