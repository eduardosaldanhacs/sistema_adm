<?php
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$result = $conn->query("SELECT * FROM tipos_usuarios");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Tipos de Usuários</title>
    <style>
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            font-size: 14px;
            text-decoration: none;
        }

        .btn:hover {
            opacity: 0.9;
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

        .editar {
            background-color: #28a745;
        }

        .excluir {
            background-color: #dc3545;
        }


        body {
            font-family: Arial;
            background: #f9f9f9;
            padding: 20px;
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
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
        }

        a.button,
        button {
            background: #007bff;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        a.button:hover,
        button:hover {
            background: #0056b3;
        }

        .top-bar {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Lista de Tipos de Usuários</h2>
    <div class="top-bar">
        <a href="cadastro_usuario" class="btn" style="background-color: #007bff; color: white; text-decoration: none;">Cadastrar Novo Usuário</a>
        <a href="cadastro_tipos_usuarios" class="btn" style="background-color: #28a745; color: white; text-decoration: none;">Cadastrar Novo Tipo de Usuário</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Paginas</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= htmlspecialchars($row['paginas']) ?></td>
                    <td style="display: flex; justify-content:center; align-items: center;">
                        <form action="<?= SITE ?>editar_tipos_usuarios" method="GET">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn editar">✏️ Editar</button>
                        </form>
                        <form action="<?= SITE ?>excluir_tipos_usuarios" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" class="btn btn excluir" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">🗑️ Excluir</button>
                        </form>
                    </td>

                    <!-- <td>
                        <a href="editar_usuario.php?id=<?= $row['id'] ?>" class="btn editar">✏️ Editar</a>
                        <a href="excluir_usuario.php?id=<?= $row['id'] ?>" class="btn excluir" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">🗑️ Excluir</a>
                        </a>
                    </td> -->
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>

</html>