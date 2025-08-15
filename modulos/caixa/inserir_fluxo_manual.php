<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    if (!$id) {
        alert("ID inválido!", "listar_clientes");
        exit;
    }

    $sql = "SELECT * FROM fluxo_caixa WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows !== 1) {
        alert("Registro nao encontrado!", "editar_fluxo");
        exit;
    }

    $cliente = $result->fetch_assoc();
    $action = SITE . "modulos/caixa/atualizar_fluxo_caixa.php";
    $button = "Atualizar";
    $title = "Atualizar Fluxo Caixa";
} else {
    $action = SITE . "modulos/caixa/cadastrar_fluxo_caixa.php";
    $button = "Cadastrar";
    $title = "Cadastrar Fluxo Caixa";
}
?>

<title><?= $title ?></title>

<div class="container-fluid">
    <form method="POST" class="row justify-content-center align-items-center" action="<?= $action ?>">
        <div class="py-2">
            <h4 class="text-center text-uppercase fw-normal"><?= $title ?></h4>
        </div>
        <div class="col-md-8 border bg-dark text-white border-light shadow rounded p-3">
            <div class="row justify-content-center align-items-center">
                <div class="col-6">
                    <label for="tipo">Tipo</label>
                    <select name="tipo" required class="form-select">
                        <option value="">Selecione</option>
                        <option value="entrada">Entrada</option>
                        <option value="saida">Saída</option>
                    </select>
                </div>

                <div class="col-6">
                    <label for="origem">Origem</label>
                    <select name="origem" class="form-select">
                        <option value="outro">Outro</option>
                        <option value="venda">Venda</option>
                        <option value="conta_receber">Conta a Receber</option>
                        <option value="conta_pagar">Conta a Pagar</option>
                        <option value="folha_pagamento">Folha Pagamento</option>
                    </select>
                </div>

                <div>
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" class="form-control" rows="3" required></textarea>
                </div>

                <div>
                    <label for="valor">Valor (R$)</label>
                    <input type="text" id="valor" class="form-control" name="valor" required>
                </div>

                <div>
                    <label for="data">Data</label>
                    <input type="date" name="data" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>


                <div><button type="submit" class="btn btn-orange mt-3 w-100">Salvar Movimento</button></div>

                <?php if ($mensagem): ?>
                    <div class="mensagem"><?= $mensagem ?></div>
                <?php endif; ?>

                <!--<a href="fluxo_caixa.php">← Voltar para Fluxo de Caixa</a>-->
    </form>
</div>