<?php 
require_once '../config/db.php';
include 'header.php'; 

// Handle Status Update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<div style="margin-top: 40px;">
    <h2>Customer Orders</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Details</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                    <td>
                        <small>
                            <strong>Phone:</strong> <?php echo htmlspecialchars($order['delivery_phone']); ?><br>
                            <strong>Address:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?>
                        </small>
                    </td>
                    <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                    <td>
                        <form method="POST" style="display: flex; gap: 5px;">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" style="padding: 5px; border-radius: 4px;">
                                <option value="pending" <?php if($order['status']=='pending') echo 'selected'; ?>>Pending</option>
                                <option value="completed" <?php if($order['status']=='completed') echo 'selected'; ?>>Completed</option>
                                <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Update</button>
                        </form>
                    </td>
                    <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
