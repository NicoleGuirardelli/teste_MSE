<?php
require 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Dados Cadastrais
    $cnpj = $_POST['cnpj'];
    $razao_social = $_POST['razao_social'];
    $nome_fantasia = $_POST['nome_fantasia'];
    $ie = $_POST['ie'];
    $icms = $_POST['icms'];
    $telefone = $_POST['telefone'];
    $situacao = $_POST['situacao'];
    $email = $_POST['email'];

    // Endereço
    $cep = $_POST['cep'];
    $endereco = $_POST['endereco'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];
    $bairro = $_POST['bairro'];
    $estado = $_POST['estado'];
    $municipio = $_POST['municipio'];

    // Ramos e Classificação
    // Note que o rádio "fornecedor_de" só manda uma string agora
    $fornecedor_de = $_POST['fornecedor_de']; 
    $ramo_atuacao = $_POST['ramo_atuacao'];

    // Dados de Login
    $login_cnpj = $_POST['login_cnpj'];
    $responsavel = $_POST['responsavel'];
    $senha_digitada = $_POST['senha'];

    // Criptografa a senha antes de mandar pro banco de dados (Muito Importante!)
    $senha_hash = password_hash($senha_digitada, PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO fornecedores (
                    cnpj, razao_social, nome_fantasia, ie, icms, telefone, situacao, email, 
                    cep, endereco, numero, complemento, bairro, estado, municipio, 
                    fornecedor_de, ramo_atuacao, login_cnpj, responsavel, senha
                ) VALUES (
                    :cnpj, :razao_social, :nome_fantasia, :ie, :icms, :telefone, :situacao, :email, 
                    :cep, :endereco, :numero, :complemento, :bairro, :estado, :municipio, 
                    :fornecedor_de, :ramo_atuacao, :login_cnpj, :responsavel, :senha
                )";
        
        $stmt = $pdo->prepare($sql);
        
        // Associação (Binding)
        $stmt->bindParam(':cnpj', $cnpj);
        $stmt->bindParam(':razao_social', $razao_social);
        $stmt->bindParam(':nome_fantasia', $nome_fantasia);
        $stmt->bindParam(':ie', $ie);
        $stmt->bindParam(':icms', $icms);
        $stmt->bindParam(':telefone', $telefone);
        $stmt->bindParam(':situacao', $situacao);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':cep', $cep);
        $stmt->bindParam(':endereco', $endereco);
        $stmt->bindParam(':numero', $numero);
        $stmt->bindParam(':complemento', $complemento);
        $stmt->bindParam(':bairro', $bairro);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':municipio', $municipio);
        $stmt->bindParam(':fornecedor_de', $fornecedor_de);
        $stmt->bindParam(':ramo_atuacao', $ramo_atuacao);
        $stmt->bindParam(':login_cnpj', $login_cnpj);
        $stmt->bindParam(':responsavel', $responsavel);
        
        // Aqui salvamos o Hash (senha embaralhada), não a senha digitada
        $stmt->bindParam(':senha', $senha_hash); 

        if ($stmt->execute()) {
            echo "<div style='font-family: Arial; text-align: center; margin-top: 50px;'>";
            echo "<h2 style='color: green;'>Cadastro realizado com sucesso! Tudo salvo no banco. 🎉</h2>";
            echo "<a href='index.php' style='padding: 10px 20px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px;'>Voltar</a>";
            echo "</div>";
        }
    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
} else {
    echo "Acesso negado.";
}
?>