<?php
// logout no sistema
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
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
    <title>Listagem de Vendas</title>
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
            background: #f7f7f7;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:hover {
            opacity: 0.8;
        }

        .btn {
            padding: 6px 12px;
            margin-right: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .editar {
            background-color: #28a745;
            padding: 0;
            width: 100px;
            height: 28px;
        }

        .excluir {
            background-color: #dc3545;
            padding: 0;
            width: 100px;
            height: 28px;
        }

        .imprmir {
            padding: 0;
            width: 100px;
            height: 28px;
        }

        tr td {
            text-align: center;
        }

        tr th {
            text-align: center;
        }

        #form-vendas input {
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

    <h2 style="text-align: center;">Listagem de Vendas</h2>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">



        <!-- Formulário centralizado com filtro e exportação -->
        <form method="GET" onsubmit="return prepararEnvioFiltro()" style="display: flex; align-items: center; gap: 10px;" id="form-vendas">
            <input type="text" name="nome" placeholder="Nome do cliente" value="<?= htmlspecialchars($_GET['nome'] ?? '') ?>">
            <input type="text" name="produto" placeholder="Produto" value="<?= htmlspecialchars($_GET['produto'] ?? '') ?>">
            <input type="hidden" id="valor" name="valor" value="<?= htmlspecialchars($_GET['valor'] ?? '') ?>">
            <label for="">De:</label>
            <input type="date" name="data_inicial" value="<?= htmlspecialchars($_GET['data_inicial'] ?? '') ?>">
            <label for="">Até:</label>
            <input type="date" name="data_final" value="<?= htmlspecialchars($_GET['data_final'] ?? '') ?>">


            <button type="submit" class="btn" style="background-color: #ffc107; color: black;">🔍 Filtrar</button>

            <!-- Botão Exportar Excel -->
            <a href="<?= SITE ?>modulos/vendas/exportar_vendas_excel.php" class="btn" style="background-color: green; color: white;">Exportar Excel</a>

            <!-- Botão Nova Venda à direita -->
            <a href="cadastro_vendas" class="btn" style="background-color: #007bff; color: white; text-decoration: none;">Nova Venda</a>
        </form>
    </div>



    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Nome</th>
                <th>Produto(s)</th>
                <th>Peso</th>
                <th>Qtd</th>
                <th>Valor</th>
                <th>Tipo</th>
                <th>Colaborador</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                    $buscar_produtos = $conn->prepare("SELECT p.nome, p.tipo, iv.kg, iv.quantidade, iv.valor 
                        FROM itens_venda iv 
                        INNER JOIN produtos p ON p.id = iv.produto_id 
                        WHERE iv.vendas_id = ?");
                    $buscar_produtos->bind_param("i", $row['id']);
                    $buscar_produtos->execute();
                    $result_produtos = $buscar_produtos->get_result();
                    $produtos = $result_produtos->fetch_all(MYSQLI_ASSOC);
                    $desconto = $row['desconto'] ?? 0;

                    $nomes = $kgs = $quantidades = $valores = $tipos = [];
                    $total_venda = 0;
                    foreach ($produtos as $produto) {
                        $nomes[] = htmlspecialchars($produto['nome']);
                        $tipos[] = htmlspecialchars($produto['tipo'] ?? '---');
                        $kgs[] = htmlspecialchars($produto['kg']);
                        $quantidades[] = htmlspecialchars($produto['quantidade']);
                        $valores[] = 'R$ ' . number_format($produto['valor'], 2, ',', '.');

                        $total_venda += ($produto['valor']);
                    }
                    ?>
                    <tr <?= $row['status'] == 'Pago' ? 'class="verde"' : '' ?>>
                        <td><?= date('d/m/Y', strtotime($row['data_cadastro'])) ?></td>
                        <td><?= htmlspecialchars($row['cliente']) ?></td>
                        <td><?= implode('<br><br>', $nomes) ?></td>
                        <td>
                            <?php
                            $itens = [];
                            foreach ($tipos as $i => $tipo) {
                                $valor = $kgs[$i] ?? '0,00';

                                if (str_contains(strtolower($tipo), 'ml')) {
                                    $itens[] = str_replace('.', ',', $valor) . ' ml';
                                } elseif (str_contains(strtolower($tipo), 'diversos')) {
                                    $itens[] = str_replace('.', ',', $valor) . ' kg';
                                } elseif (str_contains(strtolower($tipo), 'm²') || str_contains(strtolower($tipo), 'm2') || str_contains(strtolower($tipo), 'm2')) {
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
                        <!-- <td><?= htmlspecialchars($row['descricao']) ?></td> -->
                        <td style="display: flex; flex-direction: column; gap: 4px; align-items: center;">
                            <form action="<?= SITE ?>modulos/vendas/recibo.php" method="POST" target="_blank">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn imprimir" style="background-color: #17a2b8; color: white;">🖨️ Imprimir</button>
                            </form>
                            <form action="editar_venda" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn editar">✏️ Editar</button>
                            </form>
                            <form action="excluir_venda" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn excluir" onclick="return confirm('Tem certeza que deseja excluir esta venda?')">🗑️Excluir</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="10" style="text-align: right; font-weight: bold; background-color: #f9f9f9;">
                            Total da venda: R$ <?= number_format($total_venda, 2, ',', '.') ?>
                            <? if ($desconto) { ?>
                                | Total desconto: <?= ($desconto) ?>%
                                <?php
                                $desconto = (100 - $desconto);
                                $desconto = ($desconto / 100);
                                ?>
                                | Total a pagar: R$ <?= number_format($total_venda * $desconto, 2, ',', '.' ) ?>
                            <? } ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">Nenhuma venda encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <script>
        function formatarMoeda(valor) {
            valor = valor.replace(/\D/g, "");
            valor = (valor / 100).toFixed(2) + '';
            valor = valor.replace(".", ",");
            valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            return "R$ " + valor;
        }

        document.getElementById('valorFormatado').addEventListener('input', function() {
            let campo = this;
            let valorNumerico = campo.value.replace(/\D/g, '');
            campo.value = formatarMoeda(valorNumerico);
        });

        // Limpar o valor formatado antes de enviar
        function prepararEnvioFiltro() {
            const valorFormatado = document.getElementById("valorFormatado").value;
            const valorNumerico = valorFormatado
                .replace("R$", "")
                .replace(/\./g, "")
                .replace(",", ".")
                .trim();

            document.getElementById("valor").value = valorNumerico;

            return true;
        }
    </script>




</body>

</html>