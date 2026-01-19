<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tela de Registro</title>
        <!---LINK DO BOOTSTRAPP-->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
        <!--LINK DO ICON-ICONS-->
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <!--CSS-->
        <link rel="stylesheet" href="CSS/style_register.css">
    </head>
    <body class="corpo">
        <!--Container-->
        <form class="forma container mt-5 p-5">   
            <h1>Formulário de Cadastro</h1>
            <div class="form-group">
              <label for="nome">Nome Completo:<span>*</span></label>
              <input type="text" class="form-control w-100" required>
            </div>
            <div class="form-group">
              <label for="Endereço de e-mail">Endereço de e-mail:<span>*</span></label>
              <input type="email" class="form-control w-100">
              <div class="form-group">
                <label for="Senha">Senha:<span>*</span></label>
                <input type="password" class="form-control w-100" required>
              </div>
              <div class="form-group">
                <label for="Senha de Confirmação">Senha de Confirmação:<span>*</span></label>
                <input type="password" class="form-control w-100" >
            </div>
            <!--Botão-->    
            <button type="submit" class="btn btn-primary"><a href="index.html">Registrar</a><ion-icon name="pencil-outline"></ion-icon></button>
            <button type="submit" class="btn btn-danger">Cancela <ion-icon name="trash-bin-outline"></ion-icon></button>
          </form>
    </body>
</html>