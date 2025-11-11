<!-- <?php
require_once 'conexao-banco.php';
require_once 'envio-dados.php';
?> -->

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- <link rel="stylesheet" href="style.css"> -->
</head>
<style>
    body {
        background-image: linear-gradient(to right, #98c5cd, #ddd1d1);

    }
</style>

<body style="flex-wrap: wrap;margin-bottom: 0;overflow-x: hidden ;height:100vh;">
    <div class="container">
        <header>
            <ul style="list-style: none; display: flex;
           ">
                <li style=" margin-right: 1rem;"><a style="text-decoration: none;  color: black;" href="index.html">Home</a></li>
                <li style=" margin-right: 1rem;"><a style="text-decoration: none;  color: black;" href="sobre.html">Sobre</a></li>
                <li style=" margin-right: 1rem;"><a style="text-decoration: none;  color: black;" href="contato.html">Contato</a></li>
            </ul>
        </header>
        <div style="text-align: center; margin-top: 20px; margin-bottom: 20px;">
            <h1>FORMULÁRIO DE CADASTRO</h1>
        </div>
        <form style="flex: 1;" action="envio-dados.php" method="POST" onsubmit="return validacao(this)">

            <div class="mb-3 nome-cliente">
                <label>NOME</label>
                <input class="form-control" type="text"
                 name="nome_cliente" id="idnome">
                <span id="span-nome"></span>
            </div>

            <div class="mb-3 cpf-cliente">
                <label class="form-label">CPF</label>
                <input class="form-control" type="number"
                 name="cpf_cliente" id="idcpf">
                <span id="span-cpf"></span>
            </div>

            <div class="mb-3 email-cliente">
                <label class="form-label">EMAIL</label>
                <input class="form-control" type="email"
                 name="email_cliente" id="idemail">
                <span id="span-email"></span>
            </div>

            <div class="mb-3 data-nascimento">
                <label class="form-label">DATA DE NASCIMENTO</label>
                <input class="form-control" type="datE"
                 name="data-nascimento-cliente" id="iddata-nascimento">
                <span id="span-data-nascimento"></span>
            </div>

            <div class="d-flex justify-content-center class-btn-submit">
                <button id="btn-submit" type="submit">ENTRAR</button>
            </div>

        </form>
   
        <footer style="border: black solid 1px;
        display: flex;justify-content:center; text-align: center;
        align-content:center; position: absolute;bottom: 0px;overflow-x: hidden;
        margin: 0; border-inline: none; width: 100%;" class="fixed-bottom;">
            <p>Desenvolvido por AndréDev &copy; 2024</p>
   
    </div>
    <script src="validar-dados.js"></script>
</body>

</html>
