<?php

include('../include/connect.php');
include('../functions/common_function.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USER REGISTRATION</title>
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
<div class="container-fluid my-3">
    
    <h1 class="text-center">User Registration</h1>
    <div class="row d-flex align-items-center justify-content-center">
        <div class="col-lg-12 col-xl-6">
            <!-- User Registration Form -->
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-outline mb-4">
                    <label for="user_username" class="form-label">Usename</label>
                    <input type="text" id="user_username" class="form-control" autocomplete="off" placeholder="enter name" required="required" name="user_username"/>
                </div>
                <!-- Email Input -->
                <div class="form-outline mb-4">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="email" id="user_email" class="form-control" required="required" name="user_email"/>
                </div>
 <!-- image -->
                <div class="form-outline mb-4">
                    <label for="user_image" class="form-label">Image</label>
                    <input type="file" id="user_image" class="form-control" required="required" name="user_image"/>
                </div>
<!--passqord -->
                <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" class="form-control" autocomplete="off" placeholder="enter password" required="required" name="user_password"/>
                </div>

<!--con password -->
                <div class="form-outline mb-4">
                    <label for="conf_user_password" class="form-label">Confirm Password</label>
                    <input type="password" id="conf_user_password" class="form-control" autocomplete="off" placeholder="confirm password" required="required" name="conf_user_password"/>
                </div>
                <!-- Address Input -->
                   <div class="form-outline mb-4">
                    <label for="user_address" class="form-label">Address</label>
                    <input type="text" id="user_address" class="form-control" autocomplete="off" placeholder="enter Address" required="required" name="user_address"/>
                </div>
                    <!-- Contact Input -->
                   <div class="form-outline mb-4">
                    <label for="user_contact" class="form-label">contact</label>
                    <input type="text" id="user_contact" class="form-control" autocomplete="off" placeholder="enter contact" required="required" name="user_contact"/>
                </div>
                <div class="mt-4 pt-2">
                    <input type="submit" value="Register" class="bg-success py-2 px-3 border-0" name="user_register">
                    <p><font color="black">Already have an account?&nbsp</font><a href="user_login.php">Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>


<?php
if(isset($_POST['user_register'])){
    $user_username = $_POST['user_username'];
    $user_email = $_POST['user_email'];
    $user_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];
    $user_password = $_POST['user_password'];
    $conf_user_password = $_POST['conf_user_password'];
    $user_address = $_POST['user_address'];
    $user_contact = $_POST['user_contact'];
    $user_ip = getIPAddress();
    $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);



    
        $insert_query = "INSERT INTO `user_table` (username, user_email, user_image, user_password, 
        user_address, user_mobile, user_ip) VALUES ('$user_username', '$user_email', '$user_image', '$hashed_password', 
         '$user_address', '$user_contact', '$user_ip')";
        
        $sql_execute = mysqli_query($con, $insert_query);

        //selecting cart items
        $select_query = "SELECT * FROM `cart_details` WHERE ip_address='$user_ip'";
        $result = mysqli_query($con, $select_query);
        $num_rows = mysqli_num_rows($result);

    if($num_rows > 0){
        $_SESSION['username'] = $user_username;
        echo "<script>alert('You have items in your cart. Please proceed to checkout.')</script>";
        echo "<script>window.open('checkout.php', '_self')</script>";
    } else{
        echo "<script>window.open('index.php', '_self')</script>";
    }

        move_uploaded_file($user_image_tmp, "./user_images/$user_image");
        if($sql_execute){
            echo "<script>alert('Successfully Registered')</script>";
            echo "<script>window.open('user_login.php', '_self')</script>";
        }
        else{
            echo "<script>alert('Error: " . mysqli_error($con) . "')</script>";
        }
    } 

