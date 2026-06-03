<?php

    // Conecta ao banco de dados
    include("../infra/db/connect.php");

    // Verifica se existe um usuário logado
    if(!isset($_SESSION["usuario"])){

        // Caso não exista, volta para o login
        header("Location: ../index.php");
        exit();
    }

    // Verifica se o formulário de cadastro foi enviado
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        // Recebe os dados digitados
        $usuario = $_POST["usuario"];
        $senha = $_POST["senha"];

        // Insere um novo usuário na tabela
        $sql = "INSERT INTO users (username, password) VALUES ('$usuario','$senha')";

        // Executa o comando SQL
        if($conn -> query($sql) === TRUE){
            echo "<script>alert('Usuário Cadastrado com sucesso!')</script>";
        }else{
            echo "<script>alert('Erro Usuário Não Cadastrado!')</script>";
        }
    }
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <?php
        // Exibe a barra de navegação
        include("../public/component/navbar.php");
    ?>
    <h2>Bem-vindo!</h2>

    <!-- Exibe o usuário armazenado na sessão -->
    <p> Usuário logado: 
        <?php echo $_SESSION["usuario"];?>
    </p>

    <h4>Cadastrar Novo Usuário</h4>

    <!-- Formulário para cadastro -->
    <form method="POST">
        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario">
        <br>
        <br>
        <label for="senha">Senha:</label>
        <input type="password" name="senha">
        <br>
        <br>
        <button type="submit">Cadastrar</button>
    </form>
    <?php
        // Mostra a tabela com todos os usuários
        include("../public/component/table.php");
    ?>

    <!-- Botão de logout -->
    <a href="logout.php">Sair</a>
    
</body>
</html>