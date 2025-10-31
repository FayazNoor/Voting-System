<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $type = $_POST["select_type"];
    $seat = $_POST["type_seat_number"];
    $eid = $_POST["election_id"];
    try {
        require_once '../dbh.php';
        require_once 'controls/dash_cand_contr.php';

        // Error handling
        $errors = [];

        if (is_inpt_empty($type,$seat,$eid)) {
            $errors["empty_input"] = 'Some inputs are empty';
        }
        else if (!is_Seat_available($pdo, $seat)) {
            $errors['seat_error'] = 'Invalid Seat Number';
        }
        else if (!is_Election_Available($pdo, $eid)) {
            $errors['election_error'] = 'Election ID is invalid';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_cand"] = $errors;
            header("Location: ../../Admin/HTML/Administration/dashbord_candidate.php");
        } else {
            $_SESSION["results"]=fetch_candidate_votes($pdo,$seat,$eid);
            header("Location: ../../Admin/HTML/Administration/dashbord_candidate.php");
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