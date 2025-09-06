<?php
 if(isset($_POST['product_add_button'])){
  $product_name = validateInput($db->conn, $_POST['product_name']);
  $price = validateInput($db->conn, $_POST['price']);
  $stock = validateInput($db->conn, $_POST['stock']);
  $category = validateInput($db->conn, $_POST['category']);
  $imageOne = $_FILES['image_one'];
  $imageTwo = $_FILES['image_two'];
  $description = validateInput($db->conn, $_POST['description']);

  var_dump($product_name,$price,$stock,$category,$imageOne,$imageTwo,$description);
 }
?>