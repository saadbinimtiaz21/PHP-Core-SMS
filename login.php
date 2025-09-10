<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login Form</title>
    <style>
        .title_deg {
            background-color: purple;
            color: white;
            text-align: center;
            font-weight: bold;
            width: 100px;
            padding: 10px 0;
            font-size: 20px;
        }

        .logform {
            background-image: url("eagle1.jpg");
            background-size: cover;
            width: 800px;
            padding-top: 110px;
            padding-bottom: 110px;
            color: black;
            font-weight: bolder;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }

        label {
            display: inline-block;
            text-align: right #f5f5f5;
            width: 120px;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 20px;
            color: black;
        }

        h1 {

            background-color: skyblue;
            width: 800px;
            padding-top: 40px;
            padding-bottom: 40px;
            color: black;
            font-weight: bolder;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }
    </style>


    <?php
    include 'mainpage_css.php';
    ?>

</head>

<body>
    <center>
        <h1 style="margin-top: 60px;"> Login Form </h1>
        <?php
        session_start();
        error_reporting(0);
        session_destroy();
        echo $_SESSION['loginMessage'];
        ?>
        <div class="logform">
            <form action="connection.php" method="POST">
                <div>
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>

                <div>
                    <label>Password:</label>
                    <input type="Password" name="Password" required>
                </div>
                <div>
                    <input class="btn btn-primary" type="submit" name="submit" value="Login">
                </div>
            </form>
        </div>
    </center>
</body>

</html>