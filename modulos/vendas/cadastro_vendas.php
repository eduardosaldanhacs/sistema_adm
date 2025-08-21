<?php
// Inclui o arquivo de conexão com o banco de dados

// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM produtos ORDER BY nome ASC";
$result = $conn->query($sql);

$sqlClientes = "SELECT id, nome FROM clientes ORDER BY nome ASC";
$resultClientes = $conn->query($sqlClientes);
?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const produtoSelect = document.getElementById("produto");
        const campoValor = document.getElementById("valor");

        produtoSelect.addEventListener("change", function() {
            ajustarCamposMedida(this); // ← novo
            const produtoId = this.value;
            if (!produtoId) return;

            fetch("buscar_valor_produto.php?id=" + produtoId)
                .then(response => response.json())
                .then(data => {
                    if (data.valor) {
                        // Preenche o valor mantendo formato com vírgula
                        campoValor.value = parseFloat(data.valor).toFixed(2).replace('.', ',');
                    }
                })
                .catch(error => console.error("Erro ao buscar valor do produto:", error));
        });
    });
</script>

<title>Cadastro de Vendas</title>
<div class="container py-3">
    <h2 style="text-align:center;">Cadastro de Vendas</h2>
    <form action="<?= SITE ?>modulos/vendas/inserir_venda.php" method="POST" class="row justify-content-center align-items-center">
        <div class="col-md-8 border bg-dark text-white border-light shadow rounded p-3">
            <div class="row justify-content-center align-items-center">
                <div>
                    <label for="data_cadastro" class="form-label">Data da Venda:</label>
                    <input type="date" name="data_cadastro" class="form-control" id="data_cadastro" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label for="tipo_documento" class="form-label">Tipo de Documento:</label>
                    <select id="tipo_documento" class="form-select">
                        <option value="cpf">CPF</option>
                        <option value="cnpj">CNPJ</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label for="documento_cliente" class="form-label">CPF/CNPJ:</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="text" name="documento_cliente" id="documento_cliente" autocomplete="off" required style="flex:1;" class="form-control">
                        <button type="button" class="bg-success text-white border border-white" onclick="abrirPopupCliente()" title="Cadastrar novo cliente" style="padding: 5px 10px; font-size: 20px;">+</button>
                    </div>
                </div>
                <div id="sugestoes" style="border:1px solid #ccc; display:none; position:absolute; background:#ffdbdb; z-index:1000; border-radius: 20px;"></div>
                <input type="hidden" name="cliente_id" id="cliente_id">
                <div>
                    <!-- Produto -->
                    <div id="produtos-container" class="bg-orange rounded border border-light">
                        <div class="produto-item" style="margin-bottom: 20px; padding: 10px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                                <div style="width: 75%;">
                                    <label class="form-label">Produto:</label>
                                    <select name="produto[]" required class="produto-select form-select">
                                        <option value="">Selecione um produto</option>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <?php
                                            $nome = htmlspecialchars($row['nome']);
                                            $tipo = htmlspecialchars($row['tipo']);
                                            $texto = $tipo ? "$nome - $tipo" : $nome;
                                            ?>
                                            <option value="<?= $row['id'] ?>" data-valor="<?= $row['valor'] ?>" data-tipo="<?= $tipo ?>">
                                                <?= $texto ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div>
                                    <label class="form-label">Quantidade:</label>
                                    <input type="number" class="quantidade-input form-control" name="quantidade[]" min="1" required oninput="atualizarValorTotal(this)">
                                </div>
                                <div class="campo-kg hidden">
                                    <label class="form-label">KG:</label>
                                    <input type="text" name="kg[]" oninput="atualizarValorTotal(this)" value="0,000" class="form-control">
                                </div>
                                <div class="campo-ml hidden">
                                    <label class="form-label">ML:</label>
                                    <input type="text" name="ml[]" oninput="atualizarValorTotal(this)" value="0,000" class="form-control">
                                </div>
                                <div class="campo-m2 hidden">
                                    <label class="form-label">M²:</label>
                                    <input type="text" name="m2[]" oninput="atualizarValorTotal(this)" value="0,000" class="form-control">
                                </div>
                                <div>
                                    <label class="form-label">Valor (R$):</label>
                                    <input type="text" class="valor-input form-control" name="valor[]" onkeyup="mascaraMoeda(this)" required readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-2"><button type="button" class="btn btn-orange" onclick="adicionarProduto()">+ Adicionar Produto</button></div>
                </div>
                <div>
                    <label class="form-label" for="desconto">Desconto:</label>
                    <input type="text" name="desconto" id="desconto" onkeyup="mascaraDesconto(this)" class="form-control">
                </div>
                <div>
                    <label class="form-label" for="tipo_pagamento">Tipo de Pagamento:</label>
                    <select name="tipo_pagamento" id="tipo_pagamento" required class="form-select">
                        <option value="PIX">PIX</option>
                        <option value="Crédito" selected>Cartão Crédito</option>
                        <option value="Débito">Cartão Débito</option>
                        <option value="Dinheiro">Dinheiro</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="status">Status:</label>
                    <select name="status" id="status" required class="form-select">
                        <option value="Pago">Pago</option>
                        <option value="A Receber" selected>A Receber</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="descricao">Descrição:</label>
                    <textarea name="descricao" id="descricao" rows="4" class="form-control"></textarea>
                </div>
                <input type="hidden" name="colaborador" value="<?= $_SESSION['nome'] ?? '' ?>">
                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-success w-100">Cadastrar Venda</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const input = document.getElementById("documento_cliente");
        const sugestoes = document.getElementById("sugestoes");
        const clienteIdInput = document.getElementById("cliente_id");

        input.addEventListener("keyup", function() {
            const termo = this.value;
            if (termo.length < 2) {
                sugestoes.style.display = "none";
                return;
            }
            fetch("<?= SITE ?>modulos/vendas/buscar_clientes.php?term=" + encodeURIComponent(termo))
                .then(res => res.json())
                .then(data => {
                    sugestoes.innerHTML = "";
                    if (data.length > 0) {
                        sugestoes.style.display = "block";
                        data.forEach(cliente => {
                            const div = document.createElement("div");
                            div.textContent = cliente.documento + " - " + cliente.nome;
                            div.style.padding = "8px";
                            div.style.cursor = "pointer";
                            div.addEventListener("click", function() {
                                input.value = cliente.documento;
                                clienteIdInput.value = cliente.id;
                                sugestoes.style.display = "none";
                            });
                            sugestoes.appendChild(div);
                        });
                    } else {
                        sugestoes.style.display = "block";
                        const div = document.createElement("div");
                        div.textContent = "Nenhum cliente encontrado, cadastre um cliente para continuar.";
                        div.style.padding = "8px";
                        div.style.cursor = "pointer";
                        sugestoes.appendChild(div);
                    }
                });
        });

        document.addEventListener("click", function(e) {
            if (!sugestoes.contains(e.target) && e.target !== input) {
                sugestoes.style.display = "none";
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.produto-select').forEach(function(select) {
            select.addEventListener('change', function() {
                ajustarCamposMedida(this); // ← novo
                const selectedOption = this.options[this.selectedIndex];
                const valor = selectedOption.getAttribute('data-valor');
                if (valor !== null) {
                    const produtoItem = this.closest('.produto-item');
                    const valorInput = produtoItem.querySelector('.valor-input');
                    if (valorInput) {
                        // Formata o valor com duas casas decimais e vírgula
                        const valorFormatado = parseFloat(valor).toFixed(2).replace('.', ',');
                        valorInput.value = valorFormatado;
                    }
                }
            });
        });
    });

    $(document).ready(function() {
        aplicarMascara(); // Aplica a máscara inicial

        $('#tipo_documento').change(function() {
            aplicarMascara();
            $('#documento_cliente').val('');
        });
    });
</script>