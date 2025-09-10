<?php
error_reporting(0);
session_start();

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
$sql = "SELECT * FROM user WHERE usertype='student'";
$result = mysqli_query($connection, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($connection));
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

    <div class="content">
        <center>
            <h1>Student Data</h1>
            <br>

            <?php
            if (($_SESSION['message'])) {
                echo $_SESSION['message'];
            }
            unset($_SESSION['message']);
            ?>

            <table style="width: fit-content; border: 2px;" class="table table-success table-striped">
                <tr>
                    <th style="padding: 10px; font-size: 15px;"> UserName </th>
                    <th style="padding: 10px; font-size: 15px;"> Email </th>
                    <th style="padding: 10px; font-size: 15px;"> Phone </th>
                    <th style="padding: 10px; font-size: 15px;"> Password </th>
                    <th style="padding: 10px; font-size: 15px;"> Delete </th>
                    <th style="padding: 10px; font-size: 15px;"> Update </th>
                </tr>
                <?php
                while ($info = $result->fetch_assoc()) {

                    ?>

                    <tr>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo $info['username']; ?>
                        </td>
                        <td style="padding: 10px; font-size: 15px; ">
                            <?php echo $info['email']; ?>
                        </td>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo $info['phone']; ?>
                        </td>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo $info['Password']; ?>
                        </td>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo "<a class='btn btn-danger' onClick=\"javascript:return confirm('Warning !! This will permanently delete');\" href='delete.php?student_id={$info['id']}'> Delete </a> "; ?>
                        </td>
                        <td style="padding: 10px; font-size: 15px;">
                            <?php echo "<a class='btn btn-primary' href='update.php?student_id={$info['id']}' > Update </a>"; ?>
                        </td>
                    </tr>
                    <?php
                }
                // Free result set for better resource management
                mysqli_free_result($result);
                ?>
            </table>
        </center>
    </div>
</body>

</html>