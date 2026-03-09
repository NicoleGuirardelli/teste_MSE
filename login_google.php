<?php
// Inicia a sessão para podermos guardar os dados do usuário logado
session_start();

// Verifica se o JavaScript mandou o token pela URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // O token do Google é um código dividido em 3 partes por um ponto (.). 
    // A parte do meio (índice 1) contém as informações do usuário codificadas.
    $partes_token = explode(".", $token);
    
    if(isset($partes_token[1])) {
        // Descodifica os dados que o Google enviou
        $payload = base64_decode($partes_token[1]);
        $dados_usuario = json_decode($payload, true);

        // Extrai as informações principais
        $email = $dados_usuario['email'];
        $nome = $dados_usuario['name'];
        $foto = $dados_usuario['picture']; // O Google também manda a foto do perfil!

        // ==========================================
        // AQUI ENTRA A SUA LÓGICA DE BANCO DE DADOS
        // Ex: "SELECT * FROM colaboradores WHERE email = '$email'"
        // ==========================================

        // Por enquanto, vamos logar o usuário direto para testarmos o fluxo:
        $_SESSION['logado_como_colaborador'] = true;
        $_SESSION['nome_usuario'] = $nome;
        $_SESSION['email_usuario'] = $email;
        $_SESSION['foto_usuario'] = $foto;

        // Sucesso! Redireciona para o Painel logado
        header("Location: painel.php");
        exit();
    } else {
        die("Erro ao ler o token do Google.");
    }

} else {
    // Se alguém tentar acessar essa página direto digitando a URL, mandamos de volta pro login
    header("Location: login.php");
    exit();
}
?>