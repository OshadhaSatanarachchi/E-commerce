<?php 
include('../include/connect.php');
session_start();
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


    </head>
    <body>
       <!--navigation-->
       <div class="container-fluid p-0">
        <!--first-->
        <?php
include("../include/navbar.php")
?>

<!--call cart-->


<!--second-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <ul class="navbar-nav me auto">
            <li class="nav-item">
          <a class="nav-link" href="#">Welcome Guest</a>
        </li>

        <?php
if(!isset($_SESSION['username'])){
    echo "<li class='nav-item'>
          <a class='nav-link' href='user_login.php'>Login</a>
        </li>";
}else
  {   
    echo "<li class='nav-item'>
          <a class='nav-link' href='user_logout.php'>Logout</a>
        </li>";
}
        ?>
        
        </ul>
    </nav>
    <!--third-->
    <div class="bg-light">
        <h3 class="text-center">Hidden store</h3>
        <p class="text-center">fhbvhbhbvhvddbv</p>
    </div>
    <!--fourth-->

<div class="row px-1">
 
  <div class="col-md-12">
    <div class="row">
      <!-- Product Card 1 -->
   <?php
      if(!isset($_SESSION['username'])){
            include('user_login.php');
    }
    else{
        include('payment.php');
    }
    ?>
      <!--fetch-->

    </div> <!-- End of inner row -->
  </div> <!-- End of col-md-10 -->

  <!-- Sidebar (2 columns) -->

</div>


        </div>
    </div>


<!--last child-->
<!--footer-->
<?php
include("../include/footer.php")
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