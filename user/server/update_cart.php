<?php
session_start();
include "../../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])) {
    echo "error";
    exit;
}

if(isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $user_id = $_SESSION['id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    
   
    if($quantity < 1) {
        $quantity = 1;
    }
    
   
    $st = $admin->cud("UPDATE `cart` SET `quantity` = '$quantity' WHERE `user_id` = '$user_id' AND `product_id` = '$product_id'", "updated");
    
    if($st) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "error";
}
?>