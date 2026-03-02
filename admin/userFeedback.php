<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}
$admin = new Admin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Order Feedback - Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .card-shadow {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: 1px solid #e3e6f0;
            border-radius: 0.5rem;
        }
        .page-header {
            background: gray;
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 15px 15px;
        }
        .table th {
            font-weight: 600;
            color: #4e73df;
            border-bottom: 2px solid #e3e6f0;
            padding: 1rem 0.75rem;
        }
        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }
        .rating-stars {
            color: #ffc107;
            font-size: 1.1rem;
        }
        .feedback-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .badge-feedback { background: #d1ecf1; color: #0c5460; }
        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
            cursor: pointer;
        }
        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        .comments-cell {
            max-width: 300px;
            word-wrap: break-word;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            border-left: 4px solid #4e73df;
        }
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-text {
            color: #6c757d;
            font-weight: 500;
        }
        .clickable-row {
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .clickable-row:hover {
            background-color: rgba(78, 115, 223, 0.1) !important;
        }
        .order-detail-item {
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 0;
        }
        .order-detail-item:last-child {
            border-bottom: none;
        }
        .product-image-modal {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e3e6f0;
        }
    </style>
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Sidebar Start -->
        <?php include 'component/sidebar.php';?>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <?php include 'component/navbar.php';?>
            <!-- Navbar End -->

            <!-- Page Header -->
            <div class="container-fluid page-header">
                <div class="row">
                    <div class="col-12">
                        <div class="container">
                            <h1 class="display-6 mb-2">
                                <i class="fas fa-comments me-2"></i>Order Feedback
                            </h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#" class="text-white">Dashboard</a></li>
                                    <li class="breadcrumb-item active text-white-50" aria-current="page">Feedback</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="container-fluid">
                <div class="row g-4 mb-4">
                    <?php
                    // Get statistics
                    $total_feedback = $admin->ret("SELECT COUNT(*) as total FROM `order_feedback`")->fetch(PDO::FETCH_ASSOC)['total'];
                    $avg_rating = $admin->ret("SELECT AVG(rating) as avg_rating FROM `order_feedback` WHERE rating > 0")->fetch(PDO::FETCH_ASSOC)['avg_rating'];
                    $cancellation_count = $admin->ret("SELECT COUNT(*) as cancelled FROM `order_feedback` WHERE cancellation_reason IS NOT NULL AND cancellation_reason != ''")->fetch(PDO::FETCH_ASSOC)['cancelled'];
                    $today_feedback = $admin->ret("SELECT COUNT(*) as today FROM `order_feedback` WHERE DATE(created_at) = CURDATE()")->fetch(PDO::FETCH_ASSOC)['today'];
                    ?>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-comment-dots text-primary"></i>
                            <div class="stat-number"><?php echo $total_feedback; ?></div>
                            <div class="stat-text">Total Feedback</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-star text-warning"></i>
                            <div class="stat-number"><?php echo number_format($avg_rating ?? 0, 1); ?>/5</div>
                            <div class="stat-text">Average Rating</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-times-circle text-danger"></i>
                            <div class="stat-number"><?php echo $cancellation_count; ?></div>
                            <div class="stat-text">Cancellations</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-calendar-day text-success"></i>
                            <div class="stat-number"><?php echo $today_feedback; ?></div>
                            <div class="stat-text">Today's Feedback</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feedback Table -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-shadow">
                            <div class="card-header bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-0 text-primary">
                                            <i class="fas fa-list me-2"></i>Customer Feedback Records
                                        </h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="text-muted">
                                            Last updated: <?php echo date('M j, Y g:i A'); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4">Order Details</th>
                                                <th class="px-4">Customer</th>
                                                <th class="px-4">Cancellation Reason</th>
                                                <th class="px-4">Comments</th>
                                                <th class="px-4 text-center">Rating</th>
                                                <th class="px-4 text-center">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $st = $admin->ret("SELECT * FROM `order_feedback` ORDER BY created_at DESC");
                                            
                                            if ($st->rowCount() > 0) {
                                                while ($feedback = $st->fetch(PDO::FETCH_ASSOC)) {
                                                    $hasCancellation = !empty($feedback['cancellation_reason']);
                                                    $hasComments = !empty($feedback['comments']);
                                                    $hasRating = $feedback['rating'] > 0;
                                                    ?>
                                                    <tr class="clickable-row" data-order-id="<?php echo $feedback['order_id']; ?>">
                                                        <td class="px-4">
                                                            <div class="d-flex flex-column">
                                                                <span class="fw-bold text-dark">
                                                                    <i class="fas fa-shopping-cart me-1"></i>
                                                                    Order #<?php echo $feedback['order_id']; ?>
                                                                </span>
                                                                <small class="text-primary">
                                                                    <i class="fas fa-eye me-1"></i>Click to view details
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td class="px-4">
                                                            <span class="fw-medium text-dark">
                                                                <i class="fas fa-user me-1"></i>
                                                                User #<?php echo $feedback['user_id']; ?>
                                                            </span>
                                                        </td>
                                                        <td class="px-4">
                                                            <?php if ($hasCancellation): ?>
                                                                <span class="feedback-badge badge-cancelled">
                                                                    <i class="fas fa-ban me-1"></i>
                                                                    <?php echo htmlspecialchars($feedback['cancellation_reason']); ?>
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="text-muted fst-italic">No cancellation</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="px-4 comments-cell">
                                                            <?php if ($hasComments): ?>
                                                                <div class="d-flex align-items-start">
                                                                    <i class="fas fa-comment text-primary me-2 mt-1"></i>
                                                                    <span><?php echo htmlspecialchars($feedback['comments']); ?></span>
                                                                </div>
                                                            <?php else: ?>
                                                                <span class="text-muted fst-italic">No comments</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="px-4 text-center">
                                                            <?php if ($hasRating): ?>
                                                                <div class="rating-stars">
                                                                    <?php
                                                                    $rating = $feedback['rating'];
                                                                    for ($i = 1; $i <= 5; $i++) {
                                                                        if ($i <= $rating) {
                                                                            echo '<i class="fas fa-star"></i>';
                                                                        } else {
                                                                            echo '<i class="far fa-star"></i>';
                                                                        }
                                                                    }
                                                                    ?>
                                                                </div>
                                                                <small class="text-muted mt-1 d-block">
                                                                    (<?php echo $rating; ?>/5)
                                                                </small>
                                                            <?php else: ?>
                                                                <span class="text-muted fst-italic">No rating</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="px-4 text-center">
                                                            <div class="fw-medium text-dark">
                                                                <?php echo date('M j, Y', strtotime($feedback['created_at'])); ?>
                                                            </div>
                                                            <div class="small text-muted">
                                                                <?php echo date('g:i A', strtotime($feedback['created_at'])); ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                ?>
                                                <tr>
                                                    <td colspan="6" class="text-center py-5">
                                                        <div class="empty-state">
                                                            <i class="fas fa-comments"></i>
                                                            <h4>No Feedback Found</h4>
                                                            <p class="mb-0">No customer feedback has been submitted yet.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php if ($st->rowCount() > 0): ?>
                            <div class="card-footer bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Showing <?php echo $st->rowCount(); ?> feedback record<?php echo $st->rowCount() === 1 ? '' : 's'; ?>
                                        </small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <!-- Pagination can be added here if needed -->
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Start -->
            <?php include 'component/footer.php';?>
            <!-- Footer End -->
        </div>
        <!-- Content End -->

        <!-- Order Details Modal -->
        <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="orderDetailsModalLabel">
                            <i class="fas fa-shopping-cart me-2"></i>Order Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="orderDetailsContent">
                        <!-- Order details will be loaded here via AJAX -->
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <p class="mt-2">Loading order details...</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <script>
        // Initialize tooltips
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        // Order details modal functionality
        $(document).ready(function() {
            // Click event for table rows
            $('.clickable-row').click(function() {
                const orderId = $(this).data('order-id');
                loadOrderDetails(orderId);
            });

            // Function to load order details via AJAX
            function loadOrderDetails(orderId) {
                // Show loading state
                $('#orderDetailsContent').html(`
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Loading order details...</p>
                    </div>
                `);

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
                modal.show();

                // AJAX request to get order details
                $.ajax({
                    url: 'get_order_details.php',
                    type: 'POST',
                    data: { order_id: orderId },
                    success: function(response) {
                        $('#orderDetailsContent').html(response);
                    },
                    error: function() {
                        $('#orderDetailsContent').html(`
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Error loading order details. Please try again.
                            </div>
                        `);
                    }
                });
            }
        });
    </script>
</body>
</html>