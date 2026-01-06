<?php include 'includes/header.php'; ?>

<section class="hero">
    <div>
        <h1>Welcome to FoodDelivery</h1>
        <p>Your favorite meals delivered hot and fresh</p>
        <br>
        <a href="menu.php" class="btn btn-primary">Order Now</a>
    </div>
</section>

<div class="container">
    <h2 style="text-align: center; margin-bottom: 30px;">Featured Items</h2>
    <div class="food-grid">
        <!-- Manually display a few items or fetch random ones -->
        <div class="food-card">
            <img src="https://placehold.co/600x400?text=Pizza" alt="Pizza" class="food-img">
            <div class="food-info">
                <h3 class="food-title">Margherita Pizza</h3>
                <p class="food-desc">Classic tomato and cheese pizza</p>
                <div class="food-price">$12.99</div>
                <a href="menu.php" class="btn btn-primary">View Menu</a>
            </div>
        </div>
        <div class="food-card">
            <img src="https://placehold.co/600x400?text=Burger" alt="Burger" class="food-img">
            <div class="food-info">
                <h3 class="food-title">Cheeseburger</h3>
                <p class="food-desc">Juicy beef burger with cheddar</p>
                <div class="food-price">$9.99</div>
                <a href="menu.php" class="btn btn-primary">View Menu</a>
            </div>
        </div>
        <div class="food-card">
            <img src="https://placehold.co/600x400?text=Sushi" alt="Sushi" class="food-img">
            <div class="food-info">
                <h3 class="food-title">Sushi Platter</h3>
                <p class="food-desc">Fresh assortment of sushi rolls</p>
                <div class="food-price">$18.50</div>
                <a href="menu.php" class="btn btn-primary">View Menu</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
