<?php
include('../include/connect.php');
if(isset($_POST['insert_product'])){
 
    $product_title=$_POST['product_title'];
     $description=$_POST['description'];
      $keywords=$_POST['keywords'];
       $product_category=$_POST['product_category'];
        $product_brands=$_POST['product_brands'];
           $price=$_POST['price'];
           $product_status='true';

           //accessing images
       $Product_image1=$_FILES['Product_image1']['name'];
        $Product_image2=$_FILES['Product_image2']['name'];
          $Product_image3=$_FILES['Product_image3']['name'];

          //accesess img name
           $temp_Product_image1=$_FILES['Product_image1']['tmp_name'];
        $temp_Product_image2=$_FILES['Product_image2']['tmp_name'];
          $temp_Product_image3=$_FILES['Product_image3']['tmp_name'];

          //chk empty condition

          if($product_title=='' or $description=='' or $keywords=='' or $product_category=='' or $product_brands=='' or $price=='' or
           $Product_image1=='' or  $Product_image1=='' or  $Product_image1=='')
           {
            echo "<script>alert('fill the fields')</script>";
            exit();
           }
           else{
                move_uploaded_file( $temp_Product_image1,"./product_images/$Product_image1");
                move_uploaded_file( $temp_Product_image2,"./product_images/$Product_image2");
                move_uploaded_file( $temp_Product_image3,"./product_images/$Product_image3");


                $insert_products="insert into products (product_titile,product_description,product_keywords,category_id,
                brand_id,product_image1,product_image2,product_image3,product_price,date,status) values('$product_title','$description',
                '$keywords','$product_category','$product_brands','$Product_image1','$Product_image2','$Product_image3',
                '$price',NOW(),' $product_status')";

                $result_query=mysqli_query($con,$insert_products);
                if($result_query)
                {
                    echo "<script>alert('successful')</script>";
                }


           }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Insert products-Admin</title>
        <!--bootstrap-->
        <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">

    <!--font awe-->
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  integrity="sha512-2hk0Y/m5vGm1b8S7Y6FuUogkcvL9M2gD6Xn6p51HefJ7+FYuI70jF48sl6GZGEpHK86N+lC1D9WJ+ec6qU7pDA=="
  crossorigin="anonymous"
  referrerpolicy="no-referrer">

          <link rel="stylesheet" href="style.css">
</style>

<form action="" method="post" class="mb-2">
    <div class="input-group w-90 mb-2">

    <div class="container mt-3">
        <h1 class="class text-center">Insert Products</h1>
        <!--form-->
        <form action="" method="post" enctype="multipart/form-data">
            <!--title-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_title" class="form-label">Product Title</label>
                <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter product title" autocomplete="off"
                required="required">
            </div>
            <!--discription-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="description" class="form-label">Product description</label>
                <input type="text" name="description" id="description" class="form-control" placeholder="Enter product description" autocomplete="off"
                required="required">
</div>
<!--keywords-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="keywords" class="form-label">Product keywords</label>
                <input type="text" name="keywords" id="keywords" class="form-control" placeholder="Enter product keywords" autocomplete="off"
                required="required">
</div>
<!--categories-->
<div class="form-outline mb-4 w-50 m-auto">
    <select name="product_category" id="" class="form-select">
        <option value="">Select a category</option>
        <?php
        $select_query="select * from categories";
        $result_query=mysqli_query($con,$select_query);
        while($row=mysqli_fetch_assoc($result_query)){
            $category_title=$row['category_title'];
            $category_id=$row['category_id'];
            echo" <option value=' $category_id'> $category_title</option>";
        }



?>

    </select>
</div>

<!--brands-->
<div class="form-outline mb-4 w-50 m-auto">
    <select name="product_brands" id="" class="form-select">
        <option value="">Select a brand</option>
                <?php
        $select_query="select * from brands";
        $result_query=mysqli_query($con,$select_query);
        while($row=mysqli_fetch_assoc($result_query)){
            $brand_title=$row['brand_title'];
            $brand_id=$row['brand_id'];
            echo" <option value=' $brand_id'> $brand_title</option>";
        }



?>
    </select>
</div>
                <!--image 1-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="keywords" class="form-label">Product image 1</label>
                <input type="file" name="Product_image1" id="Product image 1" class="form-control" required="required">
</div>
                <!--image 2-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="keywords" class="form-label">Product image 2</label>
                <input type="file" name="Product_image2" id="Product image 2" class="form-control" required="required">
</div>
                <!--image 3-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="keywords" class="form-label">Product image 3</label>
                <input type="file" name="Product_image3" id="Product image 1" class="form-control" required="required">
</div>
<!--price-->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="price" class="form-label">Product price</label>
                <input type="text" name="price" id="price" class="form-control" placeholder="Enter product price" autocomplete="off"
                required="required">
</div>

<!--price-->
            <div class="form-outline mb-4 w-50 m-auto">
               <input type="submit" name="insert_product" class="btn btn-info mb-3 px-3" value="insert_products">
</div>

        </form>
    </div>




      <src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoU9w35J5n9kE1zj92+7flG5SpkSxl81k7fakFPskvXusvM"
    crossorigin="anonymous"
  ></script>
  </body>
  </html>