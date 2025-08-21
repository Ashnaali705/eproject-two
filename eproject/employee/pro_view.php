<?php 
 include 'navbar.php';
 include 'dbconn.php'; 
 include 'auth_check.php'; // Ensure user is logged in
 ?>

    <h2>Product Catalog</h2>
    <table>
        <tr>
            <th>Product ID</th><th>Name</th><th>Category</th><th>Description</th><th>Price</th>
        </tr>
        <?php
        $query = "SELECT * FROM product";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['product_id']}</td>
                    <td>{$row['name']}</td>
                    <td>" . (isset($row['category']) ? $row['category'] : 'N/A') . "</td>
                    <td>{$row['description']}</td>
                    <td>{$row['price']}</td>
                </tr>";
        }
        ?>
    </table>

<?php 'footer.php'; ?>
