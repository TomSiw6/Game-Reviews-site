<?php
session_start();
if (!isset($_SESSION['loggedin'])) 
{
    header('Location: index.php');
    exit();
}


if (isset($_GET['gameid']))
{
    $gameid = $_GET['gameid'];
    $query1 = "SELECT title FROM games WHERE GameID = $gameid";
    $ShowGameTitle = ShowReview($query1);
    if(mysqli_num_rows($ShowGameTitle) == 0)
    {
        echo "This game is not in our database";
        die;
    }
    $row = mysqli_fetch_assoc($ShowGameTitle);
    echo "<h1>".$row['title']."</h1>";
    $query = "SELECT * FROM gamereviews WHERE GameID = $gameid;";
    $ShowReviewResult = ShowReview($query);
} 
else 
{
    echo "This game is not in our database";
    die;
}

function ShowReview($query) 
{
    require "connect.php";
    $connection = mysqli_connect($host, $db_user, $db_password, $db_name);
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $ShowReviewResult = mysqli_query($connection, $query);
    $connection->close();
    return $ShowReviewResult;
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
    <?php echo '<p>[<a href="mainpage.php">Go Back</a>]</p>'; ?>

    <table>
        <tr>
            <th>User</th>
            <th>Rating</th>
            <th>Comment</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($ShowReviewResult)): ?>
        <tr>
            <td><?php echo $row['user']; ?></td>
            <td><?php echo $row['rating']; ?></td>
            <td><?php echo $row['comment']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <form action="addreview.php?gameid=<?php echo $gameid ?>" method="POST">
        Rating: <input type="number" min="0" max="10" name="rating"><br>
        Comment: <input type="text" name="comment"><br>
        <button type="submit">Add</button>
    </form>
</body>  