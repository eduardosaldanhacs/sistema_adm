<?php
require_once('../../includes/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($id && $status) {
        $stmt = $conn->prepare("UPDATE contas_pagar SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();

        // Recalcula os totais
        $query = $conn->query("SELECT 
            SUM(CASE WHEN status = 'Pago' THEN valor ELSE 0 END) AS total_pago,
            SUM(CASE WHEN status = 'Não Pago' THEN valor ELSE 0 END) AS total_nao_pago
        FROM contas_pagar");

        $valores = $query->fetch_assoc();

        echo json_encode([
            'success' => true,
            'total_pago' => number_format($valores['total_pago'], 2, ',', '.'),
            'total_nao_pago' => number_format($valores['total_nao_pago'], 2, ',', '.')
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    }
}
