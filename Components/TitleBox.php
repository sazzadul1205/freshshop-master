<?php
// Get current page filename
$current_page = basename($_SERVER['PHP_SELF']);

$Title = 0;

if ($current_page == "about.php") {
    $Title = 'ABOUT US';
} elseif ($current_page == "contact.php") {
    $Title = 'CONTACT US';
} elseif ($current_page == "gallery.php") {
    $Title = 'GALLERY';
} elseif ($current_page == "contact-us.php") {
    $Title = 'CONTACT US';
} elseif ($current_page == "cart.php") {
    $Title = 'CART';
} else
    $Title = 'HOME';
?>

<!-- Start Top Search -->
<div class="top-search">
    <div class="container">
        <div class="input-group">
            <span class="input-group-addon"><i class="fa fa-search"></i></span>
            <input type="text" class="form-control" placeholder="Search">
            <span class="input-group-addon close-search"><i class="fa fa-times"></i></span>
        </div>
    </div>
</div>
<!-- End Top Search -->

<!-- Start All Title Box -->
<div class="all-title-box">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2><?= $Title ?></h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active"><?= $Title ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End All Title Box -->