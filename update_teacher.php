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
$id = $_GET['teacher_id'];
$sql = "SELECT * FROM teacher where id='$id' ";
$result = mysqli_query($connection, $sql);

$info = $result->fetch_assoc();

if (isset($_POST['Update_teacher'])) {
    $Name = $_POST['Name'];
    $Description = $_POST['Description'];
    $file = $_FILES['Image']['name'];
    $dst = "./Image/{$file}";
    $dst_db = "./Image/{$file}";
    move_uploaded_file($_FILES['Image']['tmp_name'], $dst);
    // if ($file) {
    $query = "UPDATE teacher set Name='$Name' , Description='$Description', Image='$dst_db' where id='$id' ";
    // } else {
    //     $query = "UPDATE teacher set Name='$Name' , Description='$Description', where id='$id' ";
    // }


    $result2 = mysqli_query($connection, $query);
    if ($result2) {
        header("location:view_teacher.php");
        echo "<script>alert('update Successfully')</script>";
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
        .desg {

            background-image: url('eagle1.jpg');
            background-size: cover;
            width: 700px;
            padding-bottom: 60px;
            padding-top: 60px;
            color: whitesmoke;
            font-weight: bolder;
        }

        label {
            display: inline-block;
            width: 200px;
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
            <h1 style="color: darkblue;">Update Teacher</h1>
            <div class="desg">
                <form method="POST" action="#" enctype="multipart/form-data">
                    <input type="text" name="id" value="<?php echo "{$info['id']}" ?>" hidden>
                    <div>
                        <label>Name:</label>
                        <input type="text" name="Name" value="<?php echo "{$info['Name']}"; ?>">
                    </div>
                    <label>About Teacher:</label>
                    <textarea rows="4" name="Description" <?php echo "{$info['Description']}" ?>></textarea>
                    <div>
                        <label>Teacher Old Image</label>
                        <img height="100px" width="100px" src="<?php echo "{$info['Image']}"; ?>">
                    </div>
                    <div>
                        <label>Teacher New Image</label>
                        <input type="file" name="Image">
                    </div>
                    <div>
                        <input class="btn btn-success" type="submit" name="Update_teacher" value="Update">
                    </div>



                </form>
            </div>
        </center>
    </div>


</body>

</html>