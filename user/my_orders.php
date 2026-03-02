<?php

include "../config.php";
if(!isset($_SESSION['id'])){
    header('location: login.php');
    exit;
}
$admin = new Admin();
$user_id = $_SESSION['id'];

// Handle skip feedback request
if(isset($_GET['skip_feedback'])) {
    unset($_SESSION['cancelled_order_id']);
    unset($_SESSION['show_feedback']);
    header("Location: my_orders.php");
    exit;
}

// Cancel order if requested
if(isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    
    // Check if order belongs to user and is eligible for cancellation
    $check_order = $admin->ret("SELECT * FROM orders WHERE order_id = '$order_id' AND user_id = '$user_id' AND status = 'pending'");
    
    if($check_order->rowCount() > 0) {
        $order_data = $check_order->fetch(PDO::FETCH_ASSOC);
        
        // Update order status to cancelled
        $st = $admin->cud("UPDATE `orders` SET `status` = 'cancelled' WHERE `order_id` = '$order_id'", "updated");
        
        if($st) {
            // Store cancelled order ID in session to show feedback form
            $_SESSION['cancelled_order_id'] = $order_id;
            $_SESSION['show_feedback'] = true;
            $_SESSION['message'] = "Order cancelled successfully! Please share your feedback.";
        } else {
            $_SESSION['error'] = "Error cancelling order!";
        }
    } else {
        $_SESSION['error'] = "Order cannot be cancelled! Only pending orders can be cancelled.";
    }
    
    // Refresh the page to show updated status
    header("Location: my_orders.php");
    exit;
}

