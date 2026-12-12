<?php
// orders.php (Member 4 work)
// User ke saray orders dikhata hai aur Pending order cancel karne deta hai.

session_start();
include 'db_connect.php';

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?message=login_required");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if (isset($_GET['placed'])) {
    $message = "Your order has been placed successfully!";
}

// Cancel button (sirf Pending order cancel hoga)
if (isset($_GET['cancel'])) {
    $cancel_id = (int)$_GET['cancel'];
    $sql = mysqli_prepare($conn, "UPDATE orders SET status = 'Cancelled' WHERE order_id = ? AND user_id = ? AND status = 'Pending'");
    mysqli_stmt_bind_param($sql, "ii", $cancel_id, $user_id);
    mysqli_stmt_execute($sql);

    if (mysqli_stmt_affected_rows($sql) > 0) {
        $message = "Order #" . $cancel_id . " has been cancelled.";
    } else {
        $message = "This order cannot be cancelled.";
    }
}

// User ke saray orders (naya sab se upar)
$sql = mysqli_prepare($conn, "SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC");
mysqli_stmt_bind_param($sql, "i", $user_id);
mysqli_stmt_execute($sql);
$orders = mysqli_stmt_get_result($sql);

// Har order ke items nikalne ki query
$item_sql = mysqli_prepare($conn, "SELECT * FROM order_items WHERE order_id = ?");
mysqli_stmt_bind_param($item_sql, "i", $current_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | Saffron & Spoon</title>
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
                <li class="nav-item"><a class="nav-link" href="checkout.php">Checkout</a></li>
                <li class="nav-item"><a class="nav-link active" href="orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="py-5 text-center">
    <h1>My Orders</h1>
</section>

<section class="pb-5">
    <div class="container">

        <?php if ($message != "") { ?>
            <div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <?php if (mysqli_num_rows($orders) == 0) { ?>

            <div class="page-box text-center py-5">
                <h3>You have no orders yet</h3>
                <a href="menu.php" class="btn btn-gold">Browse Menu</a>
            </div>

        <?php } else { ?>

            <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

                <?php
                // Is order ke items
                $current_id = $order['order_id'];
                mysqli_stmt_execute($item_sql);
                $items = mysqli_stmt_get_result($item_sql);

                // Status ka rang
                $color = "warning";
                if ($order['status'] == "Delivered") $color = "success";
                if ($order['status'] == "Cancelled") $color = "danger";
                ?>

                <div class="page-box mb-4">
                    <div class="d-flex justify-content-between">
                        <h5>Order #<?php echo $order['order_id']; ?></h5>
                        <span class="badge bg-<?php echo $color; ?> align-self-start"><?php echo $order['status']; ?></span>
                    </div>
                    <p class="text-muted"><?php echo date("d M Y, h:i A", strtotime($order['order_date'])); ?></p>

                    <table class="table">
                        <tr><th>Item</th><th>Price</th><th>Qty</th></tr>
                        <?php while ($item = mysqli_fetch_assoc($items)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                <td>Rs. <?php echo number_format($item['price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                            </tr>
                        <?php } ?>
                    </table>

                    <p class="mb-1">Deliver to: <?php echo htmlspecialchars($order['customer_name']); ?>, <?php echo htmlspecialchars($order['phone']); ?></p>
                    <p class="mb-1">Address: <?php echo htmlspecialchars($order['address']); ?></p>
                    <p class="mb-2">Payment: <?php echo htmlspecialchars($order['payment_method']); ?></p>
                    <p class="fw-bold fs-5">Total (with delivery): Rs. <?php echo number_format($order['total']); ?></p>

                    <?php if ($order['status'] == "Pending") { ?>
                        <a href="orders.php?cancel=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Cancel this order?')">Cancel Order</a>
                    <?php } ?>
                </div>

            <?php } ?>

        <?php } ?>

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
