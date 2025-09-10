<?php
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

if (isset($_POST['addstudent'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $Password = $_POST['Password'];
    $usertype = 'student';

    // Check if the username already exists
    $check = "SELECT * from user where username='$username'";
    $check_user = mysqli_query($connection, $check);
    $row_count = mysqli_num_rows($check_user);

    if ($row_count == 1) {
        echo "<script>alert('Username already exists. Please choose a different username.')</script>";

    } else {
        $sql = "INSERT INTO user 
    (username, email, phone, Password, usertype) 
    VALUES ('$username', '$email', '$phone', '$Password', '$usertype')";
        $result = mysqli_query($connection, $sql);

        if ($result) {
            echo "<script>alert('Student added successfully')</script>";
            // exit();
        } else {
            echo "<script>alert('Error adding Student')</script>";
            exit();
        }
    }
}
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <style type="text/css">
        label {
            display: inline-block;
            text-align: right;
            width: 100px;
            padding-top: 10px;
            padding-bottom: 10px;

        }

        .divform {
            background-image: url('bmwcs.jpg');
            background-size: cover;
            width: 700px;
            padding-top: 70px;
            padding-bottom: 70px;
            color: black;
            font-weight: bolder;

        }
    </style>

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
            <h1>Add Student</h1>

            <div class="divform">
                <form method="POST" action="addstudent.php">
                    <div>
                        <label>Name:</label>
                        <input type="text" name="username" required>
                    </div>
                    <div>
                        <label>E-mail:</label>
                        <input type="email" name="email" required>

                    </div>
                    <div>
                        <label>phone</label>
                        <input type="text" name="phone" required>
                    </div>
                    <div>
                        <label>Password</label>
                        <input type="text" name="Password" required>
                    </div>

                    <div>
                        <br>
                        <input type="submit" value="Add Student" name="addstudent" class="btn btn-danger">
                    </div>
                </form>
            </div>
        </center>
    </div>


</body>

</html>