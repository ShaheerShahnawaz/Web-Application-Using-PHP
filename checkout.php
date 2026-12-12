<?php
// checkout.php (Member 4 work)
// Cart ke items dikhata hai, delivery details leta hai aur order save karta hai.

session_start();
include 'db_connect.php';

// Login nahi hai to login page par bhejo
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?message=login_required");
    exit();
}

// Cart khali hai to cart page par bhejo
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Total nikalo (cart.php jaisa hi)
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal = $subtotal + ($item['price'] * $item['quantity']);
}
$delivery = 150;
$grand_total = $subtotal + $delivery;

// Place Order button dabane par
if (isset($_POST['place_order'])) {

    // Form ka data
    $user_id = $_SESSION['user_id'];
    $name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];

    // Order save karo
    $sql = mysqli_prepare($conn, "INSERT INTO orders (user_id, customer_name, phone, address, payment_method, total, status, order_date) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
    mysqli_stmt_bind_param($sql, "issssi", $user_id, $name, $phone, $address, $payment, $grand_total);
    mysqli_stmt_execute($sql);
    $order_id = mysqli_insert_id($conn);

    // Cart ka har item order_items me save karo
    $item_sql = mysqli_prepare($conn, "INSERT INTO order_items (order_id, item_name, price, quantity) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($item_sql, "isii", $order_id, $item_name, $price, $quantity);

    foreach ($_SESSION['cart'] as $item) {
        $item_name = $item['name'];
        $price = $item['price'];
        $quantity = $item['quantity'];
        mysqli_stmt_execute($item_sql);
    }

    // Cart khali karo aur orders page kholo
    unset($_SESSION['cart']);
    header("Location: orders.php?placed=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Saffron & Spoon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="assets/logo/saffron_and_spoon_icon.png">
    <style>
        body { background-color: #FAF7F0; }
        .page-box { background: #FFFFFF; border: 1px solid #E8DFD2; border-radius: 12px; padding: 20px; }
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
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link active" href="checkout.php">Checkout</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="py-5 text-center">
    <h1>Checkout</h1>
</section>

<section class="pb-5">
    <div class="container">
        <div class="row g-4">

            <!-- Delivery Form (validation HTML se hoti hai) -->
            <div class="col-lg-7">
                <div class="page-box">
                    <h4>Delivery Details</h4>

                    <form method="POST" action="checkout.php">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($_SESSION['full_name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="03001234567" pattern="03[0-9]{9}" maxlength="11" title="11 digits, 03 se shuru (example: 03001234567)" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Delivery Address</label>
                            <textarea name="address" class="form-control" rows="3" minlength="10" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment" class="form-select">
                                <option>Cash on Delivery</option>
                                <option>Easypaisa</option>
                                <option>JazzCash</option>
                            </select>
                        </div>

                        <button type="submit" name="place_order" class="btn btn-gold w-100">Place Order</button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-5">
                <div class="page-box">
                    <h4>Order Summary</h4>

                    <?php foreach ($_SESSION['cart'] as $item) { ?>
                        <p class="d-flex justify-content-between">
                            <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                            <span>Rs. <?php echo number_format($item['price'] * $item['quantity']); ?></span>
                        </p>
                    <?php } ?>

                    <hr>
                    <p class="d-flex justify-content-between"><span>Subtotal</span><span>Rs. <?php echo number_format($subtotal); ?></span></p>
                    <p class="d-flex justify-content-between"><span>Delivery Fee</span><span>Rs. <?php echo number_format($delivery); ?></span></p>
                    <p class="d-flex justify-content-between fw-bold fs-5"><span>Grand Total</span><span>Rs. <?php echo number_format($grand_total); ?></span></p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer-section">
    <div class="footer-bottom">
        <p>&copy; 2026 Saffron & Spoon. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
