
<?php
session_start();

// Menu Items
$menuItems = [

    // Chicken Burger
    ["id"=>1, "name"=>"Chicken Burger", "category"=>"Burgers", "description"=>"Juicy grilled chicken with fresh vegetables and special sauce.", "price"=>550, "image"=>"01. ChickenBurger.jfif"],

    // Beef Burger
    ["id"=>2, "name"=>"Beef Burger", "category"=>"Burgers", "description"=>"Delicious beef patty with cheese, lettuce and signature sauce.", "price"=>650, "image"=>"2. Beef Burger.jfif"],

    // Zinger Burger
    ["id"=>3, "name"=>"Zinger Burger", "category"=>"Burgers", "description"=>"Crispy fried chicken fillet with fresh vegetables and mayo.", "price"=>600, "image"=>"3. Zinger Burger.jfif"],

    // Special Pizza
    ["id"=>4, "name"=>"Special Pizza", "category"=>"Pizza", "description"=>"Cheesy pizza topped with fresh vegetables and special spices.", "price"=>1200, "image"=>"4. Special Pizza.jfif"],

    // Chicken Tikka Pizza
    ["id"=>5, "name"=>"Chicken Tikka Pizza", "category"=>"Pizza", "description"=>"Chicken tikka with mozzarella cheese and delicious sauce.", "price"=>1350, "image"=>"5. Chicken Tikka Pizza.jfif"],

    // Fajita Pizza
    ["id"=>6, "name"=>"Fajita Pizza", "category"=>"Pizza", "description"=>"Chicken fajita pizza with onions, peppers and melted cheese.", "price"=>1400, "image"=>"6. Fajita Pizza.jfif"],

    // Crispy Fries
    ["id"=>7, "name"=>"Crispy Fries", "category"=>"Sides", "description"=>"Golden crispy potato fries served with special dip.", "price"=>350, "image"=>"7. Crispy Fries.jfif"],

    // Loaded Fries
    ["id"=>8, "name"=>"Loaded Fries", "category"=>"Sides", "description"=>"Crispy fries topped with cheese and delicious sauces.", "price"=>500, "image"=>"8. Loaded Fries.jfif"],

    // Chicken Nuggets
    ["id"=>9, "name"=>"Chicken Nuggets", "category"=>"Sides", "description"=>"Crispy golden chicken nuggets served with dipping sauce.", "price"=>450, "image"=>"9. Chicken Nuggets.jfif"],

    // Chicken Wings
    ["id"=>10, "name"=>"Chicken Wings", "category"=>"Fast Food", "description"=>"Crispy chicken wings served with delicious dipping sauce.", "price"=>650, "image"=>"10. Chicken Wings.jfif"],

    // Beef Burger (Image 11)
    ["id"=>11, "name"=>"Beef Burger Special", "category"=>"Burgers", "description"=>"A delicious beef burger prepared with fresh ingredients.", "price"=>700, "image"=>"11. Beef Burger.jfif"],

    // Onion Rings
    ["id"=>12, "name"=>"Onion Rings", "category"=>"Sides", "description"=>"Golden crispy onion rings served with special dipping sauce.", "price"=>350, "image"=>"12. Onion Rings.jfif"]
];

