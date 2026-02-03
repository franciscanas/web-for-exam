<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Pastry Shop</title>
    <!-- Add Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="landing.css">
</head>
<body>
    <!-- Main Landing Section with Full-Width Background -->
    <section class="landing-section">
        <div class="landing-content">
            <h1>Welcome to Pastry Ka 🍰</h1>
            <p>Indulge in the finest pastries, freshly baked just for you.</p>
            <div class="cta-buttons">
                <a href="login.php" class="cta-btn">Login</a>
                <a href="signup.php" class="cta-btn">Sign Up</a>
            </div>
        </div>
    </section>

    <!-- Pastry Carousel Section Using Bootstrap -->
    <section class="pastry-carousel">
        <h2>Our Fresh Pastries</h2>
        <div id="pastryCarousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/bc.jpg" class="d-block w-100" alt="Butter Croissant">
                </div>
                <div class="carousel-item">
                    <img src="img/choco.jpg" class="d-block w-100" alt="Chocolate Cupcake">
                </div>
                <div class="carousel-item">
                    <img src="img/tart.jpg" class="d-block w-100" alt="Strawberry Tart">
                </div>
                <div class="carousel-item">
                    <img src="img/fc.jpg" class="d-block w-100" alt="French Macarons">
                </div>
            </div>
            <a class="carousel-control-prev" href="#pastryCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#pastryCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <h2>Join us today!</h2>
        <p>Become a member of our pastry shop and enjoy exclusive discounts and offers.</p>
        <div class="cta-buttons">
            <a href="login.php" class="cta-btn">Login</a>
            <a href="signup.php" class="cta-btn">Sign Up</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
        <p>&copy; 2026 Pastry Shop. All rights reserved.</p>
    </footer>

    <!-- Add Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
