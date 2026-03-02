<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $id = $_POST['id'];

    $st = $admin->cud("UPDATE `category` SET `u_name`='$name', `u_description`='$description' WHERE `u_id`= '$id'", "updated");

    if($st){
        echo "<script>
        alert('Category updated successfully!');
        window.location.href = '../categoryTable.php';
        </script>";
    } else {
        echo "<script>
        alert('Failed to update category!');
        window.location.href = '../categoryTable.php';
        </script>";
    }
}
?>