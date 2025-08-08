<?php

error_reporting(0); // Desativa a exibição de erros
ini_set('display_errors', '0'); // Garante que erros não sejam exibidos
ini_set('log_errors', '1'); // Mantém o log de erros ativo


$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'sistema_adm';

// Conexão com o banco
$conn = new mysqli($host, $usuario, $senha, $banco);
$conn->set_charset("utf8"); // Define a codificação para UTF-8
// Verificar erro
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}



function alert($mensagem, $caminho)
{
?>
    <script>
        alert('<?= $mensagem ?>');
        window.location = "http://localhost/sistema_adm/<?= $caminho ?>";
    </script>
<?php
}

function limitarCaracteres($texto, $limite = 50, $final = '...') {
    $texto = strip_tags($texto); // remove HTML
    if (mb_strlen($texto) <= $limite) {
        return $texto;
    }
    return mb_substr($texto, 0, $limite) . $final;
}


function formatarKg($kgs)
{
    return array_map(function ($kg) {
        return number_format($kg, 2, ',', '.') . ' kg';
    }, $kgs);
}

function sort_link($coluna, $label, $order, $dir)
{
    $new_dir = ($order == $coluna && $dir == 'asc') ? 'desc' : 'asc';
    $icon = ($order == $coluna) ? ($dir == 'asc' ? '▲' : '▼') : '';
    $params = $_GET;
    $params['order'] = $coluna;
    $params['dir'] = $new_dir;
    $query = http_build_query($params);
    return "<a style=\"color: white; text-decoration: none;\" href=\"?{$query}\">{$label} {$icon}</a>";
}