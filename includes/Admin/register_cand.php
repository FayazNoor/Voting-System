<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST["name"];
    $fname = $_POST["father_name"];
    $cnic = $_POST["cnic"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $dob = $_POST["date_of_birth"];
    $pid = $_POST["party_id"];
    try {
        require_once '../dbh.php';
        require_once 'controls/cand_contr.php';

        // Error handling
        $errors = [];

        if (is_input_empty($name, $fname, $cnic, $phone, $address, $dob, $pid)) {
            $errors["empty_input"] = 'Some inputs are empty';
        } else if (is_cnic_taken($pdo, $cnic)) {
            $errors['cnic_taken'] = 'Candidate is already registered';
        } else if (!is_Party_available($pdo,$pid)) {
            $errors['party_error'] = 'Invalid Party ID';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_cand"] = $errors;
            header("Location: ../../Admin/HTML/Administration/register_candidate.php");
        } else {
            add_cand($pdo, $name, $fname, $cnic, $phone, $address, $dob, $pid);
            header("Location: ../../Admin/HTML/Administration/register_candidate.php?register=success");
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