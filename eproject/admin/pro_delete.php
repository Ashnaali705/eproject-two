

<?php
include 'dbconn.php';

if (!isset($_GET['id'])) {
    header("Location: pro_view.php");
    exit;
}

$id = intval($_GET['id']);

// First, fetch the image name from DB
$getImageQuery = "SELECT image FROM product WHERE product_id='$id'";
$imageResult = mysqli_query($conn, $getImageQuery);

if ($imageResult && mysqli_num_rows($imageResult) > 0) {
    $imageRow = mysqli_fetch_assoc($imageResult);
    $imagePath = 'images/beg2.png' . $imageRow['image'];

    // Delete the product from DB
    $deleteQuery = "DELETE FROM product WHERE product_id='$id'";
    if (mysqli_query($conn, $deleteQuery)) {
        // Remove the image file if it exists
        if (file_exists($imagePath) && !empty($imageRow['image'])) {
            unlink($imagePath);
        }

        header("Location: pro_view.php");
        exit;
    } else {
        echo "Error deleting product: " . mysqli_error($conn);
    }
} else {
    echo "<script>alert('Product not found.'); window.location.href='pro_view.php';</script>";
}
?>
