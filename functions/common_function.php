
 <link rel="stylesheet" href="functions/style.css"> 

<?php

//include('./include/connect.php');


//get_pro

function getproducts()
{
  
    global $con;

    if(!isset($_GET['category'])){

            if(!isset($_GET['brands'])){

         

    $select_query="select * from   products order by rand() limit 0,4";
      $result_query=mysqli_query($con,$select_query);
      //$row=mysqli_fetch_assoc($result_query);
      //echo $row['product_titile'];

      while($row=mysqli_fetch_assoc($result_query))
      {
        $product_id=$row['product_id'];
         $product_titile=$row['product_titile'];
          $product_description=$row['product_description'];
           $product_description=$row['product_description'];
            $product_image1=$row['product_image1'];
             $product_price=$row['product_price'];
              $category_id=$row['category_id'];
                $brand_id=$row['brand_id'];

  echo " <div class='col-md-4 mb-2'>
        <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_titile'>
          <div class='card-body'>
            <h5 class='card-title'>$product_titile</h5>
            <p class='card-text'> $product_description</p>
            <p class='card-text'> Price :Rs.$product_price.00</p>
 <a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-primary'>view more</a>
          </div>
        </div>
      </div>";


      }
}
    }
       }

       //getall products

function get_all_products()
{
    global $con;

    if (!isset($_GET['categories']) && !isset($_GET['brands'])) {

        $select_query = "SELECT * FROM products ORDER BY RAND()";
        $result_query = mysqli_query($con, $select_query);

        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_titile = $row['product_titile'];
            $product_description = $row['product_description'];
            $product_image1 = $row['product_image1'];
            $product_price = $row['product_price'];

            echo "
            <div class='product-card'>
                <img src='./admin_area/product_images/$product_image1' alt='$product_titile' class='product-img'>
                <div class='product-info'>
                    <h3>$product_titile</h3>
                    <p class='product-desc'>$product_description</p>
                    <p class='product-price'>Rs.$product_price.00</p>
                    <div class='product-actions'>
                        <a href='index.php?add_to_cart=$product_id' class='product-btn'>Add to Cart</a>
                        <a href='product_details.php?product_id=$product_id' class='product-btn secondary'>View More</a>
                    </div>
                </div>
            </div>
            ";
        }
    }
}


       //getcategories

function getunique_categories()
{
    global $con;

    if(isset($_GET['category'])){

  $category_id=$_GET['category'];

         

    $select_query="select * from   products where category_id=$category_id";
      $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows==0)
        {
            echo "<h2>No stocks</h2>";
        }


      //$row=mysqli_fetch_assoc($result_query);
      //echo $row['product_titile'];

      while($row=mysqli_fetch_assoc($result_query))
      {
        $product_id=$row['product_id'];
         $product_titile=$row['product_titile'];
          $product_description=$row['product_description'];
            $product_image1=$row['product_image1'];
             $product_price=$row['product_price'];
              $category_id=$row['category_id'];
                $brand_id=$row['brand_id'];

  echo " <div class='col-md-4 mb-2'>
        <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_titile'>
          <div class='card-body'>
            <h5 class='card-title'>$product_titile</h5>
            <p class='card-text'> $product_description</p>
            <p class='card-text'> Price :Rs.$product_price.00</p>
  <a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to cart</a>
           <a href='product_details.php?product_id=$product_id' class='btn btn-primary'>view more</a>
          </div>
        </div>
      </div>";

      }
}
    }

    //getbrands

function getunique_brands()
{
    global $con;

    if(isset($_GET['brands'])){

  $brand_id=$_GET['brands'];

         

    $select_query="select * from   products where brand_id=$brand_id";
      $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows==0)
        {
            echo "<h2>No brand stocks</h2>";
        }


      //$row=mysqli_fetch_assoc($result_query);
      //echo $row['product_titile'];

      while($row=mysqli_fetch_assoc($result_query))
      {
        $product_id=$row['product_id'];
         $product_titile=$row['product_titile'];
          $product_description=$row['product_description'];
            $product_image1=$row['product_image1'];
             $product_price=$row['product_price'];
              $category_id=$row['category_id'];
                $brand_id=$row['brand_id'];

  echo " <div class='col-md-4 mb-2'>
        <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_titile'>
          <div class='card-body'>
            <h5 class='card-title'>$product_titile</h5>
            <p class='card-text'> $product_description</p>
            <p class='card-text'> Price :Rs.$product_price.00</p>
  <a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to cart</a>
             <a href='product_details.php?product_id=$product_id' class='btn btn-primary'>view more</a>
          </div>
        </div>
      </div>";

      }
}
    }
       

//display brand
function getbrands(){
     global $con;
          $select_brands="select * from brands";
      $result_brands=mysqli_query($con,$select_brands);
      // $row_data=mysqli_fetch_assoc($result_brands);
      // echo $row_data['brand_title'];

      while( $row_data=mysqli_fetch_assoc($result_brands))
      {
        $brand_title=$row_data['brand_title'];
        $brand_id=$row_data['brand_id'];
      echo "  <li class='nav-item bg-info'>
        <a href='index.php?brands=$brand_id' class='nav-link text-light'>$brand_title</a>
      </li>";

      }
}

//category
function getcategories(){
     global $con;
          $select_categories="select * from categories";
      $result_categories=mysqli_query($con,$select_categories);
      // $row_data=mysqli_fetch_assoc($result_brands);
      // echo $row_data['brand_title'];

      while( $row_data=mysqli_fetch_assoc($result_categories))
      {
        $category_title=$row_data['category_title'];
        $category_id=$row_data['category_id'];
      echo "  <li class='nav-item bg-info'>
        <a href='index.php?category=$category_id' class='nav-link text-light'>$category_title</a>
      </li>";

      }
}


