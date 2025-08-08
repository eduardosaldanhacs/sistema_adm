<?php
require_once "conexao.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("SELECT valor FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($valor);
    $stmt->fetch();
    echo json_encode(['valor' => $valor]);
}
