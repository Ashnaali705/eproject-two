<?php
session_start();
include 'dbconn.php';
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $address  = mysqli_real_escape_string($conn, $_POST['address']);

    // Password hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check_email = mysqli_query($conn, "SELECT * FROM customer WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        echo "Email already registered.";
    } else {
        $query = "INSERT INTO customer (name, email, password, address)
                  VALUES ('$name', '$email', '$hashed_password', '$address')";
        if (mysqli_query($conn, $query)) {
            echo "Signup successful. You can now <a href='login.php'>login</a>.";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!-- Signup Form -->
<h2>Customer Signup</h2>
<form method="post" action="">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Address: <textarea name="address"></textarea><br><br>
    <input type="submit" value="Sign Up">
    <p>Already have an account? <a href="cus_login.php">Login</a></p>
</form>
