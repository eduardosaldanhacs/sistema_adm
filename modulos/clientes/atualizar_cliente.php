<?php
include('../../includes/connect.php');

$id = $_POST['id'];

$status = $_POST['status'];
$tipo_pessoa = $_POST['tipo_pessoa'];
$documento = $_POST['documento'];
$data_registro = $_POST['data_registro'];
$nome = strtoupper($_POST['nome']);
$cep = $_POST['cep'];
$endereco = $_POST['endereco'];
$bairro = $_POST['bairro'];
$numero = $_POST['numero'];
$complemento = $_POST['complemento'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

$verifica_documento = $conn->prepare("SELECT documento FROM clientes WHERE id = ?");
$verifica_documento->bind_param("s", $id);
$verifica_documento->execute();
$result = $verifica_documento->get_result();
$dados = $result->fetch_assoc();
if ($dados['documento'] != $documento) {
    // Verifica se o documento já existe para outro cliente
    $verifica_documento = $conn->prepare("SELECT documento FROM clientes WHERE documento = ?");
    $verifica_documento->bind_param("s", $documento);
    $verifica_documento->execute();
    $verifica_documento = $verifica_documento->get_result();
    if ($verifica_documento->num_rows > 0) {
        alert("CPF/CNPJ já cadastrado para outro cliente!", "listar_clientes");
        exit;
    }
} 


$sql = "UPDATE clientes SET 
    status = '$status',
    tipo_pessoa = '$tipo_pessoa',
    documento = '$documento',
    data_registro = '$data_registro',
    nome = '$nome',
    cep = '$cep',
    endereco = '$endereco',
    bairro = '$bairro',
    numero = '$numero',
    complemento = '$complemento',
    telefone = '$telefone',
    email = '$email'
    WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    alert("Cliente atualizado com sucesso!", "listar_clientes");
    exit;
} else {
    alert("Erro ao atualizar: " . $conn->error, "listar_clientes");
    exit;
}
