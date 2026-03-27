<?php include("../includes/sidebar.php"); ?>
<?php include("../../db.php"); ?>

<?php
// SLUG FUNCTION
function createSlug($string){
    $slug = strtolower($string);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Bridal Look</title>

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
            display: none;
        }
    </style>
</head>

<body>

<div class="main">

    <div class="card shadow form-card p-4">
        <h3 class="mb-4">Add Bridal Look</h3>

        <form method="POST" enctype="multipart/form-data">

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter title" required>
            </div>

            <!-- Image Upload -->
            <div class="mb-3">
                <label class="form-label">Upload Image</label>
                <input type="file" name="image" class="form-control" onchange="previewImage(event)" required>
            </div>

            <!-- Image Preview -->
            <div class="mb-3">
                <img id="preview" class="preview-img">
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between">
                <a href="list.php" class="btn btn-secondary">⬅ Back</a>
                <button name="submit" class="btn btn-dark">Add</button>
            </div>

        </form>
    </div>

</div>

<!-- Preview Script -->
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const img = document.getElementById('preview');
        img.src = reader.result;
        img.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>

<?php
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $slug = createSlug($title);

    // IMAGE
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$image);

    // INSERT WITH SLUG
    mysqli_query($conn, "INSERT INTO bridal_looks(title, slug, image) VALUES('$title','$slug','$image')");

    header("Location: list.php");
}
?>