<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $start = $_POST["start"];
    $announce = $_POST["announce"];
    try {
        require_once '../dbh.php';
        require_once 'controls/election_contr.php';

        // Error handling
        $errors = [];

        if (is_input_empty($start, $announce)) {
            $errors["empty_input"] = 'Some inputs are empty';
        }
        else if (check_election($pdo)) {
            $errors['election_error'] = 'One Election is already in Progress';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_elections"] = $errors;
            header("Location: ../../Admin/HTML/Administration/election.php");
        } else {
            add_election($pdo, $start,$announce);
            header("Location: ../../Admin/HTML/Administration/election.php?register=success");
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