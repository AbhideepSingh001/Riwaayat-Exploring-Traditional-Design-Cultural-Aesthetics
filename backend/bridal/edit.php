<?php include("../includes/sidebar.php"); ?>
<?php include("../../db.php"); ?>

<?php
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bridal_looks WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Bridal Look</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .main {
            margin-left: 240px;
            padding: 30px;
            background: #f8f9fa;
            min-height: 100vh;
        }

        .form-card {
            max-width: 600px;
            margin: auto;
        }

        .preview-img {
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="main">

    <div class="card shadow form-card p-4">
        <h3 class="mb-4">Edit Bridal Look</h3>

        <form method="POST" enctype="multipart/form-data">

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" 
                       value="<?= $data['title'] ?>" 
                       class="form-control" required>
            </div>

            <!-- Current Image -->
            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="../uploads/<?= $data['image'] ?>" class="preview-img">
            </div>

            <!-- New Image -->
            <div class="mb-3">
                <label class="form-label">Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between">
                <a href="list.php" class="btn btn-secondary">⬅ Back</a>
                <button name="update" class="btn btn-dark">Update</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>

<?php
if(isset($_POST['update'])){
    $title = $_POST['title'];

    if($_FILES['image']['name']){
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$image);

        mysqli_query($conn, "UPDATE bridal_looks SET title='$title', image='$image' WHERE id=$id");
    } else {
        mysqli_query($conn, "UPDATE bridal_looks SET title='$title' WHERE id=$id");
    }

    header("Location: list.php");
}
?>