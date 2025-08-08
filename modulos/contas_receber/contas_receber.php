<?php
// logout no sistema

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Inicializar filtros
$cliente = $_GET['cliente'] ?? '';
$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';
$status = $_GET['status'] ?? '';
$tipo_pagamento = $_GET['tipo_pagamento'] ?? '';

// Montar a query dinamicamente
$sql = "
    SELECT
	v.id,
	c.nome AS cliente,
	v.kg,
	v.quantidade,
	v.valor,
	v.tipo_pagamento,
	v.status,
	v.descricao,
	v.data_cadastro
FROM
	vendas v
	JOIN clientes c ON v.cliente_id = c.id
WHERE
	1 =1
";

if (!empty($cliente)) {
    $sql .= " AND c.nome LIKE ?";
}
if (!empty($data_inicio)) {
    $sql .= " AND v.data_cadastro >= ?";
}
if (!empty($data_fim)) {
    $sql .= " AND v.data_cadastro <= ?";
}
if (!empty($status)) {
    $sql .= " AND v.status = ?";
}
if (!empty($tipo_pagamento)) {
    $sql .= " AND v.tipo_pagamento = ?";
}

$sql .= " ORDER BY v.data_cadastro DESC";

// Preparar e executar a query
$stmt = $conn->prepare($sql);

$bindTypes = '';
$params = [];

if (!empty($cliente)) {
    $bindTypes .= 's';
    $params[] = "%$cliente%";
}
if (!empty($data_inicio)) {
    $bindTypes .= 's';
    $params[] = $data_inicio;
}
if (!empty($data_fim)) {
    $bindTypes .= 's';
    $params[] = $data_fim;
}
if (!empty($status)) {
    $bindTypes .= 's';
    $params[] = $status;
}
if (!empty($tipo_pagamento)) {
    $bindTypes .= 's';
    $params[] = $tipo_pagamento;
}

