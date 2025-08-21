
<?php
include 'includes/navbar.php';
include 'dbconn.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM category WHERE category_id='$id'");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $old_image = $row['image'];

    if ($_FILES['image']['name']) {
        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $image_path = 'images/' . basename($image_name);

        if (move_uploaded_file($tmp_name, $image_path)) {
            // Delete old image
            if (!empty($old_image) && file_exists("images/$old_image")) {
                unlink("images/$old_image");
            }
        } else {
            $image_name = $old_image;
        }
    } else {
        $image_name = $old_image;
    }

    $sql = "UPDATE category SET category_name='$name', image='$image_name' WHERE category_id='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Category updated'); window.location.href='cat_view.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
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
                <h6 class="mb-4">Update Category</h6>
                <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label>Category Name</label>
                                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($row['category_name']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Current Image</label><br>
                                    <?php if (!empty($row['image']) && file_exists("images/" . $row['image'])): ?>
                                        <img src="images/<?= $row['image'] ?>" width="80" height="80" class="rounded" alt="Category Image">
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
           </div>
<!-- content-wrapper ends -->
</div>


<?php include 'includes/footer.php'; ?>