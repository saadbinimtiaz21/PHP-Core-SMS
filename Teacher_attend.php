<?php
session_start();

if (!isset($_SESSION['username'])) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
} elseif ($_SESSION['usertype'] == 'student') {
    header('location:login.php');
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
        <h1>Teacher Attendance</h1>

    </div>


</body>

</html>