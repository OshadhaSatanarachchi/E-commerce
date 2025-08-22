<?php

include('../include/connect.php');

if (isset($_POST['insert_cat'])) {
    // Remove whitespace and normalize
    $category_title = trim($_POST['cat_title']);

    // Check for existing category 
    $select_query = "SELECT * FROM categories WHERE LOWER(category_title) = LOWER('$category_title')";
    $result_select = mysqli_query($con, $select_query);
    $number = mysqli_num_rows($result_select);

    if ($number > 0) {
        echo "<script>alert('Category already exists')</script>";
    } else {
        $insert_query = "INSERT INTO categories (category_title) VALUES ('$category_title')";
        $result = mysqli_query($con, $insert_query);
        if ($result) {
            echo "<script>alert('Category inserted successfully')</script>";
        } else {
            echo "<script>alert('Insertion failed')</script>";
        }
    }
}
?>
<h2 class="text-center">Insert category</h2>

<form action="" method="post" class="mb-2">
    <div class="input-group w-90 mb-2">
  <span class="input-group-text bg-info" id="basic-addon1">
    <i class="fa-solid fa-receipt"></i></span>
  <input type="text" class="form-control" name="cat_title" 
  placeholder="insert categories" aria-label="Username" 
  aria-describedby="basic-addon1">
</div>
  <div class="input-group mb-2 m-auto">
    <input 
      type="submit" 
      class="bg-info text-white border-0 p-2 my-3" 
      name="insert_cat" 
      value="insert Categories" >

  
  </div>
</form>