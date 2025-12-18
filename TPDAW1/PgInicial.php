<?php
// 1. Start Session immediately
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Initialize Cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 3. Handle "Add to Cart" Logic (BEFORE HTML is shown)
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];

    // Check if product is already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity']++;
            $found = true;
            break;
        }
    }

    // If new, add to cart
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => $product_price,
            'quantity' => 1
        ];
    }
    
    // Optional: Redirect to self to prevent form resubmission on refresh
    // header("Location: index.php");
    // exit();
}

// 4. Check Login Status
$is_logged_in = isset($_SESSION['username']);
$user_name = $is_logged_in ? $_SESSION['username'] : null;
$user_type = $is_logged_in ? $_SESSION['type'] : null;

// 5. Handle Session Messages
$msg_html = '';
if (!empty($_SESSION['message'])) {
    $msg_html = '<div class="success-message">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
if (!empty($_SESSION) && array_key_exists('code', $_SESSION) && isset($_SESSION['code'])) {
    require_once('goodies/codes.php');
    if (isset($codes[$_SESSION['code']])) {
        $msg_html .= '<br>' . $codes[$_SESSION['code']] . '<br>';
        unset($_SESSION['code']);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-PT"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viagens Incríveis</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar__content">
                <div class="navbar__logo">
                    <span class="navbar__icon">✈️</span>
                    <span>Globetrek</span>
                </div>

                <div class="navbar__menu">
                    <a href="#sobre">Sobre Nós</a>
                    <a href="#destinos">Destinos</a>
                    
                    <a href="cart.php">🛒 Carrinho (<?= count($_SESSION['cart']) ?>)</a>

                    <?php if ($is_logged_in): ?>
                        <?php if ($user_type === 'admin'): ?>
                            <button class="btn btn--outline" onclick="window.location.href='admin.php';">
                                <?= htmlspecialchars($user_name); ?>
                            </button>
                        <?php else: ?>
                            <button class="btn btn--outline" disabled><?= htmlspecialchars($user_name); ?></button>
                        <?php endif; ?>
                        <button class="btn btn--outline" onclick="window.location.href='logout.php';">Logout</button>
                    <?php else: ?>
                        <button class="btn btn--outline" onclick="window.location.href='loginForm.php';">Login</button>
                        <button class="btn btn--primary" onclick="window.location.href='registerForm.php';">Registrar</button>
                    <?php endif; ?>
                </div>
                <button class="navbar__mobile-toggle">☰</button>
            </div>
        </div>
    </nav>

    <?php if ($msg_html): ?>
        <div class="container" style="margin-top: 20px; color: green;">
            <?= $msg_html ?>
        </div>
    <?php endif; ?>

    <header class="hero">
        <div class="hero__content">
            <div class="hero__logo">
                <span class="hero__icon">✈️</span>
                <h1>Agência de Viagens Globetrek</h1>
            </div>
            <p class="hero__text">Descubra destinos extraordinários e crie memórias inesquecíveis</p>
            <button class="btn btn--primary">Explorar Destinos</button>
        </div>
    </header>

    <section id="destinos" class="destinos">
        <div class="container">
            <h2 class="section-title">Destinos</h2>
            <?php
            // DATABASE CONNECTION
            $path = 'goodies/DatabaseManager.php';
            
            if (file_exists($path)) {
                require_once($path);
                
                $myDb = establishDbConnection();
                if (is_string($myDb)) {
                    echo "<p>Error: Unable to connect to database.</p>";
                } else {
                    $query = 'SELECT * FROM produtos';
                    $result = executeQuery($myDb, $query, [], []);
                    endDbConnection($myDb);

                    if (is_string($result)) {
                        echo $result;
                    } elseif (!$result) {
                        echo "<p>No products found.</p>";
                    } else {
                        echo '<div class="product-grid">';
                        foreach ($result as $product) {
                            ?>
                            <div class="product-card">
                                <img src="images/<?= htmlspecialchars($product['image']) ?>" 
                                     alt="<?= htmlspecialchars($product['nome']) ?>" 
                                     style="max-width: 100%; height: auto;">
                                <h2><?= htmlspecialchars($product['nome']) ?></h2>
                                <p>Quantidade: <?= htmlspecialchars($product['quantidade']) ?></p>
                                <p>Companhia: <?= htmlspecialchars($product['companhia']) ?></p>
                                <p class="price">€<?= number_format($product['preco'], 2) ?></p>
                                
                                <form method="POST">
                                    <input type="hidden" name="product_id" value="<?= $product['id_produto'] ?>">
                                    <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['nome']) ?>">
                                    <input type="hidden" name="product_price" value="<?= $product['preco'] ?>">
                                    <button type="submit" name="add_to_cart" class="add-to-cart">Adicionar ao Carrinho</button>
                                </form>
                            </div>
                            <?php
                        }
                        echo '</div>';
                    }
                }
            } else {
                echo '<p style="color:red">Error: goodies/DatabaseManager.php not found. Please check your file structure.</p>';
            }
            ?>
        </div>
    </section>

    <section id="contato" class="contact">
        <div class="container">
            <h2 class="section-title">Entre em Contato</h2>
            <form action="process_contact.php" method="POST" class="contact__form">
                <input type="text" name="nome" placeholder="Nome" class="contact__input" required>
                <input type="email" name="email" placeholder="Email" class="contact__input" required>
                <textarea name="mensagem" placeholder="Mensagem" rows="4" class="contact__textarea" required></textarea>
                <button type="submit" class="btn btn--primary contact__button">Enviar uma Mensagem</button>
            </form>
        </div>
    </section>
</body>
</html>