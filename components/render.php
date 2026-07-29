<?php
include 'dbconnect.php';
global $conn;
$sql = "SELECT * FROM `crud_img_ajax`";
$resulte = mysqli_query($conn, $sql);
if (mysqli_num_rows($resulte) > 0) {
    while ($row = mysqli_fetch_assoc($resulte)) {
?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['name'] ?></td>
            <td>
                <img src="../uploads/<?php echo $row['image'] ?>" style="width: 100px;" class="rounded-3" alt="">
            </td>
            <td><?php echo $row['price'] ?></td>
            <td><?php echo $row['quantity'] ?></td>
            <td>
                <button class="btn btn-secondary update-btn" data-id="<?php echo $row['id'] ?>" data-name="<?php echo $row['name'] ?>" data-price="<?php echo $row['price'] ?>" data-quantity="<?php echo $row['quantity'] ?>" data-image="<?php echo $row['image'] ?>">Update</button>
                <button class="btn btn-danger delete-btn" data-id="<?php echo $row['id'] ?>">Delete</button>
            </td>
        </tr>
<?php
    }
} ?>