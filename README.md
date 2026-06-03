# Sistema de Login em PHP

## Objetivo da Aplicação

Desenvolver um sistema básico de autenticação utilizando PHP e MySQL, permitindo o login de usuários, cadastro de novos usuários e visualização dos registros armazenados no banco de dados.

## Tecnologias Utilizadas

* PHP
* MySQL
* HTML
* CSS
* XAMPP (Servidor Apache e Banco de Dados)

## Estrutura dos Arquivos

### index.php
Tela de login do sistema.

### connect.php
Responsável pela conexão com o banco de dados e gerenciamento da sessão.

### home.php
Página principal acessada após o login.

### logout.php
Realiza o encerramento da sessão do usuário.

### navbar.php
Componente de cabeçalho da aplicação.

### table.php
Exibe os usuários cadastrados no banco de dados.

### style.css
Arquivo de estilização da aplicação.

## Funcionamento Geral
O usuário acessa a página de login e informa suas credenciais.
O sistema consulta o banco de dados verificando se existe um registro compatível.
Caso o login seja válido, o usuário é redirecionado para a página principal.

Na página principal é possível:

* Visualizar o usuário logado;
* Cadastrar novos usuários;
* Visualizar todos os usuários cadastrados;
* Encerrar a sessão.

## Principais Aprendizados

Durante a análise do projeto foi possível compreender:
* Uso de sessões em PHP;
* Conexão com banco de dados MySQL;
* Utilização de consultas SQL;
  
