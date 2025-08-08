<?php 
    require_once '../../includes/connect.php';
    session_start();

?>
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 1cm;
        }

        body {
            background: white;
        }

        .no-print {
            display: none !important;
        }
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: center;
        font-size: 12px;
    }



    th {
        background-color: #aad3ff;
    }

    .verde {
        background-color: #94ffad;
    }

    .total {
        font-weight: bold;
        background-color: #f0f0f0;
    }
    strong{
        font-size: 12px;
    }

</style>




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
    v.colaborador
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
        @media print {
            @page {
                size: A4 portrait;
                margin: 1cm;
            }

            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #aad3ff;
        }

        .verde {
            background-color: #94ffad;
        }

        .total {
            font-weight: bold;
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>
    <h2>Relatório de Vendas</h2>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Vendedor</th>
                <th>Produto(s)</th>
                <th>Peso</th>
                <th>Qtd</th>
                <th>Valor</th>
                <th>Tipo</th>
                <th>Colaborador</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0):
                $total_recebido = 0;
                $total_a_receber = 0;
                while ($row = $result->fetch_assoc()):
                    if ($row['status'] === 'Pago') {
                        $total_recebido += $row['valor'];
                    } else {
                        $total_a_receber += $row['valor'];
                    }

                    $buscar_produtos = $conn->prepare("SELECT p.nome, iv.kg, iv.quantidade, iv.valor 
                        FROM itens_venda iv 
                        INNER JOIN produtos p ON p.id = iv.produto_id 
                        WHERE iv.vendas_id = ?");
                    $buscar_produtos->bind_param("i", $row['id']);
                    $buscar_produtos->execute();
                    $result_produtos = $buscar_produtos->get_result();
                    $produtos = $result_produtos->fetch_all(MYSQLI_ASSOC);

                    $nomes = $kgs = $quantidades = $valores = [];

                    foreach ($produtos as $produto) {
                        $nomes[] = htmlspecialchars($produto['nome']);
                        $kgs[] = htmlspecialchars($produto['kg']);
                        $quantidades[] = htmlspecialchars($produto['quantidade']);
                        $valores[] = 'R$ ' . number_format($produto['valor'], 2, ',', '.');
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
                        <td><?= htmlspecialchars($row['tipo_pagamento']) ?></td>
                        <td><?= ($row['colaborador']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">Nenhuma venda encontrada.</td>
                </tr>
            <?php endif; ?>
            <tr>
                <td colspan="12" style="color: red" class="total">Total A Receber: R$: <?= number_format($total_a_receber, 2, ',', '.') ?> </td>
            </tr>
            <tr>
                <td colspan="12" style="color: green" class="total">Total Recebido: R$: <?= number_format($total_recebido, 2, ',', '.') ?> </td>
            </tr>
        </tbody>
    </table>
</body>

</html>

<script>
    window.onload = function() {
        window.print();
    }
</script>