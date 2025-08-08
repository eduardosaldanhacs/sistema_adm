<?php
// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome']);
   $tipo = !empty($_POST['tipo']) ? trim($_POST['tipo']) : null;


    // Remove R$, pontos e converte vírgula por ponto para salvar como decimal
    $valor = str_replace(['R$', '.', ','], ['', '', '.'], $_POST['valor']);

    $sql = "INSERT INTO produtos (nome, tipo, valor) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt->execute([$nome, $tipo, $valor])) {
        $mensagem = "Produto cadastrado com sucesso!";
        alert("Produto cadastrado com sucesso!", "cadastro_produtos");
    } else {
        alert("Erro ao cadastrar produto!", "cadastro_produtos");
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produtos</title>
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

        body { font-family: Arial, sans-serif; background: #f8f8f8; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc; }
        button { margin-top: 20px; background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .mensagem { text-align: center; color: green; margin-top: 20px; }
        a { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #007bff; }
    </style>

</head>
<body>
<div class="form-container">
    <h2 style="text-align:center;">Cadastro de Produtos</h2>
    <form method="post">
        <label for="nome">Nome</label>
        <input type="text" name="nome" id="nome" required>

        <label for="tipo">Tipo (opcional)</label>
        <input type="text" name="tipo" id="tipo">

        <label for="valor">Valor (R$)</label>
        <input type="text" name="valor" id="valor" required placeholder="R$ 0,00">

        <button type="submit">Salvar Produto</button>

        <?php if (!empty($mensagem)) echo "<div class='mensagem'>$mensagem</div>"; ?>
    </form>
</div>

<!-- Máscara de moeda -->
<script>
document.getElementById('valor').addEventListener('input', function (e) {
    let v = e.target.value.replace(/\D/g, '');
    v = (v / 100).toFixed(2) + '';
    v = v.replace('.', ',');
    v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
    e.target.value = 'R$ ' + v;
});
</script>

</body>
</html>
