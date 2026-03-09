<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Portal MSE - Cadastro de Fornecedor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #e9ecef; padding: 40px; }
        .form-container { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .espaco-sessao { margin-top: 25px; margin-bottom: 25px; border-top: 1px solid #f0f0f0; padding-top: 20px; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container mx-auto" style="max-width: 900px;">
        <h2 class="text-center mb-4"><i class="fa-solid fa-bolt text-warning"></i> Portal MSE</h2>

        <form action="salvar.php" method="POST" id="formFornecedor">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <input type="text" class="form-control text-center bg-light" value="Pessoa Jurídica" readonly>
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control text-center bg-light" value="Fornecedor" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="text" name="cnpj" class="form-control mb-3 mascara-cnpj" placeholder="CNPJ" required>
                    <input type="text" name="nome_fantasia" class="form-control" placeholder="Nome Fantasia" required>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" name="razao_social" class="form-control mb-3" placeholder="Razão Social" required>
                    <input type="text" name="ie" class="form-control" placeholder="Inscrição Estadual/Isento" required>
                </div>
            </div>

            <div class="espaco-sessao"></div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted small fw-bold">ICMS:</label>
                    <input type="text" name="icms" class="form-control mb-3" placeholder="ICMS">
                    <input type="text" name="telefone" id="telefone" class="form-control" placeholder="Telefone" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted small fw-bold">Situação:</label>
                    <input type="text" name="situacao" class="form-control mb-3" placeholder="Situação">
                    <input type="email" name="email" class="form-control" placeholder="E-mail" required>
                </div>
            </div>

            <div class="espaco-sessao" style="margin-top: 10px; padding-top: 10px;"></div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="text" name="endereco" id="endereco" class="form-control mb-3" placeholder="Endereço" required>
                    <input type="text" name="complemento" class="form-control" placeholder="Complemento">
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" name="numero" class="form-control mb-3" placeholder="Número" required>
                    <input type="text" name="bairro" id="bairro" class="form-control" placeholder="Bairro" required>
                </div>
            </div>

            <div class="espaco-sessao" style="margin-top: 10px; padding-top: 10px;"></div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <select name="pais" class="form-select mb-3">
                        <option value="Brasil" selected>Brasil</option>
                    </select>
                    <input type="text" name="cep" id="cep" class="form-control" placeholder="CEP" required>
                </div>
                <div class="col-md-6 mb-3">
                    <select name="estado" id="estado" class="form-select mb-3" required>
                        <option value="">Selecione o Estado</option>
                        <option value="AC">Acre</option>
                        <option value="AL">Alagoas</option>
                        <option value="AP">Amapá</option>
                        <option value="AM">Amazonas</option>
                        <option value="BA">Bahia</option>
                        <option value="CE">Ceará</option>
                        <option value="DF">Distrito Federal</option>
                        <option value="ES">Espírito Santo</option>
                        <option value="GO">Goiás</option>
                        <option value="MA">Maranhão</option>
                        <option value="MT">Mato Grosso</option>
                        <option value="MS">Mato Grosso do Sul</option>
                        <option value="MG">Minas Gerais</option>
                        <option value="PA">Pará</option>
                        <option value="PB">Paraíba</option>
                        <option value="PR">Paraná</option>
                        <option value="PE">Pernambuco</option>
                        <option value="PI">Piauí</option>
                        <option value="RJ">Rio de Janeiro</option>
                        <option value="RN">Rio Grande do Norte</option>
                        <option value="RS">Rio Grande do Sul</option>
                        <option value="RO">Rondônia</option>
                        <option value="RR">Roraima</option>
                        <option value="SC">Santa Catarina</option>
                        <option value="SP">São Paulo</option>
                        <option value="SE">Sergipe</option>
                        <option value="TO">Tocantins</option>
                    </select>
                    
                    <select name="municipio" id="municipio" class="form-select" required>
                        <option value="">Selecione o Estado primeiro</option>
                    </select>
                </div>
            </div>

            <div class="espaco-sessao"></div>

            <div class="text-center mb-4">
                <h5 class="text-muted mb-3">Fornecedor de:</h5>
                <div class="d-flex justify-content-center gap-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="fornecedor_de" id="servicos" value="Serviços" required>
                        <label class="form-check-label" for="servicos">Serviços</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="fornecedor_de" id="materiais" value="Materiais">
                        <label class="form-check-label" for="materiais">Materiais</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="fornecedor_de" id="locacao" value="Locação">
                        <label class="form-check-label" for="locacao">Locação</label>
                    </div>
                </div>
            </div>

            <div class="text-center mb-5">
                <h5 class="text-muted mb-3">Ramo de Atuação:</h5>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <select name="ramo_atuacao" class="form-select input-lg" required>
                            <option value="">Selecione o Ramo de Atuação</option>
                            <option value="Eletrocalhas">Eletrocalhas, perfilados, leitos e acessórios, fornecimento de</option>
                            <option value="Eletrodutos">Eletrodutos e acessórios, fornecimento de</option>
                            <option value="Motores">Motores elétricos e acessórios, fornecimento de</option>
                            <option value="Luminarias">Luminárias, lâmpadas e acessórios, fornecimento de</option>
                            <option value="Postes">Postes e acessórios, fornecimento de</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row bg-light p-3 rounded border">
                <div class="col-md-6 mb-3">
                    <input type="text" name="login_cnpj" class="form-control mb-3 mascara-cnpj" placeholder="CNPJ" required>
                    <div class="input-group">
                        <input type="password" name="senha" id="senha1" class="form-control" placeholder="Senha" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#senha1">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" name="responsavel" class="form-control mb-3" placeholder="Nome do Responsável" required>
                    <div class="input-group">
                        <input type="password" name="confirma_senha" id="senha2" class="form-control" placeholder="Repetir Senha" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#senha2">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
           <div class="text-center mt-4">
                <button type="submit" class="btn btn-info text-white btn-lg px-5" style="background-color: #4dd0e1; border-color: #4dd0e1;">Cadastrar</button>
            </div>
            
            <div class="text-center mt-3">
                <small class="text-muted">Já tem uma conta? <a href="login.php" style="color: #4dd0e1; text-decoration: none;">Faça Login</a></small>
            </div>

        </form>
    </div>
    </div>  <div class="mx-auto" style="max-width: 900px; margin-top: 30px;">
        
        <a href="index.php" style="text-decoration: none;">
            <div style="background-color: #ffffff; border-radius: 12px; padding: 35px 20px; text-align: center; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); transition: transform 0.2s;">
                <h3 style="color: #333; font-weight: 300; margin-bottom: 10px;">
                    <i class="fa-solid fa-industry" style="color: #000;"></i> Para ser um Fornecedor MSE
                </h3>
                <span style="color: #666; font-size: 1.1rem; font-weight: 300;">Cadastre-se aqui</span>
            </div>
        </a>

        <div style="background-color: #ffffff; border-radius: 12px; padding: 35px 20px; text-align: center; margin-bottom: 40px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
            <h3 style="color: #333; font-weight: 300; margin-bottom: 25px;">
                <i class="fa-solid fa-user" style="color: #000;"></i> Você é colaborador da MSE?
            </h3>
            
            <div class="d-flex justify-content-start" style="padding-left: 20px;">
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

    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <script>
        function manipularRespostaGoogle(response) {
            // Pega o token de validação que o Google retornou
            const tokenGoogle = response.credential;
            
            // Envia para o nosso servidor PHP fazer a leitura e liberar o acesso
            window.location.href = "login_google.php?token=" + tokenGoogle;
        }
    </script>

    </div>
    
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
    // Função chamada quando o Google aprova o login na janelinha
    function manipularRespostaGoogle(response) {
        // Pega o token do Google
        const tokenGoogle = response.credential;
        
        // Manda o usuário para a nossa página PHP que vai ler esse token
        window.location.href = "login_google.php?token=" + tokenGoogle;
    }
</script>
<script>
    $(document).ready(function(){
        // Máscaras
        $('.mascara-cnpj').mask('00.000.000/0000-00');
        $('#cep').mask('00000-000');
        
        var SPMaskBehavior = function (val) { return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009'; },
        spOptions = { onKeyPress: function(val, e, field, options) { field.mask(SPMaskBehavior.apply({}, arguments), options); } };
        $('#telefone').mask(SPMaskBehavior, spOptions);

        // Olhinho da Senha
        $('.toggle-password').click(function() {
            var targetInput = $($(this).attr('data-target'));
            var icone = $(this).find('i');
            if (targetInput.attr('type') === 'password') {
                targetInput.attr('type', 'text');
                icone.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                targetInput.attr('type', 'password');
                icone.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

       
        $('#formFornecedor').submit(function(e) {
            var senha1 = $('#senha1').val();
            var senha2 = $('#senha2').val();

            if(senha1 !== senha2) {
                e.preventDefault(); // Trava o envio do formulário!
                alert("As senhas digitadas não são iguais! Por favor, verifique.");
                $('#senha2').focus(); // Joga o cursor pro campo de confirmar senha
                return false;
            }
        });

        // Função para carregar cidades quando o estado muda
        function carregarMunicipios(uf, cidadeSelecionada = null) {
            if(uf) {
                $('#municipio').html('<option value="">Carregando...</option>');
                $.getJSON('https://servicodados.ibge.gov.br/api/v1/localidades/estados/'+uf+'/municipios', function(data){
                    var options = '<option value="">Selecione o Município</option>';
                    $.each(data, function(key, val) {
                        var selecionado = (cidadeSelecionada === val.nome) ? 'selected' : '';
                        options += '<option value="' + val.nome + '" ' + selecionado + '>' + val.nome + '</option>';
                    });
                    $('#municipio').html(options);
                });
            } else {
                $('#municipio').html('<option value="">Selecione o Estado primeiro</option>');
            }
        }

        // Quando clica e muda o estado manualmente
        $('#estado').change(function() {
            carregarMunicipios($(this).val());
        });

    
        $('#cep').blur(function() {
            var cep = $(this).val().replace(/\D/g, ''); 
            if (cep != "") {
                var validacep = /^[0-9]{8}$/; 
                if(validacep.test(cep)) {
                    $("#endereco").val("...");
                    $("#bairro").val("...");
                    
                    $.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", function(dados) {
                        if (!("erro" in dados)) {
                            $("#endereco").val(dados.logradouro);
                            $("#bairro").val(dados.bairro);
                            $("#estado").val(dados.uf);
                            
                            // Puxa as cidades do estado que o CEP descobriu e já marca a cidade certa!
                            carregarMunicipios(dados.uf, dados.localidade);
                        } else {
                            alert("CEP não encontrado.");
                        }
                    });
                }
            }
        });
    });
</script>

</body>
</html>