//search products
function search_product(){
     global $con;


if(isset($_GET['search_data_product'])){
        $search_data_value=$_GET['search_data'];

        $search_query="select * from   products where product_keywords like '%$search_data_value%'";
      $result_query=mysqli_query($con,$search_query);
    


            $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows==0)
        {
            echo "<h2>No results</h2>";
        }


      while($row=mysqli_fetch_assoc($result_query))
      {
        $product_id=$row['product_id'];
         $product_titile=$row['product_titile'];
          $product_description=$row['product_description'];
           $product_description=$row['product_description'];
            $product_image1=$row['product_image1'];
             $product_price=$row['product_price'];
              $category_id=$row['category_id'];
                $brand_id=$row['brand_id'];

  echo " <div class='col-md-4 mb-2'>
        <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_titile'>
          <div class='card-body'>
            <h5 class='card-title'>$product_titile</h5>
            <p class='card-text'> $product_description</p>
            <p class='card-text'> Price :Rs.$product_price.00</p>
  <a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to cart</a>
            <a href='product_details.php?product_id=$product_id' class='btn btn-primary'>view more</a>
          </div>
        </div>
      </div>";

      }
      }
}
    


function view_details(){
     global $con;


     if(isset($_GET['product_id'])){

    if(!isset($_GET['category'])){

            if(!isset($_GET['brands'])){


         $product_id=$_GET['product_id'];

    $select_query="select * from   products where product_id=$product_id";
      $result_query=mysqli_query($con,$select_query);
     
      while($row=mysqli_fetch_assoc($result_query))
      {
        $product_id=$row['product_id'];
         $product_titile=$row['product_titile'];
          $product_description=$row['product_description'];
           $product_description=$row['product_description'];
            $product_image1=$row['product_image1'];
            $product_image2=$row['product_image2'];
            $product_image3=$row['product_image3'];
             $product_price=$row['product_price'];
              $category_id=$row['category_id'];
                $brand_id=$row['brand_id'];

  echo " <div class='col-md-4 mb-2'>
        <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_titile'>
          <div class='card-body'>
            <h5 class='card-title'>$product_titile</h5>
            <p class='card-text'> $product_description</p>
            <p class='card-text'> Price :Rs.$product_price.00</p>
  <a href='index.php?add_to_cart=$product_id' class='btn btn-primary'>Add to cart</a>
            <a href='index.php' class='btn btn-primary'>Go Home</a>
          </div>
        </div>
      </div>
      
      
      <div class='col-md-8'>
    <!--related card-->
<div class='row'>
    <div class='col-md-12'>
        <h4 class='text-center text-info mb-5'>Related</h4>
    </div>
    <div class='col-md-6'>
 <img src='./admin_area/product_images/$product_image2' class='card-img-top' alt='$product_titile'>
    </div>
    <div class='col-md-6'>
         <img src='./admin_area/product_images/$product_image3' class='card-img-top' alt='$product_titile'>
    </div>
</div>
</div>";


      }
      }
}
    }
}
//get ip
function getIPAddress() {  
    //whether ip is from the share internet  
     if(!empty($_SERVER['HTTP_CLIENT_IP'])) {  
                $ip = $_SERVER['HTTP_CLIENT_IP'];  
        }  
    //whether ip is from the proxy  
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {  
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];  
     }  
//whether ip is from the remote address  
    else{  
             $ip = $_SERVER['REMOTE_ADDR'];  
     }  
     return $ip;  
}  
// $ip = getIPAddress();  
// echo 'User Real IP Address - '.$ip;  


//cart fun
function cart(){
    if(isset($_GET['add_to_cart'])){
        global $con;
        $ip = getIPAddress();
        $get_product_id=$_GET['add_to_cart'];
        $select_query="select * from cart_details where ip_address='$ip' and product_id=$get_product_id";
        $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
         if($num_of_rows>0)
        {
            echo "<script>alert('this item already added')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        }
        else
        {
            $insert_query="insert into cart_details (product_id,ip_address,quantity) values ($get_product_id,'$ip',0)";
            $result_query=mysqli_query($con,$insert_query);
            echo "<script>alert('this item added')</script>";
             echo "<script>window.open('index.php','_self')</script>";
        }

    }
}

// cart number
function cart_item()
{
    if(isset($_GET['add_to_cart'])){
        global $con;
        $ip = getIPAddress();
       
        $select_query="select * from cart_details where ip_address='$ip'";
        $result_query=mysqli_query($con,$select_query);
        $count_cart_items=mysqli_num_rows($result_query);
    }
        else
        {
            global $con;
        $ip = getIPAddress();
       
        $select_query="select * from cart_details where ip_address='$ip'";
        $result_query=mysqli_query($con,$select_query);
        $count_cart_items=mysqli_num_rows($result_query);
        }

        echo $count_cart_items;

    }

    //total

    function total_cart_price()
    {
        global $con;
         $ip = getIPAddress();
         $total=0;
         $cart_query="select * from cart_details where ip_address='$ip'";
         $result=mysqli_query($con,$cart_query);
         while($row=mysqli_fetch_array($result))
         {
            $product_id=$row['product_id'];
            $select_products="select * from products where product_id='$product_id'";
             $result_products=mysqli_query($con,$select_products);
             while($row_product_price=mysqli_fetch_array($result_products))
             {
                $product_price=array($row_product_price['product_price']);
                $product_values=array_sum($product_price);
                $total+=$product_values;
             }
         }
         echo $total;

    }

?>