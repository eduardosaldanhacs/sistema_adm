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

<title>Cadastro de Produtos</title>
<div class="container py-3">
    <div class="py-2">
        <h4 class="text-center text-uppercase fw-normal">Cadastro de Produtos</h4>
    </div>
    <form method="post" class="row justify-content-center align-items-center">
        <div class="col-md-6 border bg-dark text-white border-light shadow rounded p-3">
            <div class="row justify-content-center align-items-center">
                <div class="">
                    <label for="nome" class="form-label mt-1">Nome</label>
                    <input type="text" name="nome" id="nome" class="form-control" required>
                </div>

                <div class="">
                    <label for="tipo" class="form-label mt-1">Tipo (opcional)</label>
                    <input type="text" name="tipo" id="tipo" class="form-control">
                </div>

                <div>
                    <label for="valor" class="form-label mt-1">Valor (R$)</label>
                    <input type="text" name="valor" id="valor" class="form-control" required placeholder="R$ 0,00">
                </div>

                <div>
                    <button type="submit" class="btn btn-orange mt-3 w-100">Salvar Produto</button>
                </div>

                <?php if (!empty($mensagem)) echo "<div class='mensagem'>$mensagem</div>"; ?>
            </div>
        </div>
    </form>
</div>

<!-- Máscara de moeda -->
<script>
    document.getElementById('valor').addEventListener('input', function(e) {
        let v = e.target.value.replace(/\D/g, '');
        v = (v / 100).toFixed(2) + '';
        v = v.replace('.', ',');
        v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
        e.target.value = 'R$ ' + v;
    });
</script>