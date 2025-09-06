<?php

include('controller/RegisterController.php');
include('controller/LoginController.php');

if(isset($_POST['logout_button'])){
  $_SESSION['isLogin'] = false;
  unset($_SESSION['id']);
  unset($_SESSION['name']);
  unset($_SESSION['email']);
  redirect('Logout Successfully!', 'login.php');
}


if(isset($_POST['register_button'])){
  $name = validateInput($db->conn,$_POST['name']);
  $email = validateInput($db->conn,$_POST['email']);
  $password = validateInput($db->conn,$_POST['password']);
  $confirm_password = validateInput($db->conn,$_POST['confirm_password']);
  
  // var_dump($name,$email,$password,$confirm_password);

  $register = new RegisterController;
  if(!$register->confirmPassword($password, $confirm_password)){
    redirect("Password and Confirm Password does not matched!","register.php");
  }else if($register->isUserExists($email)){
    redirect("Email Already Exist!", "register.php");
  }else{
    $query = $register->registration($name,$email,md5($password));
    if($query){
      redirect("User Registered Successfully. Please Login!", "login.php");
    }else{
      redirect("Something went wrong!", "register.php");
    }
  }
}

if (isset($_POST['login_button'])) {
  $email = validateInput($db->conn, $_POST['email']);
  $password = validateInput($db->conn, $_POST['password']);
  $login = new LoginController;

  if(!$login->isUserExists($email)){
    redirect("User Not Exist!", "login.php");
  }else{
    $result = $login->login($email,md5($password));
    if($result->num_rows == 1){
      $res = $result->fetch_assoc();
      $_SESSION['isLogin']= true;
      $_SESSION['id']= $res['id'];
      $_SESSION['name']=$res['name'];
      $_SESSION['email']=$res['email'];
      redirect("User Login Successfully.", "index.php");
    }else{
      redirect("Password not correct!.", "login.php");
    }
  }
}
?>