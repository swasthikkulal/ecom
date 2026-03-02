<?php
include "../../config.php";
$admin = new Admin();

if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}

if(!isset($_GET['id'])) {
    header('location: orders.php');
    exit;
}

$order_id = $_GET['id'];
$order = $admin->ret("SELECT * FROM `orders` WHERE `order_id` = '$order_id'")->fetch(PDO::FETCH_ASSOC);

if(!$order) {
    header('location: orders.php');
    exit;
}

// Get order items
$items = $admin->ret("SELECT oi.*, p.p_name, p.p_image 
                     FROM `order_items` oi 
                     JOIN `product` p ON oi.product_id = p.p_id 
                     WHERE oi.order_id = '$order_id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Admin Panel</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'components/sidebar.php'; ?>
    
    <div class="content">
        <?php include 'components/navbar.php'; ?>
        
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="bg-light rounded p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4>Order Details - <?php echo $order['order_ref']; ?></h4>
                            <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
                        </div>

                        <div class="row">
                            <!-- Order Information -->
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">Order Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Order ID:</strong> #<?php echo $order['order_id']; ?></p>
                                        <p><strong>Order Reference:</strong> <?php echo $order['order_ref']; ?></p>
                                        <p><strong>Order Date:</strong> <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></p>
                                        <p><strong>Status:</strong> 
                                            <span class="badge bg-<?php 
                                                switch($order['status']) {
                                                    case 'pending': echo 'warning'; break;
                                                    case 'confirmed': echo 'info'; break;
                                                    case 'shipped': echo 'primary'; break;
                                                    case 'delivered': echo 'success'; break;
                                                    case 'cancelled': echo 'danger'; break;
                                                    default: echo 'secondary';
                                                }
                                            ?>"><?php echo ucfirst($order['status']); ?></span>
                                        </p>
                                        <p><strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Information -->
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">Customer Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Name:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
                                        <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                                        <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                                        <p><strong>Address:</strong> <?php echo $order['address']; ?></p>
                                        <p><strong>City:</strong> <?php echo $order['city']; ?></p>
                                        <p><strong>State:</strong> <?php echo $order['state']; ?></p>
                                        <p><strong>Pincode:</strong> <?php echo $order['pincode']; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Order Items</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            while($item = $items->fetch(PDO::FETCH_ASSOC)) {
                                                ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="../user/server/<?php echo $item['p_image']; ?>" width="50" height="50" class="rounded me-3">
                                                            <div>
                                                                <strong><?php echo $item['p_name']; ?></strong>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                                    <td><?php echo $item['quantity']; ?></td>
                                                    <td>₹<?php echo number_format($item['total'], 2); ?></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="row justify-content-end">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Order Summary</h5>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal:</span>
                                            <span>₹<?php echo number_format($order['subtotal'], 2); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Shipping:</span>
                                            <span>₹<?php echo number_format($order['shipping'], 2); ?></span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between mb-2">
                                            <strong>Total:</strong>
                                            <strong>₹<?php echo number_format($order['total'], 2); ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>