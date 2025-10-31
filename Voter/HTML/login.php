<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
<?php
    require_once "../../includes/config_session.php";
    if (isset($_SESSION["errors_login"])) {
        $errors = $_SESSION["errors_login"];
        foreach ($errors as $error) {
            echo "<script type='text/javascript'>alert('$error');</script>";
        }
        unset($_SESSION['errors_login']);
    }
    
    if(isset($_GET["signup"]) && $_GET["signup"] ==="success")
    {
        echo "<script type='text/javascript'>alert('Registration Successful');</script>";
    }
    ?>
    <div class="container">
        <h1>Login to proceed.</h1>
    </div>
    <div class="container2">
        <div class="inner_container_in_container2">
            <form action="../../includes/Voter/login.php" method="post">
                <h1>Log In</h1>
                <input type="email" name="email" placeholder="Email" class="email">
                <input type="password" name="password" id="" placeholder="Password" class="password">
                <button class="login">log In</button>
                    <a href="./cast_vote_register.php">Not Registered?</a>
            </form>
        </div>

    </div>
</body>
</html>