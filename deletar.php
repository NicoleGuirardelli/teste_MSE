<?php
session_start();
require 'conexao.php';

// Verificação de segurança: checar se o usuário está logado (opcional, mas recomendado)
// Se for só para o colaborador, descomente a linha abaixo:
// if (!isset($_SESSION['logado_como_colaborador'])) { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $sql = "DELETE FROM fornecedores WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // Redireciona de volta para o painel com uma mensagem de sucesso
            header("Location: painel.php?msg=deletado");
            exit();
        }
    } catch (PDOException $e) {
        die("Erro ao deletar: " . $e->getMessage());
    }
} else {
    echo "ID não informado.";
}
?>