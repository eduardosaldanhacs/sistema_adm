<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';
$nome = $_GET['nome'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM folha_pagamento WHERE 1=1";

if (!empty($data_inicio) && !empty($data_fim)) {
    $sql .= " AND data_cadastro BETWEEN '$data_inicio' AND '$data_fim'";
}
if (!empty($nome)) {
    $nome = $conn->real_escape_string($nome);
    $sql .= " AND nome_funcionario LIKE '%$nome%'";
}
if (!empty($status)) {
    $sql .= " AND status = '$status'";
}

$sql .= " ORDER BY data_cadastro DESC";
$result = $conn->query($sql);
?>
<title>Folha de Pagamento</title>

<div class="top-bar bg-black2 text-white p-3">
    <h2 class="text-center;">Listagem da Folha de Pagamento</h2>
    <form method="GET" id="form-folha" class="row align-items-center justify-content-center">
        <div class="col-10">
            <div class="row align-items-center justify-content-center">
                <div class="col-4">
                    <label class="form-label">Nome: </label>
                    <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($nome) ?>" placeholder="Funcionário">
                </div>

                <div class="col-3">
                    <label class="form-label">De:</label>
                    <input type="date" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
                </div>

                <div class="col-3">
                    <label class="form-label">Até: </label>
                    <input type="date" name="data_fim" class="form-control" value="<?= $data_fim ?>">
                </div>

                <div class="col-2">
                    <label class="form-label">Status: </label>
                    <select name="status" class="form-select">
                        <option value="">Todos</option>
                        <option value="Ativo" <?= $status == 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                        <option value="Inativo" <?= $status == 'Inativo' ? 'selected' : '' ?>>Inativo</option>
                    </select>
                </div>

                <div class="button-group text-center mt-2">
                    <button type="submit" class="btn btn-orange text-light"><i class="fa-solid fa-magnifying-glass"></i> Filtrar</button>

                    <a href="<?= SITE ?>modulos/folha_pagamento/exportar_folha_excel.php?data_inicio=<?= $data_inicio ?>&data_fim=<?= $data_fim ?>&nome=<?= urlencode($nome) ?>&status=<?= $status ?>" class="btn btn-primary text-light"><i class="fa-solid fa-file-lines"></i> Excel</a>

                    <a href="folha_pagamento" class="btn btn-success text-light"><i class="fa-solid fa-plus"></i> Folha de Pagamento</a>
                </div>
            </div>
        </div>
    </form>
</div>



<div class="container-fluid">
    <table class="table table-light table-striped table-hover table-bordered border-dark align-middle">
        <thead class="table-dark table-bordered border-dark">
            <tr>
                <th>Data</th>
                <th>Funcionário</th>
                <th>CPF</th>
                <th>Função</th>
                <th>Salário</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= date("d/m/Y", strtotime($row['data_cadastro'])) ?></td>
                    <td><?= htmlspecialchars($row['nome_funcionario']) ?></td>
                    <td><?= htmlspecialchars($row['cpf']) ?></td>
                    <td><?= htmlspecialchars($row['funcao']) ?></td>
                    <td>R$ <?= number_format($row['salario'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <div style="display: flex; align-items:center; justify-content: center; margin-top:10px">
                            <form action="<?= SITE ?>editar_folha" method="GET">
                                <input type="hidden" name="id" value="<?= ($row['id']) ?>">
                                <button type="submit" class="btn btn-primary me-2"><i class="fa-solid fa-pen-to-square text-white"></i></button>
                            </form>
                            <form action="<?= SITE ?>excluir_folha" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este folha de pagamento?')"><i class="fa-solid fa-trash-can text-white"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>