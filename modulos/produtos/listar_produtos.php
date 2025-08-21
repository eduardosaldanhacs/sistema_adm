<?php
// logout no sistema

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$filtro_nome = $_GET['nome'] ?? '';
$filtro_tipo = $_GET['tipo'] ?? '';
$ordem = $_GET['ordem'] ?? 'nome';
$direcao = $_GET['direcao'] ?? 'ASC';
$pagina = $_GET['pagina'] ?? 1;
$limite = 50;
$offset = ($pagina - 1) * $limite;

// Conta o total de registros
$sql_total = "SELECT COUNT(*) as total FROM produtos WHERE 1";
$params = [];
$tipos = '';

if (!empty($filtro_nome)) {
    $sql_total .= " AND nome LIKE ?";
    $params[] = "%$filtro_nome%";
    $tipos .= 's';
}
if (!empty($filtro_tipo)) {
    $sql_total .= " AND tipo LIKE ?";
    $params[] = "%$filtro_tipo%";
    $tipos .= 's';
}

$stmt_total = $conn->prepare($sql_total);
if (!empty($params)) {
    $stmt_total->bind_param($tipos, ...$params);
}
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_registros = $result_total->fetch_assoc()['total'];
$total_paginas = ceil($total_registros / $limite);

// Consulta os produtos com paginação e ordenação
$sql = "SELECT * FROM produtos WHERE 1";
$params = [];
$tipos = '';

if (!empty($filtro_nome)) {
    $sql .= " AND nome LIKE ?";
    $params[] = "%$filtro_nome%";
    $tipos .= 's';
}
if (!empty($filtro_tipo)) {
    $sql .= " AND tipo LIKE ?";
    $params[] = "%$filtro_tipo%";
    $tipos .= 's';
}

$sql .= " ORDER BY $ordem $direcao LIMIT ? OFFSET ?";
$params[] = $limite;
$params[] = $offset;
$tipos .= 'ii';

$stmt = $conn->prepare($sql);
$stmt->bind_param($tipos, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$produtos = $result->fetch_all(MYSQLI_ASSOC);
?>

<title>Lista de Produtos</title>
<div class="top-bar bg-black2 text-white p-3">
    <h2 class="text-center;">Lista de Produtos</h2>
    <form method="GET" id="form-folha" class="row align-items-center justify-content-center">
        <div class="col-10">
            <div class="row align-items-center justify-content-center">
                <div class="col-4">
                    <label for="nome">Nome: </label>
                    <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($filtro_nome) ?>">
                </div>
                <div class="col-4">
                    <label for="tipo">Tipo: </label>
                    <input type="text" name="tipo" class="form-control" value="<?= htmlspecialchars($filtro_tipo) ?>">
                </div>

                <div class="button-group text-center mt-2">
                    <button type="submit" class="btn btn-orange text-light"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>

                    <a href="modulos/produtos/exportar_excel_produtos.php" class="btn" style="background-color:#17a2b8; white-space: nowrap;"><i class="fa-solid fa-file-lines"></i> Excel</a>

                    <a href="cadastro_produtos" class="btn btn-success text-light"><i class="fa-solid fa-plus"></i> Produto</a>
                </div>
            </div>
        </div>
    </form>
</div>


<div class="container-fluid">
    <table class="table table-light table-striped table-hover table-bordered border-dark align-middle">
        <thead class="table-dark table-bordered border-dark">
            <tr>
                <th>
                    <a href="?ordem=nome&direcao=<?= $ordem === 'nome' && $direcao === 'ASC' ? 'DESC' : 'ASC' ?>" style="color:white; text-decoration: none;">Nome</a>
                </th>
                <th>
                    <a href="?ordem=tipo&direcao=<?= $ordem === 'tipo' && $direcao === 'ASC' ? 'DESC' : 'ASC' ?>" style="color:white; text-decoration: none;">Tipo</a>
                </th>
                <th>
                    <a href="?ordem=valor&direcao=<?= $ordem === 'valor' && $direcao === 'ASC' ? 'DESC' : 'ASC' ?>" style="color:white; text-decoration: none;">Valor (R$)</a>
                </th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($produtos) === 0): ?>
                <tr>
                    <td colspan="4">Nenhum produto encontrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?= ($produto['nome']) ?></td>
                        <td><?= ($produto['tipo']) ?></td>
                        <td><?= number_format($produto['valor'], 2, ',', '.') ?></td>
                        <td class="acoes">
                            <div style="display: flex; align-items:center; justify-content: center; margin-top:10px">
                                <form action="<?= SITE ?>editar_produto" method="GET">
                                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                    <button type="submit" class="btn btn-primary me-2"><i class="fa-solid fa-pen-to-square text-white"></i> Editar</button>
                                </form>
                                <form action="<?= SITE ?>excluir_produto" method="POST">
                                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este produto?')"><i class="fa-solid fa-trash-can text-white"></i> Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?php if ($total_paginas > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
            <a href="?pagina=<?= $i ?>&ordem=<?= $ordem ?>&direcao=<?= $direcao ?><?= !empty($filtro_nome) ? '&nome=' . urlencode($filtro_nome) : '' ?><?= !empty($filtro_tipo) ? '&tipo=' . urlencode($filtro_tipo) : '' ?>" class="<?= $pagina == $i ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>