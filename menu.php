<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $food_id = $_POST['food_id'];
    // Initialize cart if not set
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Increment quantity
    if (isset($_SESSION['cart'][$food_id])) {
        $_SESSION['cart'][$food_id]++;
    } else {
        $_SESSION['cart'][$food_id] = 1;
    }
    
    // Refresh to update header count and prevent resubmission
    header("Location: menu.php");
    exit;
}

// Fetch Items
try {
    $stmt = $pdo->query("SELECT * FROM food_items ORDER BY id DESC");
    $food_items = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching items: " . $e->getMessage();
    die();
}
?>

<div class="container">
    <h2 style="margin-top: 20px;">Our Menu</h2>
    
    <?php if (count($food_items) > 0): ?>
        <div class="food-grid">
            <?php foreach ($food_items as $item): ?>
                <div class="food-card">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="food-img">
                    <div class="food-info">
                        <h3 class="food-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="food-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                        <div class="food-price">$<?php echo number_format($item['price'], 2); ?></div>
                        <form method="POST">
                            <input type="hidden" name="food_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No food items available at the moment.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
