<?php include("../includes/header.php"); ?>
<?php include("../../db.php"); ?>

<?php
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if(isset($_POST['update'])) {

    $title = $_POST['title'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $work = $_POST['work_type'];
    $desc = $_POST['description'];
    $color = $_POST['color'];
    $pattern = $_POST['pattern'];
    $fabric = $_POST['fabric'];

    // Image handling
    if(!empty($_FILES['image']['name'])) {

        $image = time() . "_" . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $uploadPath = __DIR__ . "/../uploads/" . $image;
        move_uploaded_file($tmp, $uploadPath);

        mysqli_query($conn, "UPDATE products SET 
            title='$title',
            price='$price',
            image='$image',
            category='$category',
            work_type='$work',
            description='$desc',
            color='$color',
            pattern='$pattern',
            fabric='$fabric'
            WHERE id=$id");

    } else {

        mysqli_query($conn, "UPDATE products SET 
            title='$title',
            price='$price',
            category='$category',
            work_type='$work',
            description='$desc',
            color='$color',
            pattern='$pattern',
            fabric='$fabric'
            WHERE id=$id");
    }

    header("Location: list.php");
}
?>

<div class="container mt-4" style="margin-top: 4.5rem !important;">
<form method="POST" enctype="multipart/form-data">

    <!-- Title -->
    <label class="form-label">Product Title</label>
    <input type="text" name="title" value="<?= $data['title']; ?>" class="form-control mb-3">

    <!-- Price -->
    <label class="form-label">Price</label>
    <input type="number" name="price" value="<?= $data['price']; ?>" class="form-control mb-3">

    <!-- Current Image -->
    <label class="form-label">Current Image</label><br>
    <img src="../uploads/<?= $data['image']; ?>" width="100" class="mb-2"><br>

    <!-- New Image -->
    <label class="form-label">Change Image</label>
    <input type="file" name="image" class="form-control mb-3">

    <!-- Category -->
    <label class="form-label">Category</label>
    <input type="text" name="category" value="<?= $data['category']; ?>" class="form-control mb-3">

    <!-- Work Type -->
    <label class="form-label">Work Type</label>
    <input type="text" name="work_type" value="<?= $data['work_type']; ?>" class="form-control mb-3">

    <!-- Description -->
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control mb-3"><?= $data['description']; ?></textarea>

    <!-- Color -->
    <label class="form-label">Color</label>
    <input type="text" name="color" value="<?= $data['color']; ?>" class="form-control mb-3">

    <!-- Pattern -->
    <label class="form-label">Pattern</label>
    <input type="text" name="pattern" value="<?= $data['pattern']; ?>" class="form-control mb-3">

    <!-- Fabric -->
    <label class="form-label">Fabric</label>
    <input type="text" name="fabric" value="<?= $data['fabric']; ?>" class="form-control mb-3">

    <!-- Button -->
    <button name="update" class="btn btn-primary w-100">Update Product</button>

</form>
</div>