<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - FoodDelivery</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav { background-color: #333; }
        .admin-nav a { color: white; }
    </style>
</head>
<body>

<header style="background-color: #2c3e50;">
    <div class="container">
        <nav>
            <a href="index.php" class="logo" style="color: white;">AdminPanel</a>
            <ul class="nav-links">
                <li><a href="index.php" style="color: white;">Dashboard</a></li>
                <li><a href="orders.php" style="color: white;">Orders</a></li>
                <li><a href="add_item.php" style="color: white;">Add Item</a></li>
                <li><a href="../index.php" target="_blank" style="color: #aaa;">View Site</a></li>
                <li><a href="../logout.php" style="color: white;">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
