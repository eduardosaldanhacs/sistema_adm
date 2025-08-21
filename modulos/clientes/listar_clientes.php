<?php
// logout no sistema

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$nome = $_GET['nome'] ?? '';
$status = $_GET['status'] ?? '';
$data_registro = $_GET['data_registro'] ?? '';
$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';
$tipo_pessoa = $_GET['tipo_pessoa'] ?? '';
$order = $_GET['order'] ?? 'nome';
$dir = $_GET['dir'] ?? 'asc';
$page = $_GET['page'] ?? 1;
$limit = 50;
$offset = ($page - 1) * $limit;

$where = "WHERE 1=1";
if ($nome != '') $where .= " AND nome LIKE '%$nome%'";
if ($status != '') $where .= " AND status = '$status'";
if ($data_registro != '') $where .= " AND data_registro = '$data_registro'";
if (($data_inicio != '') && ($data_fim != '')) {
    $where .= " AND data_registro BETWEEN '$data_inicio' AND '$data_fim'";
} elseif (!empty($data_inicio)) {
    $where .= " AND data_registro >= '$data_inicio'";
} elseif (!empty($data_fim)) {
    $where .= " AND data_registro <= '$data_fim'";
}


if ($tipo_pessoa != '') $where .= " AND tipo_pessoa = '$tipo_pessoa'";

// Total de registros
$total_sql = "SELECT COUNT(*) as total FROM clientes $where";
$total_result = $conn->query($total_sql)->fetch_assoc();
$total = $total_result['total'];
$total_pages = ceil($total / $limit);

// Consulta com paginação e ordenação
$sql = "SELECT * FROM clientes $where ORDER BY $order $dir LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Função para alternar direção da ordenação
?>


<title>Lista de Clientes</title>
<style>
    h2 {
        text-align: center;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        flex-direction: column;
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

</style>
<div class="top-bar bg-black2 text-white p-3">
    <div class="py-2">
        <h2>Lista de Clientes</h2>
    </div>
    <form method="GET" class="filtro">
        <div style="display: flex; align-items: center; gap: 10px; flex-direction:column">
            <div class="d-flex gap-2 align-items-center justify-content-center">
                <input type="text" name="nome" class="form-control" placeholder="Nome do Cliente" value="<?= htmlspecialchars($nome) ?>">
                <select name="status" class="form-select">
                    <option value="">Status</option>
                    <option value="Ativo" <?= $status == 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                    <option value="Inativo" <?= $status == 'Inativo' ? 'selected' : '' ?>>Inativo</option>
                </select>
                <select name="tipo_pessoa" class="form-control">
                    <option value="">Tipo Pessoa</option>
                    <option value="cpf" <?= $tipo_pessoa == 'cpf' ? 'selected' : '' ?>>Física</option>
                    <option value="cnpj" <?= $tipo_pessoa == 'cnpj' ? 'selected' : '' ?>>Jurídica</option>
                </select>

                <label for="" class="text-uppercase fw-bold fs-6">De:</label>
                <input type="date" name="data_inicio" class="form-control" value="<?= htmlspecialchars($_GET['data_inicio'] ?? '') ?>">
                <label for="" class="text-uppercase fw-bold fs-6">Até:</label>
                <input type="date" name="data_fim" class="form-control" value="<?= htmlspecialchars($_GET['data_fim'] ?? '') ?>">
            </div>

            <div class="button-group mt-2 text-center">
                <button type="submit" class="btn btn-orange text-light">
                    <i class="fa-solid fa-magnifying-glass"></i> Filtrar
                </button>
                <a href="modulos/clientes/exportar_excel.php" class="btn btn-primary text-light"><i class="fa-solid fa-file-lines"></i> Excel</a>
                <a href="cadastro_clientes" class="btn btn-success text-light"><i class="fa-solid fa-user-plus"></i> Novo</a>
            </div>
        </div>
    </form>
</div>

<div class="container-fluid">
    <table class="table table-light table-striped table-hover table-bordered border-dark align-middle">
        <thead class="table-dark table-bordered border-dark">
            <tr>
                <th scope="col"><?= sort_link('nome', 'Nome', $order, $dir) ?></th>
                <th scope="col"><?= sort_link('status', 'Status', $order, $dir) ?></th>
                <th scope="col"><?= sort_link('tipo_pessoa', 'Tipo', $order, $dir) ?></th>
                <th scope="col"><?= sort_link('documento', 'Documento', $order, $dir) ?></th>
                <th scope="col"><?= sort_link('data_registro', 'Data Registro', $order, $dir) ?></th>
                <th scope="col">Telefone</th>
                <th scope="col">Email</th>
                <th scope="col">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['tipo_pessoa'] == 'cnpj' || $row['tipo_pessoa'] == 'Jurídica' ? 'Jurídica' : 'Física' ?></td>
                    <td><?= $row['documento'] ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data_registro'])) ?></td>
                    <td><?= $row['telefone'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td class="d-flex justify-content-center align-items-center gap-2">
                        <form action="<?= SITE ?>cadastro_clientes" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-pen-to-square text-white"></i></button>
                        </form>
                        <form action="<?= SITE ?>modulos/clientes/excluir_cliente.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este cliente?')"><i class="fa-solid fa-trash-can text-white"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php if ($total > 50): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++):
            $params = $_GET;
            $params['page'] = $i;
            $query = http_build_query($params);
        ?>
            <a href="?<?= $query ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
<?php endif; ?>