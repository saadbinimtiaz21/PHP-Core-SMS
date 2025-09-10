<?php
session_start();
// error_reporting(0);
if (!isset($_SESSION['username'])) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
} elseif ($_SESSION['usertype'] == 'admin') {
    header('location:login.php');
}

$host = "localhost";
$user = "root";
$Password = "";
$database = "schoolproject";

$connection = mysqli_connect($host, $user, $Password, $database);
$Name = $_SESSION['username'];

$sql = "SELECT * FROM user where username='$Name' ";
$result = mysqli_query($connection, $sql);
$info = mysqli_fetch_assoc($result);

if (isset($_POST['Update_profile'])) {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $PasswordInput = $_POST['Password'];


    $query = "UPDATE user 
              SET email='$email', phone='$phone', Password='$PasswordInput' 
              WHERE username='$Name'";
    $result2 = mysqli_query($connection, $query);

    if ($result2) {
        // header("location:student_myprofile.php");
        echo "updated Successfully ";
    } else {
        echo "Error updating record: " . mysqli_error($connection);

    }
}

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Student Dashboard</title>
    <style type="text/css">
        .formdiv {
            background-image: url('bmwcs.jpg');
            background-size: cover;
            width: 700px;
            padding-top: 70px;
            padding-bottom: 70px;
            color: black;
            font-weight: bolder;
        }

        label {
            display: inline-block;
            text-align: right;
            width: 100px;
            padding-top: 10px;
            padding-bottom: 10px;
        }
    </style>


    <?php
    include 'admin_css.php';
    ?>
</head>

<body>
    <?php
    include 'student_sidebar.php';
    ?>

    <div class="content">
        <center>
            <h1> My Profile </h1>
            <br>
            <form action="#" method="POST">
                <div class="formdiv">
                    <!-- <div>
                        <label>Name:</label>
                        <input type="text" name="username" value="<?php echo "{$info['username']}" ?>">
                    </div> -->
                    <div>
                        <label>Email: </label>
                        <input type="email" name="email" value="<?php echo "{$info['email']}" ?>">
                    </div>
                    <div>
                        <label>Phone:</label>
                        <input type="text" name="phone" value="<?php echo "{$info['phone']}" ?>">
                    </div>
                    <div>
                        <label>Password: </label>
                        <input type="Password" name="Password" value="<?php echo "{$info['Password']}" ?>">


                    </div>

                    <div>
                        <br>
                        <input class="btn btn-success" type="submit" name="Update_profile" value="Update Profile">
                    </div>
                </div>
            </form>
        </center>
    </div>
</body>

</html>