// Handle feedback submission
if(isset($_POST['submit_feedback'])) {
    $order_id = $_POST['order_id'];
    $reason = $_POST['cancellation_reason'];
    $comments = $_POST['comments'];
    $rating = $_POST['rating'] ?? 0;
    
    // Insert feedback into database
    $st = $admin->cud("INSERT INTO order_feedback (order_id, user_id, cancellation_reason, comments, rating, created_at) 
                      VALUES ('$order_id', '$user_id', '$reason', '$comments', '$rating', NOW())", "inserted");
    
    if($st) {
        $_SESSION['message'] = "Thank you for your feedback!";
        // Clear feedback session
        unset($_SESSION['cancelled_order_id']);
        unset($_SESSION['show_feedback']);
    } else {
        $_SESSION['error'] = "Error submitting feedback!";
    }
    
    header("Location: my_orders.php");
    exit;
}

// Get messages from session
$message = $_SESSION['message'] ?? '';
$error = $_SESSION['error'] ?? '';
$show_feedback = $_SESSION['show_feedback'] ?? false;
$cancelled_order_id = $_SESSION['cancelled_order_id'] ?? null;

// Clear session messages
unset($_SESSION['message']);
unset($_SESSION['error']);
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
	<title>My Orders - Karma Shop</title>
	<!--
		CSS
		============================================= -->
	<link rel="stylesheet" href="css/linearicons.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/themify-icons.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/owl.carousel.css">
	<link rel="stylesheet" href="css/nice-select.css">
	<link rel="stylesheet" href="css/nouislider.min.css">
	<link rel="stylesheet" href="css/ion.rangeSlider.css" />
	<link rel="stylesheet" href="css/ion.rangeSlider.skinFlat.css" />
	<link rel="stylesheet" href="css/magnific-popup.css">
	<link rel="stylesheet" href="css/main.css">
    <style>
        .order-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .order-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        .order-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
        }
        .order-body {
            padding: 20px;
        }
        .product-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f1f1;
        }
        .product-item:last-child {
            border-bottom: none;
        }
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #c3e6cb; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .order-actions {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
        }
        .empty-orders {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-orders i {
            font-size: 60px;
            color: #ddd;
            margin-bottom: 20px;
        }
        .cancel-btn {
            background: linear-gradient(45deg, #dc3545, #c82333);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .cancel-btn:hover {
            background: linear-gradient(45deg, #c82333, #bd2130);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }
        .order-total {
            font-size: 1.2em;
            font-weight: 700;
            color: #2c3e50;
        }
        .order-details {
            color: #6c757d;
            font-size: 0.9em;
        }
        /* Custom alert modal */
        .custom-alert {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        .alert-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }
        .alert-buttons {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .alert-buttons button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-confirm {
            background: #dc3545;
            color: white;
        }
        .btn-confirm:hover {
            background: #c82333;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        .btn-cancel:hover {
            background: #5a6268;
        }
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        /* Feedback Modal */
        .feedback-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }
        .feedback-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }
        .feedback-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .feedback-header h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .feedback-header p {
            color: #6c757d;
            font-size: 0.9em;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        .rating-stars {
            display: flex;
            gap: 5px;
            margin-bottom: 10px;
        }
        .rating-star {
            font-size: 24px;
            color: #ddd;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        .rating-star:hover,
        .rating-star.active {
            color: #ffc107;
        }
        .feedback-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }
        .btn-submit {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background: linear-gradient(45deg, #218838, #1e9e8a);
            transform: translateY(-2px);
        }
        .btn-skip {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-skip:hover {
            background: #5a6268;
        }
        .required {
            color: #dc3545;
        }
    </style>
</head>
<body>
	<!-- Start Header Area -->
	<header class="header_area sticky-header">
		<div class="main_menu">
			<?php include 'components/navbar.php'?>
		</div>
	</header>
	<!-- End Header Area -->

	<!-- Start Banner Area -->
	<section class="banner-area organic-breadcrumb">
		<div class="container">
			<div class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end">
				<div class="col-first">
					<h1>My Orders</h1>
					<nav class="d-flex align-items-center">
						<a href="index.php">Home<span class="lnr lnr-arrow-right"></span></a>
						<a href="my_orders.php">My Orders</a>
					</nav>
				</div>
			</div>
		</div>
	</section>
	<!-- End Banner Area -->

	<!-- Start My Orders Area -->
	<section class="cart_area">
		<div class="container">
			<div class="cart_inner">
				<div class="row">
					<div class="col-lg-12">
						<?php if(!empty($message)): ?>
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								<i class="fa fa-check me-2"></i><?php echo $message; ?>
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
						<?php endif; ?>
						
						<?php if(!empty($error)): ?>
							<div class="alert alert-danger alert-dismissible fade show" role="alert">
								<i class="fa fa-exclamation-circle me-2"></i><?php echo $error; ?>
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
						<?php endif; ?>

						<div class="d-flex justify-content-between align-items-center mb-4">
							<h3>My Order History</h3>
							<span class="badge badge-primary">Total Orders: 
								<?php 
								$total_user_orders = $admin->ret("SELECT COUNT(*) as total FROM orders WHERE user_id = '$user_id'")->fetch(PDO::FETCH_ASSOC)['total'];
								echo $total_user_orders;
								?>
							</span>
						</div>

						<?php
						try {
							// Get all orders for this user
							$orders = $admin->ret("SELECT * FROM `orders` WHERE `user_id` = '$user_id' ORDER BY `created_at` DESC");
							
							if($orders->rowCount() > 0) {
								while($order = $orders->fetch(PDO::FETCH_ASSOC)) {
									?>
									<div class="order-card" id="order-<?php echo $order['order_id']; ?>">
										<div class="order-header">
											<div class="row align-items-center">
												<div class="col-md-6">
													<h5 class="mb-0">
														Order #<?php echo $order['order_id']; ?>
														<small class="text-muted ml-2"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></small>
													</h5>
													<small class="text-muted">Ref: <?php echo $order['order_ref']; ?></small>
													<?php if(!empty($order['reference_number'])): ?>
														<br><small class="text-muted">Payment Ref: <?php echo $order['reference_number']; ?></small>
													<?php endif; ?>
												</div>
												<div class="col-md-6 text-right">
													<span class="status-badge status-<?php echo $order['status']; ?>">
														<?php echo ucfirst($order['status']); ?>
													</span>
													<div class="mt-1">
														<small class="text-muted">
															Payment: 
															<?php if($order['payment_method'] == 'cash_on_delivery'): ?>
																<span class="text-warning">Cash on Delivery</span>
															<?php else: ?>
																<span class="text-success">Online Payment</span>
															<?php endif; ?>
														</small>
													</div>
												</div>
											</div>
										</div>
										
										<div class="order-body">
											<?php
											// Get order items with product details
											$items_result = $admin->ret("
												SELECT oi.*, p.p_name as product_name, p.p_image as product_image 
												FROM order_items oi 
												LEFT JOIN product p ON oi.product_id = p.p_id 
												WHERE oi.order_id = '{$order['order_id']}'
											");
											
											if($items_result->rowCount() > 0) {
												while($item = $items_result->fetch(PDO::FETCH_ASSOC)) {
													?>
													<div class="product-item">
														<img class="product-image" src="../admin/server/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
														<div class="flex-grow-1">
															<h6 class="mb-1"><?php echo htmlspecialchars($item['product_name']); ?></h6>
															<div class="text-muted small mb-1">
																Quantity: <?php echo $item['quantity']; ?> × $<?php echo number_format($item['price'], 2); ?>
																<?php if(!empty($item['size'])): ?>
																	| Size: <?php echo htmlspecialchars($item['size']); ?>
																<?php endif; ?>
																<?php if(!empty($item['color'])): ?>
																	| Color: <?php echo htmlspecialchars($item['color']); ?>
																<?php endif; ?>
															</div>
															<div class="fw-bold text-primary">
																Item Total: $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
															</div>
														</div>
													</div>
													<?php
												}
											}
											?>
											
											<div class="order-actions">
												<div class="row align-items-center">
													<div class="col-md-6">
														<div class="order-total">
															Order Total: $<?php echo number_format($order['total'], 2); ?>
														</div>
														<div class="order-details">
															Items: $<?php echo number_format($order['subtotal'], 2); ?> 
															| Shipping: $<?php echo number_format($order['shipping'], 2); ?>
														</div>
													</div>
													<div class="col-md-6 text-right">
														<?php if($order['status'] == 'pending'): ?>
															<form method="post" class="d-inline cancel-form" id="cancelForm<?php echo $order['order_id']; ?>">
																<input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
																<input type="hidden" name="cancel_order" value="1">
																<button type="button" class="cancel-btn" 
																        onclick="showCancelAlert(<?php echo $order['order_id']; ?>, '<?php echo $order['payment_method']; ?>')">
																	<i class="fa fa-times"></i> Cancel Order
																</button>
															</form>
														<?php elseif($order['status'] == 'cancelled'): ?>
															<span class="text-danger"><i class="fa fa-times-circle"></i> Order Cancelled</span>
														<?php elseif($order['status'] == 'delivered'): ?>
															<button class="btn btn-success btn-sm">
																<i class="fa fa-check"></i> Delivered
															</button>
														<?php endif; ?>
													</div>
												</div>
											</div>
										</div>
									</div>
									<?php
								}
							} else {
								?>
								<div class="empty-orders">
									<i class="fa fa-shopping-bag"></i>
									<h3>No Orders Found</h3>
									<p class="text-muted">You haven't placed any orders yet.</p>
									<a href="index.php" class="primary-btn">Start Shopping</a>
								</div>
								<?php
							}
						} catch (Exception $e) {
							echo '<div class="alert alert-danger">Error loading orders: ' . htmlspecialchars($e->getMessage()) . '</div>';
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End My Orders Area -->

	<!-- Cancel Confirmation Modal -->
	<div class="custom-alert" id="cancelAlert">
		<div class="alert-content">
			<i class="fa fa-exclamation-triangle fa-3x text-warning mb-3"></i>
			<h4>Cancel Order</h4>
			<p id="alertMessage">Are you sure you want to cancel this order?</p>
			<div class="alert-buttons">
				<button type="button" class="btn-confirm" id="confirmCancel">Yes, Cancel Order</button>
				<button type="button" class="btn-cancel" onclick="hideCancelAlert()">No, Keep Order</button>
			</div>
		</div>
	</div>

	<!-- Feedback Modal -->
	<div class="feedback-modal" id="feedbackModal" style="<?php echo $show_feedback ? 'display: flex;' : 'display: none;'; ?>">
		<div class="feedback-content">
			<div class="feedback-header">
				<i class="fa fa-comment-dots fa-3x text-primary mb-3"></i>
				<h3>Help Us Improve</h3>
				<p>We're sorry to see you cancel your order. Your feedback helps us serve you better.</p>
			</div>
			
			<form method="post" id="feedbackForm">
				<input type="hidden" name="order_id" value="<?php echo $cancelled_order_id; ?>">
				<input type="hidden" name="submit_feedback" value="1">
				
				<div class="form-group">
					<label for="cancellation_reason">Why did you cancel this order? <span class="required">*</span></label>
					<select name="cancellation_reason" id="cancellation_reason" class="form-control" required>
						<option value="">Select a reason</option>
						<option value="found_better_price">Found better price elsewhere</option>
						<option value="changed_mind">Changed my mind</option>
						<option value="shipping_time">Shipping time too long</option>
						<option value="product_concerns">Had concerns about the product</option>
						<option value="payment_issues">Payment issues</option>
						<option value="technical_issues">Website/technical issues</option>
						<option value="other">Other reason</option>
					</select>
				</div>
				
				<div class="form-group">
					<label for="comments">Additional comments (optional)</label>
					<textarea name="comments" id="comments" class="form-control" placeholder="Please share any additional feedback..."></textarea>
				</div>
				
				<div class="form-group">
					<label>How would you rate your overall experience? (optional)</label>
					<div class="rating-stars" id="ratingStars">
						<span class="rating-star" data-rating="1">★</span>
						<span class="rating-star" data-rating="2">★</span>
						<span class="rating-star" data-rating="3">★</span>
						<span class="rating-star" data-rating="4">★</span>
						<span class="rating-star" data-rating="5">★</span>
					</div>
					<input type="hidden" name="rating" id="rating" value="0">
					<small class="text-muted">1 star = Poor, 5 stars = Excellent</small>
				</div>
				
				<div class="feedback-buttons">
					<button type="button" class="btn-skip" onclick="skipFeedback()">Skip Feedback</button>
					<button type="submit" class="btn-submit">Submit Feedback</button>
				</div>
			</form>
		</div>
	</div>

	<!-- start footer Area -->
	<?php include 'components/footer.php'?>
	<!-- End footer Area -->

	<script src="js/vendor/jquery-2.2.4.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4"
	 crossorigin="anonymous"></script>
	<script src="js/vendor/bootstrap.min.js"></script>
	<script src="js/jquery.ajaxchimp.min.js"></script>
	<script src="js/jquery.nice-select.min.js"></script>
	<script src="js/jquery.sticky.js"></script>
	<script src="js/nouislider.min.js"></script>
	<script src="js/countdown.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/main.js"></script>

	<script>
		let currentOrderId = null;
		let currentForm = null;
		let currentRating = 0;

		function showCancelAlert(orderId, paymentMethod) {
			currentOrderId = orderId;
			currentForm = document.getElementById('cancelForm' + orderId);
			
			let message = "Are you sure you want to cancel this order?";
			if (paymentMethod === 'cash_on_delivery') {
				message += " This is a Cash on Delivery order.";
			} else {
				message += " This is an Online Payment order. If payment was made, refund will be processed according to our policy.";
			}
			
			document.getElementById('alertMessage').textContent = message;
			document.getElementById('cancelAlert').style.display = 'flex';
		}

		function hideCancelAlert() {
			document.getElementById('cancelAlert').style.display = 'none';
			currentOrderId = null;
			currentForm = null;
		}

		function submitCancelForm() {
			if (currentForm) {
				// Add loading state
				const cancelBtn = currentForm.querySelector('.cancel-btn');
				const orderCard = document.getElementById('order-' + currentOrderId);
				
				if (cancelBtn && orderCard) {
					cancelBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Cancelling...';
					cancelBtn.disabled = true;
					orderCard.classList.add('loading');
				}
				
				// Submit the form
				currentForm.submit();
			}
		}

		// Rating stars functionality
		function setupRatingStars() {
			const stars = document.querySelectorAll('.rating-star');
			const ratingInput = document.getElementById('rating');
			
			stars.forEach(star => {
				star.addEventListener('click', function() {
					const rating = parseInt(this.getAttribute('data-rating'));
					currentRating = rating;
					ratingInput.value = rating;
					
					// Update star colors
					stars.forEach(s => {
						const starRating = parseInt(s.getAttribute('data-rating'));
						if (starRating <= rating) {
							s.classList.add('active');
						} else {
							s.classList.remove('active');
						}
					});
				});
				
				star.addEventListener('mouseover', function() {
					const rating = parseInt(this.getAttribute('data-rating'));
					stars.forEach(s => {
						const starRating = parseInt(s.getAttribute('data-rating'));
						if (starRating <= rating) {
							s.style.color = '#ffc107';
						} else {
							s.style.color = '#ddd';
						}
					});
				});
				
				star.addEventListener('mouseout', function() {
					stars.forEach(s => {
						const starRating = parseInt(s.getAttribute('data-rating'));
						if (starRating <= currentRating) {
							s.style.color = '#ffc107';
						} else {
							s.style.color = '#ddd';
						}
					});
				});
			});
		}

		function skipFeedback() {
			// Clear the session and hide the modal
			window.location.href = 'my_orders.php?skip_feedback=1';
		}

		// Initialize when page loads
		document.addEventListener('DOMContentLoaded', function() {
			setupRatingStars();
			
			// Show feedback modal if needed
			<?php if($show_feedback): ?>
			document.getElementById('feedbackModal').style.display = 'flex';
			<?php endif; ?>
			
			// Close feedback modal when clicking outside
			document.getElementById('feedbackModal').addEventListener('click', function(e) {
				if (e.target === this) {
					skipFeedback();
				}
			});
		});

		document.getElementById('confirmCancel').addEventListener('click', submitCancelForm);

		// Close alert when clicking outside
		document.getElementById('cancelAlert').addEventListener('click', function(e) {
			if (e.target === this) {
				hideCancelAlert();
			}
		});

		// Close alert with ESC key
		document.addEventListener('keydown', function(e) {
			if (e.key === 'Escape') {
				hideCancelAlert();
				skipFeedback();
			}
		});
	</script>
</body>
</html>