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



<title>Cadastro de Clientes</title>
<div class="container">
    <div class="py-2">
        <h4 class="text-center text-uppercase fw-normal">Cadastro de Clientes</h4>
    </div>
    <form method="POST" action="<?= SITE ?>modulos/clientes/cadastrar_clientes.php">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-6 border bg-dark text-white border-light shadow rounded  p-3">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Status:</label>
                        <select name="status" id="status">
                            <option value="Ativo" <?= $cliente['status'] === 'Ativo' ? 'selected' : '' ?>>Ativo</option>
                            <option value="Inativo" <?= $cliente['status'] === 'Inativo' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tipo de Pessoa:</label>
                        <select name="tipo_pessoa" id="tipo_pessoa">
                            <option value="cpf" <?= $cliente['tipo_pessoa'] === 'cpf' ? 'selected' : '' ?>>Física</option>
                            <option value="cnpj" <?= $cliente['tipo_pessoa'] === 'cnpj' ? 'selected' : '' ?>>Jurídica</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label id="label_documento">CPF/CNPJ:</label>
                    <input class="form-control" type="text" name="documento" id="documento" value="<?= $cliente['documento'] ?>"  required minlength="11" maxlength="18" pattern="\d{3}\.\d{3}\.\d{3}-\d{2}|\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}" title="Formato: 000.000.000-00 ou 00.000.000/0000-00">
                </div>
                <span id="msg_documento" style="color:red; font-size:12px;"></span>
                <div>
                    <label class="form-label mt-2">Nome:</label>
                    <input class="form-control" type="text" name="nome" id="nome" required style="text-transform: uppercase;">
                </div>
                <div>
                    <label class="form-label mt-2">CEP:</label>
                    <input class="form-control" type="text" name="cep" id="cep" required>
                </div>
                <div>
                    <label class="form-label mt-2">Endereço:</label>
                    <input class="form-control" type="text" name="endereco" id="endereco" required>
                </div>
                <div style="display: flex; gap: 10px; align-items: flex-start;">
                    <div>
                        <label class="form-label mt-2">Número:</label><br>
                        <input class="form-control" type="text" name="numero" id="numero" maxlength="7" style="width: 100px;">
                    </div>
                    <div style="flex: 1;">
                        <label class="form-label mt-2">Complemento:</label><br>
                        <input class="form-control" type="text" name="complemento" id="complemento" style="width: 100%;">
                    </div>
                </div>
                <div>
                    <label class="form-label mt-2">Bairro:</label>
                    <input class="form-control" type="text" name="bairro" id="bairro" required>
                </div>
                <div>
                    <label class="form-label mt-2">Telefone:</label>
                    <input class="form-control" type="text" name="telefone" id="telefone" required>
                </div>
                <div>
                    <label class="form-label mt-2">Email:</label>
                    <input class="form-control" type="email" name="email">
                </div>
                <div>
                    <label class="form-label mt-2">Data do Registro:</label>
                    <input class="form-control" type="date" name="data_registro" required value="<?= date('Y-m-d') ?>">
                </div>
                <input type="submit" value="Cadastrar Cliente" class="btn btn-orange mt-3 w-100">
            </div>
        </div>
    </form>
</div>
<!-- Verifica se o cliente já está cadastrado -->
<script>
    $(document).ready(function() {
        $("#documento").on('blur', function() {
            var documento = $(this).val();

            if (documento.length > 0) {
                $.ajax({
                    url: '<?= SITE ?>modulos/clientes/verifica_documento.php',
                    type: 'POST',
                    data: {
                        documento: documento
                    },
                    success: function(response) {
                        if (response == 'existe') {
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