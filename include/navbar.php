<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Example</title>
    <link rel="stylesheet" href="include/style.css"> <!-- Make sure style.css is in same folder -->
    <!-- Font Awesome for social icons -->
    
</head>
<body>
<div class="navbar">
    <div class="navbar-container">
        <img src="./img/bb.png" alt="Logo" class="logo">

        <ul class="nav-menu">
            <li><a href="index.php" class="active">Home</a></li>
            <!-- <li><a href="display_all.php">Products</a></li> -->
            <li><a href="./users_area/user_registration.php">Register</a></li>
            <li><a href="#">Contact</a></li>
            <li>
                <a href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <sup><?php cart_item(); ?></sup>
                </a>
            </li>
            <li><a href="#">Total: <?php total_cart_price(); ?></a></li>
        </ul>

        <form class="search-form" action="search_product.php" method="GET">
            <input type="search" placeholder="Search" name="search_data">
            <input type="submit" value="Search" name="search_data_product">
        </form>
    </div>
</div>
