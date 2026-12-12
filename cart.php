<?php
session_start();

// Agar cart nahi bana to khali cart bana do
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Plus, Minus aur Remove buttons ka kaam
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if (isset($_SESSION['cart'][$id])) {

        if ($action == "plus") {
            $_SESSION['cart'][$id]['quantity']++;
        }

        if ($action == "minus" && $_SESSION['cart'][$id]['quantity'] > 1) {
            $_SESSION['cart'][$id]['quantity']--;
        }

        if ($action == "remove") {
            unset($_SESSION['cart'][$id]);
        }
    }

    // Cart page dobara kholo
    header("Location: cart.php");
    exit();
}

// Total nikalo
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal = $subtotal + ($item['price'] * $item['quantity']);
}

// Delivery fee (cart khali ho to 0)
$delivery = 0;
if ($subtotal > 0) {
    $delivery = 150;
}

$grand_total = $subtotal + $delivery;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Saffron & Spoon</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Website CSS -->
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/logo/saffron_and_spoon_icon.png">

    <!-- Cart Page Styling -->
    <style>
        body { background-color: #FAF7F0; }

        .cart-heading {
            color: #3B2418;
            font-family: 'Playfair Display', serif;
            font-weight: bold;
        }

        .cart-box {
            background: #FFFFFF;
            border: 1px solid #E8DFD2;
            border-radius: 12px;
            padding: 15px;
        }

        .cart-table thead th {
            background-color: #3B2418;
            color: #FAF7F0;
        }

        .cart-table td { vertical-align: middle; }

        .cart-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* User Dropdown */
        .user-dropdown .dropdown-toggle {
            color: white;
            background: transparent;
            border: none;
            padding: 8px 12px;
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

        .user-dropdown .logout-btn:hover { background: #FCE8EA; }
    </style>
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img src="assets/logo/saffron_and_spoon_navbar.png" alt="Saffron & Spoon">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link active" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="checkout.php">Checkout</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>

                <!-- Login and Signup -->
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <li class="nav-item dropdown user-dropdown ms-lg-3">
                        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><button type="button" class="logout-btn" onclick="location.href='logout.php'">Logout</button></li>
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
            </ul>
        </div>
    </div>
</nav>

<!-- Cart Heading -->
<section class="py-5 text-center">
    <div class="container">
        <h1 class="cart-heading">Your Cart</h1>
    </div>
</section>

<!-- Cart Content -->
<section class="pb-5">
    <div class="container">

        <?php if (empty($_SESSION['cart'])) { ?>

            <!-- Empty Cart -->
            <div class="cart-box text-center py-5">
                <h3>Your cart is empty</h3>
                <p>You have not added any food yet.</p>
                <a href="menu.php" class="btn btn-gold">Browse Menu</a>
            </div>

        <?php } else { ?>

            <div class="row g-4">

                <!-- Cart Table -->
                <div class="col-lg-8">
                    <div class="cart-box">
                        <div class="table-responsive">
                            <table class="table cart-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                        <th>Remove</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php foreach ($_SESSION['cart'] as $item) { ?>
                                        <tr>
                                            <td>
                                                <img src="assets/MenuImages/<?php echo htmlspecialchars($item['image']); ?>" class="cart-img" alt="">
                                                <?php echo htmlspecialchars($item['name']); ?>
                                            </td>

                                            <td>Rs. <?php echo number_format($item['price']); ?></td>

                                            <td class="text-nowrap">
                                                <a href="cart.php?action=minus&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-dark">-</a>
                                                <strong class="mx-2"><?php echo $item['quantity']; ?></strong>
                                                <a href="cart.php?action=plus&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-dark">+</a>
                                            </td>

                                            <td>Rs. <?php echo number_format($item['price'] * $item['quantity']); ?></td>

                                            <td>
                                                <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>"
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirmRemove()">Remove</a>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="cart-box">
                        <h4>Order Summary</h4>

                        <p class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <span>Rs. <?php echo number_format($subtotal); ?></span>
                        </p>

                        <p class="d-flex justify-content-between">
                            <span>Delivery Fee</span>
                            <span>Rs. <?php echo number_format($delivery); ?></span>
                        </p>

                        <hr>

                        <p class="d-flex justify-content-between fw-bold fs-5">
                            <span>Grand Total</span>
                            <span>Rs. <?php echo number_format($grand_total); ?></span>
                        </p>

                        <div class="d-grid gap-2">
                            <a href="checkout.php" class="btn btn-gold">Proceed to Checkout</a>
                            <a href="menu.php" class="btn btn-outline-dark">Continue Shopping</a>
                        </div>
                    </div>
                </div>

            </div>

        <?php } ?>

    </div>
</section>

<!-- Footer -->
<footer class="footer-section">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
                <img src="assets/logo/saffron_and_spoon_logo.png" alt="Saffron & Spoon Logo" class="footer-logo">
                <p class="footer-description">
                    Delicious meals, quality ingredients, and memorable moments.
                    Bringing people together through the love of good food.
                </p>
            </div>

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

            <div class="col-lg-4 col-md-6 mb-4">
                <h4>Contact Us</h4>
                <p>Email: info@saffronandspoon.com</p>
                <p>Phone: +92 300 1234567</p>
                <p>Location: Rawalpindi, Pakistan</p>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="footer-bottom">
            <p>&copy; 2026 Saffron & Spoon. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<!-- Cart JavaScript -->
<script src="cart.js"></script>

</body>
</html>