<?php
    // Verifica se o formulário foi enviado (botão "submit" pressionado)

    if(isset($_POST['submit'])){
        
        // Inclui o arquivo de configuração (onde provavelmente é feita a conexão com o banco)
        include_once('configuracao.php');

       yyyyyy // Recebe os dados do formulário (email e senha)
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        // Realiza a consulta no banco de dados para verificar se o email e senha coincidem
        $resultado = mysqli_query($con, 'SELECT * FROM usuarios WHERE email="'.$email.'" AND senha="'.$senha.'"');

        // Se a consulta retornar resultados, significa que o login foi bem-sucedido
        if(mysqli_num_rows($resultado) > 0){
            echo "<script>alert('Login efetuado');</script>";  // Exibe alerta de sucesso
        } else {
            echo "<script>alert('Email inválido');</script>";  // Exibe alerta de erro
        }
    }
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> <!-- Define a codificação de caracteres -->
    
    <!-- Carrega o Bootstrap para o estilo da página -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <!-- Pré-carregamento de fontes do Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    
    <!-- Carrega o arquivo de estilo externo -->
    <link rel="stylesheet" href="style.css">

    <!-- Pré-carregamento de fontes do Google para uso no site -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Carrega as fontes específicas de "Poppins" -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Carrega os ícones do Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Define a área de visualização para dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Define o título da página -->
    <title>Login</title>
</head>
<body style='background-color:#003a71ff'> <!-- Define a cor de fundo da página -->

    <!-- Container principal -->
    <div class="container">
        <div class="row">
            <center>
                <!-- Formulário de login -->
                <form action="index.php" method="POST">
                    <!-- Caixa do formulário com estilização -->
                    <div class="col-4" style="background-color: white; margin-top: 30px; padding-bottom: 40px; border-radius:15px">
                        
                        <!-- Título "Login" -->
                        <h3 class="poppins-light" style="padding-top: 50px;">
                            <strong>Login</strong>
                        </h3>
                            
                        <p>
                         <br>                                                                    
                            <!-- Campo de entrada para o email -->
                            <div class="form-floating" style='width:300px'>
                                <input type="email" name='email' placeholder='Email'>
                            </div>
                            
                            <!-- Campo de entrada para a senha -->
                            <div class="form-floating" style='width:300px'>
                                <input type="password" name='senha' placeholder='Senha'>
                            </div>
                        <br>

                        <!-- Botão para submeter o formulário -->
                        <button type="submit" name='submit' id="botao">
                            confirmar
                        </button>

                        <!-- Link para redirecionar o usuário para a página de cadastro -->
                        <p style="margin-top: 30px;">
                            <div class="new">
                                <a href="cadastro.php">Criar conta</a> <!-- Link para quem não tem conta -->
                            </div>
                        </p>
                    </div>
                </form>
            </center>
        </div>
    </div>
</body>
</html>
