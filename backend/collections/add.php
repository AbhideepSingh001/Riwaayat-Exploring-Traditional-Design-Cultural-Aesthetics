<?php 
include '../../db.php';

// 🔴 MESSAGE VARIABLE
$error = "";

// 🔴 FORM PROCESSING (TOP PE)
if(isset($_POST['submit'])) {

    // slug function
    function createSlug($string) {
        $slug = strtolower(trim($string));
        $slug = preg_replace('/[^a-z0-9-]+/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    // validation
    if(empty($title) || empty($price)) {
        $error = "All fields are required!";
    } else {

        // unique slug
        $originalSlug = createSlug($title);
        $slug = $originalSlug;
        $i = 1;

        while(mysqli_num_rows(mysqli_query($conn, "SELECT id FROM collections WHERE slug='$slug'")) > 0) {
            $slug = $originalSlug . '-' . $i;
            $i++;
        }

        // upload folder
        $uploadDir = "../uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // image upload
        $image = time() . '_' . basename($_FILES['image']['name']);
        $uploadPath = $uploadDir . $image;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {

            mysqli_query($conn, "INSERT INTO collections 
            (title, slug, image, price, created_at)
            VALUES ('$title', '$slug', '$image', '$price', NOW())");

            echo "<script>window.location='list.php';</script>";
            exit;

        } else {
            $error = "Image upload failed!";
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="container mt-4">
    <h2 class="mb-3">Add Collection</h2>

    <!-- 🔴 ERROR SHOW HERE -->
    <?php if(!empty($error)) { ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <!-- Title -->
        <input type="text" 
               name="title" 
               class="form-control mb-3" 
               placeholder="Enter Title">

        <!-- Price -->
        <input type="number" 
               name="price" 
               class="form-control mb-3" 
               placeholder="Enter Price">

        <!-- Image -->
        <input type="file" 
               name="image" 
               class="form-control mb-3">

        <!-- Button -->
        <button name="submit" class="btn btn-success">Save</button>

    </form>
</div>

<?php include '../includes/footer.php'; ?>