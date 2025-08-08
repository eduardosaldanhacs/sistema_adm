<?php
require_once("includes/connect.php");
require_once("includes/define.php");
// logout no sistema
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Filtro por mês e ano
$filtro = "";
$limit = "LIMIT 50"; // padrão

if (!empty($_GET['data_inicio']) && !empty($_GET['data_fim'])) {
    $data_inicio = $_GET['data_inicio'];
    $data_fim = $_GET['data_fim'];
    $filtro = "WHERE data_cadastro BETWEEN '$data_inicio' AND '$data_fim'";
    $limit = ""; // sem limite com filtro
}

if (!empty($_GET['mes']) && !empty($_GET['ano'])) {
    $mes = $_GET['mes'];
    $ano = $_GET['ano'];
    $filtro = "WHERE MONTH(data_cadastro) = $mes AND YEAR(data_cadastro) = $ano";
    $limit = ""; // remove o limite se houver filtro
    $mesSelecionado = $mes;
    $anoSelecionado = $ano;
}

$sql = "
    SELECT v.id, c.nome AS cliente, p.nome AS produto, v.kg, v.quantidade, v.valor, v.descricao, v.data_cadastro
    FROM vendas v
    JOIN produtos p ON v.produto_id = p.id
    JOIN clientes c ON v.cliente_id = c.id
    $filtro
    ORDER BY v.id DESC
    $limit
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<!-- <script src="https://kit.fontawesome.com/156d6a1fcd.js" crossorigin="anonymous"></script> -->
<link rel="stylesheet" href="fontawesome/css/all.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

<!-- JQuery e Mask -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<!-- Scripts JS -->
<script src="js/scripts.js"></script>

<link rel="stylesheet" href="css/styles.css">

