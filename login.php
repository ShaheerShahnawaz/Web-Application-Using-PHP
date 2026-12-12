
<?php
session_start();
include 'db_connect.php';

$message = "";
$email = "";

// Login Validation
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please fill in all fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
              !str_ends_with(strtolower($email), "@gmail.com")) {
        $message = "Please enter a valid Gmail address!";
    } else {
        // Find User in Database
        $sql = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
        mysqli_stmt_bind_param($sql, "s", $email);
        mysqli_stmt_execute($sql);
        $result = mysqli_stmt_get_result($sql);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // Check Password
            if ($password == $user['password']) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];

                header("Location: index.php");
                exit();
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "Account not found! Please sign up first.";
        }

        mysqli_stmt_close($sql);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Saffron & Spoon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <!-- Login Page Styling -->
    <style>
        body { background-color: #FAF7F0; }
        .login-card { background: #FFFFFF; border: 1px solid #E8DFD2; border-radius: 12px; }
        .login-title { color: #3B2418; font-family: 'Playfair Display', serif; }
        .form-label { color: #24160F; font-weight: 600; }
        .form-control { border: 1px solid #E8DFD2; padding: 11px; }
        .form-control:focus { border-color: #D69B32; box-shadow: 0 0 0 0.2rem rgba(214,155,50,0.2); }
        .login-btn { background: #D69B32; color: #24160F; border: none; padding: 11px; font-weight: bold; }
        .login-btn:hover { background: #EBCB83; color: #24160F; }
        .auth-link { color: #9B6816; text-decoration: none; font-weight: 600; }
        .auth-link:hover { text-decoration: underline; }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark" style="background-color: #3B2418;">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/logo/saffron_and_spoon_navbar.png" alt="Saffron & Spoon" class="img-fluid" style="max-height: 45px; width: auto;">
        </a>
        <a href="signup.php" class="text-white text-decoration-none">Sign Up</a>
    </div>
</nav>

<!-- Login Form -->
<section class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
            <div class="login-card shadow-sm p-3 p-sm-4">

                <h2 class="login-title text-center mb-2">Welcome Back</h2>
                <p class="text-center mb-4" style="color: #756E66;">Login to your account</p>

                <!-- Registration Success Message -->
                <?php if (isset($_GET['registered'])) { ?>
                    <div class="alert alert-success">Account created successfully! Please login.</div>
                <?php } ?>

                <!-- Login Error Message -->
                <?php if ($message != "") { ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <!-- Login Fields -->
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label class="form-label">Gmail Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" name="login" class="btn login-btn w-100">Login</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    Don't have an account?
                    <a href="signup.php" class="auth-link">Sign Up</a>
                </p>

                <div class="text-center mt-3">
                    <a href="index.php" class="auth-link">Back to Home</a>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
