<?php include("../includes/sidebar.php"); ?>
<?php include("../../db.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Bridal Looks</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .main {
            margin-left: 240px;
            padding: 20px;
            background: #f8f9fa;
            min-height: 100vh;
        }

        img {
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="main">

    <!-- Top Bar -->
    <div class="d-flex justify-content-between mb-4">
        <h2>Bridal Looks</h2>
        <a href="add.php" class="btn btn-dark">➕ Add New</a>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>S.No</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $result = mysqli_query($conn, "SELECT * FROM bridal_looks");
                $i = 1;

                while($row = mysqli_fetch_assoc($result)){
                ?>

                <tr>
                    <td><?= $i++ ?></td>

                    <td>
                        <img src="../uploads/<?= $row['image'] ?>">
                    </td>

                    <td><?= $row['title'] ?></td>

                    <td><?= $row['slug'] ?></td>

                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>

                        <a href="delete.php?id=<?= $row['id'] ?>" 
                           onclick="return confirm('Delete this item?')" 
                           class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>