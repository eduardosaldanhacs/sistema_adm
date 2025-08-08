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
}
elseif (!empty($data_inicio)) {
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

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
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
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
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
    </style>
</head>

<body>
    <!-- Formulário de Cadastro de Clientes -->
    <div id="form-clientes" style="display: none; padding: 20px; background: #fff; max-width: 800px; margin: 20px auto; border-radius: 8px;">
        <h2>Cadastro de Clientes</h2>
        <form method="POST" action="cadastro_clientes">
            <label>Status:</label>
            <select name="status" required>
                <option value="Ativo">Ativo</option>
                <option value="Inativo">Inativo</option>
            </select><br><br>

            <label>Tipo de Pessoa:</label>
            <select name="tipo_pessoa" id="tipo_pessoa" required>
                <option value="cpf">Física</option>
                <option value="cnpj">Jurídica</option>
            </select><br><br>

            <label id="label_documento">CPF:</label>
            <input type="text" name="documento" id="documento" required><br><br>

            <label>Data do Registro:</label>
            <input type="date" name="data_registro" required><br><br>

            <label>Nome:</label>
            <input type="text" name="nome" id="nome" required style="text-transform: uppercase;"><br><br>

            <label>CEP:</label>
            <input type="text" name="cep" id="cep" required><br><br>

            <label>Endereço:</label>
            <input type="text" name="endereco" id="endereco" required><br><br>

            <label>Bairro:</label>
            <input type="text" name="bairro" id="bairro" required><br><br>

            <div style="display: flex; gap: 10px; align-items: flex-start;">
                <div>
                    <label>Número:</label><br>
                    <input type="text" name="numero" id="numero" maxlength="7" style="width: 100px;">
                </div>

                <div style="flex: 1;">
                    <label>Complemento:</label><br>
                    <input type="text" name="complemento" id="complemento" style="width: 100%;">
                </div>
            </div><br>

            <label>Telefone:</label>
            <input type="text" name="telefone" id="telefone"><br><br>

            <label>Email:</label>
            <input type="email" name="email"><br><br>

            <input type="submit" value="Cadastrar">
        </form>
    </div>


    <h2>Lista de Clientes</h2>

    <div class="top-bar">
        <form method="GET" class="filtro" style="display: flex; align-items: center; gap: 10px;">
            <input type="text" name="nome" placeholder="Nome" value="<?= htmlspecialchars($nome) ?>" style="text-transform: uppercase;">
            <select name="status">
                <option value="">Status</option>
                <option value="Ativo" <?= $status == 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                <option value="Inativo" <?= $status == 'Inativo' ? 'selected' : '' ?>>Inativo</option>
            </select>
            <!-- <input type="date" name="data_registro" value="<?= $data_registro ?>"> -->
            <label for="">De:</label>
            <input type="date" name="data_inicio" value="<?= htmlspecialchars($_GET['data_inicio'] ?? '') ?>">
            <label for="">Até:</label>
            <input type="date" name="data_fim" value="<?= htmlspecialchars($_GET['data_fim'] ?? '') ?>">




            <select name="tipo_pessoa">
                <option value="">Tipo Pessoa</option>
                <option value="cpf" <?= $tipo_pessoa == 'cpf' ? 'selected' : '' ?>>Física</option>
                <option value="cnpj" <?= $tipo_pessoa == 'cnpj' ? 'selected' : '' ?>>Jurídica</option>
            </select>
            <button type="submit" class="btn" style="background-color: #ffc107; color: black;">
                🔍 Filtrar
            </button>

            <a href="modulos/clientes/exportar_excel.php" class="btn" style="background-color:#17a2b8;">📄 Exportar Excel</a>

            <a href="cadastro_clientes" class="btn-novo">+ Novo Cliente</a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th><?= sort_link('nome', 'Nome', $order, $dir) ?></th>
                <th><?= sort_link('status', 'Status', $order, $dir) ?></th>
                <th><?= sort_link('tipo_pessoa', 'Tipo', $order, $dir) ?></th>
                <th><?= sort_link('documento', 'Documento', $order, $dir) ?></th>
                <th><?= sort_link('data_registro', 'Data Registro', $order, $dir) ?></th>
                <th>Telefone</th>
                <th>Email</th>
                <th>Ações</th>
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
                    <td style="display: flex;">
                        <form action="<?= SITE ?>cadastro_clientes" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-editar">✏️ Editar</button>
                        </form>
                        <!-- <a href="editar_clientes/id=<?= $row["id"] ?>" class='btn btn-editar'>
                    ✏️ Editar
                </a> -->
                        <form action="<?= SITE ?>modulos/clientes/excluir_cliente.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este cliente?')">🗑️ Excluir</button>
                        </form>
                        <!-- <a href='excluir_cliente.php?id=<?= $row["id"] ?>' class='btn btn-excluir' onclick="return confirm('Tem certeza que deseja excluir?')">
                    🗑️ Excluir
                </a> -->
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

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

</body>

</html>