<header class="header_area sticky-header">
  <div class="main_menu">
    <nav class="navbar navbar-expand-lg navbar-light main_box">
      <div class="container">
        <!-- Brand and toggle get grouped for better mobile display -->
        <a class="navbar-brand logo_h" href="index.php">
          <img src="img/logo.png" alt="">
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse"
          data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
          aria-expanded="false" aria-label="Toggle navigation">
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
          <ul class="nav navbar-nav menu_nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>

            <li class="nav-item submenu dropdown ">
              <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button"
                aria-haspopup="true" aria-expanded="false">Shop</a>
              <ul class="dropdown-menu">
                <li class="nav-item"><a class="nav-link" href="category.php">Shop Category</a></li>
               
                <li class="nav-item"><a class="nav-link" href="cart.php">Shopping Cart</a></li>
              </ul>
            </li>

            <li class="nav-item submenu dropdown ">
              <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button"
                aria-haspopup="true" aria-expanded="false">Pages</a>
              <ul class="dropdown-menu">
                <?php if (isset($_SESSION['id'])): ?>
                  <!-- ✅ If user is logged in -->
                  <li class="nav-item"><a class="nav-link" href="my_orders.php">My Orders</a></li>
                  <li class="nav-item"><a class="nav-link" href="server/logout.php">Logout</a></li>
                <?php else: ?>
                  <!-- ✅ If user is NOT logged in -->
                  <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                  <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <?php endif; ?>
              </ul>
            </li>

            <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
</header>
