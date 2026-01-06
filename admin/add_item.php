<?php 
require_once '../config/db.php';
include 'header.php'; 

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $image_url = trim($_POST['image_url']);

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        if (empty($image_url)) {
            $image_url = "https://placehold.co/600x400?text=Food";
        }
        
        $stmt = $pdo->prepare("INSERT INTO food_items (name, description, price, image_url) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $image_url])) {
            $success = "Item added successfully!";
        } else {
            $error = "Failed to add item.";
        }
    }
}
?>

<div style="max-width: 600px; margin: 40px auto;">
    <h2>Add Food Item</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Item Name *</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label>Price ($) *</label>
            <input type="number" name="price" step="0.01" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Image URL</label>
            <input type="text" name="image_url" class="form-control" placeholder="https://example.com/image.jpg">
            <small>Leave empty for default placeholder.</small>
        </div>
        <button type="submit" class="btn btn-primary">Add Item</button>
        <a href="index.php" class="btn" style="background-color: #6c757d; color: white; margin-left: 10px;">Back</a>
    </form>
</div>

</body>
</html>
