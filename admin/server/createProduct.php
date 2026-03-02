<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['submit'])) {
    $name = $_POST['product'];
    $category = $_POST['category'];
    
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $createdAt = $_POST['createdAt'];

    // Image upload
    $image = 'uploads/' . $_FILES['product_image']['name'];
    move_uploaded_file($_FILES['product_image']['tmp_name'], $image);
if ($stock>0) {
    $isAvailable ="yes";
}else{
    $isAvailable ="no";
}

    $st = $admin->cud("
        INSERT INTO `product`
        (`p_name`, `p_category`, `p_isAvailable`, `p_price`, `p_description`, `p_stock`, `p_createdAt`, `p_image`)
        VALUES
        ('$name', '$category', '$isAvailable', '$price', '$description', '$stock', '$createdAt', '$image')
    ", "Product Added");

  
    if ($st) {
        echo "<script>
            alert('Product added successfully!');
            window.location.href = '../productTable.php';
        </script>";
    } else {
        echo "<script>alert('Error while adding product!');</script>";
    }
}
?>