<head>
    <meta charset="UTF-8">
    <title>Sistema - Menu</title>
    <style>
        .menu-item {
            margin: 0 15px;
            text-align: center;
            color: #3a3a3a;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .menu-item:hover {
            opacity: 0.7;
        }

        body {
            margin: 0;
            font-family: Lato, sans-serif;
            background: rgb(251, 250, 250);
            padding: 20px;
        }

        .menu {
            display: flex;
            justify-content: center;
            padding: 20px 10px;
        }

        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-weight: 700;
        }

        .menu-item i {
            font-size: 24px;
            margin-bottom: 6px;
            color: #ff6200;
        }

        form.filtro {
            margin-top: 30px;
            text-align: center;
        }

        form.filtro select,
        form.filtro button,
        form.filtro input {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: grey;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        tr th,
        tr td {
            padding: 12px;
            text-align: center !important;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>

<body>

    <?php
    $paginas = $_SESSION['paginas'] ?? []; // Páginas permitidas para o usuário logado
    $paginas = explode(',', $paginas);
    $pag = rtrim($_GET['a'] ?? '', '/'); // remove a barra no final

    // Se a página não estiver entre as permitidas, redireciona


    include_once('menu/menu.php');

    switch ($pag) {
        /* HOME */
        case 'home':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/home.php');
                break;
            }
            /* CLIENTES */
        case 'listar_clientes':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/clientes/listar_clientes.php');
                break;
            }
        case 'cadastro_clientes':
            include_once('modulos/clientes/cadastro_clientes.php');
            break;
        case 'editar_clientes':
            include_once('modulos/clientes/editar_clientes.php');
            break;
        case 'cadastro_clientes':
            include_once('modulos/clientes/cadastro_clientes.php');
            break;

        /* VENDAS */
        case 'listar_vendas':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/vendas/listar_vendas.php');
                break;
            }
        case 'cadastro_vendas':
            include_once('modulos/vendas/cadastro_vendas.php');
            break;
        case 'recibo':
            include_once('modulos/vendas/recibo.php');
            break;
        case 'editar_venda':
            include_once('modulos/vendas/editar_venda.php');
            break;
        case 'inserir_venda':
            include_once('modulos/vendas/inserir_venda.php');
            break;
        case 'excluir_venda':
            include_once('modulos/vendas/excluir_venda.php');
            break;
        case 'cadastro_cliente_popup':
            include_once('modulos/vendas/cadastro_cliente_popup.php');
            break;
        case 'exportar_vendas_excel':
            include_once('modulos/vendas/exportar_vendas_excel.php');
            break;

        /* CONTAS PAGAR */
        case 'contas_pagar':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/contas_pagar/listar_contas_pagar.php');
                break;
            }
        case 'cadastro_conta_pagar':
            include_once('modulos/contas_pagar/cadastro_conta_pagar.php');
            break;
        case 'editar_conta_pagar':
            include_once('modulos/contas_pagar/editar_conta_pagar.php');
            break;
        case 'excluir_conta_pagar':
            include_once('modulos/contas_pagar/excluir_conta_pagar.php');
            break;


        /* CONTAS RECEBER */
        case 'contas_receber':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/contas_receber/contas_receber.php');
                break;
            }
        case 'excluir_contas_receber':
            include_once('modulos/contas_receber/excluir_contas_receber.php');
            break;
        /* CAIXA */
        case 'fluxo_caixa':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/caixa/fluxo_caixa.php');
                break;
            }
        case 'editar_fluxo':
            include_once('modulos/caixa/editar_fluxo.php');
            break;
        case 'excluir_fluxo':
            include_once('modulos/caixa/excluir_fluxo.php');
            break;
        case 'exportar_fluxo_excel':
            include_once('modulos/caixa/exportar_fluxo_excel.php');
            break;
        case 'inserir_fluxo_manual':
            include_once('modulos/caixa/inserir_fluxo_manual.php');
            break;


        /* FOLHA PAGAMENTO */
        case 'listar_folha_pagamento':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/folha_pagamento/listar_folha_pagamento.php');
                break;
            }
        case 'folha_pagamento':
            include_once('modulos/folha_pagamento/folha_pagamento.php');
            break;
        case 'editar_folha':
            include_once('modulos/folha_pagamento/editar_folha.php');
            break;
        case 'excluir_folha':
            include_once('modulos/folha_pagamento/excluir_folha.php');
            break;


        /* PRODUTOS */
        case 'produtos':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/produtos/listar_produtos.php');
                break;
            }
        case 'editar_produto':
            include_once('modulos/produtos/editar_produto.php');
            break;
        case 'excluir_produto':
            include_once('modulos/produtos/excluir_produto.php');
            break;
        case 'cadastro_produtos':
            include_once('modulos/produtos/cadastro_produtos.php');
            break;



        /* RELATÓRIOS */
        case 'relatorios':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/relatorios/relatorios.php');
                break;
            }
        case 'relatorio_clientes':
            include_once('modulos/relatorios/relatorio_clientes.php');
            break;
        case 'relatorio_vendas':
            include_once('modulos/relatorios/relatorio_vendas.php');
            break;
        case 'relatorio_funcionarios':
            include_once('modulos/relatorios/relatorio_funcionarios.php');
            break;
        case 'relatorio_contas_receber':
            include_once('modulos/relatorios/relatorio_contas_receber.php');
            break;
        case 'relatorio_contas_pagar':
            include_once('modulos/relatorios/relatorio_contas_pagar.php');
            break;
        case 'relatorio_produtos':
            include_once('modulos/relatorios/relatorio_produtos.php');
            break;

        /* USUARIOS */
        case 'usuarios':
            if (!in_array($_GET['a'], $paginas)) {
                include_once('modulos/acesso_negado.php'); // Ou outra tela de acesso negado
                break;
            } else {
                include_once('modulos/usuarios/listar_usuarios.php');
                break;
            }
        case 'cadastro_usuario':
            include_once('modulos/usuarios/cadastro_usuario.php');
            break;
        case 'editar_usuario':
            include_once('modulos/usuarios/editar_usuario.php');
            break;
        case 'excluir_usuario':
            include_once('modulos/usuarios/excluir_usuario.php');
            break;
        case 'cadastro_tipos_usuarios':
            include_once('modulos/usuarios/cadastro_tipos_usuarios.php');
            break;
        case 'listar_tipos_usuarios':
            include_once('modulos/usuarios/listar_tipos_usuarios.php');
            break;
        case 'editar_tipos_usuarios':
            include_once('modulos/usuarios/editar_tipos_usuarios.php');
            break;
        case 'excluir_tipos_usuarios':
            include_once('modulos/usuarios/excluir_tipos_usuarios.php');
            break;
        default:
            include_once('modulos/home.php');
            break;
            /* USUARIOS */
    }
    ?>


</body>

</html>