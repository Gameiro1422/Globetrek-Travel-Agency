<?php
// Inicia a sessão
session_start();

	$path = 'goodies/header.php';		
	if (  file_exists($path) ){
	   require_once($path);				
	}
	else{
	   echo 'Internal server error: please try again later (Code: 8).';
	   die();		
	}
if (!isset($_SESSION['username']) || $_SESSION['type'] !== 'admin') {

    header('Location: PgInicial.php');
    exit();
}

// Conteúdo da página
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração - Globetrek</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-panel">
    <h1>Painel de Admin</h1>
    <p>Bem-vindo, <?= htmlspecialchars($_SESSION['username']); ?>! Aqui você pode gerir o sistema.</p>
    <ul>
        <li><a href="gerirproduto.php">Gerir Produtos</a></li>
        <li><a href="registarproduto.php">Registar Novo Produto</a></li>
        <li><a href="PgInicial.php">Home</a></li>
    </ul>
	</div>
</body>
</html>
