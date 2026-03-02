<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}
$admin = new Admin();

$st = $admin->ret("SELECT * FROM `category`");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Category Management - Admin Dashboard</title>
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
        .action-btns .btn {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            margin: 0 2px;
        }
        .category-badge {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 500;
        }
        .description-cell {
            max-width: 300px;
            line-height: 1.4;
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            transform: translateY(-1px);
            transition: all 0.2s ease;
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
                                <i class="fas fa-tags me-2"></i>Category Management
                            </h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#" class="text-white">Dashboard</a></li>
                                    <li class="breadcrumb-item active text-white-50" aria-current="page">Categories</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-shadow">
                            <div class="card-header bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-0 text-primary">
                                            <i class="fas fa-list me-2"></i>Category List
                                        </h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="index.php" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i>Add New Category
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <?php 
                                $categoryCount = $st->rowCount();
                                if ($categoryCount > 0): 
                                ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4">ID</th>
                                                <th class="px-4">Category Name</th>
                                                <th class="px-4">Description</th>
                                                <th class="px-4 text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($category = $st->fetch(PDO::FETCH_ASSOC)){ ?>
                                                <tr>
                                                    <td class="px-4">
                                                        <span class="badge bg-light text-dark fs-6">
                                                            #<?php echo $category['u_id']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="category-badge">
                                                                <i class="fas fa-tag me-2"></i>
                                                                <?php echo htmlspecialchars($category['u_name']); ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-4 description-cell">
                                                        <p class="mb-0 text-muted">
                                                            <?php 
                                                            $description = $category['u_description'];
                                                            if (empty(trim($description))) {
                                                                echo '<span class="text-muted fst-italic">No description</span>';
                                                            } else {
                                                                echo htmlspecialchars($description);
                                                            }
                                                            ?>
                                                        </p>
                                                    </td>
                                                    <td class="px-4 text-center">
                                                        <div class="action-btns">
                                                            <a href="caregoryUpdateForm.php?id=<?php echo $category['u_id']; ?>" 
                                                               class="btn btn-sm btn-outline-primary"
                                                               data-bs-toggle="tooltip" 
                                                               title="Edit Category">
                                                                <i class="fas fa-edit"></i>
                                                                <span class="d-none d-md-inline">Edit</span>
                                                            </a>
                                                            <a href="server/deleteCategory.php?id=<?php echo $category['u_id']; ?>" 
                                                               class="btn btn-sm btn-outline-danger"
                                                               data-bs-toggle="tooltip"
                                                               title="Delete Category"
                                                               onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($category['u_name']); ?>? This action cannot be undone.')">
                                                                <i class="fas fa-trash"></i>
                                                                <span class="d-none d-md-inline">Delete</span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-tags"></i>
                                    <h4>No Categories Found</h4>
                                    <p class="mb-4">Get started by creating your first category.</p>
                                    <a href="index.php" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Create First Category
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($categoryCount > 0): ?>
                            <div class="card-footer bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Showing <?php echo $categoryCount; ?> categor<?php echo $categoryCount === 1 ? 'y' : 'ies'; ?>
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

        // Add smooth hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.transition = 'all 0.2s ease';
            });
        });
    </script>
</body>
</html>