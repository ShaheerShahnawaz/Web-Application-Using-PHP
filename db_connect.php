<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "saffron_spoon"
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>
