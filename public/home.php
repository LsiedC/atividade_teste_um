<?php
session_start();
if(!isset($_SESSION["usuario"])){
    //Isset verifica se a variável existe ou não. Se ela não existir, o sistema deve redirecionar o usuário para a página de login. 
    header("Location: ../index.php"); 
    exit();                     
}

include("../infra/db/connect.php"); //Incluindo o banco de dados ao código

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // $_SERVER["REQUEST_METHOD"] verifica se o método da requisição é POST, ou seja, se o formulário foi enviado. Se for, o sistema deve executar o código dentro desse bloco.
    $novoUsuario = $_POST['usuario'];       // $_POST['usuario'] pega o valor do campo de texto com o nome "usuario" e armazena na variável $novoUsuario. O mesmo acontece com a senha.
    $novaSenha = $_POST['senha'];
    $sql = "INSERT INTO usuarios (usuario,senha) VALUES ('$novoUsuario','$novaSenha')";  //Aqui é onde o sistema insere o novo usuario no banco de dados.

    if($conn->query($sql) === TRUE){   
    // Ta executando uma consulta no sql, se for verdade o sistema deve exibir uma mensagem de sucesso. Caso contrário, deve exibir uma mensagem de erro.     
        echo "<script> alert('Usuário cadastrado com sucesso!')</script>";
    }else{
        echo "<script> alert('Erro ao cadastrar')</script>";
    }

};

if($_SERVER["REQUEST_METHOD"] == "GET"){
    $idUsuario = $_GET['id'];  

    $sql = "DELETE FROM usuarios WHERE id = '$idUsuario'";
    if($conn->query($sql) === TRUE){   
        echo "<script> alert('Usuário excluído com sucesso!')</script>";
    }else{
        echo "<script> alert('Erro ao excluir')</script>";
    }
};
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h3>Bem-Vindo! <?php echo $_SESSION["usuario"]; ?></h3> 
    <a href="logout.php"> Sair</a>

    <hr>
    <h4>Cadastro de Novo Usuário.</h4> 
    <form method="POST">
        <label>Usuário:</label>
        <input type="text" name="usuario">
        <br>
        <label>Senha:</label>
        <input type="password" name="senha">
        <br>
        <?php

            if(isset($erro)){ //isset verifica se a variável $erro existe ou não. Se ela existir, o sistema deve exibir o conteúdo da variável, que é a mensagem de erro.
                echo $erro;
            };
        
        ?>
        <br>
        <button type="submit">Cadastrar</button>
    </form>
    <hr>
    <?php
    
    include("components/table.php")

    ?>
    
    <h4>Excluir usuarios:</h4>
    <form method="GET">
        <label>ID do usuário:</label>
        <input type="text" name="id">
        <br>
        <button type="submit">Excluir</button>
    </form>
</body>
</html>