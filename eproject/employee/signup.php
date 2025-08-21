<?php
session_start();
include 'dbconn.php';
include 'navbar.php';

// Optional: Protect this page to be accessed only by admin
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: ../admin/login.php");
//     exit();
// }

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Simple validation
    if ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check for existing username or email
        $check = "SELECT * FROM employee WHERE username='$username' OR email='$email'";
        $res = mysqli_query($conn, $check);
        if (mysqli_num_rows($res) > 0) {
            $error = "Username or Email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $admin_id = $_SESSION['admin_id'] ?? 1; // Replace or use session value

            $insert = "INSERT INTO employee (name, username, email, password, created_by)
                       VALUES ('$name', '$username', '$email', '$hashed_password', $admin_id)";

            if (mysqli_query($conn, $insert)) {
                $success = "Employee registered successfully.";
            } else {
                $error = "Failed to register employee.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Employee</title>
    <link rel="stylesheet" type="text/css" href="css/assets/style.css">
    <style>
        .container { max-width: 500px; margin: 50px auto; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Register New Employee</h2>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST" action="">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required>

        <input type="submit" value="Register">
        <p>Already have an account? <a href="emp_login.php">Login</a></p>
    </form>
</div>
</body>
</html>
