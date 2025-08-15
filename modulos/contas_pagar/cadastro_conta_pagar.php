<?php
if ($_GET['id']) {
    $id = decryptId($_GET['id']) ?? null;


    $sql = "SELECT * FROM contas_pagar WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows !== 1) {
        alert("Conta a pagar nao encontrada!", "contas_pagar");
        exit;
    }

    $dados = $result->fetch_assoc();
    $action = SITE . "modulos/contas_pagar/atualizar_conta_pagar.php";
    $button = "Atualizar";
    $title = "Editar Contas a Pagar";
} else {
    $action = SITE . "modulos/contas_pagar/cadastrar_conta_pagar.php";
    $button = "Cadastrar";
    $title = "Cadastrar Contas a Pagar";
}
?>






<title><?= $title ?></title>
<div class="top-bar bg-black2 text-white p-3">
    <h2 style="text-align:center;"><?= $title ?></h2>
</div>
<div class="container-fluid py-3">
    <form method="POST" id="formConta" action="<?= $action ?>">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-10 border bg-dark text-white border-light shadow rounded p-3">
                <div class="row">
                    <div class="col-12">
                        <label class="form-label mt-1">Empresa:</label>
                        <input type="text" class="form-control" name="empresa" style="text-transform: uppercase;" required value="<?= $dados['empresa'] ?? '' ?>">
                    </div>

                    <div class="col-4">
                        <label class="form-label mt-1">Categoria: </label>
                        <input type="text" class="form-control" name="categoria" style="text-transform: uppercase;" required value="<?= $dados['categoria'] ?? '' ?>">
                    </div>

                    <div class="col-4">
                        <label class="form-label mt-1">Forma de Pagamento: </label>
                        <select name="forma_pagamento" required class="form-select">
                            <option value="Crédito" <?= $dados['forma_pagamento'] === 'Crédito' ? 'selected' : '' ?>>Cartão de Crédito</option>
                            <option value="PIX" <?= $dados['forma_pagamento'] === 'PIX' ? 'selected' : '' ?>>PIX</option>
                            <option value="Boleto" <?= $dados['forma_pagamento'] === 'Boleto' ? 'selected' : '' ?>>Boleto</option>
                        </select>
                    </div>

                    <div class="col-4">
                        <label class="form-label mt-1">Parcela: </label>
                        <input type="text" class="form-control" name="parcela" <?= $dados['parcela'] ?? '' ?>>
                    </div>




                    <div class="col-md-4">
                        <label class="form-label mt-1">Data do Lançamento:</label>
                        <input type="date" class="form-control" name="data_lancamento" required value="<?= $dados['data_lancamento'] ?? date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mt-1">Data do Pagamento: </label>
                        <input type="date" class="form-control" name="data_pagamento" value="<?= $dados['data_pagamento'] ?? date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mt-1">Data de Vencimento: </label>
                        <input type="date" class="form-control" name="vencimento" required value="<?= $dados['vencimento'] ?? date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label mt-1">Valor: </label>
                        <input type="text" class="form-control" name="valor" id="valor" placeholder="R$ 0,00" required value="<?= $dados['valor'] ? formataParaReais($dados['valor']) : '' ?>">
                    </div>


                    <div class="col-md-6">
                        <label class="form-label mt-1">Status:</label>
                        <select name="status" required class="form-select">
                            <option value="Não Pago" selected <?= $dados['status'] === 'Não Pago' ? 'selected' : '' ?>>Não Pago</option>
                            <option value="Pago" <?= $dados['status'] === 'Pago' ? 'selected' : '' ?>>Pago</option>
                            <option value="Cancelado" <?= $dados['status'] === 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                        </select>
                    </div>
                    <input type="hidden" name="id" value="<?= encryptId($id) ?? '' ?>">
                    <div><button type="submit" class="btn btn-orange mt-3 w-100"><?= $button ?></button></div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Máscara de moeda -->
<script>
    document.getElementById('valor').addEventListener('input', function(e) {
        let v = e.target.value.replace(/\D/g, '');
        v = (v / 100).toFixed(2) + '';
        v = v.replace(".", ",");
        v = v.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
        e.target.value = 'R$ ' + v;
    });
</script>

</body>

</html>