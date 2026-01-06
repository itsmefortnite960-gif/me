<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

// Handle Cart Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $id = $_POST['food_id'];
        $qty = (int)$_POST['quantity'];
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        } else {
            unset($_SESSION['cart'][$id]);
        }
    } elseif (isset($_POST['remove_item'])) {
        $id = $_POST['food_id'];
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit;
}

$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // secure way to get items would be individually or WHERE IN (...)
    // For simplicity, we loop. Ideally we'd optimize the query.
    $ids = array_keys($_SESSION['cart']);
    if (count($ids) > 0) {
        $placeholders = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM food_items WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $subtotal = $product['price'] * $qty;
            $total_price += $subtotal;
            
            $product['qty'] = $qty;
            $product['subtotal'] = $subtotal;
            $cart_items[] = $product;
        }
    }
}
?>

<div class="container" style="margin-top: 40px;">
    <h2>Your Shopping Cart</h2>
    
    <?php if (empty($cart_items)): ?>
        <p>Your cart is empty. <a href="menu.php">Browse Menu</a></p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="food_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['qty']; ?>" min="1" style="width: 60px; padding: 5px;">
                                <button type="submit" name="update_quantity" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Update</button>
                            </form>
                        </td>
                        <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="food_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="remove_item" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="text-align: right; margin-top: 20px;">
            <h3>Total: $<?php echo number_format($total_price, 2); ?></h3>
            <div style="margin-top: 15px;">
                <a href="menu.php" class="btn btn-primary" style="background-color: #6c757d;">Continue Shopping</a>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
