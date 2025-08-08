<?php
session_start();
require_once "conexao.php";

// Proteção opcional
require_once "verifica_permissao.php";
$paginaAtual = basename(__FILE__);
if (!temPermissao($paginaAtual)) {
    echo "Acesso negado para: $paginaAtual com tipo " . ($_SESSION['tipo'] ?? 'indefinido');
    exit;
}

// Inserir nova permissão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_usuario = $_POST['tipo_usuario'] ?? '';
    $pagina = $_POST['pagina'] ?? '';

    if ($tipo_usuario && $pagina) {
        $stmt = $conn->prepare("INSERT INTO permissoes (tipo_usuario, pagina) VALUES (?, ?)");
        $stmt->bind_param("ss", $tipo_usuario, $pagina);
        $stmt->execute();
    }
}

// Buscar permissões existentes
$permissoes = $conn->query("SELECT * FROM permissoes ORDER BY tipo_usuario, pagina");

// Apagar permissão
if (isset($_GET['excluir'])) {
    $id = intval($_GET['excluir']);
    $conn->query("DELETE FROM permissoes WHERE id = $id");
    alert("Permissão excluida com sucesso!", "gerenciar_permissoes");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Permissões</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f9f9f9; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        form { margin-bottom: 20px; }
        input, select { padding: 6px; }
        .btn { padding: 6px 12px; cursor: pointer; background: #007bff; color: #fff; border: none; }
        .btn-danger { background: red; }
    </style>
</head>
<body>

<h2>Gerenciar Permissões</h2>

<form method="POST">
    <label>Tipo de Usuário:</label>
    <select name="tipo_usuario" required>
        <option value="">Selecione</option>
        <option value="admin">Admin</option>
        <option value="vendedor">Vendedor</option>
        <option value="financeiro">Financeiro</option>
        <!-- Adicione mais conforme necessário -->
    </select>

    <label>Página:</label>
    <input type="text" name="pagina" placeholder="ex: vendas.php" required>

    <button type="submit" class="btn">Adicionar Permissão</button>
</form>

<h3>Permissões Cadastradas</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Tipo de Usuário</th>
        <th>Página</th>
        <th>Ação</th>
    </tr>
    <?php while ($row = $permissoes->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['tipo_usuario'] ?></td>
        <td><?= $row['pagina'] ?></td>
        <td><a href="?excluir=<?= $row['id'] ?>" onclick="return confirm('Tem certeza?')" class="btn btn-danger">Excluir</a></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
