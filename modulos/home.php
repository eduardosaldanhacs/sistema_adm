<?php
$filtro = '';
if (!empty($_GET['data_inicio']) && !empty($_GET['data_fim'])) {
    $data_inicio = $_GET['data_inicio'];
    $data_fim = $_GET['data_fim'];
    $filtro = "AND v.data_cadastro BETWEEN '$data_inicio' AND '$data_fim'";
} else if (!empty($_GET['data_inicio'])) {
    $data_inicio = $_GET['data_inicio'];
    $filtro = "AND v.data_cadastro >= '$data_inicio'";
} else if (!empty($_GET['data_fim'])) {
    $data_fim = $_GET['data_fim'];
    $filtro = "AND v.data_cadastro <= '$data_fim'";
}

$sql = "SELECT
            v.id,
            c.nome AS cliente,
            v.kg,
            v.quantidade,
            v.valor,
            v.tipo_pagamento,
            v.status,
            v.descricao,
            v.data_cadastro
        FROM
	        vendas v
	    JOIN 
            clientes c ON v.cliente_id = c.id
        WHERE
            1 =1
            $filtro
ORDER BY 
    v.data_cadastro DESC
LIMIT 50
";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$cont = $result->num_rows;
?>
<title>Home</title>
<div class="top-bar bg-black2 text-white p-3">
    <div class="py-2">
        <h2 class="text-center;">Últimas Vendas<?= $filtro ? " - Filtrado" : "" ?></h2>
    </div>
    <form method="GET" class="filtro">
        <div class="row align-items-center justify-content-center">
            <div class="col-10">
                <div class="row justify-content-center align-items-center">
                    <div class="col-md-6">
                        <label for="data_inicio" class="form-label fw-semibold me-2">De:</label>
                        <input type="date" class="form-control text-center" name="data_inicio" id="data_inicio" value="<?= $_GET['data_inicio'] ?? '' ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="data_fim" class="form-label fw-semibold me-2">Até:</label>
                        <input type="date" class="form-control text-center" name="data_fim" id="data_fim" value="<?= $_GET['data_fim'] ?? '' ?>">
                    </div>
                    <div class="button-group text-center mt-1">
                        <button type="submit" class="btn btn-primary mt-1" style="color: black;"><i class="fa-solid fa-magnifying-glass text-white"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>


<div class="container-fluid">
    <table class="table table-light table-striped table-hover table-bordered border-dark align-middle">
        <thead class="table-dark table-bordered border-dark">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Data</th>
                <th scope="col">Cliente</th>
                <th scope="col">Produto(s)</th>
                <th scope="col">KG</th>
                <th scope="col">Quantidade</th>
                <th scope="col">Valor</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $buscar_produtos = $conn->prepare(
                        "SELECT
                            p.nome,
                            iv.kg,
                            iv.quantidade,
                            iv.valor
                        FROM
                            itens_venda iv
                        INNER JOIN
                            produtos p
                        ON
                            p.id = iv.produto_id
                        WHERE
                            iv.vendas_id = ?"
                    );
    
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
                    <tr>
                        <th scope="row"><?= $cont ?></th>
                        <td><?= date('d/m/Y', strtotime($row['data_cadastro'])) ?></td>
                        <td><?= htmlspecialchars($row['cliente']) ?></td>
                        <td><?= implode('<br><br>', $nomes) ?></td>
                        <td><?= implode('<br><br>', formatarKg($kgs)) ?></td>
                        <td><?= implode('<br><br>', $quantidades) ?></td>
                        <td><?= implode('<br><br>', $valores) ?></td>
                    </tr>
                <?php
                    $cont--;
                } ?>
            <? } else { ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Nenhuma venda registrada.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>