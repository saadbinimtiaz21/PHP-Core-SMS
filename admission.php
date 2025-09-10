<?php

session_start();

if (!isset($_SESSION['username'])) {
    // If the user is not logged in, redirect to the login page
    header('location: login.php');
    exit;
} elseif ($_SESSION['usertype'] == 'student') {
    header('location:login.php');
    exit;
}


$host = "localhost";
$user = "root";
$Password = "";
$database = "schoolproject";

$connection = mysqli_connect($host, $user, $Password, $database);

$sql = "SELECT * FROM admission";
$result = mysqli_query($connection, $sql);
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <?php
    include 'admin_css.php';
    ?>
</head>

<body>
    <?php
    include 'adminsidebar.php';
    ?>
    <div class="content">
        <center>
            <h1> Applied For Admission</h1>
            <br>
            <table style="width: fit-content; border: 2px;" class="table table-success table-striped">
                <tr>
                    <th style="padding: 15px; font-size: 15px;"> Name </th>
                    <th style="padding: 15px; font-size: 15px;"> Email </th>
                    <th style="padding: 15px; font-size: 15px;"> Contact </th>
                    <th style="padding: 15px; font-size: 15px;"> Message </th>
                </tr>
                <?php
                while ($set = $result->fetch_assoc()) {



                    ?>


                    <tr>
                        <td style="padding: 20px;">
                            <?php echo "{$set['Name']}"; ?>
                        </td>
                        <td style="padding: 20px;">
                            <?php echo "{$set['Email']}"; ?>
                        </td>
                        <td style="padding: 20px;">
                            <?php echo "{$set['contact']}"; ?>
                        </td>
                        <td style="padding: 20px;">
                            <?php echo "{$set['Message']}"; ?>
                        </td>

                    </tr>
                    <?php

                }


                ?>

            </table>
        </center>
    </div>

    <!-- <div class="content">
        <h1>Welcome Back From Vacation Now Stick to it </h1>

        <p>latest updates can be share via email and you have to put it accoding to that</p>
        <label> Message : </label>
        <input type="text" name="txt">
        <button type="button" class="btn btn-success"> Send </button>
    </div> -->

</body>

</html>