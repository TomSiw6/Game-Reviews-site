<?php
session_start();
if (isset($_POST['email']))
{
    $isgood=true;
    //Check if login too short or too long
    $nick=$_POST['nick'];
    if((strlen($nick)<3) || (strlen($nick)>20))
    {
      $isgood=false;
      $_SESSION['e_nick']="Login must have at least 3 characters and up to 20 characters";

    }
    //Check if login alphanumeric
    if(ctype_alnum($nick)==false)
    {
        $isgood=false;
        $_SESSION['e_nick']="Login must be alphanumeric";
    }
    //Check if email is valid
    $email = $_POST['email'];
    $emailS = filter_var($email,FILTER_SANITIZE_EMAIL);
    if((filter_var($emailS,FILTER_VALIDATE_EMAIL)==false) || ($email!=$email))
    {
        $isgood=false;
        $_SESSION['e_email']="Email is not valid";
    }
    //Check if password are too short or too long
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];
    if((strlen($password1)<8)||(strlen($password1)>20))
    {
        $isgood=false;
        $_SESSION['e_password']="Password must have at least 8 characters and up to 20 characters";
    }
    //Check if password is repeated correctly
    if ($password1!=$password2)
    {
        $isgood=false;
        $_SESSION['e_password']="Passwords are not the same";
    }
    //Hashing passwords
    $hashedpassword = password_hash($password1,PASSWORD_DEFAULT);
    //Check if rules are accepted
    if(!isset($_POST['rules']))
    {
     $isgood=false;
     $_SESSION['e_rules']="Accept the rules";
    }
    //Connect to database
    require_once "connect.php";
    //mysqli_report(MYSQLI_REPORT_STRICT);
    try
    {
     $connection = new mysqli($host,$db_user,$db_password,$db_name);
     if ($connection->connect_errno!=0)
     {
        throw new Exception(mysqli_connect_errno());
     }
     else
     {
        //Check if email is already taken
        $result = $connection->query("SELECT id FROM users WHERE email='$email'");
        if(!$result) throw new Exception($connection->error);
        $checkemail = $result->num_rows;
        if($checkemail>0)
        {
            $isgood=false;
            $_SESSION['e_email'] = "There is an account that uses this email";
        }
        //Check if username is taken
        $result = $connection->query("SELECT id FROM users WHERE user='$nick'");
        if(!$result) throw new Exception($connection->error);
        $checklogin = $result->num_rows;
        if($checklogin>0)
        {
            $isgood=false;
            $_SESSION['e_nick'] = "There is an account that uses this login";
        }
        //If all is good then do this
        if($isgood==true)
        {
        if($connection->query("INSERT INTO users VALUES (NULL, '$nick','$hashedpassword','$email',0)"))
        {  
          header('Location: index.php');
        }
        else
        {
          throw new Exception($connection->error);
        }
        }
        $connection->close();
     }
    }
    catch(Exception $e)
    {
        echo 'Server problem';
        echo '<br/>'.$e;
    }
}

?>
<!DOCTYPE HTML>
<html lang="eng">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
    <title>Game Reviews</title>
    
    <style>
        .error
        {
            color:red;
            margin-top: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

 <form method="post">
    Login:<br/><input type="text" name="nick"/><br/>
    <?php
     if (isset($_SESSION['e_nick']))
     {
        echo'<div class="error">'.$_SESSION['e_nick'].'</div>';
        unset($_SESSION['e_nick']);
     }
    ?>
    E-mail:<br/><input type="text" name="email"/><br/>
    <?php
     if (isset($_SESSION['e_email']))
     {
        echo'<div class="error">'.$_SESSION['e_email'].'</div>';
        unset($_SESSION['e_email']);
     }
    ?>
    Password:<br/><input type="password" name="password1"/><br/>
    <?php
     if (isset($_SESSION['e_password']))
     {
        echo'<div class="error">'.$_SESSION['e_password'].'</div>';
        unset($_SESSION['e_password']);
     }
    ?>
    Repeat Password:<br/><input type="password" name="password2"/><br/>
    <label>
     <input type="checkbox" name="rules"/> Accept rules
    </label>
    <?php
     if (isset($_SESSION['e_rules']))
     {
        echo'<div class="error">'.$_SESSION['e_rules'].'</div>';
        unset($_SESSION['e_rules']);
     }
    ?>
    <br/>
    <input type="submit" value="Create new account"/>
 </form>

</body>
</html>   