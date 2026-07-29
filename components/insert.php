<?php
include 'dbconnect.php';
global $conn;
$name = $quantity = $price = $image = "";
if (!empty($_POST['name']) && !empty($_POST['price']) && !empty($_POST['quantity']) && !empty($_FILES['image']['name'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $path = "../uploads/" . $image_name;
    if (move_uploaded_file($image_tmp, $path)) {
        $sql = "INSERT INTO `crud_img_ajax` (name,image,price,quantity) VALUES ('$name','$image_name','$price','$quantity')";
        mysqli_query($conn, $sql);
    }
}
