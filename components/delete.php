<?php
include 'dbconnect.php';
global $conn;
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $select = "SELECT `image` FROM `crud_img_ajax` WHERE id=$id";
    $resulte = mysqli_query($conn, $select);
    if (mysqli_num_rows($resulte) > 0) {
        $row = mysqli_fetch_assoc($resulte);
        $old_image = $row['image'];
        $old_path = "../uploads/" . $old_image;
        if (file_exists($old_path) && !empty($old_image)) {
            unlink($old_path);
        }
        $sql="DELETE FROM `crud_img_ajax` WHERE id=$id";
        mysqli_query($conn,$sql);
    }
}
