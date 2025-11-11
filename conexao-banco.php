<?php

$HOST = 'localhost';
$NAME = 'banco_clientes';
$DB_USER = 'root';
$DB_PASS = '';


// TRATAMENTO DE EXCEÇÕES NA CONEXAO 
try{

    // CRIA A CONEXAO COM O BANCO DE DADOS
   $conn = new PDO("mysql:host=$HOST; dbname=$NAME;", $DB_USER, $DB_PASS);

   // CONFIGURA A CONEXAO PARA LANÇAR EXCEÇÕES
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $f){
    //SE HOUVER ERRO NA CONEXAO MOSTRA A MENSAGEM
       echo"erro na conexão: " . $f->getMessage();
 }
?>