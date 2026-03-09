<?php
// Inicia a sessão para o PHP saber de qual sessão estamos falando
session_start();

// Limpa todas as variáveis da sessão
session_unset();

// Destrói a sessão por completo
session_destroy();

// Redireciona o usuário de volta para a tela de login
header("Location: login.php");
exit();
?>