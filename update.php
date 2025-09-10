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
$id = $_GET['student_id'];
$sql = "SELECT * FROM user where id='$id' ";
$result = mysqli_query($connection, $sql);

$info = $result->fetch_assoc();

if (isset($_POST['Update'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $Password = $_POST['Password'];

    $query = "UPDATE user set username='$username' , email='$email', phone='$phone' , Password= '$Password' where id='$id' ";
    $result2 = mysqli_query($connection, $query);
    if ($result2) {
        header("location:viewstudent.php");
        echo "<script>alert('updated Successfully')</script>";
    } else {
        echo "Error updating record: " . mysqli_error($connection);

    }

}

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            background-image: url('PAFLOGO.png');
            background-size: contain;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        .desg {

            background-image: url('eagle1.jpg');
            background-size: cover;
            width: 500px;
            padding-bottom: 60px;
            padding-top: 60px;
            color: black;
            font-weight: bolder;
        }

        label {
            display: inline-block;
            width: 100px;
            text-align: right;
            padding-top: 10px;
            padding-bottom: 10px;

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
            <h1 style="color: darkblue;">Update Student</h1>
            <div class="desg">
                <form method="POST" action="#">
                    <div>
                        <label>Username:</label>
                        <input type="text" name="username" value="<?php echo $info['username']; ?>">
                    </div>
                    <label>Email:</label>
                    <input type="email" name="email" value="<?php echo $info['email']; ?>">
                    <div>
                        <label>Phone:</label>
                        <input type="text" name="phone" value="<?php echo $info['phone']; ?>">
                    </div>

                    <div>
                        <label>Password:</label>
                        <input type="text" name="Password" value="<?php echo $info['Password']; ?>">
                    </div>
                    <div>
                        <input class="btn btn-success" type="submit" name="Update" value="Update">
                    </div>



                </form>
            </div>
        </center>
    </div>


</body>

</html>