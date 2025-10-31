<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    try {
        require_once '../dbh.php';
        require_once 'controls/declare_contr.php';

        // Error handling
        $errors = [];

        if (!check_election($pdo)) {
            $errors['election_error'] = 'NO Election is in Progress';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_elections"] = $errors;
            header("Location: ../../Admin/HTML/Administration/election.php");
        } else {
            declareResults($pdo);
            header("Location: ../../Admin/HTML/Administration/election.php?declare=success");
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