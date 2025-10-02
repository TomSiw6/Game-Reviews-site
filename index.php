<?php
 session_start();
 if ((isset($_SESSION['loggedin'])) && ($_SESSION['loggedin']==true))
 {
    header('Location: mainpage.php');
    exit();
 }
?>
<!DOCTYPE HTML>
<html lang="eng">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
    <title>Game Reviews</title>
</head>    

<body>
 <form action = "login.php" method="post">
    Login:<br/> <input type="text" name="login" /> <br/>
    Password:<br/> <input type="password" name="password" /> <br/><br/>
    <input type="submit" value="Log In" /> 
 </form>
 <a href="registration.php">Create new account</a>
 <br/><br/>
<?php
 if(isset($_SESSION['error'])) echo $_SESSION['error'];
?>
</body>
</html>