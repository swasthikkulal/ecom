<?php
include "../../config.php";
$admin = new Admin();

$id = $_GET['id'];

$st = $admin->cud("delete from `product` where `p_id`='$id'","deleted");
if ($st) {
        echo "<script>
            alert('Product updated successfully!');
            window.location.href='../productTable.php';
        </script>";
    } else {
        echo "Error: Could not update product.";
    }
?>