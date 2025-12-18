<?php
// Includes e verificações iniciais
$path = 'goodies/header.php';		
if (file_exists($path)) {
    require_once($path);
} else {
    echo 'Internal server error: please try again later (Code: 8).';
    die();
}

// Verificação de submissão do formulário
if (!empty($_POST)) {
    // Incluir a função de validação
    $path = 'goodies/BagOfTricks.php';
    if (file_exists($path)) {
        require_once($path);
    } else {
        echo 'Internal server error: please try again later (Code: 8).';
        die();
    }

    // Validar formulário
    $validationResult = validateLoginForm($_POST);

    // Se não houver erros, processar a autenticação no banco de dados
    if (!is_array($validationResult) && !is_string($validationResult)) {
        $path = 'goodies/DatabaseManager.php';		
        if (file_exists($path)) {
            require_once($path);
        } else {
            echo 'Internal server error: please try again later (Code: 11).';
            die();
        }

        // Estabelecer conexão com o banco de dados
        $myDb = establishDbConnection();

        // Verificar erro fatal na conexão
        if (is_string($myDb)) {
            echo "The web application is unable to function properly at this time. Please try again later.";
            die();
        }

        // Executar consulta para verificar username e password
        //$query = 'SELECT id_users, username, email FROM users WHERE username=? AND password=?';
        
		$query = "SELECT users.id_users, users.username, types_users.name FROM users
				  LEFT JOIN users_types_users ON users.id_users=users_types_users.id_users 
				  LEFT JOIN types_users ON users_types_users.id_types_users=types_users.id_types_users
				  WHERE username=? AND password=?";
		
		$type = array('s', 's');
        $arguments = array($_POST['username'], md5($_POST['password']));
        $result = executeQuery($myDb, $query, $type, $arguments);

        // Fechar conexão com o banco de dados
        endDbConnection($myDb);

        // Verificar se houve erro na execução da consulta
        if (is_string($result)) {
            echo $result;
            die();
        } elseif (!$result) {
            echo "This operation is unavailable right now. Please try again later (Code: 20)";
            die();
        } else {
            // Verificar se apenas uma linha foi retornada
            if (mysqli_num_rows($result) > 1) {
                echo "Fatal error! There is something inherently wrong with the system. Please try again later.";
                endDbConnection($myDb);
                die();
            } elseif (mysqli_num_rows($result) == 0) {
                echo "Invalid username/password. <br>";
            } else {
                // Obter dados do usuário
                $row = mysqli_fetch_assoc($result);

                // Criar sessão para o usuário autenticado
                session_start();
                $_SESSION['id_users'] = $row['id_users'];
                $_SESSION['username'] = $row['username'];
				$_SESSION['type'] = $row['name'];

                // Redirecionar para a página inicial
                header('Location:	PgInicial.php');
                die();
            }
        }
    }
    // Caso haja erros na validação, exibir mensagens
}
?>
<html lang="en">
<head>
  <link rel="stylesheet" href="login.css">
</head>
<body>
<form action="" method="POST">
  <div class="space-y-4">
    <div>
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" 
             value="<?php echo !empty($validationResult) && isset($validationResult['username']) && !$validationResult['username'][0] ? htmlspecialchars($_POST['username']) : ''; ?>">
      <?php 
      if (!empty($validationResult) && isset($validationResult['username']) && $validationResult['username'][0]) { 
          echo "<div class='error-message'>" . htmlspecialchars($validationResult['username'][1]) . "</div>"; 
      } 
      ?>
    </div>
    <div>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password">
      <?php 
      if (!empty($validationResult) && isset($validationResult['password']) && $validationResult['password'][0]) { 
          echo "<div class='error-message'>" . htmlspecialchars($validationResult['password'][1]) . "</div>"; 
      } 
      ?>
    </div>
  </div>
  <button type="submit">Login</button>
  <div class="text-sm text-gray-600">
    <a href="logout.php">Logout</a>
  </div>
</form>


<?php
// Exibir mensagens de erro gerais, se houver
if (!empty($validationResult) && is_string($validationResult)) {
    echo $validationResult;
}

// Verificar mensagens de sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!empty($_SESSION) && array_key_exists('code', $_SESSION) && isset($_SESSION['code'])) {
    require_once('goodies/codes.php');
    if (isset($codes[$_SESSION['code']])) {
        echo $codes[$_SESSION['code']] . '<br>';
        unset($_SESSION['code']);
    }
}
?>
</body>
</html>
