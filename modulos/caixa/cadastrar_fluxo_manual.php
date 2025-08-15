<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST['data'] ?? date('Y-m-d');
    $tipo = $_POST['tipo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $valor = floatval(str_replace(',', '.', str_replace('.', '', $_POST['valor'] ?? '0')));
    $origem = $_POST['origem'] ?? 'outro';

    if ($data && $tipo && $valor > 0) {
        $stmt = $conn->prepare("INSERT INTO fluxo_caixa (data, tipo, descricao, valor, origem) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $data, $tipo, $descricao, $valor, $origem);
        $stmt->execute();

        echo "<script>
    alert('Movimento registrado com sucesso!');
    window.location.href = 'fluxo_caixa';
    </script>";
        exit;
    } else {
        $mensagem = "Preencha todos os campos corretamente.";
    }
}

?>