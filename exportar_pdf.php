composer require dompdf/dompdf
<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

include 'conexao.php';

$html = "<h2>Lista de Clientes</h2>";
$html .= "<table border='1' style='width:100%; border-collapse: collapse;'>";
$html .= "<tr><th>Nome</th><th>Status</th><th>Tipo</th><th>Documento</th><th>Data</th><th>Telefone</th><th>Email</th></tr>";

$result = $conn->query("SELECT * FROM clientes");
while ($row = $result->fetch_assoc()) {
    $html .= "<tr>
        <td>{$row['nome']}</td>
        <td>{$row['status']}</td>
        <td>{$row['tipo_pessoa']}</td>
        <td>{$row['documento']}</td>
        <td>" . date('d/m/Y', strtotime($row['data_registro'])) . "</td>
        <td>{$row['telefone']}</td>
        <td>{$row['email']}</td>
    </tr>";
}
$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("clientes.pdf", ["Attachment" => true]);
?>
