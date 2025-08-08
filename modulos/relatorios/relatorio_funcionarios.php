<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$res = $conn->query("SELECT * FROM folha_pagamento ORDER BY nome_funcionario ASC");
?>

<html lang="pt-br">

<head>
    <meta charset="UTF-8">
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
            background: #f9f9f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="date"] {
            padding: 5px;
            margin: 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #aad3ff;
            color: black;
        }

        .total {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .botoes {
            text-align: center;
            margin-top: 20px;
        }

        .botoes button {
            padding: 10px 20px;
            margin: 0 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Relatório de Funcionários</h2>

    <p>
        <button onclick="window.print()" style="background-color:rgb(146, 154, 148); color: white; padding: 10px 20px; border: none; cursor: pointer;">
            🖨️ Imprimir
        </button>
    </p>
    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Funcao</th>
            <th>Passagem</th>
            <th>Salário</th>
            <th>Bônus</th>
            <th>Hora Extra</th>
            <th>Status</th>
        </tr>
        <?php while ($f = $res->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($f['nome_funcionario']) ?></td>
                <td><?= $f['cpf'] ?></td>
                <td><?= $f['funcao'] ?></td>
                <td><?= $f['passagem'] ?></td>
                <td>R$ <?= number_format($f['salario'], 2, ',', '.') ?></td>
                <td>R$ <?= number_format($f['bonus'], 2, ',', '.') ?></td>
                <td>R$ <?= number_format($f['hora_extra'], 2, ',', '.') ?></td>
                <td><?= $f['status'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>