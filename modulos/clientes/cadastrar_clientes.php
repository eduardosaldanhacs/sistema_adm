<?php 
include_once("../../includes/connect.php");
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

    $status = $_POST["status"] ?? "";
    $tipo_pessoa = $_POST["tipo_pessoa"] ?? "";
    $documento = $_POST["documento"] ?? "";
    $data_registro = $_POST["data_registro"] ?? "";
    $nome = $_POST["nome"] ?? "";
    $endereco = $_POST["endereco"] ?? "";
    $numero = $_POST["numero"] ?? "";
    $complemento = $_POST["complemento"] ?? "";
    $bairro = $_POST["bairro"] ?? "";
    $cep = $_POST["cep"] ?? "";
    $telefone = $_POST["telefone"] ?? "";
    $email = $_POST["email"] ?? "";


    $verifica_documento = $conn->prepare("SELECT id FROM clientes WHERE documento = ?");
    $verifica_documento->bind_param("s", $documento);
    $verifica_documento->execute();
    $verifica_documento->store_result();
    if ($verifica_documento->num_rows > 0) {
        alert("Cliente com esse CPF/CNPJ ja cadastrado!", 'cadastro_clientes');
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO clientes (
        status, tipo_pessoa, documento, data_registro, nome, endereco, numero,
        complemento, bairro, cep, telefone, email
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssssssssssss",
        $status,
        $tipo_pessoa,
        $documento,
        $data_registro,
        $nome,
        $endereco,
        $numero,
        $complemento,
        $bairro,
        $cep,
        $telefone,
        $email
    );

    if ($stmt->execute()) {
            alert("Cliente cadastrado com sucesso!", 'cadastro_clientes');
    } else {
        alert("Erro ao cadastrar o cliente!", 'cadastro_clientes');
    }
    $stmt->close();
?>