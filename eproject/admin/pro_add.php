<?php 
session_start();
include 'auth_check.php';
?>


<?php include 'dbconn.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
  // Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = rand(1000000, 9999999); // 7-digit ID
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    // Image handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $max_size = 20 * 1028 * 1028; // 2MB
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Invalid file type. Only JPG, PNG, GIF allowed.');</script>";
     
            echo "<script>alert('File size exceeds 2MB limit.');</script>";
        } else {
            // Safe image name (timestamp + original name)
            $image_name = time() . '_' . basename($_FILES['image']['name']);
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_path = 'images/' . $image_name;

            if (move_uploaded_file($image_tmp, $image_path)) {
                $sql = "INSERT INTO product (product_id, name, price, description, image) 
                        VALUES ('$product_id', '$name', '$price', '$desc', '$image_name')";

                $run = mysqli_query($conn, $sql);

                if ($run) {
                    echo "<script>alert('Product added successfully'); window.location.href='pro_view.php';</script>";
                } else {
                    echo "<script>alert('Database error while adding product');</script>";
                }
            } else {
                echo "<script>alert('Image upload failed. Please try again.');</script>";
            }
        }
    } else {
        echo "<script>alert('No image selected or upload error');</script>";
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


            <!-- Product Form -->
            <div class="container my-5">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Create New Product</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Enter product name" required>

                                        <label>Price</label>
                                        <input type="text" class="form-control" name="price" placeholder="Enter price" required>

                                        <label>Description</label>
                                        <input type="text" class="form-control" name="description" placeholder="Enter description" required>

                                        <label>Image</label>
                                        <input type="file" class="form-control" name="image" required>
                                    </div>

                                    <button type="submit" class="btn btn-primary" name="add">Add Product</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Product Form -->
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>









