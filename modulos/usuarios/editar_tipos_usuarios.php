<?php
// Inclui o arquivo de conexão com o banco de dados

// logout no sistema
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM tipos_usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$paginas = explode(',', $usuario['paginas']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_usuario = trim($_POST['tipo_usuario']);
    $paginas = isset($_POST['paginas']) ? $_POST['paginas'] : [];
    $paginas = implode(',', $paginas);
    $sql = "UPDATE tipos_usuarios  SET nome = ?, paginas = ? WHERE id = ?";
    $_SESSION['paginas'] = $paginas;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $tipo_usuario, $paginas, $id);
    if ($stmt->execute()) {
        alert("Tipo de usuário atualizado com sucesso!", "listar_tipos_usuarios");
        exit;
    } else {
        alert("Erro ao atualizar tipo de usuário!", "listar_tipos_usuarios");
    }
    $stmt->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro de Tipos de Usuários</title>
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
</head>

<body>

    <h2 style="text-align:center;">Edição de Tipos de Usuários</h2>

    <form action="" method="POST">

        <!-- Nome do Cliente-->
        <label for="tipo_usuario">Tipo de Usuário:</label>
        <input type="text" name="tipo_usuario" id="tipo_usuario" value="<?php echo $usuario['nome']; ?>" autocomplete="off" required style="flex:1;">

 
        <style>
            .paginas-wrapper {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 12px;
                margin-top: 10px;
            }

            .pagina-item {
                display: flex;
                align-items: center;
                gap: 10px;
                background-color: #f7f7f7;
                padding: 10px;
                border-radius: 8px;
                transition: background-color 0.3s;
            }

            .pagina-item:hover {
                background-color: #eaeaea;
            }

            .pagina-item input[type="checkbox"] {
                width: 20px;
                height: 20px;
                cursor: pointer;
            }

            .pagina-item label {
                cursor: pointer;
                font-weight: 500;
                flex-grow: 1;
            }

            .titulo-paginas {
                font-size: 1.1rem;
                font-weight: bold;
                margin-bottom: 8px;
            }
        </style>

        <div>
            <label class="titulo-paginas">Páginas:</label>
            <div class="paginas-wrapper">
                <?php
                $buscar_permissoes = "SELECT * FROM permissoes";
                $resultado_permissoes = $conn->query($buscar_permissoes);

                while ($linha_permissoes = $resultado_permissoes->fetch_assoc()) {
                    $nome_pagina = htmlspecialchars($linha_permissoes['nome']);
                    $id_pagina = htmlspecialchars($linha_permissoes['id']);
                    $input_id = "pagina_$id_pagina";
                    $pagina = htmlspecialchars($linha_permissoes['pagina']);
                ?>
                    <div class="pagina-item">
                        <input type="checkbox" name="paginas[]" id="<?= $input_id ?>" value="<?= $pagina ?>" <?= in_array($pagina, $paginas) ? 'checked' : '' ?>>
                        <label for="<?= $input_id ?>"><?= $nome_pagina ?></label>
                    </div>
                <?php } ?>
            </div>
        </div>



        <!-- Botão de envio -->
        <button type="submit">Atualizar</button>
    </form>

</body>

</html>