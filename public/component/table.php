<hr>

<h4> Usuários Cadastrados</h4>

<table border="1" cellpadding="2">

    <!-- Cabeçalho da tabela -->
    <tr>
        <th>ID</th>
        <th>Usuário</th>
        <th>Senha</th>
    </tr>

    <?php
    
    // Busca todos os usuários cadastrados
    $sqlUsuarios = "SELECT * FROM users";

    // Executa a consulta
    $resultadoUsuarios = $conn -> query($sqlUsuarios);

    // Percorre cada registro retornado
    while($linha = $resultadoUsuarios->fetch_assoc()){
        echo "<tr>
        
            <td>" . $linha["id"] . "</td>
            <td>" . $linha["username"] . "</td>
            <td>" . $linha["password"] . "</td>
        
        </tr>";
    }
    
    ?>

</table>