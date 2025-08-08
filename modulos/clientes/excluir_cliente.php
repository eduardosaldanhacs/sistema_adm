<?php
require_once('../../includes/connect.php');
require_once('../../includes/define.php');

$id = $_POST['id'] ?? null;

if (!$id) {
   // alert("ID inválido!");
    exit;
}

$sql = "DELETE FROM clientes WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    alert("Cliente excluido com sucesso!", "listar_clientes");
    //echo "<script>alert('Cliente excluído com sucesso!');window.location='listar_clientes';</script>";
    exit;
} else {
    alert("Erro ao excluir o cliente!", "listar_clientes");
    //echo "<script>alert('Erro ao excluir o cliente!');window.location='listar_clientes';</script>";
    exit;
}
