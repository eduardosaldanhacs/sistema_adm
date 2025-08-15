<?php 
require_once("../../includes/connect.php");
require_once("../../includes/define.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empresa = strtoupper($_POST['empresa']);
    $forma_pagamento = $_POST['forma_pagamento'];
    $categoria = strtoupper($_POST['categoria']);
    $data_lancamento = $_POST['data_lancamento'];
    $data_pagamento = $_POST['data_pagamento'] ?? null;
    $vencimento = $_POST['vencimento'];
    $parcela = $_POST['parcela'];

    // Remover R$, pontos e trocar vírgula por ponto
    $valor = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor']);

    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO contas_pagar 
        (empresa, forma_pagamento, categoria, data_lancamento, data_pagamento, vencimento, parcela, valor, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $empresa, $forma_pagamento, $categoria, $data_lancamento, $data_pagamento, $vencimento, $parcela, $valor, $status);

    if ($stmt->execute()) {
        alert("Conta cadastrada com sucesso!", "contas_pagar");
        exit;
    } else {
        alert("Erro ao cadastrar a conta!", "contas_pagar");
    }
}
?>