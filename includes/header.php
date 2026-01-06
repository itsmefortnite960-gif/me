<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Calculate total items in cart for display
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $quantity) {
        $cart_count += $quantity;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodDelivery</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Optional: Add FontAwesome or Google Fonts here if needed -->
</head>
<body>

<header>
    <div class="container">
        <nav>
            <a href="index.php" class="logo">FoodDelivery</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="cart.php">Cart (<?php echo $cart_count; ?>)</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin/index.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="profile.php">My Profile</a></li> 
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <!-- Content starts here -->
