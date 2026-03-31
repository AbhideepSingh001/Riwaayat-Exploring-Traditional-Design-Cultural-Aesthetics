<?php 
include("../../db.php");

// ID sanitize
$id = intval($_GET['id']);

// Pehle image fetch karo
$res = mysqli_query($conn, "SELECT image FROM products WHERE id=$id");
$data = mysqli_fetch_assoc($res);

if($data) {

    // Image delete karo (agar exist karti hai)
    if(!empty($data['image'])) {
        $filePath = __DIR__ . "/../uploads/" . $data['image'];

        if(file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Product delete karo
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
}

// Redirect
header("Location: list.php");
exit;
?>