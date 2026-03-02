<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])) {
    header('location: login.php');
    exit;
}

// Get order reference from URL
if(isset($_GET['ref'])) {
    $order_ref = $_GET['ref'];
    
    // Fetch order details
    $order_query = $admin->ret("SELECT * FROM `orders` WHERE `order_ref` = '$order_ref' AND `user_id` = '{$_SESSION['id']}'");
    $order = $order_query->fetch(PDO::FETCH_ASSOC);
    
    if(!$order) {
        header('location: index.php');
        exit;
    }
    
    // Fetch order items
    $items_query = $admin->ret("SELECT oi.*, p.p_name, p.p_image 
                               FROM `order_items` oi 
                               JOIN `product` p ON oi.product_id = p.p_id 
                               WHERE oi.order_id = '{$order['order_id']}'");
    $order_items = [];
    while($item = $items_query->fetch(PDO::FETCH_ASSOC)) {
        $order_items[] = $item;
    }
} else {
    header('location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/fav.png">
    <!-- Author Meta -->
    <meta name="author" content="CodePixar">
    <!-- Meta Description -->
    <meta name="description" content="">
    <!-- Meta Keyword -->
    <meta name="keywords" content="">
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>Order Confirmation - Karma Shop</title>

    <!--
        CSS
        ============================================= -->
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/nouislider.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>

    <!-- Start Header Area -->
    <header class="header_area sticky-header">
        <div class="main_menu">
            <?php include 'components/navbar.php'?>
        </div>
        <div class="search_input" id="search_input_box">
            <div class="container">
                <form class="d-flex justify-content-between">
                    <input type="text" class="form-control" id="search_input" placeholder="Search Here">
                    <button type="submit" class="btn"></button>
                    <span class="lnr lnr-cross" id="close_search" title="Close Search"></span>
                </form>
            </div>
        </div>
    </header>
    <!-- End Header Area -->

    <!-- Start Banner Area -->
    <section class="banner-area organic-breadcrumb">
        <div class="container">
            <div class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end">
                <div class="col-first">
                    <h1>Order Confirmation</h1>
                    <nav class="d-flex align-items-center">
                        <a href="index.php">Home<span class="lnr lnr-arrow-right"></span></a>
                        <a href="cart.php">Cart</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner Area -->

    <!--================Order Details Area =================-->
    <section class="order_details section_gap">
        <div class="container">
            <h3 class="title_confirmation">Thank you. Your order has been received.</h3>
            <div class="row order_d_inner">
                <div class="col-lg-4">
                    <div class="details_item">
                        <h4>Order Info</h4>
                        <ul class="list">
                            <li><a href="#"><span>Order number</span> : <?php echo $order['order_ref']; ?></a></li>
                            <li><a href="#"><span>Date</span> : <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></a></li>
                            <li><a href="#"><span>Total</span> : ₹<?php echo number_format($order['total'], 2); ?></a></li>
                            <li><a href="#"><span>Payment method</span> : 
                                <?php 
                                if($order['payment_method'] == 'cash_on_delivery') {
                                    echo 'Cash on Delivery';
                                } else {
                                    echo 'Online Payment (' . ucfirst($order['payment_gateway']) . ')';
                                }
                                ?>
                            </a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="details_item">
                        <h4>Billing Address</h4>
                        <ul class="list">
                            <li><a href="#"><span>Name</span> : <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></a></li>
                            <li><a href="#"><span>Address</span> : <?php echo $order['address']; ?></a></li>
                            <li><a href="#"><span>City</span> : <?php echo $order['city']; ?></a></li>
                            <li><a href="#"><span>State</span> : <?php echo $order['state']; ?></a></li>
                            <li><a href="#"><span>Pincode</span> : <?php echo $order['pincode']; ?></a></li>
                            <li><a href="#"><span>Phone</span> : <?php echo $order['phone']; ?></a></li>
                            <li><a href="#"><span>Email</span> : <?php echo $order['email']; ?></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="details_item">
                        <h4>Shipping Address</h4>
                        <ul class="list">
                            <li><a href="#"><span>Name</span> : <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></a></li>
                            <li><a href="#"><span>Address</span> : <?php echo $order['address']; ?></a></li>
                            <li><a href="#"><span>City</span> : <?php echo $order['city']; ?></a></li>
                            <li><a href="#"><span>State</span> : <?php echo $order['state']; ?></a></li>
                            <li><a href="#"><span>Pincode</span> : <?php echo $order['pincode']; ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="order_details_table">
                <h2>Order Details</h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($order_items as $item): ?>
                            <tr>
                                <td>
                                    <p><?php echo $item['p_name']; ?></p>
                                </td>
                                <td>
                                    <h5>x <?php echo $item['quantity']; ?></h5>
                                </td>
                                <td>
                                    <p>₹<?php echo number_format($item['total'], 2); ?></p>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td>
                                    <h4>Subtotal</h4>
                                </td>
                                <td>
                                    <h5></h5>
                                </td>
                                <td>
                                    <p>₹<?php echo number_format($order['subtotal'], 2); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h4>Shipping</h4>
                                </td>
                                <td>
                                    <h5></h5>
                                </td>
                                <td>
                                    <p>₹<?php echo number_format($order['shipping'], 2); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h4>Total</h4>
                                </td>
                                <td>
                                    <h5></h5>
                                </td>
                                <td>
                                    <p>₹<?php echo number_format($order['total'], 2); ?></p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="index.php" class="primary-btn">Continue Shopping</a>
                      
                     
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================End Order Details Area =================-->

    <!-- start footer Area -->
    <?php include 'components/footer.php'?>
    <!-- End footer Area -->

    <script src="js/vendor/jquery-2.2.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
    <script src="js/vendor/bootstrap.min.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/nouislider.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>