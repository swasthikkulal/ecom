<?php

include "../../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])) {
    echo "error";
    exit;
}

if(isset($_POST['product_id'])) {
    $user_id = $_SESSION['id'];
    $product_id = $_POST['product_id'];
    
    // Delete item from cart
    $st = $admin->cud("DELETE FROM `cart` WHERE `user_id` = '$user_id' AND `product_id` = '$product_id'", "deleted");
    
    if($st) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "error";
}
?>