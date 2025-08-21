
<?php
include 'includes/navbar.php';
include 'dbconn.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('No product ID provided.'); window.location.href='pro_view.php';</script>";
    exit;
}

// Fetch existing product data
$result = mysqli_query($conn, "SELECT * FROM product WHERE product_id = '$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('Product not found.'); window.location.href='pro_view.php';</script>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $image_name = $row['image']; // default to existing image

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 20 * 1028 * 1028; // 2MB

        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            echo "<script>alert('Invalid image type. Only JPG, PNG, and GIF are allowed.');</script>";
        } elseif ($_FILES['image']['size'] > $max_size) {
            echo "<script>alert('Image size exceeds 2MB.');</script>";
        } else {
            // Delete old image if it exists
            if (!empty($row['image']) && file_exists("images/" . $row['image'])) {
                unlink("images/" . $row['image']);
            }

            // Upload new image
            $image_name = time() . '_' . basename($_FILES['image']['name']);
            $image_tmp = $_FILES['image']['tmp_name'];
            move_uploaded_file($image_tmp, "images/" . $image_name);
        }
    }

    $sql = "UPDATE product SET name='$name', price='$price', description='$desc', image='$image_name' WHERE product_id='$id'";
    $run = mysqli_query($conn, $sql);

    if ($run) {
        echo "<script>alert('Product updated successfully'); window.location.href='pro_view.php';</script>";
    } else {
        echo "<script>alert('Failed to update product');</script>";
    }
}
?>




<div class="container-fluid page-body-wrapper">


  <?php include 'includes/sidebar.php'; ?>

  <!-- partial -->

  <div class="main-panel">
    <div class="content-wrapper">
      <div class="page-header">
        <h3 class="page-title">
          <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-home"></i>
          </span> Dashboard
        </h3>
        <nav aria-label="breadcrumb">
          <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
              <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
            </li>
          </ul>
        </nav>
      </div>




<!-- Product Update Form -->

<div class="container my-5">
    <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Update Product</h6>

                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label>Product Name</label>
                                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Price</label>
                                    <input type="text" class="form-control" name="price" value="<?= htmlspecialchars($row['price']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" required><?= htmlspecialchars($row['description']) ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Current Image</label><br>
                                    <?php if (!empty($row['image']) && file_exists("images/" . $row['image'])): ?>
                                        <img src="images/<?= $row['image'] ?>" width="80" height="80" class="rounded" alt="Product Image">
                                    <?php else: ?>
                                        <img src="images/placeholder.png" width="80" height="80" class="rounded" alt="No Image">
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <!-- <label>Upload New Image (JPG/PNG/GIF, max 2MB)</label> -->
                                    <input type="file" class="form-control" name="image">
                                </div>

                                <input type="submit" class="btn btn-primary" value="Update Product">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
     </div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>