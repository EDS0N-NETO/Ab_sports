<?php
require_once 'includes/header.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $endereco = $_POST['endereco'];
    $cep = $_POST['cep'];
    $cidade = $_POST['cidade'];
    $indicativo = $_POST['indicativo'];
    $numero_tel = $_POST['numero_tel'];
    $nif = $_POST['nif'];

    $stmt = $pdo->prepare("INSERT INTO addresses (user_id, nome, apelido, endereco, cep, cidade, indicativo, numero_tel, nif) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $nome, $apelido, $endereco, $cep, $cidade, $indicativo, $numero_tel, $nif]);

    echo 'success';
} else {
    echo 'error';
}
?>
