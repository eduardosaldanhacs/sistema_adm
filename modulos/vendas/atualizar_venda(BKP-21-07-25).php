<?php
require_once("../../includes/connect.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $venda_id = $_POST['id'] ?? null;

    if (!$venda_id) {
        echo "ID da venda não fornecido.";
        exit;
    }

    $valor_total = $_POST['valor'] ?? [];
    $total = 0;

    foreach ($valor_total as $valor) {
        $valor = str_replace(".", "", $valor);  // remove pontos
        $valor = str_replace(",", ".", $valor); // troca vírgula por ponto
        $total += floatval($valor);
    }

    // Coleta dados principais
    if ($_POST['cliente_id'] != '') {
        $cliente_id = $_POST['cliente_id'];
    } else if ($_POST['cliente_antigo'] != '') {
        $cliente_id = $_POST['cliente_antigo'];
    } else {
        $cliente_id = null;
        alert("Erro ao atualizar a venda.", "listar_vendas");
        exit;
    }

    $verifica_cpf = "SELECT * FROM clientes WHERE documento = '{$_POST['documento_cliente']}'";
    $result = $conn->query($verifica_cpf);
    //exit;
    if ($result->num_rows === 0) {
        alert("Cliente não está cadastrado.", "editar_venda&id=$venda_id");
        exit;
    }
    $descricao = $_POST['descricao'] ?? '';
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');
    $tipo_pagamento = $_POST['tipo_pagamento'] ?? '';
    $status = $_POST['status'] ?? '';


    // Atualiza os dados principais da venda
    $stmt = $conn->prepare("UPDATE vendas SET cliente_id = ?, valor = ?, descricao = ?, data_cadastro = ?, tipo_pagamento = ?, status = ? WHERE id = ?");

    // echo '</br>' . $sql_debug = "UPDATE vendas SET cliente_id = $cliente_id, valor = $total, descricao = '$descricao', data_cadastro = '$data_cadastro', tipo_pagamento = '$tipo_pagamento', status = '$status' WHERE id = $venda_id";

    $stmt->bind_param("idssssi", $cliente_id, $total, $descricao, $data_cadastro, $tipo_pagamento, $status, $venda_id);
    $stmt->execute();

    // Remove itens antigos da venda
    //echo '</br>' . $sql_teste = "DELETE FROM itens_venda WHERE vendas_id = $venda_id";
    // $stmt = $conn->prepare("DELETE FROM itens_venda WHERE vendas_id = ?");
    // $stmt->bind_param("i", $venda_id);
    // $stmt->execute();

    // Reinsere os novos itens da venda
    $contador = $_POST['contador'];
    $contador2 = $contador;
    // print_r($_POST['kg']);
    // print_r($_POST['ml']);
    // print_r($_POST['m2']);
    foreach ($_POST['produto'] as $contador => $produto_id) {
        $i = 0;
        if ($_POST['m2'][$i] != '0,00') {
            $kg = $_POST['m2'][$i];
        } else if ($_POST['ml'][$i] != '0,00') {
            $kg = $_POST['ml'][$i];
        } else {
            $kg = $_POST['kg'][$i];
        }
        $produto_id = $_POST['produto'][$contador2];
        $quantidade = $_POST['quantidade'][$contador] ?? 0;
        $valor = $_POST['valor'][$contador] ?? 0;
        $kg = str_replace(',', '.', $kg);
        $valor = str_replace('.', '', $valor);
        //echo '</br>' . $sql_teste2 = "INSERT INTO itens_venda (vendas_id, produto_id, kg, quantidade, valor, data_cadastro) VALUES ($venda_id, $produto_id, $kg, $quantidade, $valor, '$data_cadastro')";
        if ($produto_id != '' && $quantidade != '' && $valor != '' && $valor != 0) {
            $query_teste = "INSERT INTO itens_venda (vendas_id, produto_id, kg, quantidade, valor, data_cadastro) VALUES ($venda_id, $produto_id, $kg, $quantidade, $valor, $data_cadastro)";
            $stmt = $conn->prepare("INSERT INTO itens_venda (vendas_id, produto_id, kg, quantidade, valor, data_cadastro) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisdss", $venda_id, $produto_id, $kg, $quantidade, $valor, $data_cadastro);
            $stmt->execute();
        }
        $contador2++;
        $i++;
    }

    alert("Venda atualizada com sucesso!", "listar_vendas");
} else {
    alert("Erro ao atualizar a venda.", "listar_vendas");
}
