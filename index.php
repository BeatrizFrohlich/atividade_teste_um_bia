<?php

// Importa a conexão com o banco de dados e inicia a sessão
include("infra/db/connect.php");

// Verifica se o formulário foi enviado pelo método POST
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Recebe os valores digitados pelo usuário
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];

    // Consulta SQL para verificar se existe um usuário com os dados informados
    $sql = "SELECT * FROM users 
    WHERE username = '$usuario' 
    AND password = '$senha'";

    // Executa a consulta
    $resultado = $conn -> query($sql);

    // Verifica se encontrou algum registro
    if($resultado -> num_rows > 0){
        // Salva o usuário na sessão
        $_SESSION["usuario"] = $usuario;
        // Redireciona para a página inicial
        header("Location: public/home.php");
        exit();
    }else{
        // Mensagem exibida em caso de erro no login
        $erro = "Usuário ou senha inválidos.";
    }
}

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login com PHP</title>
</head>
<body>
     <?php
     // Exibe a tabela de usuários cadastrados
    include("../public/component/table.php");
    ?>
    <h2>Login com PHP</h2><form method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario">
        <br>
        <br>
        <label for="senha">Senha:</label>
        <input type="password" name="senha">
        <br>
        <br>
        <?php

            // Exibe a mensagem de erro caso exista
            if(isset($erro)){
                echo $erro;
            }
        ?>
        <button type="submit">Entrar</button>
    </form>
    


    
</body>
</html>