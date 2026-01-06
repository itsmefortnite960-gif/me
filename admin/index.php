<?php 
require_once '../config/db.php';
include 'header.php'; 

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM food_items WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM food_items ORDER BY id DESC");
$food_items = $stmt->fetchAll();
?>

<div style="margin-top: 40px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Manage Food Items</h2>
        <a href="add_item.php" class="btn btn-primary">Add New Item</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($food_items as $item): ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td><img src="<?php echo htmlspecialchars($item['image_url']); ?>" width="50" height="50" style="object-fit: cover;"></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');" style="padding: 5px 10px; font-size: 0.8rem;">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
