<?php
include "../../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header('../login.php');
}

if (isset($_POST['submit'])) {
   $p_id=$_POST['pid'];
   $u_id=$_SESSION['id'];
   $quantity = $_POST['qty'];

   $st= $admin->cud("insert into `cart`(`product_id`, `quantity`, `user_id`) values('$p_id','$quantity', '$u_id')", "success");

   if ($st) {
   echo "<script>
   window.location.href = '../cart.php';
   </script>";
   }else{
    echo "<script>
    alert('failed to add');
    </script>";
   }
}