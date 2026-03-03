<?php

$host = 'localhost';
$db   = 'ab_sports';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

define('SITE_NAME', 'AB Sports');
define('STORE_EMAIL', 'vendas@absports');
define('BANCO_NOME', 'AB Sports Bank');
define('IBAN_NUMERO', 'PT50 0000 0000 0000 0000 0000 0'); 
define('CONTA_TITULAR', 'Nome do Titular da Conta');    

define('SMTP_HOST', 'sandbox.smtp.mailtrap.io');
define('SMTP_USER', 'bc451ec542f20d');
define('SMTP_PASS', 'd4cc873fc48843'); 
define('SMTP_SECURE', 'tls');
define('SMTP_PORT', 2525); 

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    PDO::ATTR_EMULATE_PREPARES   => false,                 
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>
