<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Filtros
$filtroEmpresa = $_GET['empresa'] ?? '';
$filtroStatus = $_GET['status'] ?? '';
$filtroCategoria = $_GET['categoria'] ?? '';
$filtroDataIni = $_GET['data_ini'] ?? '';
$filtroDataFim = $_GET['data_fim'] ?? '';

// Monta query dinâmica
$sql = "SELECT * FROM contas_pagar WHERE 1";
if ($filtroEmpresa) $sql .= " AND empresa LIKE '%$filtroEmpresa%'";
if ($filtroStatus) $sql .= " AND status = '$filtroStatus'";
if ($filtroCategoria) $sql .= " AND categoria LIKE '%$filtroCategoria%'";
if ($filtroDataIni) $sql .= " AND vencimento >= '$filtroDataIni'";
if ($filtroDataFim) $sql .= " AND vencimento <= '$filtroDataFim'";
$sql .= " ORDER BY vencimento DESC";

// Paginação
$pagina = $_GET['pagina'] ?? 1;
$porPagina = 50;
$inicio = ($pagina - 1) * $porPagina;

$sqlPaginada = $sql . " LIMIT $inicio, $porPagina";
$result = $conn->query($sqlPaginada);

// Total de registros
$totalRegistros = $conn->query(str_replace("SELECT *", "SELECT COUNT(*) AS total", $sql))->fetch_assoc()['total'];
$totalPaginas = ceil($totalRegistros / $porPagina);
?>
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


    /* .filtro {
        margin-bottom: 15px;
        background: white;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 0 5px #ccc;
    } */

    .filtro label {
        margin-right: 10px;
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
    }

    .excluir {
        background-color: #dc3545;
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

    #form-contas input {
        text-transform: uppercase;
    }

    .total {
        text-align: right;
        font-weight: bold;
        margin-top: 20px;
    }

    .cinza {
        background-color: #ccc;
    }

    .verde {
        background-color: #94ffad;
    }

    .vermelho {
        background-color: #ff6868;
    }

    select {
        padding: 4px 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
</style>


<h2 style="text-align:center;">Contas a Pagar</h2>
<form class="filtro" method="GET" id="form-contas">
    <label>Empresa: <input type="text" name="empresa" value="<?= htmlspecialchars($filtroEmpresa) ?>"></label>
    <label>Status:
        <select name="status">
            <option value="">Todos</option>
            <option value="Pago" <?= $filtroStatus == 'Pago' ? 'selected' : '' ?>>Pago</option>
            <option value="Não Pago" <?= $filtroStatus == 'Não Pago' ? 'selected' : '' ?>>Não Pago</option>
            <option value="Cancelado" <?= $filtroStatus == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
        </select>
    </label>
    <label>Categoria: <input type="text" name="categoria" value="<?= htmlspecialchars($filtroCategoria) ?>"></label>
    <label>Data Venc. de: <input type="date" name="data_ini" value="<?= $filtroDataIni ?>"></label>
    <label>até: <input type="date" name="data_fim" value="<?= $filtroDataFim ?>"></label>
    <br><br>
    <button type="submit" class="btn" style="background-color: #ffc107; color: black;">🔍 Filtrar</button>
    <a href="cadastro_conta_pagar" class="btn" style="background-color: #007bff; color: white; text-decoration: none;">Nova Conta Pagar</a>
</form>

<table>
    <thead>
        <tr>
            <th>Empresa</th>
            <th>Forma Pgto</th>
            <th>Categoria</th>
            <th>Dt Lançamento</th>
            <th>Dt Pagamento</th>
            <th>Vencimento</th>
            <th>Parcela</th>
            <th>Valor</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php $total_pago = 0;
        $total_nao_pago = 0; ?>
        <?php while ($row = $result->fetch_assoc()):
            $classe = '';
            if ($row['status'] == 'Pago') $classe = 'verde';
            elseif ($row['status'] == 'Cancelado') $classe = 'cinza';
            elseif ($row['status'] == 'Não Pago') $classe = 'vermelho';
            else {
                $classe = 'cinza';
            }
            if ($row['status'] === 'Pago') {
                $total_pago += $row['valor'];
            } else {
                $total_nao_pago += $row['valor'];
            }
        ?>
            <tr class="<?= $classe ?>" data-id="<?= $row['id'] ?>">
                <td><?= htmlspecialchars($row['empresa']) ?></td>
                <td><?= $row['forma_pagamento'] ?></td>
                <td><?= $row['categoria'] ?></td>
                <td><?= date('d/m/Y', strtotime($row['data_lancamento'])) ?></td>
                <td><?= $row['data_pagamento'] != '0000-00-00' ? date('d/m/Y', strtotime($row['data_pagamento'])) : '---' ?></td>
                <td><?= date('d/m/Y', strtotime($row['vencimento'])) ?></td>
                <td><?= $row['parcela'] ?></td>
                <td>R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
                <!-- <td><?= $row['status'] ?></td> -->

                <td>
                    <select class="status-select" data-id="<?= $row['id'] ?>">
                        <?php foreach (['Não Pago', 'Cancelado', 'Pago'] as $option): ?>
                            <option value="<?= $option ?>" <?= $row['status'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <div style="display: flex; align-items:center; justify-content: center; margin-top:10px">
                        <form action="<?= SITE ?>editar_conta_pagar" method="GET">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-editar">✏️ Editar</button>
                        </form>
                        <form action="<?= SITE ?>excluir_conta_pagar" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir esta conta a pagar?')">🗑️ Excluir</button>
                        </form>
                    </div>
                </td>



                <!-- <td>
                    <a href="editar_conta_pagar.php?id=<?= $row['id'] ?>" class="btn editar"> ✏️Editar</a>
                    <a href="excluir_conta_pagar.php?id=<?= $row['id'] ?>" class="btn excluir" onclick="return confirm('Tem certeza que deseja excluir esta conta?')">🗑️Excluir</a>
                </td> -->
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div style="margin-top: 20px; text-align:center;">
    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a href="?pagina=<?= $i ?>&<?= http_build_query($_GET) ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>
<p class="total" style="color:green;">Total Pago: R$ <span id="total-recebido"><?= number_format($total_pago, 2, ',', '.') ?></span></p>
<p class="total" style="color:red;">Total a Pagar: R$ <span id="total-a-receber"><?= number_format($total_nao_pago, 2, ',', '.') ?></span></p>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('change', '.status-select', function() {
        const select = $(this);
        const id = select.data('id');
        const novoStatus = select.val();
        const linha = document.querySelector(`tr[data-id="${id}"]`);

        $.ajax({
            url: '<?= SITE ?>modulos/contas_pagar/atualiza_status.php',
            type: 'POST',
            dataType: 'json',
            data: {
                id: id,
                status: novoStatus
            },
            success: function(response) {
                if (response.success) {
                    $('#total-recebido').text(response.total_pago);
                    $('#total-a-receber').text(response.total_nao_pago);
                    // Atualiza a classe da linha
                    linha.classList.toggle('verde', novoStatus === 'Pago');
                    linha.classList.toggle('vermelho', novoStatus === 'Não Pago');
                    linha.classList.toggle('cinza', novoStatus === 'Cancelado');
                } else {
                    alert('Erro: ' + response.message);
                }
            },
            error: function() {
                alert('Erro ao atualizar o status.');
            }
        });
    });
</script>