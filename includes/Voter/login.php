<?php
 if($_SERVER['REQUEST_METHOD'] === "POST")
 {
    $email = $_POST["email"];
    $password = $_POST["password"];
 }
 else {
    header("Location: ../../Voter/HTML/login.php");
    die();
}
try {
    require_once '../dbh.php';
    require_once 'controls/login_contr.php';

    // Error handling
    $errors = [];
    
    if (is_input_empty($email, $password)) {
        $errors["empty_input"] = 'Some inputs are empty';
    } else if (!check_email($pdo,$email)) {
        $errors["email_error"] = 'Email is not registered';
    }
    else if(!password_matching($pdo,$password, $email)) {
        $errors["password_error"] = 'Password not Matched';
    }
    else {
        $result = get_user($pdo,$email);
        
    }
     require_once "../config_session.php";

     if ($errors) {
         $_SESSION["errors_login"] = $errors;
         header("Location: ../../Voter/HTML/login.php");
     } else {


        $_SESSION["cnic"] = htmlspecialchars($result["CNIC"]);
        $_SESSION["name"] = htmlspecialchars($result["NAME"]);
        $_SESSION["fname"] = htmlspecialchars($result["FATHER_NAME"]);
        $_SESSION["phone"] = htmlspecialchars($result["PHONE_NO"]);
        $_SESSION["dob"] = htmlspecialchars($result["DOB"]);
        $_SESSION["address"] =htmlspecialchars($result["ADDRESS"]);
        $_SESSION["NA"] = htmlspecialchars($result["NA_SEAT_NO"]);
        $_SESSION["PA"] = htmlspecialchars($result["PA_SEAT_NO"]);
        $_SESSION["email"] =htmlspecialchars( $result["EMAIL"]);
        $_SESSION["password"] = htmlspecialchars($result["PASSWORD"]);

        $_SESSION["last_regeneration"] = time();

         header("Location: ../../Voter/HTML/Dashboard/dashboard.php");
         $pdo=null;
         $stmt=null;
     }
    //  die() ;
} catch (PDOException $e) {
    die('Query failed:' . $e->getMessage());
}