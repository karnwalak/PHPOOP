<?php
class ProductController
{
  public $conn;
  public function __construct()
  {
    $db = new DatabaseConnection;
    $this->conn = $db->conn;
  }

  public function getData()
  {
    $query = "select * from products";
    $result = $this->conn->query($query);
    if($result->num_rows > 0){
      return $result;
    }
  }
}
?>