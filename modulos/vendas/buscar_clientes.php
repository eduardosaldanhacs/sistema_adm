<?php
require_once "../../includes/connect.php";

$termo = $_GET['term'] ?? '';

if ($termo != '') {
    $stmt = $conn->prepare("SELECT id, nome, documento FROM clientes WHERE documento LIKE CONCAT(?, '%') ORDER BY nome ASC LIMIT 10");
    $stmt->bind_param("s", $termo);
    $stmt->execute();
    $result = $stmt->get_result();

    $clientes = [];
    while ($row = $result->fetch_assoc()) {
        $clientes[] = [
            'id' => $row['id'],
            'nome' => $row['nome'],
            'documento' => $row['documento']
        ];
    }

    echo json_encode($clientes);
}
?>
