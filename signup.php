
<?php
include 'db_connect.php';

$message = [];
$name = "";
$email = "";

if (isset($_POST['signup'])) {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Form Validation
    if (empty($name)) $message[] = "Full name is required!";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !str_ends_with(strtolower($email), "@gmail.com")) {
        $message[] = "Please enter a valid Gmail address!";
    }

    if (strlen($password) < 9) $message[] = "Password must be at least 9 characters!";
    if (!preg_match('/[A-Z]/', $password)) $message[] = "Password must contain one capital letter!";
    if (!preg_match('/[^A-Za-z0-9]/', $password)) $message[] = "Password must contain one special character!";
    if ($password !== $confirm_password) $message[] = "Passwords do not match!";

    // Check Duplicate Email
    if (empty($message)) {
        $check = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {
            $message[] = "This email is already registered!";
        }
        mysqli_stmt_close($check);
    }

    // Insert New User
    if (empty($message)) {
        $sql = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($sql, "sss", $name, $email, $password);

        if (mysqli_stmt_execute($sql)) {
            header("Location: login.php?registered=1");
            exit();
        } else {
            $message[] = "Registration failed! Please try again.";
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
    <title>Signup | Saffron & Spoon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <!-- Signup Page Styling -->
    <style>
        body { background-color: #FAF7F0; }
        .signup-card { background: #FFFFFF; border: 1px solid #E8DFD2; border-radius: 12px; }
        .signup-title { color: #3B2418; font-family: 'Playfair Display', serif; }
        .form-label { color: #24160F; font-weight: 600; }
        .form-control { border: 1px solid #E8DFD2; padding: 11px; }
        .form-control:focus { border-color: #D69B32; box-shadow: 0 0 0 0.2rem rgba(214,155,50,0.2); }
        .signup-btn { background: #D69B32; color: #24160F; border: none; padding: 11px; font-weight: bold; }
        .signup-btn:hover { background: #EBCB83; color: #24160F; }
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
        <a href="login.php" class="text-white text-decoration-none">Login</a>
    </div>
</nav>

<!-- Signup Form -->
<section class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
            <div class="signup-card shadow-sm p-3 p-sm-4">

                <h2 class="signup-title text-center mb-2">Create Account</h2>
                <p class="text-center mb-4" style="color: #756E66;">Join Saffron & Spoon</p>

                <!-- Display Validation Errors -->
                <?php if (!empty($message)) { ?>
                    <div class="alert alert-danger">
                        <?php foreach ($message as $error) { ?>
                            <div><?php echo htmlspecialchars($error); ?></div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <!-- Signup Fields -->
                <form method="POST" action="signup.php">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Enter your name" value="<?php echo htmlspecialchars($name); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gmail Address</label>
                        <input type="email" name="email" class="form-control" placeholder="example@gmail.com" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Create password" minlength="9" required>
                        <small style="color: #756E66;">Minimum 9 characters, one capital letter and one special character.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
                    </div>

                    <button type="submit" name="signup" class="btn signup-btn w-100">Sign Up</button>
                </form>

                <p class="text-center mt-4 mb-0">
                    Already have an account?
                    <a href="login.php" class="auth-link">Login</a>
                </p>

                <div class="text-center mt-3">
                    <a href="index.php" class="auth-link">Back to Home</a>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
