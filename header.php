<?php session_start(); include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAZ - Lifestyle & Top Clothing Brand in Bangladesh</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-container">
        <img src="images/logo.jpg" alt="LAZ" class="logo">
        <nav>
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="shop.php?cat=kurti">Kurti</a>
            <a href="shop.php?cat=tops">Tops</a>
            <a href="shop.php?cat=panjabi">Panjabi</a>
            <a href="shop.php?cat=saree">Saree</a>
            <a href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)</a>
            <a href="contact.php">Contact</a>
        </nav>
    </div>
</header>