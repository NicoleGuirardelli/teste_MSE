<?php
// Inicia a sessão (necessário para manter o usuário logado)
session_start();

require 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $usuario_digitado = $_POST['usuario']; // Pode ser o e-mail, CNPJ ou CPF
    $senha_digitada = $_POST['senha'];

    try {
        // Prepara a consulta: Procura no banco se o que foi digitado bate com E-mail OU CNPJ OU CNPJ de Login
        $sql = "SELECT * FROM fornecedores 
                WHERE email = :usuario 
                OR cnpj = :usuario 
                OR login_cnpj = :usuario";
                
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':usuario', $usuario_digitado);
        $stmt->execute();

        // Pega o resultado da busca
        $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);

        // Se encontrou um usuário no banco...
        if ($fornecedor) {
            
            // Compara a senha digitada com a senha criptografada que está salva no banco
            if (password_verify($senha_digitada, $fornecedor['senha'])) {
                
                // Senha correta! Salva os dados na Sessão para usar em outras páginas
                $_SESSION['logado'] = true;
                $_SESSION['nome_empresa'] = $fornecedor['nome_fantasia'];
                $_SESSION['id_fornecedor'] = $fornecedor['id'];

                // Redireciona para o Painel logado (você pode criar esse painel.php depois)
                // Por enquanto vou colocar um texto simples de sucesso
                die("<h2 style='color:green; text-align:center; margin-top:50px;'>Login realizado com sucesso! Bem-vindo, " . $fornecedor['nome_fantasia'] . "</h2>");
                
            } else {
                // Usuário existe, mas a senha está errada. 
                // Redireciona de volta pro login avisando do erro
                header("Location: login.php?erro=1");
                exit();
            }

        } else {
            // Usuário não existe no banco
            // Redireciona de volta pro login e passa "?erro=1" na URL
            // O JavaScript do login.php vai ler isso e abrir o seu Modal vermelho!
            header("Location: login.php?erro=1");
            exit();
        }

    } catch (PDOException $e) {
        echo "Erro de conexão: " . $e->getMessage();
    }
} else {
    echo "Acesso inválido.";
}
?>