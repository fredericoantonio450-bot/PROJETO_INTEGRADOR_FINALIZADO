<?php include_once "Templates/header.php"; ?>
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