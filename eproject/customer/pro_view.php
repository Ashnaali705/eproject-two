
<?php
include 'dbconn.php';
include 'navbar.php';
// include 'auth_check.php'; // Ensure user is logged in
// Fetch all products
$result = mysqli_query($conn, "SELECT * FROM product");

if (!$result) {
    die("Error fetching products: " . mysqli_error($conn));
}

echo "<h2>Product Catalog</h2>";
echo "<table border='1'>
<tr><th>Name</th><th>Category</th><th>Price</th><th>Availability</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $pid = $row['product_id'];

    // Secure query using prepared statements
    $stmt = $conn->prepare("SELECT quantity FROM stock WHERE product_id = ?");
    $stmt->bind_param("s", $pid); // 's' means string
    $stmt->execute();
    $stock_result = $stmt->get_result();
    $stock = $stock_result->fetch_assoc();
    $qty = $stock ? $stock['quantity'] : 0;

    // Show product info
    echo "<tr>
        <td>{$row['name']}</td>
        <td>" . (isset($row['category']) ? $row['category'] : 'N/A') . "</td>
        <td>{$row['price']}</td>
        <td>" . ($qty > 0 ? 'In Stock' : 'Out of Stock') . "</td>
    </tr>";
}

echo "</table>";
?>
