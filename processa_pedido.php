<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['pedido_sanduiche'] = [
        'local'     => $_POST['local'] ?? 'Não especificado',
        'pao'       => $_POST['pao'] ?? 'Não selecionado',
        'proteina'  => $_POST['proteina'] ?? 'Não selecionada',
        'queijo'    => $_POST['queijo'] ?? 'Não selecionado',
        'vegetais'  => $_POST['vegetais'] ?? [],
        'molhos'    => $_POST['molhos'] ?? [],
        'pagamento' => $_POST['pagamento'] ?? 'Não selecionado'
    ];
    header('Location: resumo_pedido.php');
    exit();
} else {
    header('Location: pedido_form.php');
    exit();
}
?>