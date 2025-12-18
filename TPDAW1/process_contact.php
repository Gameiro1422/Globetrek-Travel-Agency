<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_STRING);


    if (!$nome || !$email || !$mensagem) {
        echo '<script>alert("Por favor, preencha todos os campos corretamente!"); window.location.href="PgInicial.php";</script>';
        exit;
    }


    require_once('goodies/DatabaseManager.php');
    $myDb = establishDbConnection();

    if (!is_string($myDb)) {

        $query = 'INSERT INTO contatos (nome, email, mensagem) VALUES (?, ?, ?)';
        $type = ['s', 's', 's'];
        $arguments = [$nome, $email, $mensagem];

        if (executeQuery($myDb, $query, $type, $arguments)) {
            echo '<script>alert("Mensagem salva com sucesso!"); window.location.href="PgInicial.php";</script>';
        } else {
            echo '<script>alert("Ocorreu um erro ao salvar a mensagem. Tente novamente mais tarde."); window.location.href="PgInicial.php";</script>';
        }

 
        endDbConnection($myDb);
    } else {
        echo '<script>alert("Erro na conexão com o banco de dados. Tente novamente mais tarde."); window.location.href="PgInicial.php";</script>';
    }
}
?>