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
<title>Folha de Pagamento</title>
<script>
    $(document).ready(function() {
        $('#cpf').mask('000.000.000-00');
        $('#cep').mask('00000-000');
        $('#telefone').mask('(00) 00000-0000');
        $('.reais').mask('R$ 000.000.000,00', {
            reverse: true
        });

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

<div class="container py-3">
    <div class="py-2">
        <h4 class="text-center text-uppercase fw-normal">Cadastro de Folha de Pagamento</h4>
    </div>
    <form method="POST" class="row justify-content-center align-items-center">
        <div class="col-md-8 border bg-dark text-white border-light shadow rounded p-3">
            <div class="row justify-content-center align-items-center">
                <div>
                    <label class="form-label">Data do Cadastro: </label>
                    <input type="date" class="form-control" name="data_cadastro" required>
                </div>
                <div>
                    <label class="form-label">Nome do Funcionário: </label>
                    <input type="text" class="form-control" name="nome_funcionario" required>
                </div>
                <div>
                    <label class="form-label">CPF: </label>
                    <input type="text" class="form-control" id="cpf" name="cpf" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">CEP: </label>
                    <input type="text" class="form-control" id="cep" name="cep">
                </div>
                <div class="col-md-7">
                    <label class="form-label">Endereço: </label>
                    <input type="text" class="form-control" id="endereco" name="endereco">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Número: </label>
                    <input type="text" class="form-control" id="numero" name="numero">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bairro: </label>
                    <input type="text" class="form-control" id="bairro" name="bairro">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Complemento: </label>
                    <input type="text" class="form-control" name="complemento">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Telefone:</label>
                    <input type="text" class="form-control" id="telefone" name="telefone">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Função:</label>
                    <input type="text" class="form-control" name="funcao">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Passagem:</label>
                    <input type="text" class="reais form-control" name="passagem">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Salário:</label>
                    <input type="text" class="reais form-control" name="salario" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Bônus:</label>
                    <input type="text" class="reais form-control" name="bonus">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hora Extra:</label>
                    <input type="text" class="reais form-control" name="hora_extra">
                </div>
                <div>
                    <label class="form-label">Status:</label>
                    <select name="status" class="form-control">
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Observação:</label>
                    <textarea name="observacao" class="form-control"></textarea>
                </div>
                <div>
                    <button type="submit" class="btn btn-orange mt-3 w-100">Salvar</button>
                </div>
            </div>
    </form>
</div>