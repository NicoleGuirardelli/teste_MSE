<?php
// Configurações do banco de dados local
$host = 'localhost';
$dbname = 'portal_mse';
$username = 'root'; // Padrão do XAMPP
$password = ''; // Padrão do XAMPP é sem senha

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Configura o PDO para mostrar erros na tela
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}
?>