<?php
//logout no sistema

if (!isset($_SESSION['usuario'])) {
    alert("Por favor, efetue o login.", "login");
    exit;
}



$data_inicio = $_GET['data_inicio'] ?? date('Y-m-01');
$data_fim = $_GET['data_fim'] ?? date('Y-m-d');

$sql = "SELECT * FROM fluxo_caixa WHERE data BETWEEN ? AND ? ORDER BY data ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $data_inicio, $data_fim);
$stmt->execute();
$result = $stmt->get_result();

$total_entradas = 0;
$total_saidas = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Fluxo de Caixa</title>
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

        .filtros div input,
        .filtros div select {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 5px;
        }

        .menu-item img {
            width: 40px;
            height: 40px;
            display: block;
            margin: 0 auto 5px auto;
        }

        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
        }

        .entrada {
            color: green;
        }

        .saida {
            color: red;
        }

        .filtros,
        .totais {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .totais span {
            font-size: 16px;
            font-weight: bold;
        }

        .btn {
            padding: 8px 12px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-editar {
            background-color: #28a745 !important;
            color: white;
        }

        .btn-editar:hover {
            background-color: #218838 !important;
        }

        .btn-excluir {
            background-color: #dc3545 !important;
            color: white;
        }

        .btn-excluir:hover {
            background-color: #b02a37 !important;
        }
        input {
            color: grey;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Fluxo de Caixa</h2>
    <form method="GET" class="filtros">
        <div>
            De: <input type="date" name="data_inicio" value="<?= $data_inicio ?>">
            Até: <input type="date" name="data_fim" value="<?= $data_fim ?>">
            <button type="submit" class="btn" style="background-color: #ffc107; color: black; border: none;">🔍 Filtrar</button>
            <a class="btn" href="inserir_fluxo_manual">Lançar Movimento</a>
            <a href="modulos/caixa/exportar_fluxo_excel.php" class="btn" style="background-color: green; color: white;">Exportar Excel</a>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Tipo</th>
                <th>Origem</th>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()):
                if ($row['tipo'] === 'entrada') {
                    $total_entradas += $row['valor'];
                } else {
                    $total_saidas += $row['valor'];
                }
            ?>
                <tr>
                    <td><?= date("d/m/Y", strtotime($row['data'])) ?></td>
                    <td class="<?= $row['tipo'] ?>"><?= ucfirst($row['tipo']) ?></td>
                    <td><?= ucfirst($row['origem']) ?></td>
                    <td><?= htmlspecialchars($row['descricao']) ?></td>
                    <td class="<?= $row['tipo'] ?>">R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>

                    <td style="display: flex; align-items:center; justify-content: center;">
                        <form action="<?= SITE ?>editar_fluxo" method="GET" style="margin-right: 10px;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-editar" style="border: none;">✏️ Editar</button>
                        </form>
                        <form action="<?= SITE ?>excluir_fluxo" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este fluxo de caixa?')" style="border: none;">🗑️ Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="totais">
        <span>Total de Entradas: <strong class="entrada">R$ <?= number_format($total_entradas, 2, ',', '.') ?></strong></span>
        <span>Total de Saídas: <strong class="saida">R$ <?= number_format($total_saidas, 2, ',', '.') ?></strong></span>
        <span>Saldo: <strong style="color: <?= ($total_entradas - $total_saidas >= 0 ? 'green' : 'red') ?>">
                R$ <?= number_format($total_entradas - $total_saidas, 2, ',', '.') ?>
            </strong></span>
    </div>

</body>

</html>