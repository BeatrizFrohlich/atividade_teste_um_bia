<?php
    // Inicia uma sessão para armazenar informações do usuário
    session_start();

    // Dados de acesso ao banco de dados
    $host = "localhost";
    $user = "root";
    $pass = "root";
    $db = "sistema_simples";
    
     // Cria a conexão com o MySQL
    $conn = new mysqli($host,$user,$pass,$db);

    /*
    Código utilizado para testar a conexão.

    if($conn->connect_error){
        die("Erro na conexão");
    }else{
        echo ("<p> BD: ok </p>");
    }
    */
?>