<?php
require_once("../../includes/connect.php");

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valor_total = $_POST['valor'] ?? 0;
    $total = 0;
    foreach ($valor_total as $valor) {
        $valor = str_replace(".", "", $valor);  // remove pontos
        $valor = str_replace(",", ".", $valor); // troca vírgula por ponto
        $valor = floatval($valor); // converte para float
        $total += $valor;
    }


    $itensVenda = [];
    foreach ($_POST['produto'] as $i => $produtoId) {
        $item = [
            'produto_id' => $produtoId,
            'quantidade' => $_POST['quantidade'][$i],
            'valor' => $_POST['valor'][$i],
        ];

        if (isset($_POST['m2'][$i]) && $_POST['m2'][$i] != '0,000') {
            $item['m2'] = $_POST['m2'][$i];
        } else if (isset($_POST['ml'][$i]) && $_POST['ml'][$i] != '0,000') {
            $item['ml'] = $_POST['ml'][$i];
        } else if (isset($_POST['kg'][$i]) && $_POST['kg'][$i] != '0,000') {
            $item['kg'] = $_POST['kg'][$i];
        }

        $itensVenda[] = $item;
    }
    // Coleta os dados do formulário
    $cliente_id = $_POST['cliente_id'] ?? null;

    $verifica_cpf = "SELECT * FROM clientes WHERE id = '$cliente_id'";
    $result = $conn->query($verifica_cpf);

    if ($result->num_rows === 0) {
        alert("Cliente não está cadastrado.", "cadastro_vendas");
        exit;
    }
    $produto_id = $_POST["produto"];
    $kg = $_POST['kg'] ?? '';
    //$kg = str_replace('.', '', $kg); // remove separador de milhar
    //$kg = str_replace(',', '.', $kg); // converte vírgula para ponto
    $desconto = $_POST["desconto"] ?? 0;
    $quantidade = $_POST["quantidade"];
    $valor = $_POST["valor"];
    $descricao = $_POST["descricao"];
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');
    $colaborador = $_POST['colaborador'] ?? '';
    // Novos campos
    $tipo_pagamento = $_POST['tipo_pagamento'] ?? '';
    $status = $_POST['status'] ?? '';

    // Converte valor para formato numérico do banco
    $valor = str_replace(".", "", $valor);  // remove pontos
    $valor = str_replace(",", ".", $valor); // troca vírgula por ponto



    // Prepara e executa a inserção no banco de dados
    $stmt = $conn->prepare("INSERT INTO vendas (cliente_id, kg, quantidade, valor, descricao, data_cadastro, tipo_pagamento, status, colaborador, desconto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iidsssssss", $cliente_id, $kg, $quantidade, $total, $descricao, $data_cadastro, $tipo_pagamento, $status, $colaborador, $desconto);
    $stmt->execute();
    $venda_id = $stmt->insert_id; // Obtém o ID da venda inserida
    foreach ($itensVenda as $item) {
        $produto_id = (int) $item['produto_id'];
        $quantidade = (int) $item['quantidade'];
        $valor = str_replace([".", "R$", " "], "", $item['valor']);
        $valor = str_replace(",", ".", $valor);
        $valor = floatval($valor);

        // Resolve o kg
        if (isset($item['ml']) && $item['ml'] !== '0,000') {
            $kg = str_replace(",", ".", $item['ml']);
        } else if (isset($item['m2']) && $item['m2'] !== '0,000') {
            $kg = str_replace(",", ".", $item['m2']);
        } else if (isset($item['kg']) && $item['kg'] !== '0,000') {
            $kg = str_replace(",", ".", $item['kg']);
        } else {
            $kg = 0;
        }

        $kg = floatval($kg);

        // debug
    //     echo "<br>INSERT INTO itens_venda (vendas_id, produto_id, kg, quantidade, valor, data_cadastro) 
    // VALUES ($venda_id, $produto_id, $kg, $quantidade, $valor, '$data_cadastro')";

        $stmt = $conn->prepare("INSERT INTO itens_venda 
        (vendas_id, produto_id, kg, quantidade, valor, data_cadastro) 
        VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiddss", $venda_id, $produto_id, $kg, $quantidade, $valor, $data_cadastro);
        $stmt->execute();
    }

    alert("Venda cadastrada com sucesso!", "cadastro_vendas");
    // $stmt->close();
    // $conn->close();
} else {
    alert("Erro ao cadastrar venda.", "cadastro_vendas");
}
