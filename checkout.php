<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to checkout'); window.location='login.php';</script>";
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

$error = '';
$success = '';

// Fetch User Data for auto-fill
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; // Just for display/record, we tie order to user_id
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    if (empty($address) || empty($phone)) {
        $error = "Please provide delivery details.";
    } else {
        // Calculate Total Again (Security)
        $ids = array_keys($_SESSION['cart']);
        $total_price = 0;
        
        if (count($ids) > 0) {
            $placeholders = str_repeat('?,', count($ids) - 1) . '?';
            $stmt = $pdo->prepare("SELECT * FROM food_items WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch as associative array
            
            // Map products by ID for easy access
            $product_map = [];
            foreach ($products as $p) {
                $product_map[$p['id']] = $p;
            }
            
            foreach ($_SESSION['cart'] as $fid => $qty) {
                if (isset($product_map[$fid])) {
                     $total_price += $product_map[$fid]['price'] * $qty;
                }
            }

            try {
                $pdo->beginTransaction();
                
                // Insert Order
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, delivery_address, delivery_phone) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user_id, $total_price, $address, $phone]);
                $order_id = $pdo->lastInsertId();
                
                // Insert Order Items
                $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");
                foreach ($_SESSION['cart'] as $fid => $qty) {
                     if (isset($product_map[$fid])) {
                        $stmt_item->execute([$order_id, $fid, $qty, $product_map[$fid]['price']]);
                     }
                }
                
                $pdo->commit();
                
                // Clear Cart
                unset($_SESSION['cart']);
                $success = true;
                
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Order failed: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="container" style="max-width: 600px; margin-top: 40px;">
    <?php if (isset($success) && $success === true): ?>
        <div class="alert alert-success" style="text-align: center;">
            <h2>Order Placed Successfully!</h2>
            <p>Thank you for your order. We will deliver it soon.</p>
            <a href="menu.php" class="btn btn-primary" style="margin-top: 20px;">Order More</a>
        </div>
    <?php else: ?>
        <h2>Checkout</h2>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly style="background-color: #e9ecef;">
            </div>
            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>
            <div class="form-group">
                <label>Delivery Address *</label>
                <textarea name="address" class="form-control" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Place Order</button>
        </form>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
