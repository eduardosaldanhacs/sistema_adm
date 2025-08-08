
<?php


if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$mensagemErro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $tipo_pessoa = $_POST['tipo_pessoa'];
    $documento = $_POST['documento'];
    $telefone = $_POST['telefone'];
    $data_registro = date('Y-m-d');
    // Verifica se o nome já existe
    $checkNome = $conn->prepare("SELECT id FROM clientes WHERE documento = ?");
    $checkNome->bind_param("s", $documento);
    $checkNome->execute();
    $checkNome->store_result();
    if ($checkNome->num_rows > 0) {
        $mensagemErro = "Cliente com esse CPF/CNPJ já está cadastrado!";
    } else {
        // Verifica duplicidade de CPF/CNPJ
        $checkDoc = $conn->prepare("SELECT id FROM clientes WHERE documento = ?");
        $checkDoc->bind_param("s", $documento);
        $checkDoc->execute();
        $checkDoc->store_result();

        if ($checkDoc->num_rows > 0) {
            $mensagemErro = "Cliente já cadastrado com esse CPF ou CNPJ!";
        } else {
            $stmt = $conn->prepare("INSERT INTO clientes (nome, tipo_pessoa, documento, telefone, data_registro) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $tipo_pessoa, $documento, $telefone, $data_registro);

            if ($stmt->execute()) {
                echo "<script>
                    window.opener.document.getElementById('documento_cliente').value = '" . htmlspecialchars($documento, ENT_QUOTES) . "';
                    window.opener.document.getElementById('tipo_documento').value = '" . $tipo_pessoa . "';
                    window.opener.document.getElementById('cliente_id').value = '" . $stmt->insert_id . "';
                    window.close();
                </script>";
                exit;
            } else {
                $mensagemErro = "Erro ao cadastrar cliente.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Cliente</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            margin: auto;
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
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .erro {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>

    <script>
        function formatarDocumento() {
            const tipoPessoa = document.querySelector('select[name="tipo_pessoa"]').value;
            const input = document.querySelector('input[name="documento"]');
            let valor = input.value.replace(/\D/g, '');

            if (tipoPessoa === "cpf") {
                valor = valor.slice(0, 11);
                valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
                valor = valor.replace(/(\d{3})(\d)/, "$1.$2");
                valor = valor.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            } else if (tipoPessoa === "cnpj") {
                valor = valor.slice(0, 14);
                valor = valor.replace(/^(\d{2})(\d)/, "$1.$2");
                valor = valor.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
                valor = valor.replace(/\.(\d{3})(\d)/, ".$1/$2");
                valor = valor.replace(/(\d{4})(\d)/, "$1-$2");
            }

            input.value = valor;
        }

        function ativarMascara() {
            const input = document.querySelector('input[name="documento"]');

            // Aplica máscara ao digitar
            input.addEventListener('input', formatarDocumento);

            // Bloqueia caracteres não numéricos
            input.addEventListener('keypress', function(e) {
                const charCode = e.which ? e.which : e.keyCode;
                // Permite apenas números
                if (charCode < 48 || charCode > 57) {
                    e.preventDefault();
                }
            });

            formatarDocumento(); // Aplica logo ao trocar o tipo
        }
    </script>

</head>

<body>
    <h2 style="text-align:center;">Cadastro de Novo Cliente</h2>

    <?php if (!empty($mensagemErro)): ?>
        <div class="erro"><?php echo $mensagemErro; ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Tipo de Pessoa:</label>
        <select name="tipo_pessoa" required onchange="ativarMascara()">
            <option value="">Selecione</option>
            <option value="cpf">CPF</option>
            <option value="cnpj">CNPJ</option>
        </select>

        <label>CPF/CNPJ:</label>
        <input type="text" name="documento" required>

        <label>Telefone:</label>
        <input type="text" name="telefone" id="telefone" required>

        <button type="submit">Salvar</button>
    </form>
</body>

</html>

    <!-- Inclui jQuery e jQuery Mask -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

    <script>
        $(document).ready(function() {
            // Máscara de telefone
            $('#telefone').mask('(00) 00000-0000');
        });
    </script>