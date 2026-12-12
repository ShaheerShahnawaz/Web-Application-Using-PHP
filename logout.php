<?php
// logout.php
// User ka session khatam karta hai aur home page par bhej deta hai.

session_start();

// Session ka saara data (user_id, full_name, email, cart) hata do
session_unset();
session_destroy();

// Home page par wapas bhejo
header("Location: index.php");
exit();
?>