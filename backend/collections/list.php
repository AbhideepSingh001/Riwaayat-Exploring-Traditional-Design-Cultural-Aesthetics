<?php include '../../db.php'; ?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<div class="container-fluid mt-4">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Collections</h3>
        <a href="add.php" class="btn btn-primary">
            + Add Collection
        </a>
    </div>

    <!-- CARD WRAPPER -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <!-- TABLE HEAD -->
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Price</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <!-- TABLE BODY -->
                    <tbody>

                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM collections ORDER BY id DESC");

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                                <tr>
                                    <td class="fw-semibold"><?= $row['id'] ?></td>

                                    <td>
                                        <img src="../../uploads/<?= $row['image'] ?>"
                                            class="img-thumbnail"
                                            style="width:60px; height:60px; object-fit:cover;">
                                    </td>

                                    <td class="fw-medium"><?= $row['title'] ?></td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= $row['slug'] ?>
                                        </span>
                                    </td>

                                    <td class="text-success fw-semibold">
                                        ₹<?= number_format($row['price']) ?>
                                    </td>

                                    <td class="text-center">

                                        <a href="edit.php?id=<?= $row['id'] ?>"
                                            class="btn btn-warning btn-sm me-1">
                                            Edit
                                        </a>

                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete?')">
                                            Delete
                                        </a>

                                    </td>
                                </tr>

                            <?php
                            }
                        } else {
                            ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No collections found
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>