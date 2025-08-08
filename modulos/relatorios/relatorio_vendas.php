<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Receber as datas do formulário (com fallback para todas as datas)
$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';

// Condição de filtro
$filtro = "";
if ($data_inicio && $data_fim) {
    $filtro = "WHERE v.data_cadastro BETWEEN '$data_inicio' AND '$data_fim'";
}



// Inicializa filtros e parâmetros
$filtros = [];
$params = [];
$tipos = "";

// Filtros da URL (GET)

// Recebendo filtros
$nome = $_GET['nome'] ?? '';
$produto = $_GET['produto'] ?? '';
$valor = $_GET['valor'] ?? '';
$data = $_GET['data'] ?? '';
$colaborador = $_GET['colaborador'] ?? '';
$status = $_GET['status'] ?? '';
$tipo_pagamento = $_GET['tipo_pagamento'] ?? '';
// Monta a query com filtros
$sql = "
    SELECT DISTINCT
	v.id,
	c.nome AS cliente,
	v.kg,
	v.quantidade,
	v.valor,
	v.tipo_pagamento,
	v.status,
	v.descricao,
	v.data_cadastro,
    v.colaborador,
    v.desconto
FROM
	vendas v
	JOIN clientes c ON v.cliente_id = c.id
	JOIN itens_venda iv ON v.id = iv.vendas_id
	JOIN produtos p ON p.id = iv.produto_id 
WHERE
	1 = 1
";

$params = [];
$tipos = "";

if (!empty($nome)) {
    $sql .= " AND c.nome LIKE ? ";
    $params[] = "%" . $nome . "%";
    $tipos .= "s";
}
if (!empty($produto)) {
    $sql .= " AND p.nome LIKE ? ";
    $params[] = "%" . $produto . "%";
    $tipos .= "s";
}
if (!empty($valor)) {
    $sql .= " AND v.valor = ? ";
    $params[] = $valor;
    $tipos .= "d";
}
if (!empty($data)) {
    $sql .= " AND DATE(v.data_cadastro) = ? ";
    $params[] = $data;
    $tipos .= "s";
}
if (!empty($colaborador)) {
    $sql .= " AND v.colaborador LIKE ? ";
    $params[] = "%" . $colaborador . "%";
    $tipos .= "s";
}
if (!empty($status)) {
    $sql .= " AND v.STATUS = ? ";
    $params[] = $status;
    $tipos .= "s";
}
if (!empty($tipo_pagamento)) {
    $sql .= " AND v.tipo_pagamento = ? ";
    $params[] = $tipo_pagamento;
    $tipos .= "s";
}


if (!empty($_GET['data_inicial']) && !empty($_GET['data_final'])) {
    $sql .= "AND DATE(v.data_cadastro) BETWEEN '{$_GET['data_inicial']}' AND '{$_GET['data_final']}'";;
} elseif (!empty($_GET['data_inicial'])) {
    $sql .= "AND DATE(v.data_cadastro) >= ? ";
    $params[] = $_GET['data_inicial'];
    $tipos .= "s";
} elseif (!empty($_GET['data_final'])) {
    $sql .= "AND DATE(v.data_cadastro) <= ? ";
    $params[] = $_GET['data_final'];
    $tipos .= "s";
}


$sql .= " ORDER BY v.id DESC";
// Prepara e executa a consulta
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($tipos, ...$params);
}

if (!empty($valor)) {
    $sql .= " AND v.valor = ?";
    $params[] = floatval($valor); // importante para converter corretamente
    $tipos .= "d";
}


$stmt->execute();
$result = $stmt->get_result();

