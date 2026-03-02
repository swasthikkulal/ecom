<?php
include "../../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])) {
    header('location: ../login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['id'];
    
    // Get form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $notes = $_POST['notes'] ?? '';
    
    $subtotal = $_POST['subtotal'];
    $shipping = $_POST['shipping'];
    $total = $_POST['total'];
    $payment_method = $_POST['payment_method'];
    $payment_gateway = 'upi'; // Since we're only using UPI now
    
    // Handle reference number for online payments
    $reference_number = '';
    if($payment_method == 'online_payment') {
        $reference_number = $_POST['reference_number'] ?? '';
        
        // Validate reference number for online payments
        if(empty($reference_number)) {
            echo "<script>
                alert('Transaction reference number is required for online payment');
                window.location.href = '../checkout.php';
            </script>";
            exit;
        }
    }
    
    // Generate UNIQUE order reference
    $order_ref = "ORD" . date('YmdHis') . rand(100, 999);
    
    // Start transaction
    try {
        // 1. Insert into orders table
        $order_stmt = $admin->cud("INSERT INTO `orders` 
            (`user_id`, `order_ref`, `first_name`, `last_name`, `phone`, `email`, `address`, `city`, `state`, `pincode`, `notes`, `subtotal`, `shipping`, `total`, `payment_method`, `payment_gateway`, `reference_number`, `status`) 
            VALUES 
            ('$user_id', '$order_ref', '$first_name', '$last_name', '$phone', '$email', '$address', '$city', '$state', '$pincode', '$notes', '$subtotal', '$shipping', '$total', '$payment_method', '$payment_gateway', '$reference_number', 'pending')", "inserted");
        
        // Get the last insert ID
        $order_id = $admin->ret("SELECT LAST_INSERT_ID() as last_id")->fetch(PDO::FETCH_ASSOC)['last_id'];
        
        // 2. Get cart items and insert into order_items
        $cart_query = $admin->ret("SELECT c.product_id, c.quantity, p.p_price, p.p_name 
                                  FROM cart c 
                                  JOIN product p ON c.product_id = p.p_id 
                                  WHERE c.user_id = '$user_id'");
        
        while($cart_item = $cart_query->fetch(PDO::FETCH_ASSOC)) {
            $product_id = $cart_item['product_id'];
            $quantity = $cart_item['quantity'];
            $price = $cart_item['p_price'];
            $item_total = $price * $quantity;
            
            $admin->cud("INSERT INTO `order_items` 
                        (`order_id`, `product_id`, `quantity`, `price`, `total`) 
                        VALUES 
                        ('$order_id', '$product_id', '$quantity', '$price', '$item_total')", "inserted");
            
            // NO STOCK DECREASE HERE - Stock will be decreased when admin changes status
        }
        
        // 3. Clear user's cart
        $admin->cud("DELETE FROM `cart` WHERE `user_id` = '$user_id'", "deleted");
        
        // 4. Redirect to success page
        echo "<script>
            alert('Order placed successfully! Your order reference is: $order_ref');
            window.location.href = '../confirmation.php?ref=$order_ref';
        </script>";
        
    } catch (Exception $e) {
        echo "<script>
            alert('Error placing order: " . addslashes($e->getMessage()) . "');
            window.location.href = '../checkout.php';
        </script>";
    }
} else {
    header('location: ../checkout.php');
}
?>