<!--Fazendo Inclusão do arquivo--> 
<?php
include_once "connection.php";

///Lógica para Select 
$id;
if(!empty($_GET["id"]) ){

    $id = $_GET["id"];

}
// Novo Bloco: BUSCA DE TODOS OS CONTATOS 
if(!empty($id)){

    $contacts = "SELECT * FROM tabelaprodutos WHERE id=:id";

    $sql = $conn->prepare($contacts);

    $sql->bindParam(":id", $id);

    $sql->execute();

    $dado = $sql->fetch(PDO::FETCH_ASSOC);

} else{
    $dados = [];

    $contacts = "SELECT * FROM tabelaprodutos";

    $sql = $conn->prepare($contacts);

    $sql->execute();

    $dados = $sql->fetchAll(PDO::FETCH_ASSOC);
}

// Total de Compra

$totalExibicao = 0;

$query = "SELECT SUM(Preco * Quantidade) AS total FROM tabelaprodutos";
$sql = $conn->prepare($query);
$sql->execute();
$resultado = $sql->fetch(PDO::FETCH_ASSOC);

if($resultado && $resultado["total"] !== null){
    $totalExibicao = $resultado["total"];
}

// Logica para iNSERT 

$criarProduto = $_POST;

if(isset($criarProduto["produto"]) && $criarProduto["produto"] == "tabelaprodutos"){

    $nome = $criarProduto["nomeProduto"];
    $quantidade = $criarProduto["quantidadeProduto"];
    $preco = $criarProduto["precoProduto"];

        if($_SERVER["REQUEST_METHOD"] == "POST"){

            $produto_Insert = "INSERT INTO tabelaprodutos(nome, quantidade, preco) VALUES(:nome, :quantidade, :preco)";

            $stmt = $conn->prepare($produto_Insert);

            $stmt->bindParam(":nome", $nome, PDO::PARAM_STR);
            $stmt->bindParam(":quantidade", $quantidade, PDO::PARAM_INT);
            $stmt->bindParam(":preco", $preco);
                

                    if($stmt->execute()){
                        header("Location: http://localhost/PROJETO_INTEGRADOR_FINALIZADO/index.php?create=true");
                        exit;
                    }
        }
}






?>