function formatarKg($kgs)
{
    return array_map(function ($kg) {
        return number_format($kg, 2, ',', '.');
    }, $kgs);
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Relatório de Vendas</title>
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
            margin: 0 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 2px solid #ccc;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #aad3ff;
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

        th {
            color: black;
        }

        .verde {
            background-color: #94ffad;
        }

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

        #form-vendas input,
        #form-vendas select {
            text-transform: uppercase;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .verde {
            background-color: #94ffad;
        }
    </style>
</head>

<body>
    <h2>Relatório de Vendas</h2>
    <form method="GET" onsubmit="return prepararEnvioFiltro()" style="display: flex; align-items: center; gap: 10px; flex-direction:column" id="form-vendas">
        <div>
            <input type="text" name="nome" placeholder="Nome do cliente" value="<?= htmlspecialchars($_GET['nome'] ?? '') ?>">
            <input type="text" name="produto" placeholder="Produto" value="<?= htmlspecialchars($_GET['produto'] ?? '') ?>">
            <input type="text" name="colaborador" placeholder="Colaborador" value="<?= htmlspecialchars($_GET['colaborador'] ?? '') ?>">
            <select name="status" id="">
                <option value="">Status</option>
                <option value="A Receber" <?= $_GET['status'] === 'A Receber' ? 'selected' : '' ?>>A Receber</option>
                <option value="Pago" <?= $_GET['status'] === 'Pago' ? 'selected' : '' ?>>Pago</option>
            </select>
            <select name="tipo_pagamento" id="">
                <option value="">Forma de pagamento</option>
                <option value="Crédito" <?= $_GET['tipo_pagamento'] === 'Crédito' ? 'selected' : '' ?>>Crédito</option>
                <option value="Débito" <?= $_GET['tipo_pagamento'] === 'Débito' ? 'selected' : '' ?>>Débito</option>
                <option value="PIX" <?= $_GET['tipo_pagamento'] === 'PIX' ? 'selected' : '' ?>>PIX</option>
                <option value="Dinheiro" <?= $_GET['tipo_pagamento'] === 'Dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
            </select>
            <input type="hidden" id="valor" name="valor" value="<?= htmlspecialchars($_GET['valor'] ?? '') ?>">
        </div>
        <div>
            <label for="" style="margin-left: 10px;">De:</label>
            <input type="date" name="data_inicial" value="<?= htmlspecialchars($_GET['data_inicial'] ?? '') ?>">
            <label for="">Até:</label>
            <input type="date" name="data_final" value="<?= htmlspecialchars($_GET['data_final'] ?? '') ?>">
        </div>
        <div>
            <a href="<?= SITE ?>relatorio_vendas" class="btn" style="background-color: #dc3545; color: white;">Limpar filtros</a>
            <button type="submit" class="btn" style="background-color: #ffc107; color: black;">🔍 Filtrar</button>

            <a href="<?= SITE ?>modulos/relatorios/relatorio_imprimir.php" class="btn" style="background-color:rgb(146, 154, 148); color: white;" target="_blank">
                🖨️ Imprimir
            </a>
        </div>
    </form>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Cliente</th>
                <th>Produto(s)</th>
                <th>Peso</th>
                <th>Qtd</th>
                <th>Valor</th>
                <th>Terceirizado</th>
                <th>Desconto</th>
                <th>Tipo</th>
                <th>Colaborador</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0):
                $total_recebido = 0;
                $total_a_receber = 0;
                $total_terceirizado = 0;
                $total_descontos = 0;
                $total_vendas = 0;
                while ($row = $result->fetch_assoc()):
                    $filtro_produtos = '';
                    $params = [];
                    $types = 'i'; // 'i' para o primeiro parâmetro: iv.vendas_id

                    $params[] = $row['id'];

                    if (!empty($_GET['produto'])) {
                        $filtro_produtos = "AND p.nome LIKE ?";
                        $types .= 's'; // adiciona um segundo parâmetro do tipo string
                        $params[] = "%" . $_GET['produto'] . "%"; // coloca os % para o LIKE
                    }

                    $sql = "SELECT p.nome, iv.kg, iv.quantidade, iv.valor, iv.desconto 
        FROM itens_venda iv 
        INNER JOIN produtos p ON p.id = iv.produto_id 
        WHERE iv.vendas_id = ? $filtro_produtos";

                    $buscar_produtos = $conn->prepare($sql);

                    // Usa ... (splat operator) para passar os parâmetros dinamicamente
                    $buscar_produtos->bind_param($types, ...$params);

                    $buscar_produtos->execute();
                    $result_produtos = $buscar_produtos->get_result();
                    $produtos = $result_produtos->fetch_all(MYSQLI_ASSOC);


                    $nomes = $kgs = $quantidades = $valores = $terceirizado = $descontos = [];
                    $total_venda = 0;
                    $total_terceirizado_venda = 0;
                    $total_desconto_venda = 0;
                    foreach ($produtos as $produto) {
                        $nomes[] = htmlspecialchars($produto['nome']);
                        $kgs[] = htmlspecialchars($produto['kg']);
                        $quantidades[] = htmlspecialchars($produto['quantidade']);
                        $valores[] = 'R$ ' . number_format($produto['valor'], 2, ',', '.');
                        if ($produto['desconto'] > 0) {
                            $terceirizado[] = 'R$ ' . number_format($produto['desconto'], 2, ',', '.');
                        } else {
                            $terceirizado[] = '-';
                        }


                        if ($row['desconto'] > 0) {
                            $descontos[] = $row['desconto'] . '%';
                        } else {
                            $descontos[] = '-';
                        }



                        if ($produto['desconto'] > 0) {
                            $total_terceirizado += $produto['desconto'];
                            $total_terceirizado_venda += $produto['desconto'];
                        }
                        if ($row['desconto'] > 0) {
                            $total_desconto_venda = $row['desconto'];
                            $total_desconto_venda = ($total_desconto_venda / 100);
                        }
                        $total_venda += ($produto['valor']);
                    }
            ?>
                    <tr <?= $row['status'] == 'Pago' ? 'class="verde"' : '' ?>>
                        <td><?= date('d/m/Y', strtotime($row['data_cadastro'])) ?></td>
                        <td><strong><?= htmlspecialchars($row['cliente']) ?></strong></td>
                        <td><?= implode('<br><br>', $nomes) ?></td>
                        <td>
                            <?php
                            $itens = [];
                            foreach ($nomes as $i => $nome) {
                                $valor = $kgs[$i] ?? '0,00';

                                if (str_contains(strtolower($nome), 'ml')) {
                                    $itens[] = str_replace('.', ',', $valor) . ' ml';
                                } elseif (str_contains(strtolower($nome), 'diversos')) {
                                    $itens[] = str_replace('.', ',', $valor) . ' kg';
                                } elseif (str_contains(strtolower($nome), 'm²') || str_contains(strtolower($nome), 'm2') || str_contains(strtolower($nome), 'm2')) {
                                    $itens[] = str_replace('.', ',', $valor) . ' m²';
                                } else {
                                    $itens[] = '---';
                                }
                            }

                            echo implode('<br><br>', $itens);
                            ?>
                        </td>

                        <td><?= implode('<br><br>', $quantidades) ?></td>
                        <td><?= implode('<br><br>', $valores) ?></td>
                        <td><?= implode('<br><br>', $terceirizado) ?></td>
                        <td><?= implode('<br><br>', $descontos) ?></td>
                        <td><?= htmlspecialchars($row['tipo_pagamento']) ?></td>
                        <td><?= ($row['colaborador']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                    </tr>
                    <tr>
                        <td colspan="10" style="text-align: right; font-weight: bold; background-color: #f9f9f9;">
                            Total da venda: R$ <?= number_format($total_venda, 2, ',', '.');
                                                $total_vendas += $total_venda;
                                                if ($row['status'] == 'Pago') {
                                                    $total_recebido += ($total_venda - $total_terceirizado_venda - $total_desconto_venda);
                                                } else if ($row['status'] == 'A Receber') {
                                                    echo $total_venda . ' - ';
                                                    echo $total_terceirizado_venda . ' - ';
                                                    echo $total_desconto_venda;
                                                    $total_a_receber += ($total_venda - $total_terceirizado_venda - $total_desconto_venda);
                                                }
                                                ?>
                            <?php if ($total_terceirizado_venda > 0 || $total_desconto_venda > 0): ?>
                                <?php if ($total_terceirizado_venda > 0) { ?>
                                    | <span style="color: red;">Total terceirizado: R$ <?= number_format($total_terceirizado_venda, 2, ',', '.') ?></span>
                                <? } else if ($total_desconto_venda > 0) { ?>
                                    <?
                                    $total_desconto_venda = $total_venda * $total_desconto_venda;
                                    $total_descontos += $total_desconto_venda;
                                    ?>
                                    | <span style="color: brown;">Total desconto: R$ <?= number_format($total_desconto_venda, 2, ',', '.') ?></span>
                                <? } ?>
                                | <span style="color: green;">Total a receber: R$ <?= number_format($total_venda - $total_terceirizado_venda - $total_desconto_venda, 2, ',', '.') ?></span>
                            <? endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">Nenhuma venda encontrada.</td>
                </tr>
            <?php endif; ?>
            <tr>
                <td colspan="12" style="color: blue" class="total">Vendas Totais: R$: <?= number_format($total_vendas, 2, ',', '.') ?> </td>
            </tr>
            <tr>
                <td colspan="12" style="color: red" class="total">Total A Receber: R$: <?= number_format($total_a_receber, 2, ',', '.') ?> </td>
            </tr>
            <tr>
                <td colspan="12" style="color: orange" class="total">Total Terceirizado: R$: <?= number_format($total_terceirizado, 2, ',', '.') ?> </td>
            </tr>
            <tr>
                <td colspan="12" style="color: brown" class="total">Total Descontos p/ Clientes: R$: <?= number_format($total_descontos, 2, ',', '.') ?> </td>
            </tr>
            <tr>
                <td colspan="12" style="color: green" class="total">Total Recebido: R$: <?= number_format($total_recebido, 2, ',', '.') ?> </td>
            </tr>
        </tbody>
    </table>


</body>

</html>