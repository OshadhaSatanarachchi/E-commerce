<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark gradient-bg py-3 shadow">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="../img/bb.png" alt="Logo" class="logo me-2">
            Admin Panel
        </a>
        <div>
            <span class="text-light">Welcome, Guest</span>
        </div>
    </div>
</nav>

<!-- Page Header -->
<header class="bg-light py-2 border-bottom shadow-sm">
    <h3 class="text-center m-0 text-primary">Manage Details</h3>
</header>

<!-- Main Content -->
<div class="container-fluid">
    <div class="row flex-nowrap">

        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 gradient-bg p-3 text-center">
            <div class="admin-profile mb-4">
                <img src="../img/b1.jpg" alt="Admin" class="admin_image rounded-circle border border-light">
                <p class="text-light mt-2 fw-bold">Admin Name</p>
            </div>
            <div class="d-grid gap-2">
                <a href="insert_product.php" class="btn btn-custom"><i class="fa fa-plus"></i> Insert Products</a>
                <a href="#" class="btn btn-custom"><i class="fa fa-eye"></i> View Products</a>
                <a href="index.php?insert_categories" class="btn btn-custom"><i class="fa fa-plus"></i> Insert Categories</a>
                <a href="#" class="btn btn-custom"><i class="fa fa-eye"></i> View Categories</a>
                <a href="index.php?insert_brands" class="btn btn-custom"><i class="fa fa-plus"></i> Insert Brands</a>
                <a href="#" class="btn btn-custom"><i class="fa fa-eye"></i> View Brands</a>
                <a href="#" class="btn btn-custom"><i class="fa fa-shopping-cart"></i> All Orders</a>
                <a href="#" class="btn btn-custom"><i class="fa fa-credit-card"></i> All Payments</a>
                <a href="#" class="btn btn-custom"><i class="fa fa-users"></i> List Users</a>
                <a href="#" class="btn btn-danger mt-2"><i class="fa fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <!-- Dynamic Content Area -->
        <main class="col-md-9 col-lg-10 p-4">
            <?php
            if (isset($_GET['insert_categories'])) {
                include('insert_categories.php');
            }
            if (isset($_GET['insert_brands'])) {
                include('insert_brands.php');
            }
            ?>
        </main>
    </div>
</div>

<!-- Footer -->
<footer class="footer gradient-bg text-center py-3 mt-auto">
    <p class="m-0 text-light">All rights reserved © <?= date("Y"); ?></p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
