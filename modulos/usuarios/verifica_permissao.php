<?php
function temPermissao($pagina) {
    require "conexao.php";

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['tipo'])) {
        return false;
    }

    $tipo = $_SESSION['tipo'];

    // DEBUG
    // echo "Verificando permissão para tipo: $tipo na página: $pagina<br>";

    $stmt = $conn->prepare("SELECT 1 FROM permissoes WHERE tipo_usuario = ? AND pagina = ?");
    $stmt->bind_param("ss", $tipo, $pagina);
    $stmt->execute();
    $stmt->store_result();

    return $stmt->num_rows > 0;
}
