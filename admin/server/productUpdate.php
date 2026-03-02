<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['product'];
    $category = $_POST['category'];
 
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $createdAt = $_POST['createdAt'];

    $image = '';

    if ($stock>0) {
    $isAvailable ="yes";
}else{
    $isAvailable ="no";
}

    if (!empty($_FILES['product_image']['name'])) {
        $uploadDir = 'up/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $image = $uploadDir . $_FILES['product_image']['name'];
        move_uploaded_file($_FILES['product_image']['tmp_name'], $image);
    }

    if ($image == '') {
        $st = $admin->cud("UPDATE `product` SET 
            `p_name`='$name', 
            `p_category`='$category',
            `p_isAvailable`='$isAvailable',
            `p_price`='$price',
            `p_description`='$description',
            `p_stock`='$stock',
            `p_createdAt`='$createdAt'
            WHERE `p_id`='$id'", "updated");
    } else {
        $st = $admin->cud("UPDATE `product` SET 
            `p_name`='$name', 
            `p_category`='$category',
            `p_isAvailable`='$isAvailable',
            `p_price`='$price',
            `p_description`='$description',
            `p_stock`='$stock',
            `p_createdAt`='$createdAt',
            `p_image`='$image'
            WHERE `p_id`='$id'", "updated");
    }

    if ($st) {
        echo "<script>
            alert('Product updated successfully!');
            window.location.href='../productTable.php';
        </script>";
    } else {
        echo "Error: Could not update product.";
    }
}
?>