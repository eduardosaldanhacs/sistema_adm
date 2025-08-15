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



<title>Fluxo de Caixa</title>
<div class="top-bar bg-black2 text-white p-3">
    <h2 style="text-align: center;">Fluxo de Caixa</h2>
    <form method="GET" class="filtros">
        <div class="row align-items-center justify-content-center">
            <div class="col-10">
                <div class="row justify-content-center align-items-center">
                    <div class="col-3">
                        <label for="">De:</label>
                        <input type="date" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
                    </div>
                    <div class="col-3">
                        <label for="">Até: </label>
                        <input type="date" name="data_fim" class="form-control" value="<?= $data_fim ?>">
                    </div>
                    <div class="button-group text-center mt-2">
                        <button type="submit" class="btn btn-orange text-light"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>
                        <a class="btn btn-success text-light" href="inserir_fluxo_manual"><i class="fa-solid fa-plus"></i> Lançar Movimento</a>
                        <a href="modulos/caixa/exportar_fluxo_excel.php" class="btn btn-primary text-light"><i class="fa-solid fa-file-lines"></i> Excel</a>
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
</div>

<div class="totais">
    <span>Total de Entradas: <strong class="entrada">R$ <?= number_format($total_entradas, 2, ',', '.') ?></strong></span>
    <span>Total de Saídas: <strong class="saida">R$ <?= number_format($total_saidas, 2, ',', '.') ?></strong></span>
    <span>Saldo: <strong style="color: <?= ($total_entradas - $total_saidas >= 0 ? 'green' : 'red') ?>">
            R$ <?= number_format($total_entradas - $total_saidas, 2, ',', '.') ?>
        </strong></span>
</div>