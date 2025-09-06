<?php
class LoginController
{
  public $conn;
  public function __construct()
  {
    $db = new DatabaseConnection;
    $this->conn = $db->conn;
  }
  
  public function login($email,$password)
  {
     $login_query = "SELECT id,name,email FROM users WHERE email='$email' AND password='$password' LIMIT 1";
     $result = $this->conn->query($login_query);
     return $result;
  }

  public function isUserExists($email)
  {
     $checkUser = "SELECT * FROM users WHERE email='$email'";
     $result = $this->conn->query($checkUser);
     if ($result->num_rows > 0) {
      return true;
     } else {
      return false;
     }
     
  }
}
?>