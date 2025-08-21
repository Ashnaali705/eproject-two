
<?php 
session_start();
include 'auth_check.php';
?>
<?php include 'dbconn.php'; ?>
<?php include 'includes/navbar.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];

    // Image Handling
    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $image_path = 'images/' . basename($image_name);

    if (move_uploaded_file($tmp_name, $image_path)) {
        $sql = "INSERT INTO category (category_name, image) VALUES ('$name', '$image_name')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Category added'); window.location.href='cat_view.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Image upload failed');</script>";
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

      

            <!-- Category Form -->
            <div class="container my-5">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Create New category</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Enter category name" required>

                                        <label>Image</label>
                                        <input type="file" class="form-control" name="image" required>
                                    </div>

                                    <button type="submit" class="btn btn-primary" name="add">Add Category</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Category Form -->
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
