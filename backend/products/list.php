<?php include("../includes/header.php"); ?>
<?php include("../../db.php"); ?>

</style>

<div class="container mt-4" style="margin-top: 4.5rem !important;">

    <div class="d-flex justify-content-between mb-3">
        <h4>Products</h4>
        <a href="add.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Title</th>
                <th>Price</th>
                <th>Color</th>
                <th>Work</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");

            while ($row = mysqli_fetch_assoc($res)) {
            ?>
                <tr>
                    <td><?= $row['id']; ?></td>

                    <td>
                        <img src="../uploads/<?= $row['image']; ?>" width="60">
                    </td>

                    <td><?= $row['title']; ?></td>
                    <td>₹<?= $row['price']; ?></td>
                    <td><?= $row['color']; ?></td>
                    <td><?= $row['work_type']; ?></td>

                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>

    </table>
</div>