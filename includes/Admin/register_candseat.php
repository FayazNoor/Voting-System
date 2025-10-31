<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $cnic = $_POST["candidate_cnic"];
    $type = $_POST["select_type"];
    $seat = $_POST["type_seat_no"];
    $sign = $_POST["sign"];
    try {
        require_once '../dbh.php';
        require_once 'controls/cand_contr.php';

        // Error handling
        $errors = [];

        if (is_inpt_empty($cnic,$type,$seat, $sign)) {
            $errors["empty_input"] = 'Some inputs are empty';
        }
        else if (!is_Seat_available($pdo, $seat)) {
            $errors['seat_error'] = 'Invalid Seat Number';
        }
        else if (!is_cnic_taken($pdo, $cnic)) {
            $errors['party_error'] = 'Candidate CNIC is not Registered';
        }
        else if (check_cnic($pdo, $cnic,$seat)) {
            $errors['party_error'] = 'Candidate is already registered on this seat';
        }
        else if (((!check_ind($pdo,$cnic)) && check_sign($pdo,fetch_sign($pdo,$cnic),$seat))  || check_sign($pdo, $sign,$seat)) {
            $errors['party_error'] = 'Sign is already taken';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_cand"] = $errors;
            // header("Location: ../../Admin/HTML/Administration/register_candidate_02.php");
        } else {
            if(!check_ind($pdo,$cnic))
            {
                $sign=fetch_sign($pdo,$cnic);
            }
            // add_candSeat($pdo,$cnic,$seat, $sign);
            // header("Location: ../../Admin/HTML/Administration/register_candidate_02.php?register=success");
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