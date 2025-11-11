<?php
require_once"conexao-banco.php";

?>

 <?php

//INSTRUÇÃO SQL PARA SELECIONAR DADOS
   $instrucaoSql = "SELECT id_cliente, nome_cliente,
    cpf_cliente, email_cliente, data_nascimento FROM clientes";

//'RESULTADO' EXECUTA OS DADOS DO BANCO
$resultado = $conn->query($instrucaoSql);
     

echo "<h2>LISTA DE CLIENTES CADASTRADOS NO BANCO DE DADOS</h2><br>";

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "
<tr>
  <th>ID</th>    
  <th>NOME</th>
  <th>CPF</th>
  <th>EMAIL</th>
  <th>DATA DE NASCIMENTO</th>
</tr>";

// LAÇO DE REPETIÇÃO PARA MOSTRAR OS DADOS
while ($linha = $resultado->fetch(PDO::FETCH_ASSOC)) {

    // MOSTRA OS DADOS NA TELA
    echo "<tr>";
    echo "<td>" . htmlspecialchars($linha['id_cliente']) . "</td>";
    echo "<td>" . htmlspecialchars($linha['nome_cliente']) . "</td>";
    echo "<td>" . htmlspecialchars($linha['cpf_cliente']) . "</td>"; 
    echo "<td>" . htmlspecialchars($linha['email_cliente']) . "</td>";
    echo "<td>" . htmlspecialchars($linha['data_nascimento']) . "</td>";     
    echo "</tr>";
}

echo "</table>";
?>

?>