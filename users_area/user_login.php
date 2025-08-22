<?php
include('../functions/common_function.php');
include('../include/connect.php');
@session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USER LOGIN</title>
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
<style>
body {
    overflow-x: hidden;
}</style>
<body>
<div class="container-fluid my-3">
    <h1 class="text-center">User Login</h1>
    <div class="row d-flex align-items-center justify-content-center mt-5">
        <div class="col-lg-12 col-xl-6">
            <!-- User login Form -->
            <form action="" method="post">
                <div class="form-outline mb-4">
                    <label for="user_username" class="form-label">Username</label>
                    <input type="text" id="user_username" class="form-control" autocomplete="off" placeholder="enter name" required="required" name="user_username"/>
                </div>

<!--passqord -->
                <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" class="form-control" autocomplete="off" placeholder="enter password" required="required" name="user_password"/>
                </div>


                <div class="mt-4 pt-2">
                    <input type="submit" value="Login" class="bg-success py-2 px-3 border-0" name="user_login">
                    <p><font color="black">Don't have an account?&nbsp</font><a href="user_registration.php">Register</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php
if (isset($_POST['user_login'])) {
    $user_username = $_POST['user_username'];
    $user_password = $_POST['user_password'];

    // Check if username exists
    $select_query = "SELECT * FROM `user_table` WHERE username='$user_username'";
    $result_select = mysqli_query($con, $select_query);
    $num_rows = mysqli_num_rows($result_select);
    $row_data = mysqli_fetch_assoc($result_select);

    $user_ip = getIPAddress();

    // Get cart item count
    $select_query_cart = "SELECT * FROM `cart_details` WHERE ip_address='$user_ip'";
    $select_cart = mysqli_query($con, $select_query_cart);
    $num_rows_cart = mysqli_num_rows($select_cart);

    if ($num_rows > 0) {
        // Verify password
        if (password_verify($user_password, $row_data['user_password'])) {
            if ($num_rows == 1 && $num_rows_cart == 0) {
                $_SESSION['username'] = $user_username;
                echo "<script>alert('Login successful!')</script>";
                echo "<script>window.open('profile.php','_self')</script>";
            } else {
                $_SESSION['username'] = $user_username;
                echo "<script>alert('Login successful! Redirecting to payment...')</script>";
                echo "<script>window.open('payment.php','_self')</script>";
            }
        } else {
            echo "<script>alert('Incorrect password, please try again.')</script>";
        }
    } else {
        echo "<script>alert('Username does not exist, please try again.')</script>";
    }
}
?>