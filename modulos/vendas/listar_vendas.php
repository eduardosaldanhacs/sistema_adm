<?php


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
?>
<title>Listagem de Vendas</title>
<div class="top-bar bg-black2 text-white p-3">
    <h2 style="text-align: center;">Listagem de Vendas</h2>
    <!-- Formulário centralizado com filtro e exportação -->
    <form method="GET" onsubmit="return prepararEnvioFiltro()" class="filtro" id="form-vendas">
        <div class="row align-items-center justify-content-center">
            <div class="col-10">
                <div class="row justify-content-center align-items-center">
                    <div class="col-4">
                        <label for="">Cliente:</label>
                        <input type="text" name="nome" placeholder="Nome do cliente" class="form-control" value="<?= htmlspecialchars($_GET['nome'] ?? '') ?>">
                    </div>
                    <div class="col-4">
                        <label for="">Produto: </label>
                        <input type="text" name="produto" placeholder="Produto" class="form-control" value="<?= htmlspecialchars($_GET['produto'] ?? '') ?>">
                    </div>
                    <div class="col-2">
                        <label for="">De:</label>
                        <input type="date" name="data_inicial" class="form-control" value="<?= htmlspecialchars($_GET['data_inicial'] ?? '') ?>">
                    </div>
                    <div class="col-2">
                        <label for="">Até:</label>
                        <input type="date" name="data_final" class="form-control" value="<?= htmlspecialchars($_GET['data_final'] ?? '') ?>">
                    </div>
                    <div class="button-group text-center mt-2">
                        <button type="submit" class="btn btn-orange text-light"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>

                        <a href="modulos/vendas/exportar_vendas_excel.php" class="btn btn-primary text-light"><i class="fa-solid fa-file-lines"></i> Excel</a>

                        <a href="cadastro_vendas" class="btn btn-success text-light"><i class="fa-solid fa-plus"></i>Nova Venda</a>
                    </div>
                    <input type="hidden" id="valor" name="valor" class="form-control" value="<?= htmlspecialchars($_GET['valor'] ?? '') ?>">
                </div>
            </div>
        </div>
</div>
</form>
</div>

<div class="container-fluid">
    <table class="table table-light table-striped table-bordered border-dark align-middle">
        <thead class="table-dark table-bordered border-dark">
            <tr>
                <th scope="col">Data</th>
                <th scope="col">Nome</th>
                <th scope="col">Produto(s)</th>
                <th scope="col">Peso</th>
                <th scope="col">Qtd</th>
                <th scope="col">Valor</th>
                <th scope="col">Tipo</th>
                <th scope="col">Colaborador</th>
                <th scope="col">Status</th>
                <th scope="col">Ações</th>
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
                        <td><?= implode('<br>', $nomes) ?></td>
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
                            echo implode('<br>', $itens);
                            ?>
                        </td>
                        <td><?= implode('<br>', $quantidades) ?></td>
                        <td><?= implode('<br>', $valores) ?></td>
                        <td><?= htmlspecialchars($row['tipo_pagamento']) ?></td>
                        <td><?= ($row['colaborador']) ?></td>
                        <td><?= htmlspecialchars($row['status']) ?></td>
                        <!-- <td><?= htmlspecialchars($row['descricao']) ?></td> -->
                        <td>
                            <div class="d-flex justify-content-center align-items-center gap-1">
                                <form action="<?= SITE ?>modulos/vendas/recibo.php" method="POST" target="_blank">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-success"><i class="fa-solid fa-print text-white"></i></button>
                                </form>
                                <form action="editar_venda" method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-pen-to-square text-white"></i></button>
                                </form>
                                <form action="excluir_venda" method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir esta venda?')"><i class="fa-solid fa-trash-can text-white"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="12" class="orange-line">
                            Total da venda: R$ <?= number_format($total_venda, 2, ',', '.') ?>
                            <? if ($desconto) { ?>
                                | Total desconto: <?= ($desconto) ?>%
                                <?php
                                $desconto = (100 - $desconto);
                                $desconto = ($desconto / 100);
                                ?>
                                | Total a pagar: R$ <?= number_format($total_venda * $desconto, 2, ',', '.') ?>
                            <? } ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td>Nenhuma venda encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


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