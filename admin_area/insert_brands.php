
<?php

include('../include/connect.php');

if (isset($_POST['insert_brand'])) {
    // Remove whitespace and normalize
    $brand_title = trim($_POST['brand_title']);

    // Check for existing category 
    $select_query = "SELECT * FROM brands WHERE LOWER(brand_title) = LOWER('$brand_title')";
    $result_select = mysqli_query($con, $select_query);
    $number = mysqli_num_rows($result_select);

    if ($number > 0) {
        echo "<script>alert('brand already exists')</script>";
    } else {
        $insert_query = "INSERT INTO brands (brand_title) VALUES ('$brand_title')";
        $result = mysqli_query($con, $insert_query);
        if ($result) {
            echo "<script>alert('brand inserted successfully')</script>";
        } else {
            echo "<script>alert('Insertion failed')</script>";
        }
    }
}
?>
<h2 class="text-center">Insert brands</h2>



<form action="" method="post" class="mb-2">
    <div class="input-group w-90 mb-2">
  <span class="input-group-text bg-info" id="basic-addon1">
    <i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" name="brand_title" 
  placeholder="insert brand" aria-label="brands" 
  aria-describedby="basic-addon1">
</div>
  <div class="input-group mb-2 m-auto">
    <input 
      type="submit" 
      class="bg-info text-white" 
      name="insert_brand" 
      value="insert brand" >

    
  </div>
</form>