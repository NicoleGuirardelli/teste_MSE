<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Portal MSE - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Fundo escuro igual ao do print */
        body { 
            background-color: #2c2c2c; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column;
            align-items: center; 
            padding-top: 50px;
            padding-bottom: 50px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Container central para alinhar tudo na mesma largura */
        .main-wrapper { 
            width: 100%; 
            max-width: 600px; /* Largura padrão para as caixas */
            padding: 0 15px;
        }

        /* --- Estilos da Caixa de Login --- */
        .card-top { background: #fff; border-radius: 8px; padding: 20px; text-align: center; margin-bottom: 15px; }
        .card-body-login { background: #fff; border-radius: 8px; overflow: hidden; margin-bottom: 30px; }
        .login-content { padding: 40px 30px 20px 30px; }
        .login-footer { background: #f8f9fa; padding: 20px; text-align: right; border-top: 1px solid #eee; }
        
        /* Estilos dos Inputs */
        .input-group-text { background: transparent; border: none; }
        .form-control { border-radius: 0; border-top: none; border-left: none; border-right: none; padding-left: 0; }
        .form-control:focus { box-shadow: none; border-color: #4dd0e1; }
        .text-helper { font-size: 0.8rem; color: #888; margin-top: 5px; margin-left: 40px; }
        .btn-entrar { background-color: #4dd0e1; border-color: #4dd0e1; color: white; padding: 8px 30px; }
        .link-esqueci { display: block; text-align: center; margin-top: 15px; padding-bottom: 20px; font-size: 0.9rem; color: #4dd0e1; text-decoration: none; }

        /* --- Estilos dos Cards Inferiores --- */
        .bottom-card {
            background-color: #ffffff; 
            border-radius: 12px; 
            padding: 30px 20px; 
            text-align: center; 
            margin-bottom: 20px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            text-decoration: none;
            display: block;
            color: inherit;
        }
        .bottom-card:hover { text-decoration: none; color: inherit; }
        .bottom-card h3 { color: #333; font-weight: 300; margin-bottom: 10px; font-size: 1.5rem; }
        .bottom-card span { color: #666; font-size: 1rem; font-weight: 300; }
        
        .btn-google {
            background: #fff; border: 1px solid #dadce0; border-radius: 4px; padding: 8px 16px; 
            font-weight: 500; color: #3c4043; cursor: pointer; display: inline-flex; 
            align-items: center; font-size: 14px; transition: background 0.2s;
            margin-top: 10px;
        }
        .btn-google:hover { background: #f8f9fa; }
    </style>
</head>
<body>

<div class="main-wrapper">
    
    <div class="card-top">
        <h2><i class="fa-solid fa-bolt text-dark"></i> Portal MSE</h2>
    </div>

    <div class="card-body-login">
        <form action="autenticar.php" method="POST">
            <div class="login-content">
                
                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user text-muted"></i></span>
                        <input type="text" name="usuario" class="form-control" placeholder="E-mail, cpf ou CNPJ de cadastro" required>
                    </div>
                    <div class="text-helper">Esse campo deve ser preenchido com o seu e-mail, cpf ou CNPJ de cadastro</div>
                </div>

                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-asterisk text-muted"></i></span>
                        <input type="password" name="senha" id="senha" class="form-control" placeholder="Senha" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" style="border: none;">
                            <i class="fa-solid fa-eye text-muted"></i>
                        </button>
                    </div>
                </div>

            </div>

            <div class="login-footer">
                <button type="submit" class="btn btn-entrar"><i class="fa-solid fa-chevron-right"></i> Entrar</button>
            </div>
            
            <a href="#" class="link-esqueci">Esqueci minha senha</a>
        </form>
    </div>

    <a href="index.php" class="bottom-card">
        <h3><i class="fa-solid fa-industry" style="color: #000; margin-right: 8px;"></i> Para ser um Fornecedor MSE</h3>
        <span>Cadastre-se aqui</span>
    </a>

    <div class="bottom-card">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-user" style="color: #000; margin-right: 8px;"></i> Você é colaborador da MSE?</h3>
        
        <div class="bottom-card">
        <h3 style="margin-bottom: 20px;"><i class="fa-solid fa-user" style="color: #000; margin-right: 8px;"></i> Você é colaborador da MSE?</h3>
        
        <div class="d-flex justify-content-center">
            <div id="g_id_onload"
                 data-client_id="423031610255-5jbjib5ame9iiieqjddv2cj5733lrhnf.apps.googleusercontent.com"
                 data-context="signin"
                 data-ux_mode="popup"
                 data-callback="manipularRespostaGoogle"
                 data-auto_prompt="false">
            </div>

            <div class="g_id_signin"
                 data-type="standard"
                 data-shape="rectangular"
                 data-theme="outline"
                 data-text="signin_with"
                 data-size="large"
                 data-logo_alignment="left">
            </div>
        </div>
    </div>
    </div>

</div> <div class="modal fade" id="modalErro" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title text-primary">Informação</h5>
      </div>
      <div class="modal-body">
        <div class="alert alert-danger" role="alert" style="background-color: #f8d7da; color: #842029; border-color: #f5c2c7;">
            <i class="fa-solid fa-circle-xmark"></i> <strong>Erro</strong><br>
            <span style="font-size: 0.9em;">Usuário não encontrado no sistema!</span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Olhinho da Senha
        $('.toggle-password').click(function() {
            var input = $('#senha');
            var icone = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icone.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icone.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // Verificação de Erro via URL
        var urlParams = new URLSearchParams(window.location.search);
        if(urlParams.has('erro')) {
            var modal = new bootstrap.Modal(document.getElementById('modalErro'));
            modal.show();
        }
    });
</script>
<script>
    // Esta função é chamada automaticamente pelo Google quando o usuário faz login com sucesso na janelinha
    function manipularRespostaGoogle(response) {
        // O Google nos devolve um "Token" gigante cheio de letras. Esse é o crachá de acesso do usuário.
        const tokenGoogle = response.credential;
        
        // Vamos redirecionar o usuário para uma página PHP secreta nossa, 
        // passando esse token para conferirmos e criarmos a sessão dele.
        window.location.href = "login_google.php?token=" + tokenGoogle;
    }
</script>
</body>
</html>