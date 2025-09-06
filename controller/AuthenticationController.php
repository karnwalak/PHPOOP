<?php
// include('config/config.php');
class AuthenticationController
{
  public function __construct()
  {
    $this->checkIsLoggedIn();
  }
  
  private function checkIsLoggedIn()
  {
    if (!isset($_SESSION['isLogin'])) {
      redirect("Unathourized Access!","login.php");
      return false;
    } else {
      return true;
    }
  }
}

$authenticated = new AuthenticationController;
?>