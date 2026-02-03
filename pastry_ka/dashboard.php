<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pastry ka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="top-bar">
    <h1>Welcome, <?php echo $_SESSION['user_name']; ?> 🍰</h1>
    <a href="logout.php" class="btn-logout">Logout</a>
</header>

<section class="dashboard">
    <h2>Our Fresh Pastries</h2>

    <div class="pastry-grid">

        <div class="pastry-card">
            <img src="img/bc.jpg" alt="Croissant">
            <h3>Butter Croissant</h3>
            <p>Flaky, golden, freshly baked.</p>
            <span class="price">$3.50</span>
        </div>

        <div class="pastry-card">
            <img src="img/choco.jpg" alt="Cupcake">
            <h3>Chocolate Cupcake</h3>
            <p>Rich chocolate with creamy frosting.</p>
            <span class="price">$4.00</span>
        </div>

        <div class="pastry-card">
            <img src="img/tart.jpg" alt="Strawberry Tart">
            <h3>Strawberry Tart</h3>
            <p>Fresh strawberries on vanilla cream.</p>
            <span class="price">$5.50</span>
        </div>

        <div class="pastry-card">
            <img src="img/fc.jpg" alt="Macarons">
            <h3>French Macarons</h3>
            <p>Colorful, light, and delicious.</p>
            <span class="price">$6.00</span>
        </div>

    </div>
</section>

</body>
</html>
