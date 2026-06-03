<h4>Usuários Cadastrados</h4>

<table border="1" cellpadding="3">  <!-- Criação da tabela que engloba os usuários cadastrados -->

    <tr>    <!-- O que vai ter nessa tabela -->
        <th>ID</th> 
        <th>Usuário</th>
        <th>Senha</th>
    </tr>

    <?php   // Inicio da estrutura dos códigos em PHP
    $sqlTodosUsuarios = "SELECT * FROM usuarios";

    $resultadoTodosUsuarios = $conn->query($sqlTodosUsuarios);

    while($linha = $resultadoTodosUsuarios->fetch_assoc()){

    // o fetch percorre a matriz pelo tanto de linhas que tem na tabela.
        echo "  <tr>
                    <td>". $linha['id'] . "</td>
                    <td>". $linha['usuario'] . "</td>
                    <td>". $linha['senha'] . "</td>
                </tr>
        ";

    }    
    ?>

    


</table>