<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cast Vote</title>
    <link rel="stylesheet" href="../CSS/cast_vote_register.css">
</head>
<body>
<?php
require_once "../../includes/config_session.php";
if (isset($_SESSION["errors_signup"])) {
    $errors = $_SESSION["errors_signup"];
    foreach ($errors as $error) {
        echo "<script type='text/javascript'>alert('$error');</script>";
    }
    unset($_SESSION['errors_signup']);
}
{

}
?>
    <div class="parent_container">
        <div class="container">
            <h1>Registration</h1>
            <form action="../../includes/Voter/register.php" method="post">
                <div class="container_item1">
                    <div class="name">
                        <label for="name">Name</label>
                        <input type="text" name="name">
                    </div>
                  <div class="father_name">
                    <label for="father_name">Father Name</label>
                    <input type="text" name="father_name">
                  </div>
                </div>
                <div class="container_item2">
                    <div class="cnic">
                        <label for="cnic">CNIC</label>
                        <input type="text" name="cnic">
                    </div>
                    <div class="phone">
                        <label for="phone">Phone Number</label>
                        <input type="text" name="phone">
                    </div>
                </div>
                <div class="container_item3">
                   <div class="address">
                    <label for="address">Address</label>
                    <input type="text" name="address">
                   </div>
                </div>
                <!-- New containers -->
                <div class="container_item7">
                    <div class="dob">
                        <label for="dob">DOB</label>
                        <input type="date" name="dob">
                    </div>
                    <div class="na_seat">
                        <label for="na_seat">NA Seat</label>
                        <input type="text" name="na_seat" id="">
                    </div>
                </div>
                <div class="container_item6">
                    <div class="pa_seat">
                        <label for="pa_seat">PA Seat No</label>
                        <input type="text" name="pa_seat">
                    </div>
                    <div class="email">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="">
                    </div>
                </div>
                    <!--  -->
                <div class="container_item4">
                    <div class="password">
                        <label for="password">Password</label>
                        <input type="password" name="password" >
                    </div>
                    <div class="confirm_password">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" name="confirm_password" id="">
                    </div>
                </div>
                <div class="container_item5">
                    <button class="button">Register</button>
                </div>
            </form>
            <h1><a href="./login.php" class="link">Already Registered?</a></h1>
        </div>
    </div>
</body>
</html>