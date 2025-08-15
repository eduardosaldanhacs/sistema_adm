<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once("../../includes/connect.php");
    require_once("../../includes/define.php");

    $id = $_POST['id'] ? decryptId($_POST['id']) : null;
    echo $id;
    if (!$id) {
        //alert("ID da conta não fornecido.", 'contas_pagar');
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM contas_pagar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $conta = $stmt->get_result()->fetch_assoc();

    if (!$conta) {
        alert("Conta nao encontrada!", 'contas_pagar');

        exit;
    }

    $empresa = strtoupper($_POST['empresa']);
    $forma_pagamento = $_POST['forma_pagamento'];
    $categoria = strtoupper($_POST['categoria']);
    $data_lancamento = $_POST['data_lancamento'];
    $data_pagamento = $_POST['data_pagamento'] ?: null;
    $vencimento = $_POST['vencimento'];
    $parcela = $_POST['parcela'];
    $valor = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor']);
    $status = $_POST['status'];


    $stmt = $conn->prepare("UPDATE contas_pagar SET empresa=?, forma_pagamento=?, categoria=?, data_lancamento=?, data_pagamento=?, vencimento=?, parcela=?, valor=?, status=? WHERE id=?");
    $stmt->bind_param("sssssssssi", $empresa, $forma_pagamento, $categoria, $data_lancamento, $data_pagamento, $vencimento, $parcela, $valor, $status, $id);

    if ($stmt->execute()) {
        alert("Conta atualizada com sucesso!", 'contas_pagar');
        exit;
    } else {
        alert("Erro ao atualizar a venda.", "editar_conta_pagar");
    }
}
