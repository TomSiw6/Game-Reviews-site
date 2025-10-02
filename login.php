<?php

session_start();

if((!isset($_POST['login'])) || (!isset($_POST['password'])))
{
  header('Location: index.php');
  exit();
}

require_once "connect.php";

$connection = new mysqli($host,$db_user,$db_password,$db_name);

if ($connection->connect_errno!=0)
{
    echo "Error: ".$connection->connect_errno;
}
else
{

$login = $_POST['login'];
$password = $_POST['password'];

//SQL Injection prevention
$login = htmlentities($login, ENT_QUOTES, "UTF-8");

if($result = @$connection->query(sprintf("SELECT * FROM users WHERE user='%s'",
mysqli_real_escape_string($connection,$login))))
{
    $checkuser = $result->num_rows;
    if($checkuser>0)
    {
      $row = $result->fetch_assoc();
      
      if(password_verify($password,$row['passsword']))
      {

        $_SESSION['loggedin'] = true;
        $_SESSION['id'] = $row['id'];
        $_SESSION['user'] = $row['user'];
        $_SESSION['isadmin'] = $row['isadmin'];
        unset($_SESSION['error']);
        $result->free_result();
        header('Location: mainpage.php');
      }
      else
      {
        $_SESSION['error'] = '<span style="color:red">Wrong username or password1.</span>';
        header('Location: index.php'); 
      }
    }
    else
    {
      $_SESSION['error'] = '<span style="color:red">Wrong username or password2.</span>';
      header('Location: index.php');
    }
}

$connection->close();
}

?>