<?php
require_once "conexao-banco.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<?php

if(!empty($_POST['nome_cliente']) && !empty($_POST['cpf_cliente']) && !empty($_POST['email_cliente']) && !empty($_POST['data-nascimento-cliente'])){
     
    $nomeCliente = $_POST['nomeCliente'];
    $cpfCliente = $_POST['cpfCliente'];
    $emailCliente = $_POST['emailCliente'];
    $dataMascimentoCliente = $_POST['dataNascimentoCliente'];

            $instrucaoSql = "INSERT INTO clientes (nome_cliente, cpf_cliente, email_cliente, data_nascimento)
   VALUES (:nomeCliente, :cpfCliente, :emailCliente, :dataNascimentoCliente)";

    $stmt = $conn->prepare($instrucaoSql);

    $stmt->bindParam(':nomeCliente', $nomeCliente);
    $stmt->bindParam(':cpfCliente', $cpfCliente);
    $stmt->bindParam(':emailCliente', $emailCliente);
    $stmt->bindParam(':dataNascimentoCliente', $dataNascimentoCliente);

    if($stmt->execute()){
        echo "Dados inseridos com sucesso!";
    } else {
        echo "Erro ao inserir dados.";
        exit;
    }
     

}

?>
   
</body>
</html>