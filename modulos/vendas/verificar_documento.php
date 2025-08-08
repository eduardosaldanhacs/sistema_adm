<?php
require ('../../includes/connect.php');

$tipo = $_POST['tipo'] ?? '';
$documento = $_POST['documento'];
$documento_formatado = preg_replace('/\D/', '', $_POST['documento'] ?? ''); // remove qualquer não número

if ($documento === '' || !in_array($tipo, ['cpf', 'cnpj'])) {
    echo json_encode(['encontrado' => false]);
    exit;
}

// Define a coluna correta
$coluna = $tipo === 'cpf' ? 'cpf' : 'cnpj';

$stmt = $conn->prepare("SELECT id FROM clientes WHERE documento = ? OR documento = ? LIMIT 1");
$stmt->bind_param("ss", $documento, $documento_formatado);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(['encontrado' => true, 'id' => $row['id']]);
} else {
    echo json_encode(['encontrado' => false]);
}
