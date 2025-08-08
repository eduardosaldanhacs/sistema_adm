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


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Produtos</title>
    <style>
        .menu-item {
            margin: 0 15px;
            text-align: center;
            color: white;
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
            background: #1e1e1e;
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


        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .top-bar .filtros,
            .top-bar .exportar,
            .top-bar .novo-produto-container {
                width: 100%;
                text-align: left;
                margin-bottom: 10px;
            }

            .top-bar .novo-produto-container {
                text-align: right;
            }

            .top-bar .exportar {
                text-align: center;
            }
        }


        .top-bar .btn,
        .top-bar .btn-novo {
            width: 100%;
            /* margin-top: 8px; */
        }

        .top-bar form.filtro {
            flex-wrap: wrap;
            justify-content: flex-start;
        }
        


        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .top-bar .btn-novo {
            background-color: #28a745;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
        }

        .top-bar .btn-novo:hover {
            background-color: #218838;
        }

        form.filtro {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            /* background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1); */
        }

        form.filtro input,
        form.filtro select {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        tr th,
        tr td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: center !important;
        }

        th {
            background: #333;
            color: white;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .btn {
            padding: 6px 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn:hover {
            background: #0056b3;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #b02a37;
        }

        .pagination {
            text-align: center;
            margin-top: 20px;
        }

        .pagination a {
            padding: 6px 10px;
            margin: 0 2px;
            background: #eee;
            text-decoration: none;
            border-radius: 4px;
        }

        .pagination a.active {
            background: #333;
            color: white;
        }

        .pagination a:hover {
            background: #ccc;
        }

        .acoes {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .acoes a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 4px;
            color: white;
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

        .novo-produto {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            margin-left: 10px;
        }

        .icon {
            vertical-align: middle;
            margin-right: 4px;
        }
        input {
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <h2>Lista de Produtos</h2>

    <form method="GET" class="filtro">
        <div class="top-bar full-width-bar" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">

            <!-- Filtros à esquerda -->
            <div class="filtros" style="flex: 1; display: flex; align-items: center; gap: 10px;">
                <form method="GET" class="filtro" style="display: flex; align-items: center; gap: 10px; background: transparent; box-shadow: none; margin: 0;">
                    <input type="text" name="nome" placeholder="Nome" value="<?= htmlspecialchars($filtro_nome) ?>">
                    <input type="text" name="tipo" placeholder="Tipo" value="<?= htmlspecialchars($filtro_tipo) ?>">
                    <button type="submit" class="btn" style="background-color: #ffc107; color: black;">🔍 Filtrar</button>
                </form>
            </div>

            <!-- Botão exportar centralizado -->
            <div class="exportar" style="text-align: center;">
                <a href="modulos/produtos/exportar_excel_produtos.php" class="btn" style="background-color:#17a2b8; white-space: nowrap;">📄 Exportar Excel</a>
                <!-- <a href="exportar_pdf_produtos.php" class="btn" style="background-color:#6c757d;">📕 Exportar PDF</a> -->
            </div>

            <!-- Botão novo à direita -->
            <div class="novo-produto-container" style="text-align: right;">
                <a href="cadastro_produtos" class="btn-novo" style="white-space: nowrap;">+ Novo Produto</a>
            </div>

        </div>


    </form>



    <table>
        <thead>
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
                            <form action="<?= SITE ?>editar_produto" method="GET">
                                <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                <button type="submit" class="btn btn-editar">✏️ Editar</button>
                            </form>
                            <form action="<?= SITE ?>excluir_produto" method="POST">
                                <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                <button type="submit" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este produto?')">🗑️ Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>

    <?php if ($total_paginas > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <a href="?pagina=<?= $i ?>&ordem=<?= $ordem ?>&direcao=<?= $direcao ?><?= !empty($filtro_nome) ? '&nome=' . urlencode($filtro_nome) : '' ?><?= !empty($filtro_tipo) ? '&tipo=' . urlencode($filtro_tipo) : '' ?>" class="<?= $pagina == $i ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>


</body>

</html>