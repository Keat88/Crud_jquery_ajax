<?php
include 'dbconnect.php';
global $conn;
if (isset($_POST['id'])) {
    
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $sql = "SELECT `image` FROM `crud_img_ajax` WHERE id=$id";
    $resulte = mysqli_query($conn, $sql);
    if (mysqli_num_rows($resulte) > 0) {
        $row = mysqli_fetch_assoc($resulte);
        $old_image = $row['image'];
        $old_path = '../uploads/' . $old_image;
        if (!empty($_FILES['image']['name'])) {
            $new_name_img = $_FILES['image']['name'];
            $new_tmp = $_FILES['image']['tmp_name'];
            $new_path = "../uploads/" . $new_name_img;
            if (file_exists($old_path) && !empty($old_image)) {
                unlink($old_path);
            }
            move_uploaded_file($new_tmp, $new_path);
            $update="UPDATE `crud_img_ajax` SET name='$name',image='$new_name_img',price='$price',quantity='$quantity' WHERE id='$id'";
            mysqli_query($conn,$update);
        }
        else{
            $update="UPDATE `crud_img_ajax` SET name='$name',price='$price',quantity='$quantity' WHERE id='$id'";
            mysqli_query($conn,$update);
        }
    }

}
