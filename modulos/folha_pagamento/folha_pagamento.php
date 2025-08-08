<?php


// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_cadastro = $_POST['data_cadastro'];
    $nome_funcionario = $_POST['nome_funcionario'];
    $cpf = $_POST['cpf'];
    $endereco = $_POST['endereco'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];
    $bairro = $_POST['bairro'];
    $cep = $_POST['cep'];
    $telefone = $_POST['telefone'];
    $funcao = $_POST['funcao'];
    $passagem = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['passagem']);
    $salario = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['salario']);
    $bonus = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['bonus']);
    $hora_extra = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['hora_extra']);
    $status = $_POST['status'];
    $observacao = $_POST['observacao'];

    $stmt = $conn->prepare("INSERT INTO folha_pagamento 
        (data_cadastro, nome_funcionario, cpf, endereco, numero, complemento, bairro, cep, telefone, funcao, passagem, salario, bonus, hora_extra, status, observacao) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssssssssssssss", $data_cadastro, $nome_funcionario, $cpf, $endereco, $numero, $complemento, $bairro, $cep, $telefone, $funcao, $passagem, $salario, $bonus, $hora_extra, $status, $observacao);

    if ($stmt->execute()) {
        echo "<script>alert('Folha cadastrada com sucesso!'); window.location.href='folha_pagamento';</script>";
    } else {
        echo "<p style='color: red;'>Erro: " . $stmt->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Folha de Pagamento</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <style>
        .menu-item {
            margin: 0 15px;
            text-align: center;
            color: black;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .menu-item:hover {
            opacity: 0.7;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: rgb(251, 250, 250);
            padding: 20px;
        }

        .menu {
            display: flex;
            justify-content: center;
            background-color: rgb(248, 245, 245);
            padding: 10px;
        }

        .menu-item img {
            width: 40px;
            height: 40px;
            display: block;
            margin: 0 auto 5px auto;
        }


        body { font-family: Arial; background: #f2f2f2; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 700px; margin: auto; box-shadow: 0 0 10px #ccc; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        textarea { height: 100px; }
        button { margin-top: 15px; background: #28a745; color: white; border: none; padding: 10px; cursor: pointer; font-size: 16px; }
        button:hover { background: #218838; }
    </style>
    <script>
        $(document).ready(function(){
            $('#cpf').mask('000.000.000-00');
            $('#cep').mask('00000-000');
            $('#telefone').mask('(00) 00000-0000');
            $('.reais').mask('R$ 000.000.000,00', {reverse: true});

            $('#cep').on('blur', function() {
                var cep = $(this).val().replace(/\D/g, '');
                if (cep.length === 8) {
                    $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(data) {
                        if (!data.erro) {
                            $('#endereco').val(data.logradouro);
                            $('#bairro').val(data.bairro);
                        }
                    });
                }
            });
        });
    </script>
</head>
<body>

<h2 style="text-align:center;">Cadastro de Folha de Pagamento</h2>

<form method="POST">
    <label>Data do Cadastro:
        <input type="date" name="data_cadastro" required>
    </label>

    <label>Nome do Funcionário:
        <input type="text" name="nome_funcionario" required>
    </label>

    <label>CPF:
        <input type="text" id="cpf" name="cpf" required>
    </label>

    <label>CEP:
        <input type="text" id="cep" name="cep">
    </label>

    <label>Endereço:
        <input type="text" id="endereco" name="endereco">
    </label>

    <label>Número:
    <input type="text" id="numero" name="numero">
</label>

     <label>Complemento:
        <input type="text" name="complemento">
    </label>

    <label>Bairro:
        <input type="text" id="bairro" name="bairro">
    </label>

    <label>Telefone:
        <input type="text" id="telefone" name="telefone">
    </label>

    <label>Função:
        <input type="text" name="funcao">
    </label>

    <label>Passagem:
        <input type="text" class="reais" name="passagem">
    </label>

    <label>Salário:
        <input type="text" class="reais" name="salario" required>
    </label>

    <label>Bônus:
        <input type="text" class="reais" name="bonus">
    </label>

    <label>Hora Extra:
        <input type="text" class="reais" name="hora_extra">
    </label>

    <label>Status:
        <select name="status">
            <option value="Ativo">Ativo</option>
            <option value="Inativo">Inativo</option>
        </select>
    </label>

    <label>Observação:
        <textarea name="observacao"></textarea>
    </label>

    <button type="submit">Salvar</button>
</form>

</body>
</html>
