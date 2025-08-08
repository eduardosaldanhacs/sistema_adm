<?php
// Inclui o arquivo de conexão com o banco de dados

// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Consulta os produtos cadastrados
// Consulta os produtos cadastrados
$sql = "SELECT * FROM produtos ORDER BY nome ASC";
$result = $conn->query($sql);

$sqlClientes = "SELECT id, nome FROM clientes ORDER BY nome ASC";
$resultClientes = $conn->query($sqlClientes);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Vendas</title>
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

        .hidden {
            display: none;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: rgb(251, 250, 250);
        }

        .menu {
            display: flex;
            justify-content: center;
            background-color: rgb(248, 245, 245);
            padding: 10px;
        }

        .menu-item {
            margin: 0 15px;
            text-align: center;
            color: black;
            font-size: 14px;
            cursor: pointer;
        }

        .menu-item img {
            width: 40px;
            height: 40px;
            display: block;
            margin: 0 auto 5px auto;
        }

        .menu-item:hover {
            opacity: 0.7;
        }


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
        select,
        textarea {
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
    </style>

    <!-- Máscara de moeda -->
    <script>
        function mascaraMoeda(input) {
            let v = input.value.replace(/\D/g, '');
            v = (v / 100).toFixed(2) + '';
            v = v.replace(".", ",");
            v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
            input.value = v;
        }
    </script>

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


</head>

<body>
    <h2 style="text-align:center;">Cadastro de Vendas</h2>

    <form action="<?= SITE ?>modulos/vendas/inserir_venda.php" method="POST">

        <!-- Data de Cadastro -->
        <label for="data_cadastro">Data da Venda:</label>
        <input type="date" name="data_cadastro" id="data_cadastro" value="<?= date('Y-m-d') ?>" required>


        <!-- Nome do Cliente-->
        <label for="tipo_documento">Tipo de Documento:</label>
        <select id="tipo_documento" style="margin-bottom: 10px;">
            <option value="cpf">CPF</option>
            <option value="cnpj">CNPJ</option>
        </select>

        <label for="documento_cliente">CPF/CNPJ:</label>
        <div style="display: flex; align-items: center; gap: 10px;">
            <input type="text" name="documento_cliente" id="documento_cliente" autocomplete="off" required style="flex:1;">
            <button type="button" onclick="abrirPopupCliente()" title="Cadastrar novo cliente" style="padding: 5px 10px; font-size: 20px;">+</button>
        </div>

        <div id="sugestoes" style="border:1px solid #ccc; display:none; position:absolute; background:#ffdbdb; z-index:1000; border-radius: 20px;"></div>
        <input type="hidden" name="cliente_id" id="cliente_id">

        <div>
            <!-- Produto -->
            <div id="produtos-container" style="background-color: #d3f0ff;">
                <div class="produto-item" style="margin-bottom: 20px; padding: 10px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                        <div style="width: 75%;">
                            <label>Produto:</label>
                            <select name="produto[]" required class="produto-select">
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
                            <input type="number" class="quantidade-input" name="quantidade[]" min="1" required oninput="atualizarValorTotal(this)" style="width: 100px;">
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
                            <input type="text" class="valor-input" name="valor[]" onkeyup="mascaraMoeda(this)" required readonly style="width: 100px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botão de adicionar -->
            <button type="button" onclick="adicionarProduto()">+ Adicionar Produto</button>
        </div>
        <label for="desconto">Desconto:</label>
        <input type="text" name="desconto" id="desconto" onkeyup="mascaraDesconto(this)" style="width: 200px;">


        <!-- Tipo de Pagamento -->
        <label for="tipo_pagamento">Tipo de Pagamento:</label>
        <select name="tipo_pagamento" id="tipo_pagamento" required>
            <option value="PIX">PIX</option>
            <option value="Crédito" selected>Cartão Crédito</option>
            <option value="Débito">Cartão Débito</option>
            <option value="Dinheiro">Dinheiro</option>
        </select>

        <!-- Status -->
        <label for="status">Status:</label>
        <select name="status" id="status" required>
            <option value="Pago">Pago</option>
            <option value="A Receber" selected>A Receber</option>
        </select>



        <!-- Descrição -->
        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4"></textarea>

        <!-- Botão de envio -->
        <input type="hidden" name="colaborador" value="<?= $_SESSION['nome'] ?? '' ?>">
        <button type="submit">Cadastrar Venda</button>
    </form>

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

        function formatarKg(input) {
            let valor = input.value;
            valor = valor.replace(/\D/g, '');
            valor = (parseInt(valor, 10) / 100).toFixed(3);
            valor = valor.replace('.', ',');
            input.value = valor;

            // Atualiza valor total caso produto seja Diversos
            // const produtoItem = input.closest('.produto-item');
            // const selectProduto = produtoItem.querySelector('.produto-select');
            // const selectedOption = selectProduto.options[selectProduto.selectedIndex];
            // const nomeProduto = (selectedOption.getAttribute('data-tipo') || '').toLowerCase();
            // console.log(nomeProduto);
            // if (nomeProduto === 'diversos') {
            //     atualizarValorTotal(input);
            // }
        }

        function ajustarCamposMedida(selectElement) {
            const produtoItem = selectElement.closest('.produto-item');
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const nomeProduto = (selectedOption.getAttribute('data-tipo') || '').toLowerCase();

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
                let numero = parseFloat(valor.replace(',', '.'));
                if (isNaN(numero)) {
                    valor = '0,000';
                    numero = 0.000;
                    console.log('teste');
                }
                kg.value = valor;
                multiplicador = parseFloat((kg.value || '1').replace(',', '.')) || 0;
            } else if (!produtoItem.querySelector('.campo-ml').classList.contains('hidden')) {
                let valor = ml.value;
                valor = valor.replace(/\D/g, '');
                valor = (parseInt(valor, 10) / 1000).toFixed(3);
                valor = valor.replace('.', ',');
                let numero = parseFloat(valor.replace(',', '.'));
                if (isNaN(numero)) {
                    valor = '0,000';
                    numero = 0.000;
                    console.log('teste');
                }
                ml.value = valor;
                multiplicador = parseFloat((ml.value || '1').replace(',', '.')) || 0;
            } else if (!produtoItem.querySelector('.campo-m2').classList.contains('hidden')) {
                let valor = m2.value;
                valor = valor.replace(/\D/g, '');
                valor = (parseInt(valor, 10) / 1000).toFixed(3);
                valor = valor.replace('.', ',');
                let numero = parseFloat(valor.replace(',', '.'));
                if (isNaN(numero)) {
                    valor = '0,000';
                    numero = 0.000;
                    console.log('teste');
                }
                m2.value = valor;
                multiplicador = parseFloat((m2.value || '1').replace(',', '.')) || 0;
            }
            console.log(`Nome do Produto: ${nomeProduto}, Valor Unitário: ${valorUnitario}, Quantidade: ${quantidade}, Multiplicador: ${multiplicador}`);
            const total = valorUnitario * quantidade * multiplicador;
            produtoItem.querySelector('.valor-input').value = total.toFixed(2).replace('.', ',');
        }



        function adicionarProduto() {
            const container = document.getElementById('produtos-container');
            const primeiro = container.querySelector('.produto-item');
            const clone = primeiro.cloneNode(true);

            // Limpa os campos do clone
            clone.querySelectorAll('input, select').forEach(el => {
                if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                } else {
                    el.value = '0,000';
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
    </script>

    <script>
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

    <script>
        function abrirPopupCliente() {
            const popup = window.open('cadastro_cliente_popup', 'popupCliente', 'width=500,height=500');
            popup.focus();
        }
    </script>

</body>

</html>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
    function aplicarMascara() {
        var tipo = $('#tipo_documento').val();
        var campo = $('#documento_cliente');

        campo.unmask();

        if (tipo === 'cpf') {
            campo.mask('000.000.000-00');
        } else {
            campo.mask('00.000.000/0000-00');
        }
    }

    $(document).ready(function() {
        aplicarMascara(); // Aplica a máscara inicial

        $('#tipo_documento').change(function() {
            aplicarMascara();
            $('#documento_cliente').val('');
        });
    });
</script>