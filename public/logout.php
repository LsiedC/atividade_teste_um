<?php           
    session_start();            
    session_destroy();
    header("Location: ../index.php");
    exit();
    // Quando o usuario clicar no botão "sair" lá em home ele vai executar esse código que tem a responsabilidade de 
    // apagar todos os dados. Caso o usuario clique em sair ele não vai conseguir voltar pelas "setinhas" do google
?>