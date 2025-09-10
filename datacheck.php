<?php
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

if (isset($_POST['apply'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $message = $_POST['message'];

    $sql = "INSERT INTO admission (name, email, contact, message) VALUES ('$name', '$email', '$contact', '$message')";

    if (mysqli_query($connection, $sql)) {
        $_SESSION['message'] = "Admission form submitted successfully";
        header('lcocation:index.php');
        echo "<script> alert('Form Submitted') </script>";
        // Redirect to a success page or display a success message
    } else {
        echo "Failed! please check format: ";
    }
}


?>