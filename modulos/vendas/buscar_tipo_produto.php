<?php
require_once "conexao.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT tipo FROM produtos WHERE id = $id";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        echo json_encode(['tipo' => $row['tipo']]);
    } else {
        echo json_encode(['tipo' => '']);
    }
}
?>
