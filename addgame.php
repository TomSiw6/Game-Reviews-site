<?php
session_start();
if(!isset($_SESSION['loggedin']))
{
   header('Location: index.php');
   exit();
}

addgame();

function addgame()
{
    require_once "connect.php";
    if(isset($_POST["title"]) && $_POST["title"]!= "" &&
    isset($_POST["genre"]) && $_POST["genre"]!= "" &&
    isset($_POST["publisher"]) && $_POST["publisher"]!= "" &&
    isset($_POST["agecategory"]) && $_POST["agecategory"]!= "")
    {
     $connection = mysqli_connect($host,$db_user,$db_password,$db_name);
     if (!$connection)
    {
     echo "Error";
     return;
    }
    $title = $_POST["title"];
    $genre = $_POST["genre"];
    $publisher = $_POST["publisher"];
    $agecategory = $_POST["agecategory"];

    $sql = "INSERT INTO games VALUES(NULL,'$title','$genre','$publisher','$agecategory')";
    $res = mysqli_query($connection, $sql);

    $connection->close();
    }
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
    <form action="addgame.php" method="POST">
        Title: <input type="text" name="title"><br>
        Genre: <input type="text" name="genre"><br>
        Publisher: <input type="text" name="publisher"><br>
        Age Category: <input type="text" name="agecategory"><br>
        <button type="submit">Add</button>
    </form>
    <?php echo '<p>[<a href="mainpage.php">Go Back</a>]</p>'; ?>
</body>  
