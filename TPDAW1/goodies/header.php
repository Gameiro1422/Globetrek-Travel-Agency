<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$path = 'goodies/ConfigApp.php';
if (file_exists($path)) {
    require_once($path);
} else {
    echo 'Internal server error: please try again later (Code: 8).';
    die();
}
?>
<header>
    <nav>
        <ul class="menu">
            <?php
            if (empty($_SESSION) || !array_key_exists('username', $_SESSION) || !isset($_SESSION['username'])) {
     
                $scriptName = explode('/', $_SERVER['PHP_SELF']);
                $scriptName = (explode('.', end($scriptName)))[0];
                if (in_array($scriptName, $pages)) {
               
                    echo '<li><a href="PgInicial.php">Home</a></li>';
                    echo '<li><a href="loginForm.php">Login</a></li>';
                    echo '<li><a href="registerForm.php">Register</a></li>';
                } else {
                    $_SESSION['code'] = 101;
                    header('Location: loginForm.php');
                    die();
                }
            } else {
          
                echo '<li>Hello ' . htmlspecialchars($_SESSION['username']) . '!</li>';
                echo '<li><a href="PgInicial.php">Home</a></li>';
                if (!empty($_SESSION['type']) && $_SESSION['type'] === 'admin') {
              
                    echo '<li><a href="gerirproduto.php">CRUD Produtos</a></li>';
                    echo '<li><a href="admin.php">Administration</a></li>';
                    echo '<li><a href="registarproduto.php">Registar Produtos</a></li>';
                } else {
             
                    echo '<li><a href="updateForm.php">Update</a></li>';
                }
                echo '<li><a href="logout.php">Logout</a></li>';
            }
            ?>
        </ul>
    </nav>
</header>