<?php

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Consulta com JOIN para pegar nome do cliente e dados da venda
$sql = "
    SELECT 
        v.id, 
        c.nome AS cliente, 
        v.valor, 
        v.status, 
        v.tipo_pagamento, 
        v.data_cadastro
    FROM vendas v
    JOIN clientes c ON v.cliente_id = c.id
    WHERE v.status != 'Pago'
    ORDER BY v.data_cadastro DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Relatório - Contas a Receber</title>
    <style>
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            font-size: 14px;
            text-decoration: none;
        }

        .btn:hover {
            opacity: 0.9;
        }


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
            background: #f8f9fa;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #aad3ff;
            color: black;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn-voltar {
            margin-top: 20px;
            display: inline-block;
            padding: 8px 16px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-voltar:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Relatório de Contas a Receber</h2>

    <p>
        <button onclick="window.print()" style="background-color:rgb(146, 154, 148); color: white; padding: 10px 20px; border: none; cursor: pointer;">
            🖨️ Imprimir
        </button>
    </p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Cliente</th>
                <th>Valor</th>
                <th>Status</th>
                <th>Tipo de Pagamento</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['data_cadastro'])) ?></td>
                        <td><?= htmlspecialchars($row['cliente']) ?></td>
                        <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <td><?= htmlspecialchars($row['tipo_pagamento']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Nenhuma conta a receber encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>



</body>

</html>