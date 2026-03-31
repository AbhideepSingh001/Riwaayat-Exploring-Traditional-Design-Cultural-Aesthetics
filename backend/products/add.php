<?php include("../includes/header.php"); ?>
<?php include("../../db.php"); ?>

<?php
if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $work = $_POST['work_type'];
    $desc = $_POST['description'];
    $color = $_POST['color'];
    $pattern = $_POST['pattern'];
    $fabric = $_POST['fabric'];

    $image = time() . "_" . $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $uploadPath = __DIR__ . "/../uploads/" . $image;

    if (move_uploaded_file($tmp, $uploadPath)) {
        echo "Upload success";
    } else {
        echo "Upload FAILED";
    }

    mysqli_query($conn, "INSERT INTO products 
    (title, price, image, category, work_type, description, color, pattern, fabric)
    VALUES 
    ('$title','$price','$image','$category','$work','$desc','$color','$pattern','$fabric')");

    header("Location: list.php");
}
?>

<div class="container mt-4" style="margin-top: 4.5rem !important;">
    <form method="POST" enctype="multipart/form-data">

        <!-- Title -->
        <label class="form-label">Product Title</label>
        <input type="text" name="title" class="form-control mb-3" placeholder="Enter product title">

        <!-- Price -->
        <label class="form-label">Price (₹)</label>
        <input type="number" name="price" class="form-control mb-3" placeholder="Enter price">

        <!-- Image -->
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control mb-3">

        <!-- Category -->
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control mb-3" placeholder="e.g. Bridal, Collection">

        <!-- Work Type -->
        <label class="form-label">Work Type</label>
        <input type="text" name="work_type" class="form-control mb-3" placeholder="e.g. Zari, Zardosi">

        <!-- Description -->
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control mb-3" rows="3" placeholder="Enter product description"></textarea>

        <!-- Color -->
        <label class="form-label">Color</label>
        <input type="text" name="color" class="form-control mb-3" placeholder="e.g. Ruby Red">

        <!-- Pattern -->
        <label class="form-label">Pattern</label>
        <input type="text" name="pattern" class="form-control mb-3" placeholder="e.g. Solid, Printed">

        <!-- Fabric -->
        <label class="form-label">Fabric</label>
        <input type="text" name="fabric" class="form-control mb-3" placeholder="e.g. Satin, Silk">

        <!-- Button -->
        <button name="submit" class="btn btn-success w-100">Add Product</button>

    </form>
</div>