<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Want to see results?</title>
    <link rel="stylesheet" href="../CSS/chosing_phase.css">
</head>
<body>
    <?php
    session_start();
        if (isset($_SESSION["errors_vote"])) {
            $error = $_SESSION["errors_vote"];
            echo "<script type='text/javascript'>alert('$error');</script>";
            
            unset($_SESSION['errors_vote']);
        }
        if (isset($_SESSION["errors_election"])) {
            echo "<script type='text/javascript'>alert('Election is in Progress can\'t show now');</script>";
            unset($_SESSION['errors_registers']);
        }
    ?>
    <div class="container">
        <h1>Want to see results?</h1>
    </div>
    <div class="container2">
        <div class="inner_container_in_container2">
            <a href="./login.php"><button class="login">Login</button></a>
            <h1> </h1>
            <a href="Dashboard/voting.php"><button class="register">Cast Vote</button></a>
            <h1></h1>
            <a href="Dashboard/result_candidate.php"><button class="results">Results</button></a>
        </div>

    </div>
</body>
</html>