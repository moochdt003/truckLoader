<?php
// Database connection with error handling and security
$conn = mysqli_connect("localhost", "root", "", "truckloader");

/* check connection */
if (mysqli_connect_errno()) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed. Please try again later.");
}

// Set charset to prevent character encoding issues
mysqli_set_charset($conn, "utf8");
?>







                                   
