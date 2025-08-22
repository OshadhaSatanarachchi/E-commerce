<?php 

include('include/connect.php'); 
include('functions/common_function.php');

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ecommerce</title>
        <!--bootstrap-->
        <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
    <!-- Font Awesome CDN -->
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


<link rel="stylesheet" href="style.css">
<style>
  body
  {
    overflow-x: hidden;
  }
</style>

    </head>
    <body>
       <!--navigation-->
<?php
include("./include/navbar.php")
?>
<!--call cart-->
<?php
cart();
?>

<!--second-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <ul class="navbar-nav me auto">
            <li class="nav-item">
          <a class="nav-link" href="#">Welcome Guest</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./users_area/user_login.php">Login</a>
        </li>
        </ul>
    </nav>
    <!--third-->
    <div class="bg-light">
        <h3 class="text-center">QUETMA FASION</h3>
        <p class="text-center">qualité et de marque</p>
    </div>
    <!--fourth-->

<div class="row px-1">
 
  <div class="col-md-10">
    <div class="row">
      <!-- Product Card 1 -->

      <!--fetch-->

      <?php

      //call function
getproducts();
 getunique_categories();
 getunique_brands();
//  $ip = getIPAddress();  
// echo 'User Real IP Address - '.$ip;  
      ?>


      <!-- <div class="col-md-4 mb-2">
        <div class="card">
          <img src="./img/b1.jpg" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <p class="card-text">Some quick example text to build on the card title.</p>
 <a href="#" class="btn btn-primary">Add to cart</a>
            <a href="#" class="btn btn-primary">view more</a>
          </div>
        </div>
      </div> -->

    </div> <!-- End of inner row -->
  </div> <!-- End of col-md-10 -->

  <!-- Sidebar (2 columns) -->
  <div class="col-md-2 bg-secondary p-0">
    <!--brands-->
    <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="#" class="nav-link text-light">Delivery brands</h4></a>
      </li>

      <?php
        getbrands();
      ?>

    </ul>
    <!--category-->
    <ul class="navbar-nav me-auto text-center">
      <li class="nav-item bg-info">
        <a href="#" class="nav-link text-light">Delivery category</h4></a>
      </li>
      <?php
getcategories();

      ?>

    </ul>
  </div>
</div>


        </div>
    </div>


<!--last child-->
<!--footer-->
<?php
include("./include/footer.php")
?>
       </div>
   


<!--js-->
    <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoU9w35J5n9kE1zj92+7flG5SpkSxl81k7fakFPskvXusvM"
    crossorigin="anonymous"
  ></script>
 </body>
</html>