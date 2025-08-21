<?php
// session_start();
include 'dbconn.php';
include 'navbar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM customer WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['customer_id'] = $row['customer_id'];
            $_SESSION['customer_name'] = $row['name'];
            echo "<script>
                alert('Login successfull');
                window.location.href = 'dashboard.php';
            </script>"; $_SESSION['customer_name'];

            // echo "Login successful. Welcome, " 
            // You may redirect here to a customer dashboard or home page
        } else {
            echo "Incorrect password.";
        }
    } else {
        echo "Customer not found.";
    }
}
//  ?>



<!-- // Login Form  -->
 <h2>Customer Login</h2>
<form method="post" action="">
   Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Login">   
     <p>New user? <a href="signup.php">Signup</a></p>


 </form>
