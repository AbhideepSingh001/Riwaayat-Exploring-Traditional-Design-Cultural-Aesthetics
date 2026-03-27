<?php
include("../../db.php");

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM bridal_looks WHERE id=$id");

header("Location: list.php");
exit;
?>