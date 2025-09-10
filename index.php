<?php
error_reporting(0);
session_start();
session_destroy();

if ($_SESSION['message']) {
    $message = $_SESSION['message'];
    echo "<script type='text/javascript'>  
        alert('$message');
        </script>";

}

$host = "localhost";
$user = "root";
$Password = "";
$database = "schoolproject";

$connection = mysqli_connect($host, $user, $Password, $database);
if ($connection) {
    //echo "Database successfully connected";
} else {
    die(mysqli_error($connection));
}

$sql = "SELECT * FROM teacher";
$result = mysqli_query($connection, $sql);

?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Student Managment System</title>
    <?php
    include 'mainpage_css.php';
    ?>
</head>

<body>
    <nav>
        <label class="logo"> Fazaia Inter College </label>
        <ul>
            <li><a href="">Home</a></li>
            <li><a href="">Contact</a> </li>
            <li><a href="">Admission</a></li>
            <li><a href="login.php" class="btn btn-success">Login</a></li>
        </ul>
    </nav>
    <div class="section1">
        <label class="img_txt"> We Teach Students With Care</label>
        <img class="main_img" src="school.png" alt="">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="welcome_img" src="playground.jpg">
            </div>
            <div class="col-md-8">
                <h1>Welcome To FIC Malir</h1>

                <p>Fazaia Inter College (FIC) is a chain of educational institutions established by the Pakistan Air
                    Force (PAF)
                    to provide quality education to the children of PAF personnel and civilians. FIC aims to nurture
                    well-rounded
                    individuals with a strong emphasis on academic excellence, character building, and extracurricular
                    activities.
                    FIC Malir students have been known to organize events like Labour Day celebrations to honor support
                    staff,
                    and Earth Day celebrations. The college also hosts prize distribution ceremonies to recognize
                    academic achievements. </p>


            </div>
        </div>
    </div>

    <center>
        <h1> Our Teacher</h1>
    </center>
    <div class="container">
        <div class="row">
            <?php
            while
            ($set = $result->fetch_assoc()) {

                ?>

                <div class="col-md-4">
                    <img class="teacher" src="<?php echo "{$set['Image']}" ?>">
                    <h2> <?php echo "{$set['Name']}" ?></h2>
                    <h2> <?php echo "{$set['Description']}" ?></h2>
                </div>
                <?php

            }
            ?>

        </div>
        <br>
    </div>
    <center>

        <h1 class="cr"> Our Courses</h1>
    </center>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="course" src="digital_marketing.png">
                <h3>Digital Marketing</h3>

            </div>
            <div class="col-md-4">
                <img class="course" src="graphic_design.png">
                <h3>Graphic Designing</h3>

            </div>
            <div class="col-md-4">
                <img class="course" src="web_development.png">
                <h3>Web Development</h3>

            </div>
        </div>
    </div>

    <div class="admission_form" style="text-align: center;">
        <form action="datacheck.php" method="post">

            <center>
                <h1 class="adm">Admission Form</h1>
            </center>
            <div class="admint">
                <label class="labeltext"> Name </label>
                <input class="inputdeg" type="text" name="name" required>
            </div>
            <div class="admint">
                <label class="labeltext"> E-mail </label>
                <input class="inputdeg" type="email" name="email" required>
            </div>
            <div class="admint">
                <label class="labeltext"> Contact </label>
                <input class="inputdeg" type="text" name="contact" required>
            </div>
            <div class="admint">
                <label class="labeltext"> Message </label>
                <textarea class="input_txt" name="message"></textarea>
            </div>
            <div class="admint">
                <input class="btn btn-primary" id="submit" name="apply" type="submit" value="Apply">
            </div>
        </form>
    </div>
    <footer>
        <h6 class="footer_text"> All @copyright reserved by learning purpose only and may not be sellable</h5>
    </footer>
</body>

</html>