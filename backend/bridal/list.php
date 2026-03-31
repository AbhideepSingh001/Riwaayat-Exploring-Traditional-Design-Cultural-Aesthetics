<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar.php"); ?>
<?php include("../../db.php"); ?>

<div class="main p-4 bg-light" style="min-height:100vh; padding-top:80px;">

    <!-- Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Bridal Looks</h3>
        <a href="add.php" class="btn btn-dark">+ Add New</a>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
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

                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                        <tr>
                            <td><?= $i++ ?></td>

                            <td>
                                <img src="../uploads/<?= $row['image'] ?>"
                                    style="height:60px; border-radius:6px;">
                            </td>

                            <td><?= $row['title'] ?></td>

                            <td>
                                <span class="badge bg-secondary">
                                    <?= $row['slug'] ?>
                                </span>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>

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

<?php include("../includes/footer.php"); ?>