<?php
if (!isset($_POST['id']) && !isset($_GET['id'])) {
    echo "ID da venda não informado.";
    exit;
}
if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
} else {
    $id = intval($_GET['id']);
}

// Buscar dados atuais da venda
$sql = "SELECT
            v.*,
            c.nome AS cliente_nome,
            c.documento 
        FROM
            vendas v
        JOIN clientes c ON v.cliente_id = c.id
        WHERE
            v.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$venda = $result->fetch_assoc();

if (!$venda) {
    echo "Venda não encontrada.";
    exit;
}

// Buscar todos os clientes e produtos para os selects
$clientes = $conn->query("SELECT * FROM clientes ORDER BY nome");
$produtos = $conn->query("SELECT * FROM produtos ORDER BY nome");
$sql = "SELECT * FROM produtos ORDER BY nome ASC";
$result = $conn->query($sql);


// Buscar itens da venda
$itens_venda = $conn->query("SELECT *, produtos.nome AS produto_nome, produtos.tipo FROM itens_venda INNER JOIN produtos ON produtos.id = itens_venda.produto_id WHERE vendas_id = $id");

function verificarCPF($cpf)
{
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    if (strlen($cpf) != 11) {
        return false;
    }
    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Venda</title>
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

        form {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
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
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            margin-top: 20px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        h2 {
            text-align: center;
        }

        .produto-item,
        .produto-item-edit {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f0f8ff;
            border-radius: 5px;
            border: 1px solid #d3e0ea;
        }

        .produto-row,
        .produto-row-edit {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .produto-row div {
            flex: 1;
        }

        .small-input {
            width: 100px !important;
        }

        .hidden {
            display: none;
        }
    </style>
    <!-- Máscara de moeda -->
    <script>
        function buscarTipo(produtoId) {
            const tipoContainer = document.getElementById("tipo_container");

            if (produtoId === "") {
                tipoContainer.style.display = "none";
                document.getElementById("tipo_servico").innerHTML = '<option value="">Selecione</option>';
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open("GET", "buscar_tipo_produto.php?id=" + produtoId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const dados = JSON.parse(xhr.responseText);
                    const tipo = dados.tipo?.trim();

                    if (tipo) {
                        document.getElementById("tipo_servico").innerHTML = `<option value="${tipo}">${tipo}</option>`;
                        tipoContainer.style.display = "block";
                    } else {
                        tipoContainer.style.display = "none";
                    }
                }
            };
            xhr.send();
        }
    </script>


</head>

<body>
    <h2>Editar Venda</h2>

    <form action="<?= SITE ?>modulos/vendas/atualizar_venda.php" method="POST">
        <input type="hidden" name="id" value="<?= $venda['id'] ?>">
        <!-- Nome do Cliente-->
        <label for="tipo_documento">Tipo de Documento:</label>
        <select id="tipo_documento" name="tipo_documento" style="margin-bottom: 10px;">
            <option value="cpf" <?= verificarCPF($venda['documento']) ? 'selected' : '' ?>>CPF</option>
            <option value="cnpj" <?= verificarCPF($venda['documento']) ? '' : 'selected' ?>>CNPJ</option>
        </select>

        <label for="documento_cliente">CPF/CNPJ:</label>
        <div style="display: flex; align-items: center; gap: 10px;">
            <input type="text" name="documento_cliente" id="documento_cliente" value="<?= $venda['documento'] ?>" autocomplete="off" required style="flex:1;">
            <button type="button" onclick="abrirPopupCliente()" title="Cadastrar novo cliente" style="padding: 5px 10px; font-size: 20px;">+</button>
        </div>

        <div id="sugestoes" style="border:1px solid #ccc; display:none; position:absolute; background:#ffdbdb; z-index:1000; border-radius: 20px;"></div>
        <input type="hidden" name="cliente_id" id="cliente_id">
        <input type="hidden" name="cliente_antigo" id="cliente_antigo" value="<?= $venda['cliente_id'] ?>">
        <div id="produtos-container-edit">
            <?php $contador = 0; ?>
            <?php while ($item = $itens_venda->fetch_assoc()): ?>
                <div class="produto-item-edit" data-item-id="<?= $item['id'] ?>">
                    <div class="produto-row-edit">
                        <?php $contador++; ?>
                        <div>
                            <label>Produto:</label>
                            <select name="produto[]" disabled style="width: 350px;" class="produto-select">
                                <option value="">Selecione um produto</option>
                                <?php
                                $produtos->data_seek(0); // Resetar o ponteiro do resultado
                                while ($produto = $produtos->fetch_assoc()):
                                    $texto = $produto['tipo'] ?
                                        htmlspecialchars($produto['nome']) . " - " . htmlspecialchars($produto['tipo']) :
                                        htmlspecialchars($produto['nome']);
                                ?>
                                    <option value="<?= $produto['id'] ?>" <?= $produto['id'] == $item['produto_id'] ? 'selected' : '' ?> data-tipo="<?= htmlspecialchars($produto['tipo']) ?>" data-valor="<?= $produto['valor'] ?>">
                                        <?= $texto ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <input type="hidden" name="produto[]" value="<?= $item['produto_id'] ?>">
                        </div>
                        <div>
                            <?php
                            $item['tipo'] = strtolower($item['tipo'] ?? '');
                            if (str_contains(strtolower($item['tipo']), 'ml') || str_contains(strtolower($item['tipo']), 'diversos') || str_contains(strtolower($item['tipo']), 'm²') || str_contains(strtolower($item['tipo']), 'm2') || str_contains(strtolower($item['tipo']), 'm2')) {
                                if (str_contains(strtolower($item['tipo']), 'ml')) { ?>
                                    <label>ML:</label>
                                <? } else if (str_contains(strtolower($item['tipo']), 'm²') || str_contains(strtolower($item['tipo']), 'm2') || str_contains(strtolower($item['tipo']), 'm2')) { ?>
                                    <label>M²:</label>
                                <? } else { ?>
                                    <label>KG:</label>
                                <? }
                                ?>
                                <input type="text" disabled name="kg[]" class="campo-kg" oninput="formatarPeso(this)"
                                    value="<?= htmlspecialchars($item['kg']) ?>" style="width: 100px;">
                            <? } ?>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                        <div>
                            <label>Quantidade:</label>
                            <input type="number" disabled class="quantidade-input" name="quantidade[]" min="1" required
                                value="<?= htmlspecialchars($item['quantidade']) ?>" oninput="calcularTotalProduto(this)" style="width: 100px;"
                                style="width: 100px;">
                        </div>
                        <div>

                            <label>Valor (R$):</label>
                            <input type="text" disabled name="valor[]" class="small-input valor-input" onkeyup="mascaraMoeda(this)"
                                required value="<?= number_format($item['valor'] * $item['quantidade'], 2, ',', '.') ?>" style="width: 100px;"
                                style="width: 100px;">
                        </div>
                    </div>

                    <button type="button" onclick="removerProduto(this)">Remover Produto</button>
                </div>
            <?php endwhile; ?>
            <input type="hidden" name="contador" id="contador" value="<?= $contador ?>">
        </div>
        <!-- <div>
            <h4>Adicionar Novo Produto</h4>
            <div id="produtos-container" style="background-color: #d3f0ff;">
                <div class="produto-item" style="margin-bottom: 20px; padding: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                        <div style="width: 75%;">
                            <label>Produto:</label>
                            <select name="produto[]" class="produto-select">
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
                            <label>Quantidade:</label>
                            <input type="number" class="quantidade-input" name="quantidade[]" min="1" oninput="atualizarValorTotal(this)" style="width: 100px;">
                        </div>
                        <div class="campo-kg hidden">
                            <label>KG:</label>
                            <input type="text" name="kg[]" oninput="atualizarValorTotal(this)" style="width: 100px;" value="0,00">
                        </div>
                        <div class="campo-ml hidden">
                            <label>ML:</label>
                            <input type="text" name="ml[]" oninput="atualizarValorTotal(this)" style="width: 100px;" value="0,00">
                        </div>
                        <div class="campo-m2 hidden">
                            <label>M²:</label>
                            <input type="text" name="m2[]" oninput="atualizarValorTotal(this)" style="width: 100px;" value="0,00">
                        </div>
                        <div>
                            <label>Valor (R$):</label>
                            <input type="text" class="valor-input" name="valor[]" onkeyup="mascaraMoeda(this)" style="width: 100px;">
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" onclick="adicionarProduto()">+ Adicionar Produto</button>
        </div> -->
        <div>
            <!-- Produto -->
            <h4>Adicionar Novo Produto</h4>
            <div id="produtos-container" style="background-color: #d3f0ff;">
                <div class="produto-item" style="margin-bottom: 20px; padding: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                        <div style="width: 75%;">
                            <label>Produto:</label>
                            <select name="produto[]" class="produto-select">
                                <option value="">Selecione um produto</option>
                                <?php $sql = "SELECT * FROM produtos ORDER BY nome ASC";
                                $result2 = $conn->query($sql); ?>
                                <?php while ($row2 = $result2->fetch_assoc()): ?>
                                    <?php

                                    $nome = htmlspecialchars($row2['nome']);
                                    $tipo = htmlspecialchars($row2['tipo']);
                                    $texto = $tipo ? "$nome - $tipo" : $nome;
                                    ?>
                                    <option value="<?= $row2['id'] ?>" data-valor="<?= $row2['valor'] ?>" data-tipo="<?= $tipo ?>">
                                        <?= $texto ?>
                                    </option>

                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div>
                            <label>Quantidade:</label>
                            <input type="number" class="quantidade-input" name="quantidade[]" min="1" oninput="atualizarValorTotal(this)" style="width: 100px;">
                        </div>
                        <div class="campo-kg hidden">
                            <label>KG:</label>
                            <input type="text" name="kg[]" oninput="atualizarValorTotal(this)" style="width: 100px;" value="0,000">
                        </div>
                        <div class="campo-ml hidden">
                            <label>ML:</label>
                            <input type="text" name="ml[]" oninput="atualizarValorTotal(this)" style="width: 100px;" value="0,000">
                        </div>
                        <div class="campo-m2 hidden">
                            <label>M²:</label>
                            <input type="text" name="m2[]" oninput="atualizarValorTotal(this)" style="width: 100px;" value="0,000">
                        </div>
                        <div>
                            <label>Valor (R$):</label>
                            <input type="text" class="valor-input" name="valor[]" onkeyup="mascaraMoeda(this)" style="width: 100px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botão de adicionar -->
            <button type="button" onclick="adicionarProduto()">+ Adicionar Produto</button>

            <label for="desconto">Desconto:</label>
            <input type="text" name="desconto" id="desconto" onkeyup="mascaraDesconto(this)" style="width: 200px;" value="<?= ($venda['desconto']) ?>">
        </div>


        <label for="tipo_pagamento">Tipo de Pagamento:</label>
        <select name="tipo_pagamento" required>
            <option value="Pix" <?= $venda['tipo_pagamento'] === 'Pix' ? 'selected' : '' ?>>Pix</option>
            <option value="Crédito" <?= $venda['tipo_pagamento'] === 'Crédito' ? 'selected' : '' ?>>Cartão de Crédito</option>
            <option value="Débito" <?= $venda['tipo_pagamento'] === 'Débito' ? 'selected' : '' ?>>Cartão de Débito</option>
            <option value="Dinheiro" <?= $venda['tipo_pagamento'] === 'Dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
        </select>

        <label for="status">Status:</label>
        <select name="status" required>
            <option value="Pago" <?= $venda['status'] === 'Pago' ? 'selected' : '' ?>>Pago</option>
            <option value="A Receber" <?= $venda['status'] === 'A Receber' ? 'selected' : '' ?>>A Receber</option>
        </select>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao"><?= htmlspecialchars($venda['descricao']) ?></textarea>

        <button type="submit">Salvar Alterações</button>
    </form>

    <script>
        // Armazenar todos os produtos em um objeto para fácil acesso
        const produtosData = {
            <?php
            $produtos->data_seek(0); // Resetar o ponteiro do resultado
            while ($produto = $produtos->fetch_assoc()):
                $nomeJs = json_encode($produto['nome']);
                echo "{$produto['id']}: {valor: " . number_format($produto['valor'], 2, '.', '') . ", nome: {$nomeJs}},";
            endwhile;
            ?>
        };

        // Função para inicializar os eventos de um produto item
        function inicializarProdutoItem(produtoItem) {
            const select = produtoItem.querySelector('.produto-select');
            const valorInput = produtoItem.querySelector('input[name="valor[]"]');
            const quantidadeInput = produtoItem.querySelector('input[name="quantidade[]"]');
            const kgInput = produtoItem.querySelector('input[name="kg[]"]');

            // Evento para quando o produto é selecionado
            select.addEventListener('change', function() {
                const produtoId = this.value;
                if (produtoId && produtosData[produtoId]) {
                    const valorUnitario = produtosData[produtoId].valor * (quantidadeInput.value || 1);
                    valorInput.value = valorUnitario.toFixed(2).replace('.', ',');

                    if (quantidadeInput.value) {
                        if (produtoItem.classList.contains('produto-item-edit')) {
                            atualizarValorTotal2(select);
                        } else {
                            atualizarValorTotal(select);
                        }
                    }
                }
            });

            // Evento para quantidade
            quantidadeInput.addEventListener('input', function() {
                if (produtoItem.classList.contains('produto-item-edit')) {
                    atualizarValorTotal2(this);
                } else {
                    atualizarValorTotal(this);
                }
            });

            // Evento para peso (KG)
            if (kgInput) {
                kgInput.addEventListener('input', function() {
                    formatarPeso(this);
                });
            }

            // Botão de remover
            // const removeBtn = produtoItem.querySelector('button[onclick="removerProduto(this)"]');
            // if (removeBtn) {
            //     removeBtn.addEventListener('click', function() {
            //         removerProduto(this);
            //     });
            // }
        }

        // Função para calcular o total do produto (considera apenas quantidade)
        function calcularTotalProduto(produtoItem) {
            const valorInput = produtoItem.querySelector('input[name="valor[]"]');
            const quantidadeInput = produtoItem.querySelector('input[name="quantidade[]"]');
            const kgInput = produtoItem.querySelector('input[name="kg[]"]');
            const select = produtoItem.querySelector('.produto-select');
            const produtoId = select.value;
            console.log(produtoItem, select.value);
            if (!produtoId || !produtosData[produtoId]) return;

            const nomeProduto = (produtosData[produtoId].nome || '').toLowerCase();
            const valorUnitario = parseFloat(produtosData[produtoId].valor) || 0;
            const quantidade = parseFloat(quantidadeInput.value) || 0;
            if (nomeProduto === 'diversos') {
                let kg = parseFloat((kgInput.value || '1').replace(',', '.')) || 0;
                const total = valorUnitario * kg * quantidade;
                valorInput.value = total.toFixed(2).replace('.', ',');
            } else {
                const total = valorUnitario * quantidade;
                valorInput.value = total.toFixed(2).replace('.', ',');
            }
        }


        // Inicializar todos os produtos existentes na edição
        document.addEventListener('DOMContentLoaded', function() {
            // Produtos existentes na edição
            document.querySelectorAll('#produtos-container-edit .produto-item-edit').forEach(produtoItem => {
                inicializarProdutoItem(produtoItem);

                // Disparar change para produtos já selecionados
                const select = produtoItem.querySelector('.produto-select');
                if (select.value) {
                    select.dispatchEvent(new Event('change'));
                }
            });

            // Novo produto (primeiro item)
            const novoProdutoItem = document.querySelector('#produtos-container .produto-item');
            if (novoProdutoItem) {
                inicializarProdutoItem(novoProdutoItem);
            }
        });

        function ajustarCamposMedida(selectElement) {
            const produtoItem = selectElement.closest('.produto-item');
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const nomeProduto = (selectedOption.getAttribute('data-tipo') || '').toLowerCase();
            console.log(nomeProduto);
            const campoKg = produtoItem.querySelector('.campo-kg');
            const campoMl = produtoItem.querySelector('.campo-ml');
            const campoM2 = produtoItem.querySelector('.campo-m2');

            // Esconde todos
            campoKg.classList.add('hidden');
            campoMl.classList.add('hidden');
            campoM2.classList.add('hidden');

            // Mostra o correto
            if (nomeProduto.includes("diversos")) {
                campoKg.classList.remove('hidden');
            } else if (nomeProduto.includes("ml")) {
                campoMl.classList.remove('hidden');
            } else if (nomeProduto.includes("m²") || nomeProduto.includes("m2")) {
                campoM2.classList.remove('hidden');
            }

            atualizarValorTotal(selectElement); // recalcula o valor se necessário
        }

        // Função para adicionar novo produto
        function adicionarProduto() {
            const container = document.getElementById('produtos-container');
            const primeiro = container.querySelector('.produto-item');
            const clone = primeiro.cloneNode(true);

            // Limpa os campos do clone
            clone.querySelectorAll('input, select').forEach(el => {
                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else {
                    el.value = '0,00';
                }
            });

            // Garante que campos de medida fiquem ocultos inicialmente
            clone.querySelectorAll('.campo-kg, .campo-ml, .campo-m2').forEach(div => {
                div.classList.add('hidden');
            });

            // Adiciona listener para o select do clone
            const select = clone.querySelector('.produto-select');
            select.addEventListener('change', function() {
                ajustarCamposMedida(this);

                const selectedOption = this.options[this.selectedIndex];
                const valor = selectedOption.getAttribute('data-valor');
                if (valor !== null) {
                    const produtoItem = this.closest('.produto-item');
                    const valorInput = produtoItem.querySelector('.valor-input');
                    if (valorInput) {
                        const valorFormatado = parseFloat(valor).toFixed(2).replace('.', ',');
                        valorInput.value = valorFormatado;
                    }
                }
            });

            // Adiciona o listener para a quantidade do novo clone
            const quantidadeInput = clone.querySelector('.quantidade-input');
            quantidadeInput.addEventListener('input', function() {
                atualizarValorTotal(this);
            });

            container.appendChild(clone);
        }

        // Função para remover produto
        function removerProduto(button) {
            const containerEdit = document.getElementById('produtos-container-edit');
            const containerAdd = document.getElementById('produtos-container');
            const produtoItem = button.closest('.produto-item-edit') || button.closest('.produto-item');
            if (!produtoItem) return;
            let items, minItems;

            if (produtoItem.classList.contains('produto-item-edit')) {
                items = containerEdit.querySelectorAll('.produto-item-edit');
                minItems = 1;
                if (items.length > minItems) {
                    const itemId = produtoItem.getAttribute('data-item-id');
                    if (itemId) {
                        if (confirm('Tem certeza que deseja remover este produto da venda?')) {
                            const xhr = new XMLHttpRequest();
                            xhr.open('POST', '<?= SITE ?>modulos/vendas/excluir_item_venda.php', true);
                            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                            xhr.onload = function() {
                                if (xhr.status === 200) {
                                    console.log(xhr.responseText);
                                    produtoItem.remove();
                                    atualizarContador(-1);
                                } else {
                                    alert('Erro ao excluir o item.');
                                }
                            };
                            xhr.send('id=' + encodeURIComponent(itemId));
                        }
                    } else {
                        produtoItem.remove();
                        atualizarContador(-1);
                    }
                } else {
                    alert('É necessário ter pelo menos um produto na venda.');
                }
            } else {
                // produto novo (não salvo no banco)
                items = containerAdd.querySelectorAll('.produto-item');
                minItems = 1;
                if (items.length > minItems) {
                    produtoItem.remove();
                    atualizarContador(-1);
                } else {
                    alert('É necessário ter pelo menos um produto na venda.');
                }
            }
        }

        function atualizarContador(delta) {
            const contadorInput = document.getElementById('contador');
            if (contadorInput) {
                let valorAtual = parseInt(contadorInput.value, 10) || 0;
                valorAtual += delta;
                contadorInput.value = valorAtual < 0 ? 0 : valorAtual;
            }
        }


        // Função para atualizar o valor total do produto


        function atualizarValorTotal(input) {
            const produtoItem = input.closest('.produto-item');
            const selectProduto = produtoItem.querySelector('.produto-select');
            const selectedOption = selectProduto.options[selectProduto.selectedIndex];
            const nomeProduto = (selectedOption.getAttribute('data-tipo') || '').toLowerCase();
            const valorUnitario = parseFloat(selectedOption.getAttribute('data-valor')) || 0;
            const quantidade = parseFloat(produtoItem.querySelector('.quantidade-input').value) || 0;

            let multiplicador = 1;

            const kg = produtoItem.querySelector('input[name="kg[]"]');
            const ml = produtoItem.querySelector('input[name="ml[]"]');
            const m2 = produtoItem.querySelector('input[name="m2[]"]');

            if (!produtoItem.querySelector('.campo-kg').classList.contains('hidden')) {
                let valor = kg.value;
                valor = valor.replace(/\D/g, '');
                valor = (parseInt(valor, 10) / 1000).toFixed(3);
                valor = valor.replace('.', ',');
                kg.value = valor;
                multiplicador = parseFloat((kg.value || '1').replace(',', '.')) || 0;
            } else if (!produtoItem.querySelector('.campo-ml').classList.contains('hidden')) {
                let valor = ml.value;
                valor = valor.replace(/\D/g, '');
                valor = (parseInt(valor, 10) / 1000).toFixed(3);
                valor = valor.replace('.', ',');
                ml.value = valor;
                multiplicador = parseFloat((ml.value || '1').replace(',', '.')) || 0;
            } else if (!produtoItem.querySelector('.campo-m2').classList.contains('hidden')) {
                let valor = m2.value;
                valor = valor.replace(/\D/g, '');
                valor = (parseInt(valor, 10) / 1000).toFixed(3);
                valor = valor.replace('.', ',');
                m2.value = valor;
                multiplicador = parseFloat((m2.value || '1').replace(',', '.')) || 0;
            }

            const total = valorUnitario * quantidade * multiplicador;
            produtoItem.querySelector('.valor-input').value = total.toFixed(2).replace('.', ',');
        }

        function atualizarValorTotal2(input) {
            const produtoItem = input.closest('.produto-item-edit');
            if (!produtoItem) return;

            const selectProduto = produtoItem.querySelector('.produto-select');
            const selectedOption = selectProduto.options[selectProduto.selectedIndex];
            const nomeProduto = (selectedOption.getAttribute('data-tipo') || '').toLowerCase();
            const valorUnitario = parseFloat(selectedOption.getAttribute('data-valor')) || 0;
            const quantidade = parseFloat(produtoItem.querySelector('.quantidade-input').value) || 0;
            const valorInput = produtoItem.querySelector('.valor-input');
            const peso = produtoItem.querySelector('input[name="kg[]"]').value || produtoItem.querySelector('input[name="ml[]"]') || produtoItem.querySelector('input[name="m2[]"]');
            console.log(peso);
            let multiplicador = 1;

            // Verifica se é um produto que usa peso (como "Diversos")
            if (nomeProduto.includes("diversos")) {
                const kg = produtoItem.querySelector('input[name="kg[]"]');
                if (kg) {
                    let valor = kg.value.replace(',', '.');
                    multiplicador = parseFloat(valor) || 0;
                }
            }
            console.log(multiplicador, quantidade, valorUnitario);
            if (peso) {
                multiplicador = parseFloat(peso.replace(',', '.')) || 0;
            } else {
                multiplicador = 1;
            }
            const total = valorUnitario * quantidade * multiplicador;
            valorInput.value = total.toFixed(2).replace('.', ',');
            console.log(total);
            // Aplica máscara de moeda
            mascaraMoeda(valorInput);
        }


        // Função para formatar KG (mantida como estava, mas sem influenciar no valor)
        function formatarPeso(input) {
            let valor = input.value;
            valor = valor.replace(/\D/g, '');
            valor = (parseInt(valor, 10) / 100).toFixed(2);
            valor = valor.replace('.', ',');
            input.value = valor;

            // Atualiza o valor total
            if (input.closest('.produto-item-edit')) {
                atualizarValorTotal2(input);
            } else {
                atualizarValorTotal(input);
            }
        }

        // Função para máscara de moeda (mantida como estava)
        function mascaraMoeda(input) {
            let v = input.value.replace(/\D/g, '');
            v = (v / 100).toFixed(2) + '';
            v = v.replace(".", ",");
            v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            input.value = v;
        }

        function mascaraDesconto(input) {
            // Remove qualquer caractere que não seja número
            let valor = input.value.replace(/\D/g, '');

            // Impede números com mais de 3 dígitos
            if (valor.length > 3) {
                valor = valor.slice(0, 3);
            }

            // Converte para número
            let numero = parseInt(valor);

            // Se for 0 ou maior que 100, limita
            if (isNaN(numero) || numero < 1) {
                numero = '';
            } else if (numero > 100) {
                numero = 100;
            }

            input.value = numero;
        }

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
                            sugestoes.style.display = "none";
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
            const tipoSelect = document.getElementById('tipo_documento');
            const inputDoc = document.getElementById('documento_cliente');

            inputDoc.addEventListener('input', function() {
                const tipo = tipoSelect.value;
                let valor = inputDoc.value.replace(/\D/g, '');

                if (tipo === 'cpf') {
                    if (valor.length > 11) valor = valor.slice(0, 11);
                    valor = valor.replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                } else {
                    if (valor.length > 14) valor = valor.slice(0, 14);
                    valor = valor.replace(/^(\d{2})(\d)/, '$1.$2')
                        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                        .replace(/\.(\d{3})(\d)/, '.$1/$2')
                        .replace(/(\d{4})(\d)/, '$1-$2');
                }

                inputDoc.value = valor;
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            const tipoSelect = document.getElementById('tipo_documento');
            const inputDoc = document.getElementById('documento_cliente');

            inputDoc.addEventListener('input', function() {
                const tipo = tipoSelect.value;
                let valor = inputDoc.value.replace(/\D/g, '');

                if (tipo === 'cpf') {
                    if (valor.length > 11) valor = valor.slice(0, 11);
                    valor = valor.replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                } else {
                    if (valor.length > 14) valor = valor.slice(0, 14);
                    valor = valor.replace(/^(\d{2})(\d)/, '$1.$2')
                        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                        .replace(/\.(\d{3})(\d)/, '.$1/$2')
                        .replace(/(\d{4})(\d)/, '$1-$2');
                }

                inputDoc.value = valor;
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
    </script>

</body>

</html>