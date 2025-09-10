<?php
error_reporting(0);
session_start();

$host = "localhost";
$user = "root";
$Password = "";
$database = "schoolproject";

$connection = mysqli_connect($host, $user, $Password, $database);

if ($connection) {
    // echo("connection successful");
} else {
    die(mysqli_error($connection));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $Password = $_POST['Password'];

    $sql = "SELECT * FROM user WHERE username='$username' AND Password= '$Password' ";
    $result = mysqli_query($connection, $sql);
    $row = mysqli_fetch_array($result);

    // Here you would typically check the credentials against a database
    // For demonstration, we will just check against hardcoded values
    if ($row["usertype"] == "student") {
        $_SESSION['username'] = $username;
        $_SESSION['usertype'] = "student";
        header("Location:studenthome.php");
    }
    // Redirect to another page or perform other actions
    else if ($row["usertype"] == "admin") {
        $_SESSION['usertype'] = "admin";
        $_SESSION['username'] = $username;
        header("Location:adminhome.php");

        // Redirect to another page or perform other actions    
    } else {

        $message = "Invalid username or password";
        $_SESSION['loginMessage'] = $message;
        header("location:login.php");
    }
}

?>