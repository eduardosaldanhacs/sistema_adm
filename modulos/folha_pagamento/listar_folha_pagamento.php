<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

//$result = $conn->query("SELECT * FROM folha_pagamento ORDER BY data_cadastro DESC");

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


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Folha de Pagamento</title>
    <style>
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
            padding: 20px;
        }

        .menu {
            display: flex;
            justify-content: center;
            background-color: rgb(248, 245, 245);
            padding: 10px;
        }

        .menu-item img {
            width: 40px;
            height: 40px;
            display: block;
            margin: 0 auto 5px auto;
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

        a.btn {
            padding: 6px 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn-delete {
            background: red;
        }

        .btn-delete:hover {
            background: darkred;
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
        #form-folha {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #form-folha input,
        #form-folha select {
            text-transform: uppercase;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 5px;
        }

    </style>
</head>

<body>
    <h2 style="text-align: center;">Listagem da Folha de Pagamento</h2>

    <div class="filtro-container">
        <form method="GET" id="form-folha">
            <label>De:
                <input type="date" name="data_inicio" value="<?= $data_inicio ?>">
            </label>
            <label>Até:
                <input type="date" name="data_fim" value="<?= $data_fim ?>">
            </label>
            <label>Nome:
                <input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>" placeholder="Funcionário">
            </label>
            <label>Status:
                <select name="status">
                    <option value="">Todos</option>
                    <option value="Ativo" <?= $status == 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                    <option value="Inativo" <?= $status == 'Inativo' ? 'selected' : '' ?>>Inativo</option>
                </select>
            </label>
            <button type="submit" class="btn" style="background-color: #ffc107; color: black;">🔍 Filtrar</button>



            <a href="<?= SITE ?>modulos/folha_pagamento/exportar_folha_excel.php?data_inicio=<?= $data_inicio ?>&data_fim=<?= $data_fim ?>&nome=<?= urlencode($nome) ?>&status=<?= $status ?>" class="btn" style="background-color: green; color: white;">Exportar Excel</a>
            <a href="folha_pagamento" class="btn" style="background-color: #007bff; color: white; text-decoration: none;">Nova Folha</a>
        </form>
    </div><br>
    <table>
        <thead>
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



                    <td style="display: flex; justify-content: center;">
                        <form action="<?= SITE ?>editar_folha" method="GET">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-editar">✏️ Editar</button>
                        </form>
                        <form action="<?= SITE ?>excluir_folha" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir esta folha de pagamento?')">🗑️ Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>

</html>