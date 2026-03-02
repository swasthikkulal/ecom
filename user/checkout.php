<?php
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header('location: login.php');
    exit;
}

// Calculate cart total
$user_id = $_SESSION['id'];
$subtotal = 0;
$cartItems = [];

$prQuery = $admin->ret("SELECT `product_id`, `quantity` FROM `cart` WHERE `user_id`='$user_id'");
while ($row = $prQuery->fetch(PDO::FETCH_ASSOC)) {
    $cartItems[$row['product_id']] = $row['quantity'];
}

if (!empty($cartItems)) {
    $ids = implode(',', array_keys($cartItems));
    $data = $admin->ret("SELECT * FROM `product` WHERE `p_id` IN ($ids)");
    $products = [];
    while ($item = $data->fetch(PDO::FETCH_ASSOC)) { 
        $quantity = $cartItems[$item['p_id']];
        $itemTotal = $item['p_price'] * $quantity;
        $subtotal += $itemTotal;
        $products[] = $item;
    }
} else {
    header('location: cart.php');
    exit;
}

$shipping = 50.00;
$total = $subtotal + $shipping;

// Generate unique order reference
$order_ref = "ORD" . date('YmdHis') . rand(100, 999);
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
    <title>Karma Shop</title>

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
    <style>
        .qr-code {
            max-width: 200px;
            margin: 15px auto;
            display: block;
        }
        .payment-details {
            display: none;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .ref-id {
            font-weight: bold;
            color: #ff6a00;
            font-size: 16px;
        }
        .payment-instructions {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 10px 0;
        }
        .reference-input {
            margin-top: 15px;
        }
    </style>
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
                    <h1>Checkout</h1>
                    <nav class="d-flex align-items-center">
                        <a href="index.php">Home<span class="lnr lnr-arrow-right"></span></a>
                        <a href="cart.php">Cart</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner Area -->

    <!--================Checkout Area =================-->
    <section class="checkout_area section_gap">
        <div class="container">
            <div class="billing_details">
                <div class="row">
                    <div class="col-lg-8">
                        <h3>Billing Details</h3>
                        <form class="row contact_form" action="server/place_order.php" method="post" id="checkoutForm" novalidate="novalidate">
                            <div class="col-md-6 form-group p_star">
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                                <span class="placeholder" data-placeholder="First name"></span>
                            </div>
                            <div class="col-md-6 form-group p_star">
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                                <span class="placeholder" data-placeholder="Last name"></span>
                            </div>
                            <div class="col-md-6 form-group p_star">
                                <input type="text" class="form-control" id="phone" name="phone" required>
                                <span class="placeholder" data-placeholder="Phone number"></span>
                            </div>
                            <div class="col-md-6 form-group p_star">
                                <input type="email" class="form-control" id="email" name="email" required>
                                <span class="placeholder" data-placeholder="Email Address"></span>
                            </div>
                            <div class="col-md-12 form-group p_star">
                                <input type="text" class="form-control" id="address" name="address" required>
                                <span class="placeholder" data-placeholder="Address line"></span>
                            </div>
                            <div class="col-md-6 form-group p_star">
                                <input type="text" class="form-control" id="city" name="city" required>
                                <span class="placeholder" data-placeholder="City"></span>
                            </div>
                            <div class="col-md-6 form-group p_star">
                                <input type="text" class="form-control" id="state" name="state" required>
                                <span class="placeholder" data-placeholder="State"></span>
                            </div>
                            <div class="col-md-12 form-group">
                                <input type="text" class="form-control" id="pincode" name="pincode" placeholder="Pincode" required>
                            </div>
                            <div class="col-md-12 form-group">
                                <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="Order Notes (Optional)"></textarea>
                            </div>
                            
                            <!-- Hidden fields for order data -->
                            <input type="hidden" name="subtotal" value="<?php echo $subtotal; ?>">
                            <input type="hidden" name="shipping" value="<?php echo $shipping; ?>">
                            <input type="hidden" name="total" value="<?php echo $total; ?>">
                            <input type="hidden" name="order_ref" value="<?php echo $order_ref; ?>">
                    </div>
                    <div class="col-lg-4">
                        <div class="order_box">
                            <h2>Your Order</h2>
                            <ul class="list">
                                <li><a href="#">Product <span>Total</span></a></li>
                                <?php foreach($products as $product): 
                                    $quantity = $cartItems[$product['p_id']];
                                    $itemTotal = $product['p_price'] * $quantity;
                                ?>
                                <li>
                                    <a href="#">
                                        <?php echo $product['p_name']; ?> 
                                        <span class="middle">x <?php echo $quantity; ?></span> 
                                        <span class="last">₹<?php echo number_format($itemTotal, 2); ?></span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                            <ul class="list list_2">
                                <li><a href="#">Subtotal <span>₹<?php echo number_format($subtotal, 2); ?></span></a></li>
                                <li><a href="#">Shipping <span>₹<?php echo number_format($shipping, 2); ?></span></a></li>
                                <li><a href="#">Total <span>₹<?php echo number_format($total, 2); ?></span></a></li>
                            </ul>
                            
                            <div class="payment_item">
                                <div class="radion_btn">
                                    <input type="radio" id="cash_on_delivery" name="payment_method" value="cash_on_delivery" checked>
                                    <label for="cash_on_delivery">Cash on Delivery</label>
                                    <div class="check"></div>
                                </div>
                                <p>Pay when you receive your order</p>
                            </div>
                            
                            <div class="payment_item">
                                <div class="radion_btn">
                                    <input type="radio" id="online_payment" name="payment_method" value="online_payment">
                                    <label for="online_payment">Online Payment</label>
                                    <div class="check"></div>
                                </div>
                                <p>Pay securely online via UPI</p>
                                
                                <div class="payment-details" id="online_payment_details">
                                    <div class="payment-instructions">
                                        <h6><i class="fa fa-info-circle"></i> Payment Instructions:</h6>
                                        <ol class="mb-0">
                                            <li>Scan the QR code below using any UPI app</li>
                                            <li>Enter the exact amount: <strong>₹<?php echo number_format($total, 2); ?></strong></li>
                                            <li>After payment, enter the transaction reference number below</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="text-center">
                                        <!-- QR Code for UPI Payment -->
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=merchant@karmashop&pn=Karma%20Shop&am=<?php echo $total; ?>&cu=INR" 
                                             alt="UPI QR Code" class="qr-code">
                                        <p class="mt-2">Scan QR Code to Pay</p>
                                        <p><strong>UPI ID:</strong> merchant@karmashop</p>
                                        <p><strong>Amount:</strong> ₹<?php echo number_format($total, 2); ?></p>
                                        <p><strong>Order Reference:</strong> <span class="ref-id"><?php echo $order_ref; ?></span></p>
                                    </div>
                                    
                                    <!-- Reference Number Input -->
                                    <div class="reference-input">
                                        <div class="form-group">
                                            <label for="reference_number" class="form-label">
                                                <strong>Transaction Reference Number *</strong>
                                            </label>
                                            <input type="text" class="form-control" id="reference_number" name="reference_number" 
                                                   placeholder="Enter UPI transaction reference number" 
                                                   pattern="[A-Za-z0-9]{8,20}" 
                                                   title="Enter the reference number from your payment app">
                                            <small class="form-text text-muted">
                                                This is the transaction ID/reference number from your payment app
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="creat_account">
                                <input type="checkbox" id="terms" name="terms" required>
                                <label for="terms">I've read and accept the </label>
                                <a href="#">terms & conditions*</a>
                            </div>
                            <button type="submit" class="primary-btn w-100" id="placeOrderBtn">Place Order</button>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================End Checkout Area =================-->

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
    
    <script>
    $(document).ready(function() {
        // Toggle online payment details
        $('input[name="payment_method"]').change(function() {
            if ($(this).val() === 'online_payment') {
                $('#online_payment_details').slideDown();
            } else {
                $('#online_payment_details').slideUp();
                $('#reference_number').val(''); // Clear reference number when switching to COD
            }
        });

        // Form validation
        $('#checkoutForm').submit(function(e) {
            var paymentMethod = $('input[name="payment_method"]:checked').val();
            var referenceNumber = $('#reference_number').val();
            
            // Validate online payment
            if (paymentMethod === 'online_payment') {
                if (!referenceNumber) {
                    alert('Please enter your transaction reference number');
                    $('#reference_number').focus();
                    e.preventDefault();
                    return false;
                }
                
                if (referenceNumber.length < 8) {
                    alert('Please enter a valid transaction reference number (minimum 8 characters)');
                    $('#reference_number').focus();
                    e.preventDefault();
                    return false;
                }
                
                // Show confirmation for online payment
                if (!confirm('Please ensure you have completed the UPI payment before submitting the order. Continue?')) {
                    e.preventDefault();
                    return false;
                }
            }
            
            // Validate terms and conditions
            if (!$('#terms').is(':checked')) {
                alert('Please accept the terms and conditions');
                e.preventDefault();
                return false;
            }
            
            // Change button text to indicate processing
            $('#placeOrderBtn').html('<i class="fa fa-spinner fa-spin"></i> Processing Order...');
        });
        
        // Auto-generate a sample reference number for testing (remove in production)
        $('#reference_number').on('focus', function() {
            if (!$(this).val()) {
                $(this).val('TXN' + Date.now().toString().substr(-8));
            }
        });
    });
    </script>
</body>
</html>