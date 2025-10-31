<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST["name"];
    $fname = $_POST["father_name"];
    $cnic = $_POST["cnic"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $dob = $_POST["dob"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $password2 = $_POST["confirm_password"];
    echo "Name: $name<br>";
    echo "Father's Name: $fname<br>";
    echo "CNIC: $cnic<br>";
    echo "Phone: $phone<br>";
    echo "Address: $address<br>";
    echo "DOB: $dob<br>";
    echo "Email: $email<br>";
    echo "Password: $password<br>";
    echo "Confirm Password: $password2<br>";
    try {
        require_once '../dbh.php';
        require_once 'signup_contr.php';

        // Error handling
        $errors = [];

        if (is_input_empty($name, $fname, $cnic, $phone, $address, $dob, $email, $password, $password2)) {
            $errors["empty_input"] = 'Some inputs are empty';
        } else if (is_email_invalid($email)) {
            $errors["email_error"] = 'Email is invalid';
        } else if ($password != $password2) {
            $errors["password_error"] = 'Password Not Match';
        } else if (is_cnic_taken($pdo, $cnic)) {
            $errors['cnic_taken'] = 'Cnic is already registered';
        } else if (is_email_taken($pdo, $email)) {
            $errors['email_taken'] = 'Email is already registered';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_signup"] = $errors;
            header("Location: ../../Admin/HTML/register.php");
        } else {
            add_admin($pdo, $name, $fname, $cnic, $phone, $address, $dob, $email, $password);
            header("Location: ../../Admin/HTML/login.php?signup=success");
            $pdo=null;
            $stmt=null;
        }
        die() ;
    } catch (PDOException $e) {
        die('Query failed:' . $e->getMessage());
    }
} else {
    header("Location: ../../Admin/HTML/register.php");
    die();
}