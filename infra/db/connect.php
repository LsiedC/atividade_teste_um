<!-- Esta página é para conseguirmos conectar nosso  -->

<?php

    $host = "localhost";            // Nosso servidor
    $user = "root";                 // Usuario do nosso DB
    $pass = "root";                 // Senha do nosso DB
    $db = "sistema_simples_lucas";     // Nome do noso DB

    $conn = new mysqli($host,$user,$pass,$db);      //Conectando com nosso DB. O mysqli é um metodo de conexão com banco de dados

    if($conn->connect_error){                       //Se a conexão com o banco de dados não funcionar, o sistema deve exibir essa mensagem
        die("Erro na conexão!");
    }else{
        echo "<script>console.log('Banco conectado com sucesso!')</script>";    //Se a conexão com o banco de dados funcionar, o sistema deve exibir essa mensagem
    };

?>