<?php
session_start();
require 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recebe o ID do campo oculto
    $id = $_POST['id'];

    // Recebe os dados atualizados
    $cnpj = $_POST['cnpj'];
    $razao_social = $_POST['razao_social'];
    $nome_fantasia = $_POST['nome_fantasia'];
    $email = $_POST['email'];
    
    // (Adicione aqui as outras variáveis que vieram do POST: telefone, endereco, cep, etc.)

    try {
        // Query de UPDATE (Não se esqueça da cláusula WHERE id = :id, senão atualiza o banco inteiro!)
        $sql = "UPDATE fornecedores SET 
                    cnpj = :cnpj, 
                    razao_social = :razao_social, 
                    nome_fantasia = :nome_fantasia, 
                    email = :email
                WHERE id = :id";
                // Lembre-se de adicionar os outros campos no UPDATE (telefone = :telefone, etc.)
        
        $stmt = $pdo->prepare($sql);
        
        // Associação (Binding)
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->bindParam(':razao_social', $razao_social);
        $stmt->bindParam(':nome_fantasia', $nome_fantasia);
        $stmt->bindParam(':email', $email);
        // (Faça o bindParam dos outros campos aqui também)

        if ($stmt->execute()) {
            echo "<div style='font-family: Arial; text-align: center; margin-top: 50px;'>";
            echo "<h2 style='color: green;'>Fornecedor atualizado com sucesso! ✅</h2>";
            echo "<a href='painel.php' style='padding: 10px 20px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px;'>Voltar ao Painel</a>";
            echo "</div>";
        }
    } catch (PDOException $e) {
        echo "Erro ao atualizar: " . $e->getMessage();
    }
} else {
    echo "Acesso negado.";
}
?>