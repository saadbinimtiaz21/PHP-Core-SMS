<?php
session_start();

$host = "localhost";
$user = "root";
$Password = "";
$database = "schoolproject";

$connection = mysqli_connect($host, $user, $Password, $database);

if ($_GET['student_id']) {
    $user_id = $_GET['student_id'];
    $sql = "DELETE FROM user WHERE id='$user_id'";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        $_SESSION['message'] = 'Successfully deleted';
        header("Location:viewstudent.php");
    } else {
        die("Error deleting record: " . mysqli_error($connection));
    }
}



?>