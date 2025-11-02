<?php
// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);
?>

<header class="main-header">
  <!-- Start Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light navbar-default bootsnav">
    <div class="container">
      <!-- Start Header Navigation -->
      <div class="navbar-header">
        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#navbar-menu"
          aria-controls="navbar-menu"
          aria-expanded="false"
          aria-label="Toggle navigation">
          <i class="fa fa-bars"></i>
        </button>

        <a class="navbar-brand" href="index.php">
          <img src="images/logo.png" class="logo" alt="Website Logo" loading="lazy" />
        </a>
      </div>
      <!-- End Header Navigation -->

      <!-- Start Menu Links -->
      <div class="collapse navbar-collapse" id="navbar-menu">
        <ul class="nav navbar-nav ml-auto" data-in="fadeInDown" data-out="fadeOutUp">
          <li class="nav-item <?= ($current_page == 'index.php') ? 'active' : '' ?>">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item <?= ($current_page == 'about.php') ? 'active' : '' ?>">
            <a class="nav-link" href="about.php">About Us</a>
          </li>
          <li class="dropdown <?= in_array($current_page, ['shop.php', 'shop-detail.php', 'cart.php', 'checkout.php', 'my-account.php', 'wishlist.php']) ? 'active' : '' ?>">
            <a
              href="#"
              class="nav-link dropdown-toggle arrow"
              data-toggle="dropdown"
              aria-haspopup="true"
              aria-expanded="false">
              Shop
            </a>
            <ul class="dropdown-menu">
              <li><a href="shop.php">Sidebar Shop</a></li>
              <li><a href="shop-detail.php">Shop Detail</a></li>
              <li><a href="cart.php">Cart</a></li>
              <li><a href="checkout.php">Checkout</a></li>
              <li><a href="my-account.php">My Account</a></li>
              <li><a href="wishlist.php">Wishlist</a></li>
            </ul>
          </li>
          <li class="nav-item <?= ($current_page == 'gallery.php') ? 'active' : '' ?>">
            <a class="nav-link" href="gallery.php">Gallery</a>
          </li>
          <li class="nav-item <?= ($current_page == 'contact-us.php') ? 'active' : '' ?>">
            <a class="nav-link" href="contact-us.php">Contact Us</a>
          </li>
        </ul>
      </div>
      <!-- End Menu Links -->

      <!-- Start Attribute Navigation -->
      <div class="attr-nav">
        <ul>
          <li class="search">
            <a href="#" aria-label="Search">
              <i class="fa fa-search"></i>
            </a>
          </li>
          <li class="side-menu">
            <a href="#" aria-label="View Cart">
              <i class="fa fa-shopping-bag"></i>
              <span class="badge">3</span>
              <p>My Cart</p>
            </a>
          </li>
        </ul>
      </div>
      <!-- End Attribute Navigation -->
    </div>

    <!-- Start Side Menu -->
    <div class="side">
      <a href="#" class="close-side" aria-label="Close Side Menu">
        <i class="fa fa-times"></i>
      </a>

      <ul class="cart-list">
        <li>
          <a href="#" class="photo">
            <img src="images/img-pro-01.jpg" class="cart-thumb" alt="Delica omtantur product" loading="lazy" />
          </a>
          <h6><a href="#">Delica omtantur</a></h6>
          <p>1x - <span class="price">$80.00</span></p>
        </li>
        <li>
          <a href="#" class="photo">
            <img src="images/img-pro-02.jpg" class="cart-thumb" alt="Omnes ocurreret product" loading="lazy" />
          </a>
          <h6><a href="#">Omnes ocurreret</a></h6>
          <p>1x - <span class="price">$60.00</span></p>
        </li>
        <li>
          <a href="#" class="photo">
            <img src="images/img-pro-03.jpg" class="cart-thumb" alt="Agam facilisis product" loading="lazy" />
          </a>
          <h6><a href="#">Agam facilisis</a></h6>
          <p>1x - <span class="price">$40.00</span></p>
        </li>
        <li class="total">
          <a href="cart.php" class="btn btn-default hvr-hover btn-cart">View Cart</a>
          <span class="float-right">
            <strong>Total:</strong> $180.00
          </span>
        </li>
      </ul>
    </div>
    <!-- End Side Menu -->
  </nav>
  <!-- End Navigation -->
</header>