if (!empty($params)) {
    $stmt->bind_param($bindTypes, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<style>
    .linha-paga {
        background-color: #d4edda !important;
    }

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
        background: #f2f2f2;
        padding: 20px;
    }

    .form-filtro div {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-filtro label {
        margin-right: 10px;
    }

    .form-filtro input,
    .form-filtro select {
        padding: 6px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    th,
    td {
        padding: 10px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    th {
        background-color: #007bff;
        color: white;
    }

    .total {
        text-align: right;
        font-weight: bold;
        margin-top: 20px;
    }

    h2 {
        text-align: center;
    }

    .btn-filtrar {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 10px;
    }

    .btn {
        padding: 6px 12px;
        margin-right: 5px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        color: white;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-excluir {
        background-color: #dc3545 !important;
        color: white;
    }

    .editar {
        background-color: #28a745;
    }

    .excluir {
        background-color: #dc3545;
    }

    .form-filtro input {
        text-transform: uppercase;
        color: grey;
    }

    .form-filtro select {
        color: grey;
    }

    .cinza {
        background-color: #ccc;
    }

    .verde {
        background-color: #94ffad;
    }

    .vermelho {
        background-color: #ff6868;
    }

    select {
        padding: 4px 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    p {
        margin: 4px 0;
    }

    .input-terceirizado {
        margin-bottom: 2px;
        width: 100px;
        text-align: center;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.25);
        font-size: 14px;
    }
</style>

<h2>Contas a Receber</h2>

<form method="GET" class="form-filtro">
    <div>
        <label>Cliente:
            <input type="text" name="cliente" value="<?= htmlspecialchars($cliente) ?>">
        </label>
        <label>De:
            <input type="date" name="data_inicio" value="<?= htmlspecialchars($data_inicio) ?>">
        </label>
        <label>Até:
            <input type="date" name="data_fim" value="<?= htmlspecialchars($data_fim) ?>">
        </label>
        <label>Status:
            <select name="status">
                <option value="">Todos</option>
                <option value="A Receber" <?= $status === 'A Receber' ? 'selected' : '' ?>>A Receber</option>
                <option value="Pago" <?= $status === 'Pago' ? 'selected' : '' ?>>Pago</option>
            </select>
        </label>
        <label>Tipo de Pagamento:
            <select name="tipo_pagamento">
                <option value="">Todos</option>
                <option value="Dinheiro" <?= $tipo_pagamento === 'Dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
                <option value="PIX" <?= $tipo_pagamento === 'PIX' ? 'selected' : '' ?>>PIX</option>
                <option value="Crédito" <?= $tipo_pagamento === 'Crédito' ? 'selected' : '' ?>>Cartão de Crédito</option>
                <option value="Débito" <?= $tipo_pagamento === 'Débito' ? 'selected' : '' ?>>Cartão de Débito</option>
            </select>
        </label>
    </div>

    <div class="btn-filtrar">
        <button type="submit" class="btn" style="background-color: #ffc107; color: black;">🔍 Filtrar</button>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>Cliente</th>
            <th>Produto</th>
            <th>Terceirizado</th>
            <th>Quantidade</th>
            <th>Valor (R$)</th>
            <th>Data</th>
            <th>Status</th>
            <th>Tipo</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $total_recebido = 0;
        $total_a_receber = 0;

        while ($venda = $result->fetch_assoc()):
            if ($venda['status'] === 'Pago') {
                $total_recebido += $venda['valor'];
            } else {
                $total_a_receber += $venda['valor'];
            }

        ?>
            <?
            $buscar_produtos = $conn->prepare("SELECT iv.id, p.nome, iv.kg, iv.desconto, iv.quantidade, iv.valor 
                        FROM itens_venda iv 
                        INNER JOIN produtos p ON p.id = iv.produto_id 
                        WHERE iv.vendas_id = ?");
            $buscar_produtos->bind_param("i", $venda['id']);
            $buscar_produtos->execute();
            $result_produtos = $buscar_produtos->get_result();
            $produtos = $result_produtos->fetch_all(MYSQLI_ASSOC);
            $nomes = $quantidades = $descontos = [];
            $total_venda = 0;
            foreach ($produtos as $produto) {
                $nomes[] = htmlspecialchars($produto['nome']);
                $produtos_id[] = $produto['id'];
                $quantidades[] = htmlspecialchars($produto['quantidade']);
                $descontos[] = htmlspecialchars($produto['desconto']);
                $total_venda += (($produto['valor'] * $produto['quantidade']));
            }
            $classe = '';
            if ($venda['status'] == 'Pago') $classe = 'verde';
            elseif ($venda['status'] == 'Cancelado') $classe = 'cinza';
            elseif ($venda['status'] == 'Não Pago') $classe = 'vermelho';
            ?>
            <tr class="<?= $classe ?>" data-id="<?= $venda['id'] ?>">
                <td><?= htmlspecialchars($venda['cliente']) ?></td>
                <td style="width: 230px;">
                    <?= implode('', array_map(fn($nome) => '<p>' . limitarCaracteres($nome, 50, "...") . '</p>', $nomes)) ?>
                </td>
                <td>
                    <?php
                    $i = 0;
                    foreach ($produtos_id as $produto_id) {  ?>
                        <input type="text" class="input-terceirizado" value="<?= $descontos[$i] ? $descontos[$i] : '0,00' ?>" name="terceirizado" data-id="<?= $produto_id ?>" placeholder="" style="color: grey;">
                        <br>
                        <? $i++; ?>
                    <?
                    }
                    $produtos_id = [];
                    ?>
                </td>
                <td> <?= implode('', array_map(fn($quantidade) => '<p>' . ($quantidade) . '</p>', $quantidades)) ?></td>
                <td>
                    <span class="total-venda" data-base="<?= $total_venda ?>">
                        <?= number_format($total_venda, 2, ',', '.') ?>
                    </span>
                </td>
                <td><?= date("d/m/Y", strtotime($venda['data_cadastro'])) ?></td>
                <td>
                    <select class="status-select" data-id="<?= $venda['id'] ?>">
                        <?php foreach (['A Receber', 'Pago'] as $option): ?>
                            <option value="<?= $option ?>" <?= $venda['status'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <select class="pagamento-select" data-id="<?= $venda['id'] ?>">
                        <?php foreach (['Dinheiro', 'PIX', 'Crédito', 'Débito'] as $pag): ?>
                            <option value="<?= $pag ?>" <?= $venda['tipo_pagamento'] === $pag ? 'selected' : '' ?>><?= $pag ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <!-- <td>
                    <form method="POST" action="excluir_contas_receber.php" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta conta?');">
                        <input type="hidden" name="id" value="<?= $venda['id'] ?>">
                        <button type="submit" title="Excluir Conta" style="background:none; border:none; color:red; font-size:18px; cursor:pointer;">🗑️</button>
                    </form>
                </td> -->


                <td>
                    <form action="<?= SITE ?>excluir_contas_receber" method="POST">
                        <input type="hidden" name="id" value="<?= $venda['id'] ?>">
                        <button type="submit" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir esta conta a receber?')">🗑️ Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>

    </tbody>
</table>

<p class="total" style="color:green;">Total Recebido: R$ <span id="total-recebido"><?= number_format($total_recebido, 2, ',', '.') ?></span></p>
<p class="total" style="color:red;">Total a Receber: R$ <span id="total-a-receber"><?= number_format($total_a_receber, 2, ',', '.') ?></span></p>


<script>
    document.querySelectorAll('.status-select, .pagamento-select').forEach(select => {
        select.addEventListener('change', function() {
            const id = this.dataset.id;

            // Pegando a linha atual
            const linha = document.querySelector(`tr[data-id="${id}"]`);
            const status = linha.querySelector('.status-select').value;
            const tipo_pagamento = linha.querySelector('.pagamento-select').value;
            console.log(tipo_pagamento);
            fetch('<?= SITE ?>modulos/contas_receber/atualizar_status_pagamento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: id,
                    status: status,
                    tipo_pagamento: tipo_pagamento
                })
            }).then(response => response.json()).then(data => {
                if (data.success) {
                    linha.classList.toggle('verde', status === 'Pago');

                    const valor = parseFloat(data.valor);
                    const statusAntigo = data.status_antigo;
                    const statusNovo = data.status_novo;

                    const elRecebido = document.getElementById('total-recebido');
                    const elAReceber = document.getElementById('total-a-receber');

                    let totalRecebido = parseFloat(elRecebido.textContent.replace(/\./g, '').replace(',', '.'));
                    let totalAReceber = parseFloat(elAReceber.textContent.replace(/\./g, '').replace(',', '.'));

                    // Ajusta valores com base nas mudanças de status
                    if (statusAntigo === 'A Receber' && statusNovo === 'Pago') {
                        totalRecebido += valor;
                        totalAReceber -= valor;
                    } else if (statusAntigo === 'Pago' && statusNovo === 'A Receber') {
                        totalRecebido -= valor;
                        totalAReceber += valor;
                    }

                    // Atualiza na tela com formatação
                    elRecebido.textContent = totalRecebido.toLocaleString('pt-BR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    elAReceber.textContent = totalAReceber.toLocaleString('pt-BR', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                } else {
                    alert('Erro ao atualizar.');
                }
            });
        });
    });
</script>
<script script src="https://code.jquery.com/jquery-3.6.0.min.js">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    $(document).ready(function() {
        // Aplica máscara de moeda brasileira
        $('.input-terceirizado').mask('000.000.000,00', {
            reverse: true
        });

        // AJAX ao digitar (com delay)
        $('.input-terceirizado').on('input', function() {
            let input = $(this);
            let produtoId = input.data('id');
            let valorFormatado = input.val();

            // Converte de "1.234,56" para "1234.56"
            let valorConvertido = valorFormatado
                .replace(/\./g, '') // remove pontos
                .replace(',', '.'); // troca vírgula por ponto

            // Envia por AJAX
            $.ajax({
                url: '<?= SITE ?>modulos/contas_receber/atualizar_desconto_produto.php',
                method: 'POST',
                data: {
                    id: produtoId,
                    valor: valorConvertido
                },
                success: function(resposta) {
                    console.log('Atualizado com sucesso:', resposta);
                },
                error: function() {
                    alert('Erro ao atualizar o valor.');
                }
            });
        });
    });
</script>