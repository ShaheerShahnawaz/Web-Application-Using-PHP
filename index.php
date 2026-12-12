<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saffron & Spoon</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Website CSS -->
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/logo/saffron_and_spoon_icon.png" type="image/x-icon">

    <!-- User Dropdown Styling -->
    <style>
        .user-dropdown .dropdown-toggle {
            color: white;
            background: transparent;
            border: none;
            padding: 8px 12px;
        }

        .user-dropdown .dropdown-toggle:hover {
            color: #EBCB83;
        }

        .user-dropdown .dropdown-menu {
            background-color: #FFFFFF !important;
            border: 1px solid #E8DFD2;
            min-width: 140px;
            padding: 0;
            overflow: hidden;
        }

        .user-dropdown .logout-btn {
            background-color: #FFFFFF;
            color: #DC3545;
            border: none;
            width: 100%;
            padding: 10px 15px;
            text-align: left;
        }

        .user-dropdown .logout-btn:hover {
            background-color: #FCE8EA;
            color: #DC3545;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg" data-bs-theme="dark">
        <div class="container">

            <!-- Website Logo -->
            <a class="navbar-brand" href="index.php">
                <img src="assets/logo/saffron_and_spoon_navbar.png" alt="Saffron & Spoon">
            </a>

            <!-- Mobile Menu Button -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">Menu</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">Cart</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="checkout.php">Checkout</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">Orders</a>
                    </li>

                    <!-- Login and Signup -->
                    <?php if (isset($_SESSION['user_id'])) { ?>

                        <li class="nav-item dropdown user-dropdown ms-lg-3">

                            <button class="dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                            </button>

                            <!-- Logout Button (UI Only) -->
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button type="button" class="logout-btn"  onclick="location.href='logout.php'">Logout</button>
                                </li>
                            </ul>

                        </li>

                    <?php } else { ?>

                        <li class="nav-item">
                            <a class="btn btn-signup mt-2 mt-lg-0 ms-lg-3" href="signup.php">
                                Sign Up
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>

                    <?php } ?>

                </ul>
            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6 hero-content">
                    <p class="hero-subtitle">WELCOME TO SAFFRON & SPOON</p>

                    <h1>
                        Good Food.<br>
                        Great Moments.
                    </h1>

                    <p class="hero-description">
                        Discover delicious meals prepared with care
                        and served with love. Your next favourite meal
                        is just a click away.
                    </p>

                    <a href="menu.php" class="btn btn-gold">
                        Explore Our Menu
                    </a>
                </div>

                <div class="col-lg-6 hero-image-container">
                    <div class="hero-image-container">
                        <img src="assets/images/hero-image.jpg"
                            alt="Delicious food from Saffron & Spoon"
                            class="hero-image">
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Featured Dishes Section -->
    <section class="featured-section">
        <div class="container">

            <div class="section-heading">
                <p class="section-subtitle">OUR SPECIALTIES</p>
                <h2>Popular Dishes</h2>
                <p>Explore some of our customers' favourite meals.</p>
            </div>

            <div class="row">

                <!-- Dish 1 -->
                <div class="col-md-4 mb-4">
                    <div class="dish-card">
                        <img src="assets/images/chickenburger.jpg" alt="Chicken Burger">

                        <div class="dish-card-content">
                            <h3>Chicken Burger</h3>
                            <p>Juicy grilled chicken with fresh vegetables and sauce.</p>
                            <a href="menu.php" class="btn btn-gold">View Menu</a>
                        </div>
                    </div>
                </div>

                <!-- Dish 2 -->
                <div class="col-md-4 mb-4">
                    <div class="dish-card">
                        <img src="assets/images/freshpizza.jpg" alt="Fresh Pizza">

                        <div class="dish-card-content">
                            <h3>Special Pizza</h3>
                            <p>Delicious pizza topped with cheese and fresh ingredients.</p>
                            <a href="menu.php" class="btn btn-gold">View Menu</a>
                        </div>
                    </div>
                </div>

                <!-- Dish 3 -->
                <div class="col-md-4 mb-4">
                    <div class="dish-card">
                        <img src="assets/images/crispyfries.jpg" alt="Crispy Fries">

                        <div class="dish-card-content">
                            <h3>Crispy Fries</h3>
                            <p>Golden, crispy fries served with our special dip.</p>
                            <a href="menu.php" class="btn btn-gold">View Menu</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- About Us Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">

                <!-- About Image -->
                <div class="col-lg-6 about-image">
                    <img src="assets/images/restaurant1.jpg"
                        alt="Warm and welcoming restaurant">
                </div>

                <!-- About Text -->
                <div class="col-lg-6 about-content">
                    <p class="section-subtitle">OUR STORY</p>

                    <h2>Food Made With Care, Served With Love</h2>

                    <p>
                        At Saffron & Spoon, we believe that good food
                        brings people together. Our goal is to serve
                        delicious meals made with quality ingredients
                        and prepared with care.
                    </p>

                    <p>
                        Whether you are enjoying a quick meal or sharing
                        food with your loved ones, we want every experience
                        to feel special.
                    </p>

                    <a href="menu.php" class="btn btn-gold">
                        Explore Our Menu
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- Customer Reviews -->
    <section class="py-5" style="background-color: #FAF7F0;">
        <div class="container">

            <div class="text-center mb-4">
                <p class="section-subtitle">CUSTOMER FEEDBACK</p>
                <h2>What Our Customers Say</h2>
                <p>Our customers' experiences make us better.</p>
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <div class="card p-3 h-100">
                        <h5>Ali Khan</h5>
                        <p style="color: #D69B32;">★★★★★</p>
                        <p>Excellent food and amazing taste. I really enjoyed my meal!</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card p-3 h-100">
                        <h5>Ayesha Ahmed</h5>
                        <p style="color: #D69B32;">★★★★★</p>
                        <p>Beautiful presentation and delicious food. Highly recommended!</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card p-3 h-100">
                        <h5>Usman Ali</h5>
                        <p style="color: #D69B32;">★★★★★</p>
                        <p>The burgers were fresh and tasty. Great experience!</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card p-3 h-100">
                        <h5>Fatima Noor</h5>
                        <p style="color: #D69B32;">★★★★★</p>
                        <p>Loved the pizza! The quality and taste were wonderful.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card p-3 h-100">
                        <h5>Ahmed Raza</h5>
                        <p style="color: #D69B32;">★★★★★</p>
                        <p>Fresh ingredients and excellent service. Will order again!</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card p-3 h-100">
                        <h5>Hira Malik</h5>
                        <p style="color: #D69B32;">★★★★★</p>
                        <p>Everything was delicious. A great place for food lovers!</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Customer Reviews -->


    <!-- Footer Section -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">

                <!-- Brand Information -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <img src="assets/logo/saffron_and_spoon_logo.png"
                        alt="Saffron & Spoon Logo"
                        class="footer-logo">

                    <p class="footer-description">
                        Delicious meals, quality ingredients, and
                        memorable moments. Bringing people together
                        through the love of good food.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h4>Quick Links</h4>

                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="menu.php">Our Menu</a></li>
                        <li><a href="cart.php">Shopping Cart</a></li>
                        <li><a href="checkout.php">Checkout</a></li>
                        <li><a href="orders.php">My Orders</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </div>

                <!-- Contact Information -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h4>Contact Us</h4>

                    <p>Email: info@saffronandspoon.com</p>
                    <p>Phone: +92 300 1234567</p>
                    <p>Location: Rawalpindi, Pakistan</p>
                </div>

            </div>

            <hr class="footer-divider">

            <!-- Copyright -->
            <div class="footer-bottom">
                <p>
                    &copy; 2026 Saffron & Spoon.
                    All Rights Reserved.
                </p>
            </div>

        </div>
    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>