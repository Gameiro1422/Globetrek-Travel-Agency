<?php
session_start();

if (isset($_POST['remove_from_cart'])) {
    $remove_id = $_POST['remove_id'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $remove_id) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho de Compras</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>
    <div class="container">
        <h1>O seu Carrinho</h1>
        <a href="PgInicial.php" class="btn btn--outline">Voltar aos Produtos</a>

        <?php if (!empty($_SESSION['cart'])): ?>
            <div class="cart">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Total</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_price = 0;
                        foreach ($_SESSION['cart'] as $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total_price += $subtotal;
                        ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['name']) ?>
                                </td>
                                <td>
                                    €<?= number_format($item['price'], 2) ?>
                                </td>
                                <td>
                                    <?= $item['quantity'] ?>
                                </td>
                                <td>
                                    €<?= number_format($subtotal, 2) ?>
                                </td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="remove_id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="remove_from_cart" class="remove-btn">Remover</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cart-summary">
                    <h2>Total: €<?= number_format($total_price, 2) ?></h2>
                    <a href="checkout.php" class="checkout-btn">Finalizar Compra</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <p>O carrinho está vazio.</p>
                <a href="PgInicial.php" class="btn btn--primary">Voltar aos Produtos</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>