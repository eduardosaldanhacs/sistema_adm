<?php
// logout no sistema

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$res = $conn->query("SELECT * FROM contas_pagar ORDER BY vencimento ASC");
$total = 0;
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
    <h2>Contas a Pagar</h2>
    <p>
        <button onclick="window.print()" style="background-color:rgb(146, 154, 148); color: white; padding: 10px 20px; border: none; cursor: pointer;">
            🖨️ Imprimir
        </button>
    </p>
    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Fornecedor</th>
            <th>Vencimento</th>
            <th>Valor</th>
            <th>Status</th>
        </tr>
        <?php while ($c = $res->fetch_assoc()): $total += $c['valor']; ?>
            <tr>
                <td><?= htmlspecialchars($c['empresa']) ?></td>
                <td><?= date("d/m/Y", strtotime($c['vencimento'])) ?></td>
                <td>R$ <?= number_format($c['valor'], 2, ',', '.') ?></td>
                <td><?= ucfirst($c['status']) ?></td>
            </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="2"><strong>Total</strong></td>
            <td colspan="2"><strong>R$ <?= number_format($total, 2, ',', '.') ?></strong></td>
        </tr>
    </table>
</body>

</html>