<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;

// Se enviou o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $valor = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor']);
    $stmt = $conn->prepare("UPDATE produtos SET nome = ?, tipo = ?, valor = ? WHERE id = ?");
    $stmt->bind_param("ssdi", $nome, $tipo, $valor, $id);
    $stmt->execute();
    $stmt->close();
    alert("Produto atualizado com sucesso!", "produtos");
    exit;
}

// Buscar os dados do produto
$stmt = $conn->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$produto = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Movimento</title>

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
            background: #f8f8f8;
            padding: 20px;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 20px;
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .mensagem {
            text-align: center;
            color: green;
            margin-top: 20px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>


</head>

<body>
    <h2 style="text-align: center;">Editar Produto</h2>
    <form method="POST">
        <label>Nome: <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required></label>
        <label>Tipo de Serviço: <input type="text" name="tipo" value="<?= htmlspecialchars($produto['tipo']) ?>"></label>
        <label>Valor (R$):
            <input type="text" name="valor" value="<?= number_format($produto['valor'], 2, ',', '.') ?>" required>
        </label>
        <button type="submit">Salvar Alterações</button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const campoValor = document.querySelector('input[name="valor"]');

            campoValor.addEventListener('input', function() {
                let valor = this.value.replace(/\D/g, ''); // Remove tudo que não for dígito

                // Evita erro se estiver vazio
                if (valor.length === 0) {
                    this.value = '';
                    return;
                }

                valor = (parseInt(valor) / 100).toFixed(2) + ''; // Divide por 100 e mantém 2 casas

                valor = valor.replace('.', ','); // Converte ponto para vírgula

                valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.'); // Adiciona pontos de milhar

                this.value = 'R$ ' + valor;
            });

            // Formatar valor ao carregar a página (caso já venha do banco)
            if (campoValor.value !== '') {
                let valorFormatado = parseFloat("<?= $produto['valor'] ?>").toFixed(2).replace('.', ',');
                valorFormatado = valorFormatado.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
                campoValor.value = 'R$ ' + valorFormatado;
            }
        });
    </script>



</body>

</html>