<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $type = $_POST["select_type"];
    $no = $_POST["type_seat_number"];
    $place = $_POST["place"];
    try {
        require_once '../dbh.php';
        require_once 'controls/seat_contr.php';

        // Error handling
        $errors = [];

        if (is_input_empty($type, $no, $place)) {
            $errors["empty_input"] = 'Some inputs are empty';
            echo "1";
        }
        else if (is_Seat_available($pdo, $no)) {
            $errors['seat_error'] = 'Seat is already registered';
            echo "2";
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_seat"] = $errors;
            header("Location: ../../Admin/HTML/Administration/register_seat.php");
        } else {
            add_seat($pdo, $type,$no,$place);
            header("Location: ../../Admin/HTML/Administration/register_seat.php?register=success");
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