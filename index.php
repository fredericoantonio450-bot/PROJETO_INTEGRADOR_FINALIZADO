<?php include_once "config/process.php"; ?> <!--Fazendo inclusão de um arquivo-->

<!DOCTYPE html>
<html lang="pt_br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--GoogleFonts-->
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!--Bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <!--IonIcons-->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <!--CSS-->
    <link rel="stylesheet" href="css/style_index.css">
    <title>Empreenda Fácil</title>
</head>
<body>
    <!--Container geral-->
    <div class="container-fluid">
        <!--Título principal-->
        <h1>Empreenda Fácil</h1>
        
        <!--Buscar produtos-->
        <form class="mb-4">
            <div class="barra-busca d-flex justify-content-center">
                <input type="search" class="form-control w-50" placeholder="Buscar produtos..."> <button type="button" class="btn-pesquisa btn btn-primary">Pesquisar</button>
            </div>
        </form>

        <div class="row">
            <!--Barra lateral-->
            <div class="col-3 p-0">
                <div class="container-lateral">
                    <section class="barra-lateral">
                        <div class="perfil-usuario">
                            <ion-icon class="icone-perfil" name="person-circle-outline" alt="usuario"></ion-icon>
                            <p class="p-usuario"><a href="login.php">Olá, usuario(a)!</a></p>
                        </div>
                        <div class="todos-icones">
                            <ion-icon class="icones-laterais" name="settings-outline"></ion-icon>
                            <p class="p-icone">Configurações</p>
                            <ion-icon class="icones-laterais" name="headset-outline"></ion-icon>
                            <p class="p-icone">Suporte</p>
                            <ion-icon class="icones-laterais" name="exit-outline"></ion-icon>
                            <p class="p-icone">Sair</p>
                        </div>
                    </section>
                </div>
            </div>

            <!--Conteúdo Principal-->
            <div class="col-8">
                <div class="row">
                    <!--Card de cadastro de produto-->
                    <div class="col-12 mb-4">
                        <div class="card-personalizado p-4">
                            <h2 class="text-center">Cadastro de Produto</h2>

                            <form action="config/process.php" method="POST">

                              <input type="hidden" name="produto" value="tabelaprodutos">
                              
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="nomeProduto">Nome do Produto</label>
                                        <input type="text" class="form-control" id="nomeProduto" name="nomeProduto" placeholder="Digite o nome do produto">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="quantidadeProduto">Quantidade</label>
                                        <input type="number" class="form-control" id="quantidadeProduto" name="quantidadeProduto" placeholder="Digite a quantidade do produto">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="precoProduto">Preço</label>
                                        <input type="text" class="form-control" id="precoProduto" name="precoProduto" placeholder="Digite o preço do produto">
                                    </div>
                                </div>

                <!--Butão de Cadastro-->
                                <button type="submit" class="btn btn-primary btn-sm d-block mx-auto">Cadastrar Produto</button>
                                
                            </form>
                        </div>
                    </div>

                    <!--Tabela de registro de vendas-->
                    <div class="col-12 mb-4">
                        <div class="card p-3">
                            <h5 class="text-center">Registro de Vendas</h5>
                            <div class="table-responsive">

                                 <input type="hidden" name="produto" value="valor"> <!--Input utilizado como forma de conexão da lógica-->

                                <table class="table table-sm table-striped tabela-personalizada">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Id</th>
                                            <th>Produto</th>
                                            <th>Quantidade</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                         <?php foreach($dados as $dado): ?>
                                        <tr>
                                            <td><?= $dado["id"]; ?></td>
                                            <td><?= $dado["Nome"]; ?></td>
                                            <td><?= $dado["Quantidade"]; ?></td>
                                            <td>R$: <?= $dado["Preco"]; ?></td>
                                        </tr>
                                        <tr>
                                        <!-- Novas vendas serão adicionadas aqui -->
                                         <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="mt-4 text-center saldo">

                            <input type="hidden" name="saldoGeral" value="<?= $totalExibicao; ?>">

                            <h5><strong >Saldo Geral:</strong>R$ <?= number_format($totalExibicao, 2, ",", "."); ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
