<?php
$id = $_POST['id'] ?? null;

if (!$id) {
    alert("ID inválido!", "listar_clientes");
    exit;
}

$sql = "SELECT * FROM clientes WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows !== 1) {
    alert("Cliente nao encontrado!", "editar_clientes");
    exit;
}

$cliente = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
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

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .linha {
            display: flex;
            gap: 20px;
        }

        .linha>div {
            flex: 1;
        }

        .btn {
            margin-top: 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #45a049;
        }

        input[name="nome"] {
            text-transform: uppercase;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

    <script>
        $(document).ready(function() {
            function toggleDocumento() {
                const tipo = $('#tipo_pessoa').val();
                if (tipo === 'cpf') {
                    $('#documento_label').text('CPF');
                    $('#documento').mask('000.000.000-00');
                } else {
                    $('#documento_label').text('CNPJ');
                    $('#documento').mask('00.000.000/0000-00');
                }
            }

            toggleDocumento();
            $('#tipo_pessoa').change(toggleDocumento);

            $('#telefone').mask('(00) 00000-0000');
            $('#cep').mask('00000-000');

            $('#cep').blur(function() {
                const cep = $(this).val().replace(/\D/g, '');
                if (cep.length === 8) {
                    $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(data) {
                        if (!("erro" in data)) {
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
    <h2 style="text-align:center;">Editar Cliente</h2>

    <form method="POST" action="<?= SITE ?>modulos/clientes/atualizar_cliente.php">
        <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="Ativo" <?= $cliente['status'] === 'Ativo' ? 'selected' : '' ?>>Ativo</option>
            <option value="Inativo" <?= $cliente['status'] === 'Inativo' ? 'selected' : '' ?>>Inativo</option>
        </select>

        <label for="tipo_pessoa">Tipo de Pessoa:</label>
        <select name="tipo_pessoa" id="tipo_pessoa">
            <option value="cpf" <?= $cliente['tipo_pessoa'] === 'cpf' ? 'selected' : '' ?>>Física</option>
            <option value="cnpj" <?= $cliente['tipo_pessoa'] === 'cnpj' ? 'selected' : '' ?>>Jurídica</option>
        </select>

        <label id="label_documento">CPF/CNPJ:</label>
        <input type="text" name="documento" id="documento" value="<?= $cliente['documento'] ?>" required minlength="11" maxlength="18" pattern="\d{3}\.\d{3}\.\d{3}-\d{2}|\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}" title="Formato: 000.000.000-00 ou 00.000.000/0000-00">
        <span id="msg_documento" style="color:red; font-size:12px;"></span>

        <label for="data_registro">Data do Registro:</label>
        <input type="date" name="data_registro" id="data_registro" value="<?= $cliente['data_registro'] ?>" required>

        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="<?= $cliente['nome'] ?>" required>

        <label for="cep">CEP:</label>
        <input type="text" name="cep" id="cep" value="<?= $cliente['cep'] ?>">

        <label for="endereco">Endereço:</label>
        <input type="text" name="endereco" id="endereco" value="<?= $cliente['endereco'] ?>">

        <label for="bairro">Bairro:</label>
        <input type="text" name="bairro" id="bairro" value="<?= $cliente['bairro'] ?>">

        <div class="linha">
            <div>
                <label for="numero">Número:</label>
                <input type="text" name="numero" id="numero" maxlength="7" value="<?= $cliente['numero'] ?>">
            </div>
            <div>
                <label for="complemento">Complemento:</label>
                <input type="text" name="complemento" id="complemento" value="<?= $cliente['complemento'] ?>">
            </div>
        </div>

        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" id="telefone" value="<?= $cliente['telefone'] ?>">

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?= $cliente['email'] ?>">

        <input type="submit" value="Atualizar" class="btn">
    </form>

</body>

</html>

<script>
    $(document).ready(function() {
        $("#documento").on('blur', function() {
            var documento = $(this).val();

            if (documento.length > 0) {
                $.ajax({
                    url: '<?= SITE ?>modulos/clientes/verifica_documento.php',
                    type: 'POST',
                    data: {
                        documento: documento,
                        id: <?= $cliente['id'] ?>,
                        editar: true
                    },
                    success: function(response) {
                        if (response == 'existe') {
                            console.log(response);
                            $("#msg_documento").text("Já existe um cadastro com esse CPF/CNPJ.");
                        } else {
                            $("#msg_documento").text("");
                        }
                    },
                    error: function() {
                        $("#msg_documento").text("Erro ao verificar documento.");
                    }
                });
            }
        });
    });
</script>