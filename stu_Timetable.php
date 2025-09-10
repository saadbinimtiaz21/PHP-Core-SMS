<?php
session_start();

if (!isset($_SESSION['username'])) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
} elseif ($_SESSION['usertype'] == 'admin') {
    header('location:login.php');
}

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Student Dashboard</title>
    <?php
    include 'admin_css.php';
    ?>
</head>

<body>
    <?php
    include 'student_sidebar.php';
    ?>

    <div class="content">
        <h1>My Timetable </h1>
        <p>arriving soon</p>
    </div>
</body>

</html>