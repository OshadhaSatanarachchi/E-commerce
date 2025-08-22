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
        <title>Ecommerce cart</title>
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
.cart_img{
    width: 80px;
    height: 80px;
    object-fit :contain;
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
    <!--fourth table-->
<div class="container">
    <div class="row">
        <form action="" method="post">
        <table class="table table-bordered text-center">
            
                <!--php dynamic-->
                <?php
 global $con;
         $ip = getIPAddress();
         $total=0;
         $cart_query="select * from cart_details where ip_address='$ip'";
         $result=mysqli_query($con,$cart_query);
         $result_count=mysqli_num_rows( $result);
         if($result_count>0){
                echo "<thead>
                <tr>
                    <th>product title</th>
                    <th>image</th>
                    <th>quantity</th>
                    <th>total</th>
                    <th>remove</th>
                    <th colspan='2'>operations</th>
                </tr>
            </thead>
            <tbody>";

         while($row=mysqli_fetch_array($result))
         {
            $product_id=$row['product_id'];
            $select_products="select * from products where product_id='$product_id'";
             $result_products=mysqli_query($con,$select_products);
             while($row_product_price=mysqli_fetch_array($result_products))
             {
                $product_price=array($row_product_price['product_price']);
                $price_table=$row_product_price['product_price'];
                $product_title=$row_product_price['product_titile'];
                $product_image1=$row_product_price['product_image1'];
                $product_values=array_sum($product_price);
                $total+=$product_values;
             

?>
                <tr>
                    <td><?php echo $product_title  ?></td>
                <td><img src="../img/<?php echo $product_image1  ?>" alt="" class="cart_img" ></td>
                <td><input type="text" name="qty" id="" class="form-input w-50"></td>
                <?php
                 $ip = getIPAddress();
                 if(isset($_POST['update_cart']))
                 {
                    $quantity=$_POST['qty'];
                    $update_cart="update cart_details set quantity=$quantity where ip_address='$ip'";
                    $result_products_qty=mysqli_query($con,$update_cart);
                    $total=$total*$quantity;
                 }

                ?>
                <td><?php echo $price_table  ?></td>
                <td><input type="checkbox" name="removeitem[]" value="<?php echo $product_id?>" ></td>
                <td>
                    <!-- <button class="bg-secondary p-3 py-2 border-0 text-light">update</button> -->
                     <input type="submit" value="update cart" 
                     class="bg-secondary p-3 py-2 border-0 text-light" name="update cart">


                    <!-- <button class="bg-secondary p-3 py-2 border-0 text-light">remove</button> -->
                      <input type="submit" value="remove cart" 
                     class="bg-secondary p-3 py-2 border-0 text-light" name="remove cart">
                </td>
            </tr>

            <?php  }}} 
            
            else {
                echo "<h2 class='text-center'>cart is empty</h2>";
            }
            
            
            ?>
            </tbody>
        </table>
        <!--sub total-->
        <div class="d-flex mb-3">
            <?php
  $ip = getIPAddress();
         
         $cart_query="select * from cart_details where ip_address='$ip'";
         $result=mysqli_query($con,$cart_query);
         $result_count=mysqli_num_rows( $result);
         if($result_count>0){
echo "<h4 class='px-4'>sub total :<strong class='text-info'> $total </strong></h4>
           <input type='submit' value='continue shopping' class='bg-secondary p-3 py-2 border-0 text-light' name='continue shopping'>
             <button class='bg-secondary p-3 py-2 border-0 text-light'><a href='./users_area/checkout.php'class='text-light'>checkout</button>";

         }
else{
    echo" <input type='submit' value='continue shopping' class='bg-secondary p-3 py-2 border-1 text-light' name='continue_shopping'>";
}
if(isset($_POST['continue_shopping']))
{
    echo "<script>window.open('index.php','_self')</script>";
}

?>
            
        </div>
    </div>
</div>
</form>
<!--remove item-->

<?php
function remove_cart_item(){
 global $con;
 if(isset($_POST['remove_cart']))
 {
foreach($_POST['removeitem'] as $remove_id){
echo $remove_id;
$delete_query="delete from cart_details where product_id=$remove_id";
$run_delete=mysqli_query($con,$delete_query);
if($run_delete){
    echo "<script>window.open('cart.php','_self')</script>";
}
}
 }
}
echo $remove_item=remove_cart_item();


 ?>


<!--last child-->
<!--footer-->
<?php
include("./include/footer.php")?>
       </div>
   


<!--js-->
    <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoU9w35J5n9kE1zj92+7flG5SpkSxl81k7fakFPskvXusvM"
    crossorigin="anonymous"
  ></script>
 </body>
</html>