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
    .menu-item:hover {
        opacity: 0.7;
    }


    .total {
        text-align: right;
        font-weight: bold;
        margin-top: 20px;
    }

    .cinza {
        background-color: #ccc;
    }


</style>


<div class="top-bar bg-black2 text-white p-3">
    <h2 style="text-align:center;">Contas a Pagar</h2>
    <form class="filtro" method="GET" id="form-filtro">
        <div class="col-12">
            <div class="row justify-content-between align-items-center">
                <div class="col-4">
                    <label class="form-label">Empresa:</label>
                    <input type="text" name="empresa" class="form-control" value="<?= htmlspecialchars($filtroEmpresa) ?>">
                </div>
                <div class="col-2">
                    <label class="form-label">Status: </label>
                    <select name="status" class="form-select">
                        <option value="">Todos</option>
                        <option value="Pago" <?= $filtroStatus == 'Pago' ? 'selected' : '' ?>>Pago</option>
                        <option value="Não Pago" <?= $filtroStatus == 'Não Pago' ? 'selected' : '' ?>>Não Pago</option>
                        <option value="Cancelado" <?= $filtroStatus == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                    </select>
                </div>
                <div class="col-2">
                    <label class="form-label">Categoria: </label>
                    <input type="text" name="categoria" class="form-control" value="<?= htmlspecialchars($filtroCategoria) ?>">
                </div>
                <div class="col-2" title="Data de Vencimento (inicio)">
                    <label class="form-label">Dt. Venc. <span>(inicio): </span></label>
                    <input type="date" name="data_ini" class="form-control" value="<?= $filtroDataIni ?>">
                </div>
                <div class="col-2" title="Data de Vencimento (fim)">
                    <label class="form-label">(fim): </label>
                    <input type="date" name="data_fim" class="form-control" value="<?= $filtroDataFim ?>">
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" class="btn btn-orange text-light"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>
                <a href="cadastro_conta_pagar" class="btn btn-success text-light"><i class="fa-solid fa-plus"></i> Conta Pagar</a>
            </div>
        </div>
</div>
</form>
</div>

<div class="container-fluid">
    <table class="table table-light table-striped table-hover table-bordered border-dark align-middle">
        <thead class="table-dark table-bordered border-dark">
            <tr>
                <th scope="col">Empresa</th>
                <th scope="col">Forma Pgto</th>
                <th scope="col">Categoria</th>
                <th scope="col">Dt Lançamento</th>
                <th scope="col">Dt Pagamento</th>
                <th scope="col">Vencimento</th>
                <th scope="col">Parcela</th>
                <th scope="col">Valor</th>
                <th scope="col">Status</th>
                <th scope="col">Ações</th>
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
                        <select class="status-select form-select" data-id="<?= $row['id'] ?>">
                            <?php foreach (['Não Pago', 'Cancelado', 'Pago'] as $option): ?>
                                <option value="<?= $option ?>" <?= $row['status'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <div style="display: flex; align-items:center; justify-content: center; margin-top:10px">
                            <form action="<?= SITE ?>cadastro_conta_pagar" method="GET">
                                <input type="hidden" name="id" value="<?= encryptId($row['id']) ?>">
                                <button type="submit" class="btn btn-primary me-2"><i class="fa-solid fa-pen-to-square text-white"></i></button>
                            </form>
                            <form action="<?= SITE ?>excluir_conta_pagar" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este cliente?')"><i class="fa-solid fa-trash-can text-white"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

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