// Add Item to Cart
if (isset($_POST['item_id'])) {
    $id = (int)$_POST['item_id'];

    foreach ($menuItems as $item) {
        if ($item['id'] == $id) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                $_SESSION['cart'][$id] = [
                    "id" => $item['id'],
                    "name" => $item['name'],
                    "price" => $item['price'],
                    "image" => $item['image'],
                    "quantity" => 1
                ];
            }
            break;
        }
    }

    header("Location: menu.php?added=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu | Saffron & Spoon</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Website CSS -->
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/logo/saffron_and_spoon_icon.png">

    <!-- Menu Page Styling -->
    <style>
        body {
            background-color: #FAF7F0;
        }
        .alert-success {
    background-color: #F9EBCF;
    border-color: #E8DFD2;
    color: #3B2418;
}
        .menu-heading {
            color: #3B2418;
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: bold;
        }

        .menu-subtitle {
            color: #D69B32;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .menu-description {
            color: #756E66;
        }

        /* Food Cards */
        .menu-card {
            background: #FFFFFF;
            border: 1px solid #E8DFD2;
            border-radius: 12px;
            overflow: hidden;
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(59, 36, 24, 0.12);
        }

        .menu-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .menu-card .card-body {
            padding: 20px;
        }

        .menu-card .card-title {
            color: #3B2418;
            font-family: 'Playfair Display', serif;
            font-weight: bold;
        }

        .menu-card .card-text {
            color: #756E66;
            font-size: 14px;
            min-height: 48px;
        }

        .category-label {
            color: #8A5B12;
            background: #F9EBCF;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .food-price {
            color: #3B2418;
            font-size: 19px;
            font-weight: bold;
        }

        .btn-menu {
            background: #D69B32;
            color: #24160F;
            border: 1px solid #D69B32;
            font-weight: bold;
            border-radius: 6px;
            padding: 9px 15px;
        }

        .btn-menu:hover {
            background: #EBCB83;
            border-color: #EBCB83;
            color: #24160F;
        }

        /* User Dropdown */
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
            background: white;
            border: 1px solid #E8DFD2;
            min-width: 140px;
            padding: 0;
        }

        .user-dropdown .logout-btn {
            width: 100%;
            padding: 10px 15px;
            text-align: left;
            color: #DC3545;
            background: white;
            border: none;
        }

        .user-dropdown .logout-btn:hover {
            background: #FCE8EA;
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="checkout.php">Checkout</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>

                <!-- Member 2: Login and Signup -->
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <li class="nav-item dropdown user-dropdown ms-lg-3">
                        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><button type="button" class="logout-btn"  onclick="location.href='logout.php'">Logout</button></li>
                        </ul>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="btn btn-signup mt-2 mt-lg-0 ms-lg-3" href="signup.php">Sign Up</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                <?php } ?>
                <!-- End Member 2 -->
            </ul>
        </div>
    </div>
</nav>

<!-- Menu Heading -->
<section class="py-5 text-center">
    <div class="container">
        <p class="menu-subtitle mb-2">TASTE THE DIFFERENCE</p>
        <h1 class="menu-heading mb-3">Our Menu</h1>
        <p class="menu-description">
            Explore our delicious selection of freshly prepared meals.
            Made with quality ingredients and served with love.
        </p>
    </div>
</section>

<!-- Add to Cart Message -->
<div class="container">
    <?php if (isset($_GET['added'])) { ?>
        <div class="alert alert-success alert-dismissible fade show">
            Food item added to your cart successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
</div>

<!-- Menu Items -->
<section class="pb-5">
    <div class="container">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">

            <?php foreach ($menuItems as $item) { ?>
                <div class="col">

                    <!-- Food Item Card -->
                    <div class="card menu-card shadow-sm h-100">

                        <!-- Food Image -->
                        <img src="assets/MenuImages/<?php echo htmlspecialchars($item['image']); ?>"
                             class="card-img-top"
                             alt="<?php echo htmlspecialchars($item['name']); ?>">

                        <!-- Food Details -->
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                <span class="category-label">
                                    <?php echo htmlspecialchars($item['category']); ?>
                                </span>
                            </div>

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </h5>

                            <p class="card-text">
                                <?php echo htmlspecialchars($item['description']); ?>
                            </p>

                            <!-- Price and Add to Cart -->
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="food-price">
                                    Rs. <?php echo number_format($item['price']); ?>
                                </span>

                                <form method="POST">
                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="btn btn-menu">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer-section">
    <div class="container">
        <div class="row">

            <!-- Brand Information -->
            <div class="col-lg-4 col-md-6 mb-4">
                <img src="assets/logo/saffron_and_spoon_logo.png" alt="Saffron & Spoon Logo" class="footer-logo">
                <p class="footer-description">
                    Delicious meals, quality ingredients, and memorable moments.
                    Bringing people together through the love of good food.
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
            <p>&copy; 2026 Saffron & Spoon. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
