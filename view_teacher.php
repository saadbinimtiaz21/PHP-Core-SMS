<?php
session_start();
error_reporting(0);
if (!isset($_SESSION['username'])) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
} elseif ($_SESSION['usertype'] == 'student') {
    header('location:login.php');
}
$host = "localhost";
$user = "root";
$Password = "";
$database = "schoolproject";

$connection = mysqli_connect($host, $user, $Password, $database);

if ($connection) {
    // echo "successfully coneected";
} else {
    die(mysqli_error($connection));
}

$query = "SELECT * FROM teacher";
$result = mysqli_query($connection, $query);
if (!$result) {
    die("Querry failed" . mysqli_error($connection));
}

if ($_GET["teacher_id"]) {
    $id = $_GET["teacher_id"];
    $sql2 = "DELETE FROM teacher where id= '$id' ";
    $result2 = mysqli_query($connection, $sql2);
    if ($result2) {
        header("location:view_teacher.php");
        echo "successfully deleted";
    }

}



?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <?PHP
    include 'admin_css.php';
    ?>
</head>

<body>
    <?php
    include 'adminsidebar.php';
    ?>
    <center>

        <div class="content">
            <h1>View All Teacher </h1>
            <br>
            <table style="width: fit-content; border: 2px;" class="table table-success table-striped">
                <tr>
                    <th style="padding: 10px; font-size: 15px;">Teacher Name</th>
                    <th style="padding: 10px; font-size: 15px;"> About Teacher</th>
                    <th style="padding: 10px; font-size: 15px;">Image</th>
                    <th style="padding: 10px; font-size: 15px;">Delete</th>
                    <th style="padding: 10px; font-size: 15px;">Update</th>

                </tr>
                <?php
                while ($info = $result->fetch_assoc()) {

                    ?>
                    <tr>
                        <td style="padding: 10px; font-size: 15px;"> <?php echo $info['Name']; ?></td>
                        <td style="padding: 10px; font-size: 15px;"> <?php echo $info['Description']; ?></td>
                        <td style="padding: 10px; font-size: 15px;">
                            <img height="100px" width="140px" src=" <?php echo $info['Image']; ?>">
                        </td>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo "<a class='btn btn-danger' onClick=\"javascript:return confirm('Warning !! This will permanently delete');\" href='view_teacher.php?teacher_id={$info['id']}'> Delete </a> "; ?>
                        </td>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo "<a class = 'btn btn-primary' onClick=\"javascript:return confirm('Warning !! Are you Sure');\" href='update_teacher.php?teacher_id={$info['id']}'>Update</a>"; ?>

                        </td>

                    </tr>
                    <?Php
                }

                mysqli_free_result($result);
                ?>
            </table>
        </div>
    </center>
</body>

</html>