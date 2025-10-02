<?php
session_start();
if (!isset($_SESSION['loggedin'])) 
{
    header('Location: index.php');
    exit();
}

function AddReview()
{
    require_once "connect.php";
    if(isset($_GET["gameid"]) && isset($_POST["rating"]) && isset($_POST["comment"]))
    {   
        $connection = mysqli_connect($host, $db_user, $db_password, $db_name);
        if (!$connection)
        {
            echo "Error: Unable to connect to the database.";
            return;
        }

        $username = $_SESSION["user"];
        $query = "SELECT id FROM users WHERE user = ?";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res1 = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($res1) == 0)
        {
            echo "User not found";
            mysqli_close($connection);
            die;
        }

        $row = mysqli_fetch_assoc($res1);
        $userid = $row["id"];
        mysqli_stmt_close($stmt);

        $gameid = $_GET["gameid"];
        $rating = $_POST["rating"];
        $comment = $_POST["comment"];

        $sql = "INSERT INTO reviews (userid, gameid, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($connection, $sql);
        mysqli_stmt_bind_param($stmt, "iiis", $userid, $gameid, $rating, $comment);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        mysqli_close($connection);
    }
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;   
}

AddReview();
?>
