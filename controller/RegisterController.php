<?php
include('config/config.php');
class RegisterController
{
  public $conn;
  public function __construct()
  {
    $db = new DatabaseConnection;
    $this->conn = $db->conn;
  }
  
  public function registration($name,$email,$password)
  {
     $registeration_query = "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')";
     $result = $this->conn->query($registeration_query);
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

  public function confirmPassword($password,$confirm_password)
  {
    if ($password == $confirm_password) {
      return true;
    }else{
      return false;
    }
  }
}
?>