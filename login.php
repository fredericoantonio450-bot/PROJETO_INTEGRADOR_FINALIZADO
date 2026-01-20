<!DOCTYPE html>
<html lang="en">
<head>
    <title>EMPREENDA FÁCIL</title>
    <meta charset="utf-8">
    <!--link para ion-->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!--link para bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <!--link para fonte-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
    <!--link para o css-->
    <link rel="stylesheet" href="CSS/style_login.css">
</head>
<body> 
    <div class="container-pai">
        <div class="folha">
            <div class="usuario">
                <ion-icon name="person-circle-outline"></ion-icon>
            </div>

<?php include_once "templates/backbtn.php"; ?>

            <!--cabeçalho-->
            <h1>LOGIN</h1>
            
            <!--formulário-->
            <form>
                <div class="form-group">
                    <ion-icon class="icone" name="person-outline"></ion-icon>
                    <input type="email" class="form-control w-50" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Digite seu e-mail">
                </div>   
                <div class="form-group">
                    <ion-icon class="icone" name="lock-closed-outline"></ion-icon>
                    <input type="password" class="form-control w-50" id="exampleInputPassword1" placeholder="Digite sua senha">
                    <small id="emailHelp" class="form-text text-muted"><a href="#" class="senha">Esqueci minha senha</a></small>
                </div>
            </form>

            <!--botão-->
            <button type="button" class="btn btn-outline-success">Login</button>
            <button type="button" class="btn btn-secondary"><a href="page_registro.html">Cadastro</a></button>
            
            <!--linha ou-->
            <div class="linha">
                <hr>
                <span>ou</span>
                <hr>
            </div>

            <!--botão convidado-->
            <button type="button" class="btn btn-outline-secondary" data-toggle="button" aria-pressed="false" autocomplete="off">
                <a href="index.html">Continuar como convidado</a>
            </button>

            <!--checkbox-->
            <div class="boxmodel-2">
                <input type="checkbox">
                <label> Eu concordo com os <span>Termos de Uso</span> e <span>Política de privacidade</span></label>
            </div>
        </div>
    </div>
</body>
</html>
