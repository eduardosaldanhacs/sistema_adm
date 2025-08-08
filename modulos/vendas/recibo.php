<?php
require_once("../../includes/connect.php");

$id = $_POST['id'] ?? null;

if (!$id) {
    echo "ID da venda não informado.";
    exit;
}

// Consulta a venda com dados do cliente
$sql = "SELECT
	v.id,
	c.nome AS cliente,
    c.endereco,
    c.numero,
    c.complemento,
    c.bairro,
    c.cep,
    c.telefone,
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
	v.id = ?";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Venda não encontrada.";
    exit;
}

$venda = $result->fetch_assoc();

function formatar_data($data)
{
    return date('d/m/Y', strtotime($data));
}
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

<style>
    * {
        font-family: Arial;
        font-size: 0.8rem !important;
        font-weight: bold !important;
    }
    p {
        margin-top: 0.45rem;
        margin-bottom: 0.45rem;
    }
</style>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo</title>
</head>
<?php


?>

<body>
    <div class="container-fluid" style="width: 200px; height: 250px !important;">
        <div class="row py-4">
            <div class="col-5 border border-black">
                <div class="row align-items-center justify-content-center h-100 mt-2">
                    <div style="margin-bottom: 10px;">
                        <img src="../../icons/logotipo.png" alt="Logo" style="width: 60px; display: block; margin: 0 auto;">
                    </div>
                    <p class="text-center">3029-5876 <br> 996054790</p>
                </div>
            </div>
            <div class="col-7 border border-black">
                <div class="row align-items-center justify-content-center h-100 mt-2">
                    <p class="text-center"><strong>ATENDIMENTO:</strong><br> Seg. à Sexta
                        das 7:30 às 18:30 <br> Sáb. 9:00 às 15:00</p>
                </div>
            </div>
            <div class="col-5 border border-black">
                <p class="text-start"><span class="fw-bold">Data:</span> <?= formatar_data($venda['data_cadastro']) ?> </p>
            </div>
            <div class="col-7 border border-black">
                <p class="text-start"><span class="fw-bold">Retirada em:</span> <?= date('d/m/Y') ?> </p>
            </div>
            <div class="col-12 border border-black">
                <p class=""><span class="fw-bold">Cliente:</span> <?= $venda['cliente'] ?></p>
            </div>
            <div class="col-12 border border-black">
                <p> <span class="fw-bold">Endereço: </span><?= $venda['endereco'] ?> <?= $venda['numero'] ?>, <?= $venda['bairro'] ?> - <?= $venda['cep'] ?></p>
            </div>
            <div class="col-12 border border-black">
                <p><span class="fw-bold">Fone:</span> <?= $venda['telefone'] ?></p>
            </div>
            <div class="col-3 border border-black">
                <p class="text-center fw-bold">Qt.</p>
            </div>
            <div class="col-6 border border-end-0 border-start-0 border-black">
                <p class="text-center fw-bold">Discriminação</p>
            </div>
            <div class="col-3 border border-black">
                <p class="text-center fw-bold">Vlr.</p>
            </div>
            <?php
            $buscar_produtos = $conn->prepare("SELECT p.nome, iv.kg, iv.quantidade, iv.valor 
                        FROM itens_venda iv 
                        INNER JOIN produtos p ON p.id = iv.produto_id 
                        WHERE iv.vendas_id = ?");
            $buscar_produtos->bind_param("i", $id);
            $buscar_produtos->execute();
            $result_produtos = $buscar_produtos->get_result();
            $produtos = $result_produtos->fetch_all(MYSQLI_ASSOC);

            $nomes = $kgs = $quantidades = $valores = [];

            foreach ($produtos as $produto) {
                $nomes[] = htmlspecialchars($produto['nome']);
                $kgs[] = htmlspecialchars($produto['kg']);
                $quantidades[] = htmlspecialchars($produto['quantidade']);
                $valores[] = 'R$ ' . number_format($produto['valor'], 2, ',', '.');
            }

            ?>
            <?php for ($i = 0; $i < count($quantidades); $i++) { ?>
                <div class="col-3 border border-black">
                    <p class="text-center"><?= (isset($quantidades[$i]) && $quantidades[$i] ?  $quantidades[$i] : '') ?><br></p>
                </div>
                <div class="col-6 border border-end-0 border-start-0 border-black">
                    <p class="text-center"><?= (isset($nomes[$i]) && $nomes[$i] ?  $nomes[$i] : '') ?><br></p>
                </div>
                <div class="col-3 border border-black">
                    <p class="text-center"><?= (isset($valores[$i]) && $valores[$i] ?  $valores[$i] : '') ?><br></p>
                </div>
            <?php } ?>
            <div class="col-12 border border-black">
                <p class="text-end"><strong>Total: </strong>R$ <span><?= number_format($venda['valor'], 2, ',', '.') ?></span></p>
            </div>
            <div class="col-12 border border-black">
                <p class="text-center">Rua dos Andradas, 311 - Centro Histórico - Porto Alegre/RS</p>
            </div>
        </div>
    </div>
</body>

</html>

<script>
    window.print();
</script>






<!-- <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recibo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            width: 650px;
        }

        h2 {
            text-align: center;
        }

        .info, .produtos {
            margin-top: 20px;
        }

        .produtos table {
            width: 100%;
            border-collapse: collapse;
        }

        .produtos th, .produtos td {
            border: 1px solid black;
            padding: 8px;
        }

        .produtos th {
            background-color: #f0f0f0;
        }

        .linha {
            border-top: 1px solid black;
            margin: 20px 0;
        }

        .botao-imprimir {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            font-size: 16px;
        }

        @media print {
            .botao-imprimir {
                display: none;
            }
        }
    </style>
</head>
<body>

    <h2>LAVANDERIA RENOVAÇÃO</h2>
    <p>Telefone: 3029-5876 / 996054790</p>
    <p><strong>Atendimento:</strong> De Seg. à Sex. 7:30 às 18:30 | Sáb. 9:00 às 15:00</p>

    <div class="info">
        <p><strong>Data:</strong> <?= date('d/m/Y', strtotime($venda['data_cadastro'])) ?></p>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($venda['cliente']) ?></p>
        <p><strong>Endereço:</strong> <?= htmlspecialchars($venda['endereco']) ?></p>
        <p><strong>Fone:</strong> <?= htmlspecialchars($venda['telefone']) ?></p>
    </div>

    <div class="produtos">
        <table>
            <thead>
                <tr>
                    <th>Qt.</th>
                    <th>Discriminação</th>
                    <th>Vlr.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= $venda['quantidade'] ?></td>
                    <td><?= htmlspecialchars($venda['descricao']) ?> (<?= htmlspecialchars($venda['kg']) ?> kg)</td>
                    <td>R$ <?= number_format($venda['valor'], 2, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <p><strong>Retirada em:</strong> _______________________________</p>

    <div class="linha"></div>
    <p>Rua dos Andradas, 311 - Centro Histórico - Porto Alegre/RS</p>

    <button class="botao-imprimir" onclick="window.print()">🖨️ Imprimir</button>
</body>
</html> -->