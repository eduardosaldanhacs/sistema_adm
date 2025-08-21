$(document).ready(function () {
    // Alterna CPF/CNPJ com máscara
    function toggleDocumentoField() {
        var tipo = $("#tipo_pessoa").val();
        if (tipo === "cpf") {
            $("#label_documento").text("CPF:");
            $("#documento").mask("000.000.000-00");
        } else {
            $("#label_documento").text("CNPJ:");
            $("#documento").mask("00.000.000/0000-00");
        }
    }

    toggleDocumentoField(); // Inicial
    $("#tipo_pessoa").change(toggleDocumentoField); // Mudança

    // Máscara de telefone
    $('#telefone').mask('(00) 00000-0000');

    // Forçar campo nome em maiúsculas
    $('#nome').on('input', function () {
        this.value = this.value.toUpperCase();
    });
});

$(document).ready(function () {
    // Máscara CEP
    $('#cep').mask('00000-000');

    // Buscar endereço pelo CEP
    $('#cep').on('blur', function () {
        let cep = $(this).val().replace(/\D/g, '');
        if (cep.length === 8) {
            $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function (data) {
                if (!("erro" in data)) {
                    $('#endereco').val(data.logradouro);
                    $('#bairro').val(data.bairro);
                } else {
                    alert('CEP não encontrado.', 'cadastro_clientes');
                }
            }).fail(function () {
                alert('Erro ao consultar o CEP.', 'cadastro_clientes');
            });
        }
    });
});

$(document).ready(function () {
    $('#valor').mask('R$ 000.000.000,00', {
        reverse: true
    });
});

function abrirPopupCliente() {
    const popup = window.open('cadastro_cliente_popup', 'popupCliente', 'width=500,height=500');
    popup.focus();
}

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

function formatarKg(input) {
    let valor = input.value;
    valor = valor.replace(/\D/g, '');
    valor = (parseInt(valor, 10) / 100).toFixed(3);
    valor = valor.replace('.', ',');
    input.value = valor;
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
        }
        m2.value = valor;
        multiplicador = parseFloat((m2.value || '1').replace(',', '.')) || 0;
    }
    // console.log(`Nome do Produto: ${nomeProduto}, Valor Unitário: ${valorUnitario}, Quantidade: ${quantidade}, Multiplicador: ${multiplicador}`);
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
    select.addEventListener('change', function () {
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
    quantidadeInput.addEventListener('input', function () {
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


function mascaraMoeda(input) {
    let v = input.value.replace(/\D/g, '');
    v = (v / 100).toFixed(2) + '';
    v = v.replace(".", ",");
    v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    input.value = v;
}


function buscarTipo(produtoId) {
    const tipoContainer = document.getElementById("tipo_container");

    if (produtoId === "") {
        tipoContainer.style.display = "none";
        document.getElementById("tipo_servico").innerHTML = '<option value="">Selecione</option>';
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "buscar_tipo_produto.php?id=" + produtoId, true);
    xhr.onload = function () {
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


function formatarMoeda(valor) {
    valor = valor.replace(/\D/g, "");
    valor = (valor / 100).toFixed(2) + '';
    valor = valor.replace(".", ",");
    valor = valor.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    return "R$ " + valor;
}


function prepararEnvioFiltro() {
    const valorFormatado = document.getElementById("valorFormatado").value;
    const valorNumerico = valorFormatado
        .replace("R$", "")
        .replace(/\./g, "")
        .replace(",", ".")
        .trim();

    document.getElementById("valor").value = valorNumerico;

    return true;
}