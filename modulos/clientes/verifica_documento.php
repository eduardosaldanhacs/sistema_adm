<?php
// conexão com banco
require('../../includes/connect.php');
$id = $_POST['id'] ?? null;
$editar = false;
$documento = trim($_POST['documento']);
if ($_POST['editar']) {
    $editar = true;
} else {
    $editar = false;
}
// proteja com prepare / bind se usar PDO ou mysqli_prepare
$stmt = $conn->prepare("SELECT id FROM clientes WHERE documento = ?");
$stmt->bind_param("s", $documento);
$stmt->execute();
$result = $stmt->get_result(); // precisa do mysqlnd ativo no PHP
$dados = $result->fetch_assoc();
//se o cpf digitado for o mesmo
if ($editar) {
    $stmt = $conn->prepare("SELECT id FROM clientes WHERE documento = ?");
    $stmt->bind_param("s", $documento);
    $stmt->execute();
    $result = $stmt->get_result(); // precisa do mysqlnd ativo no PHP
    $dados = $result->fetch_assoc();
    if ($dados['id'] == $id) {
        echo "nao_existe";
    } else {
        echo "existe";
    }
} else {
    $stmt = $conn->prepare("SELECT id, documento FROM clientes WHERE documento = ?");
    $stmt->bind_param("s", $documento);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo "existe";
    } else {
        echo "nao_existe";
    }
}
