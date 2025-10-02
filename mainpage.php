<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header('Location: index.php');
    exit();
}

$order = "";
$current_sort = "";
$selected_age_category = "";
$selected_genre = "";

if (isset($_POST['sort'])) {
    $sortby = $_POST['sort'];
    $current_sort = $sortby;
    if ($sortby == 'rating') {
        $order = " ORDER BY `rating` DESC";
    } elseif ($sortby == 'publisher') {
        $order = " ORDER BY `publisher` ASC";
    }
}

if (isset($_POST['ageCategory'])) {
    $selected_age_category = $_POST['ageCategory'];
    $selected_age_category = htmlentities($selected_age_category, ENT_QUOTES, "UTF-8");
}

if (isset($_POST['genre'])) {
    $selected_genre = $_POST['genre'];
    $selected_genre = htmlentities($selected_genre, ENT_QUOTES, "UTF-8");
}

if (isset($_POST['search'])) {
    $titletosearch = $_POST['titleToSearch'];
    $titletosearch = htmlentities($titletosearch, ENT_QUOTES, "UTF-8");
    $query = "SELECT * FROM `gamesdisplay` WHERE `title` LIKE '%".$titletosearch."%'";

    if ($selected_age_category != "") {
        $query .= " AND `agecategory` = '".$selected_age_category."'";
    }
    if ($selected_genre != "") {
        $query .= " AND `genre` = '".$selected_genre."'";
    }

    $query .= $order;
    $search_result = SearchTable($query);
} else {
    $query = "SELECT * FROM `gamesdisplay`";
    $conditions = [];
    if ($selected_age_category != "") {
        $conditions[] = "`agecategory` = '".$selected_age_category."'";
    }
    if ($selected_genre != "") {
        $conditions[] = "`genre` = '".$selected_genre."'";
    }
    if (count($conditions) > 0) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }
    $query .= $order;
    $search_result = SearchTable($query);
}

function SearchTable($query) {
    require "connect.php";
    $connection = mysqli_connect($host, $db_user, $db_password, $db_name);
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $search_result = mysqli_query($connection, $query);
    $connection->close();
    return $search_result;
}

function GetDistinctAgeCategories() {
    require "connect.php";
    $connection = mysqli_connect($host, $db_user, $db_password, $db_name);
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $query = "SELECT DISTINCT `agecategory` FROM `gamesdisplay`";
    $result = mysqli_query($connection, $query);
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row['agecategory'];
    }
    $connection->close();
    return $categories;
}

function GetDistinctGenres() {
    require "connect.php";
    $connection = mysqli_connect($host, $db_user, $db_password, $db_name);
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $query = "SELECT DISTINCT `genre` FROM `gamesdisplay`";
    $result = mysqli_query($connection, $query);
    $genres = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $genres[] = $row['genre'];
    }
    $connection->close();
    return $genres;
}

$age_categories = GetDistinctAgeCategories();
$genres = GetDistinctGenres();
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
    <title>Game Reviews</title>
    <style>
        table, tr, th, td {
            border: 1px solid black;
        }
        button:disabled {
            background-color: grey;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <?php 
    echo "<p>Hi " . $_SESSION['user'] . ' [<a href="logout.php">LogOut</a>]</p>';
    if ($_SESSION['isadmin'] == 1) {
        echo '<p>[<a href="addgame.php">Add Game</a>]</p>';
    }
    ?>

    <form action="mainpage.php" method="post">
        <input type="text" name="titleToSearch" placeholder="Search"><br><br>
        <label for="ageCategory">Filter by Age Category:</label>
        <select name="ageCategory" id="ageCategory">
            <option value="">All</option>
            <?php foreach ($age_categories as $category) : ?>
                <option value="<?php echo $category; ?>" <?php if ($category == $selected_age_category) echo 'selected'; ?>>
                    <?php echo $category; ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <label for="genre">Filter by Genre:</label>
        <select name="genre" id="genre">
            <option value="">All</option>
            <?php foreach ($genres as $genre) : ?>
                <option value="<?php echo $genre; ?>" <?php if ($genre == $selected_genre) echo 'selected'; ?>>
                    <?php echo $genre; ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>
        <input type="submit" name="search" value="Search"><br><br>
        <button type="submit" name="sort" value="rating" <?php if ($current_sort == 'rating') echo 'disabled'; ?>>Sort by Rating</button>
        <button type="submit" name="sort" value="publisher" <?php if ($current_sort == 'publisher') echo 'disabled'; ?>>Sort by Publisher</button>
        <button type="submit" name="sort" value="" <?php if ($current_sort == '') echo 'disabled'; ?>>Default Sorting</button><br><br>
    </form>

    <table>
        <tr>
            <th>Title</th>
            <th>Genre</th>
            <th>Publisher</th>
            <th>Age Category</th>
            <th>Rating</th>
        </tr>
        <?php while ($row = mysqli_fetch_array($search_result)) : ?>
        <tr>
            <td>
                <a href="game.php?gameid=<?php echo $row['gameid']; ?>">
                    <?php echo $row['title']; ?>
                </a>
            </td>
            <td><?php echo $row['genre']; ?></td>
            <td><?php echo $row['publisher']; ?></td>
            <td><?php echo $row['agecategory']; ?></td>
            <td><?php echo $row['rating']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
