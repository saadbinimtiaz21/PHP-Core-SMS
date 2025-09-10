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
if ($connection) {
    // echo "Connection Successful";
} else {
    die(mysqli_error($connection));
}



if (isset($_POST['addteacher'])) {
    $Name = $_POST['Name'];
    $Description = $_POST['Description'];
    $file = $_FILES['Image']['name'];
    $dst = "./Image/" . $file; // it is the destination of file where it  located    
    $dst_db = "./Image/" . $file; // its the database file

    move_uploaded_file($_FILES['Image']['tmp_name'], $dst);

    $sql = "INSERT INTO teacher (Name , Description ,Image) values('$Name','$Description','$dst_db')  ";
    $result = mysqli_query($connection, $sql);



    if ($result) {
        header('location: addteacher.php');
        echo "<script>alert('Teacher added successfully!')</script>";
    } else {
        echo "<script>alert('Error adding teacher.')</script>";
    }
}


?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <style type="text/css">
        .form_desg {
            background-image: url('bmwcs.jpg');
            background-size: cover;
            width: 700px;
            padding-top: 70px;
            padding-bottom: 70px;
            color: black;
            font-size: 20px;
            font-weight: bold;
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
            <!-- Add this inside your <center> tag, above <h1>Add Teacher</h1> -->
            <div id="customMessage"
                style="display:none; background:#d4edda; color:#155724; border:1px solid #c3e6cb; padding:15px; margin:20px auto; width:400px; border-radius:5px; text-align:center; font-weight:bold;">
            </div>
            <h1>Add Teacher</h1>
            <div class="form_desg">
                <form action="#" method="POST" enctype="multipart/form-data">
                    <div>
                        <label>Teacher Name : </label>
                        <input type="text" name="Name" value="">
                    </div>
                    <br>

                    <div>
                        <label>Description : </label>
                        <textarea style="height:90px ; width: 300px;" name="Description" value=""> </textarea>
                    </div>
                    <br>

                    <div>
                        <label for="">Image : </label>
                        <input type="file" name="Image" value="">
                    </div>
                    <br>

                    <div>
                        <input class="btn btn-success" type="submit" name="addteacher" value="Add Teacher">
                    </div>
                </form>
            </div>

        </center>
    </div>

</body>

</html>