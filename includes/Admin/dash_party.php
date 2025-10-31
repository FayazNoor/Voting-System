<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $type = $_POST["select_type"];
    $pro = $_POST["province"];
    $eid = $_POST["election_id"];
    try {
        require_once '../dbh.php';
        require_once 'controls/dash_party_contr.php';

        // Error handling
        $errors = [];

        if (is_inpt_empty($type,$pro,$eid)) {
            $errors["empty_input"] = 'Some inputs are empty';
        }
        else if (!is_Election_Available($pdo, $eid)) {
            $errors['election_error'] = 'Election ID is invalid';
        }
        require_once "../config_session.php";

        if ($errors) {
            $_SESSION["errors_party"] = $errors;
            header("Location: ../../Admin/HTML/Administration/dashboard_party.php");
        } else {
            $_SESSION["results"]=fetch_data($pdo, $type,$pro,$eid);
            header("Location: ../../Admin/HTML/Administration/dashboard_party.php");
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