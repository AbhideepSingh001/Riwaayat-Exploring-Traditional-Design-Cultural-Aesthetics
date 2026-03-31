<?php include '../../db.php'; ?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<?php
$id = intval($_GET['id']); // secure id

$result = mysqli_query($conn, "SELECT * FROM collections WHERE id='$id'");
$data = mysqli_fetch_assoc($result);
?>

<div class="container mt-4">
    <h2 class="mb-3">Edit Collection</h2>

    <form method="POST" enctype="multipart/form-data">

        <!-- Title -->
        <input type="text" 
               name="title" 
               value="<?= $data['title'] ?>" 
               class="form-control mb-3" 
               placeholder="Enter Title">

        <!-- Price -->
        <input type="number" 
               name="price" 
               value="<?= $data['price'] ?>" 
               class="form-control mb-3" 
               placeholder="Enter Price">

        <!-- Current Image -->
        <?php if(!empty($data['image']) && file_exists("../../uploads/" . $data['image'])) { ?>
            <div class="mb-3">
                <label class="form-label">Current Image:</label><br>
                <img src="../../uploads/<?= $data['image'] ?>" 
                     style="height:80px; border-radius:6px;">
            </div>
        <?php } ?>

        <!-- Upload New Image -->
        <input type="file" name="image" class="form-control mb-3">

        <!-- Submit -->
        <button name="update" class="btn btn-primary">Update</button>

    </form>
</div>

<?php include '../includes/footer.php'; ?>

<?php
if(isset($_POST['update'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    // validation
    if(empty($title) || empty($price)) {
        echo "<script>alert('All fields are required');</script>";
        exit;
    }

    // image upload logic
    if(!empty($_FILES['image']['name'])) {

        // delete old image
        if(!empty($data['image']) && file_exists("../../uploads/" . $data['image'])) {
            unlink("../../uploads/" . $data['image']);
        }

        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/" . $image);

    } else {
        $image = $data['image'];
    }

    // update query
    mysqli_query($conn, "UPDATE collections SET 
        title='$title',
        price='$price',
        image='$image'
        WHERE id='$id'");

    // redirect
    echo "<script>window.location='list.php';</script>";
    exit;
}
?>