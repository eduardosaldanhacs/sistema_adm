<?php
require_once "conexao.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID não informado.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM vendas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$venda = $result->fetch_assoc();

if (!$venda) {
    echo "Registro não encontrado.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $tipo_pagamento = $_POST['tipo_pagamento'];

    $stmt = $conn->prepare("UPDATE vendas SET status = ?, tipo_pagamento = ? WHERE id = ?");
    $stmt->bind_param("ssi", $status, $tipo_pagamento, $id);
    $stmt->execute();
    alert("Venda atualizada com sucesso!", "contas_receber");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Conta a Receber</title>
</head>
<body>
    <h2>Editar Conta a Receber</h2>
    <form method="POST">
        <label>Status:
            <select name="status" required>
                <option value="Pendente" <?= $venda['status'] === 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                <option value="A Receber" <?= $venda['status'] === 'A Receber' ? 'selected' : '' ?>>A Receber</option>
                <option value="Pago" <?= $venda['status'] === 'Pago' ? 'selected' : '' ?>>Pago</option>
            </select>
        </label><br><br>

        <label>Tipo de Pagamento:
            <select name="tipo_pagamento" required>
                <option value="Dinheiro" <?= $venda['tipo_pagamento'] === 'Dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
                <option value="PIX" <?= $venda['tipo_pagamento'] === 'PIX' ? 'selected' : '' ?>>PIX</option>
                <option value="Crédito" <?= $venda['tipo_pagamento'] === 'Crédito' ? 'selected' : '' ?>>Cartão de Crédito</option>
                <option value="Débito" <?= $venda['tipo_pagamento'] === 'Débito' ? 'selected' : '' ?>>Cartão de Débito</option>
                <option value="Outros" <?= $venda['tipo_pagamento'] === 'Outros' ? 'selected' : '' ?>>Outros</option>
            </select>
        </label><br><br>

        <button type="submit">Salvar</button>
        <a href="contas_receber">Cancelar</a>
    </form>
</body>
</html>
