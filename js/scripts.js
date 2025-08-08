        $(document).ready(function() {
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
            $('#nome').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });

        $(document).ready(function() {
            // Máscara CEP
            $('#cep').mask('00000-000');

            // Buscar endereço pelo CEP
            $('#cep').on('blur', function() {
                let cep = $(this).val().replace(/\D/g, '');
                if (cep.length === 8) {
                    $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(data) {
                        if (!("erro" in data)) {
                            $('#endereco').val(data.logradouro);
                            $('#bairro').val(data.bairro);
                        } else {
                            alert('CEP não encontrado.', 'cadastro_clientes');
                        }
                    }).fail(function() {
                        alert('Erro ao consultar o CEP.', 'cadastro_clientes');
                    });
                }
            });
        });