<?php
    // Inicia a sessão atual
    session_start();
    // Remove todos os dados da sessão
    session_destroy();
    // Retorna para a tela de login
    header("Location: ../index.php");
    exit();
?>