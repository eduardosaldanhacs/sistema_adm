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


<title>Editar Movimento</title>
 <div class="container py-3">
     <div class="py-2">
         <h4 class="text-center text-uppercase fw-normal">Editar Produto</h4>
     </div>
     <form method="post" class="row justify-content-center align-items-center">
        <div class="col-md-6 border bg-dark text-white border-light shadow rounded p-3">
            <div class="row justify-content-center align-items-center">
                <div class="form-group">
                    <label class="form-label mt-1">Nome: </label>
                    <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($produto['nome']) ?>" required>
                </div>
                <div>
                    <label class="form-label mt-1">Tipo de Serviço: </label>
                    <input type="text" name="tipo" class="form-control" value="<?= htmlspecialchars($produto['tipo']) ?>">
                </div>
                <div>
                    <label class="form-label mt-1">Valor (R$): </label>
                    <input type="text" name="valor" class="form-control" value="<?= number_format($produto['valor'], 2, ',', '.') ?>" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-orange mt-3 w-100">Salvar Alterações</button>
                </div>
            </div>
        </div>
     </form>
 </div>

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